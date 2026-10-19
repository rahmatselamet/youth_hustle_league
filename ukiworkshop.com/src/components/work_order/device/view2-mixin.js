/* =============================================================
   view2-mixin.js — "OTAK" BERSAMA halaman view WORK ORDER
   -------------------------------------------------------------
   Dipakai oleh : view2-desktop.vue, view2-tablet.vue (nanti),
                  view2-mobile.vue (nanti).
   Isinya SELURUH logika lama components/work_order/view2.vue :
   props, data, watcher, computed (perhitungan), methods (aksi).
   Anak view cukup tulis:  mixins: [woView2]
   sehingga template mereka TIDAK perlu memanggil helper apa pun.
   ============================================================= */
import api from '@/utils/api.js';
import StarRating from 'vue-star-rating';
import VehiclePic from '@/components/vehicle_pic.vue';

export default {
  components: {
    StarRating,
    VehiclePic,
  },
  props: {
    models: {
      type: Object,
    },
    role: {
      type: String,
      default: 'service_advisor',
    },
    user_id: {
      type: Number,
      default: 0,
    },
  },
  data() {
    return {
      FormData: '',
      customerDeposits: [],
      vehicleHistoryLink: '',
      serviceDiscounts: [],
      canEditOnLoc: false,
      showStatusDetail: false,
    };
  },
  watch: {
    // NOTE: dulu di file WO ada 2 watcher dengan key 'models.customer_id'
    // (key duplikat -> yang pertama hilang, akibatnya Customer Order Part
    //  tidak pernah ter-fetch saat halaman dibuka). Sekarang digabung.
    'models.customer_id': {
      immediate: true,
      handler(val) {
        if (val) {
          this.fetchCustomerDeposits(val);
        }
        this.tryFetchServiceDiscounts();
      },
    },
    'models.services': {
      handler() {
        this.tryFetchServiceDiscounts();
      },
      deep: true,
    },
    'models.customer_detail.customer_type_id': {
      handler() {
        this.tryFetchServiceDiscounts();
      },
      immediate: true,
    },
  },
  computed: {
    // Singkatan tipe WO (WO memakai 'Warranty', estimation 'Warranty Claim')
    typeAbbr() {
      switch (this.models.type) {
        case 'General Service': return 'GR';
        case 'Stooring':        return 'STO';
        case 'Warranty':        return 'W-CL';
        case 'Warranty Claim':  return 'W-CL';
        case 'Return':          return 'RTN';
        default:                return this.models.type;
      }
    },
    // Estimator WO ada di models.estimation_created_by
    // (di estimation letaknya di models.created_by)
    estimatorName() {
      const by = this.models.estimation_created_by;
      if (!by) return '-';
      if (typeof by === 'string') {
        try {
          const parsed = JSON.parse(by);
          return parsed && parsed.name ? parsed.name : '-';
        } catch (e) {
          return '-';
        }
      }
      return by.name || '-';
    },
    // Icon "Visit By" pada section Stooring
    // nilai visit_by dari form : 'motorcycle' | 'car' | 'towing'
    stooringVisitIcon() {
      const visit = (this.models.stooring_detail && this.models.stooring_detail.visit_by)
        ? String(this.models.stooring_detail.visit_by).toLowerCase()
        : '';
      if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
      if (visit === 'car')        return '/img/icon/van.png';
      if (visit === 'towing')     return '/img/icon/towing.png';
      return '';   // kalau kosong -> fallback icon fa-truck di template
    },
    // =============================================================
    // WARRANTY INFORMATION (progress bar 5 checkpoint)
    // Dipakai di area yang sama dengan Stooring Information.
    // Checkpoint : service_history 20% | form_delta 40% | pwc 60%
    //              file_attacment 80% | dpc 100%
    // =============================================================
    warrantySteps() {
      const m = this.models || {};
      return [
        { key: 'service_history', label: 'History',         value: 20,  file: m.service_history, done: !!m.service_history },
        { key: 'form_delta',     label: 'Form Delta',       value: 40,  file: m.form_delta,     done: !!m.form_delta },
        { key: 'pwc',            label: 'PWC',              value: 60,  file: m.pwc,            done: !!m.pwc },
        { key: 'file_attacment', label: 'Attachment',       value: 80,  file: m.file_attacment, done: !!m.file_attacment },
        { key: 'dpc',            label: 'DPC',              value: 100, file: m.dpc,            done: !!m.dpc },
      ];
    },
    // Persentase = checkpoint TERJAUH yang sudah ada file.
    // Khusus DPC : kalau sudah ada langsung 100%,
    // walaupun service_history s/d file_attacment masih kosong.
    warrantyProgress() {
      if (this.models && this.models.dpc) return 100;

      let progress = 0;
      this.warrantySteps.forEach(step => {
        if (step.done) {
          progress = Math.max(progress, step.value);
        }
      });
      return progress;
    },
    // Gradasi hijau SAMA seperti battery-bar dashboard.vue, tapi horizontal
    warrantyBarGradient() {
      return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
    },
    canAddRequest() {
      return !this.models.wo_return_number
        && this.role === 'foreman'
        && ['on_progress', 'checking_karu', 'checking_sa'].includes(this.models.status)
        && this.models.status_unit_checklist === 'done';
    },
    // =============================================================
    // MECHANICS : kelompokkan assignment per mekanik
    // (1 mekanik bisa punya banyak service)
    // Assignment tanpa work_order_service dilewati, sama seperti
    // perilaku components/work_order/view.vue sebelumnya.
    // =============================================================
    mechanicGroups() {
      const groups = [];
      const map = {};
      (this.models.assignments || []).forEach(item => {
        if (!item.work_order_service) return;
        const key = item.mechanic_id ? item.mechanic_id : 0;
        if (!map[key]) {
          map[key] = {
            mechanic_id: key,
            // mechanic berbentuk JSON snapshot User (foto termasuk)
            // kalau kosong ([]) dibuat null supaya aman di template
            mechanic: (item.mechanic && item.mechanic.name) ? item.mechanic : null,
            items: [],
          };
          groups.push(map[key]);
        }
        map[key].items.push(item);
      });
      return groups;
    },
    // =============================================================
    // STATUS ROW : progress 8 indikator (1 indikator = 1 point)
    //   pending = 0%
    //   1 on progress            -> status sudah on_progress
    //   2 checklist done         -> status_unit_checklist = done
    //   3 part done              -> partman_status = done
    //   4 mechanic waiting queue -> mechanic_status waiting_queue/processing/review/done
    //   5 mechanic processing    -> mechanic_status = processing
    //   6 checking by foreman    -> status checking_karu / mechanic_status review_foreman
    //   7 checking by sa         -> status checking_sa
    //   8 close                  -> status close  (100%)
    // =============================================================
    woProgressLevel() {
      const m = this.models || {};
      const status = m.status;
      const mech = m.mechanic_status;
      const checklistDone = m.status_unit_checklist === 'done';
      const partDone = m.partman_status === 'done';

      let level = 0;

      // indikator 1 : WO sudah masuk pengerjaan
      if (['on_progress', 'checking_karu', 'checking_sa', 'close'].includes(status)) level = 1;
      // indikator 2 : unit checklist selesai
      if (level >= 1 && checklistDone) level = 2;
      // indikator 3 : part selesai
      if (level >= 2 && partDone) level = 3;
      // indikator 4 : mekanik sudah menerima job
      if (level >= 3 && ['waiting_queue', 'processing', 'review_foreman', 'done'].includes(mech)) level = 4;
      // indikator 5 : mekanik sedang mengerjakan
      if (level >= 4 && mech === 'processing') level = 5;
      // indikator 6 : checking by foreman
      if (level >= 4 && (status === 'checking_karu' || mech === 'review_foreman')) level = 6;
      // indikator 7 : checking by sa
      if (level >= 1 && status === 'checking_sa') level = 7;
      // indikator 8 : close
      if (level >= 1 && status === 'close') level = 8;

      return level;
    },
    // persentase = (indikator terpenuhi / 8) * 100
    woProgressPercent() {
      return Math.round((this.woProgressLevel / 8) * 100);
    },
    statusBarGradient() {
      return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
    },
    statusIcon() {
      switch (this.models && this.models.status) {
        case 'pending': return '/img/icon/caution.png';
        case 'close':   return '/img/icon/check_3.png';
        case 'cancel':  return '/img/icon/times.png';
        default:        return '';
      }
    },
    hasAnyServiceDiscount() {
      // Cek apakah ada minimal satu jasa yang punya diskon dan diskonnya valid untuk ditampilkan
      return this.models.services.some(s => {
        const discounts = this.serviceDiscountMap[s.service_id] || [];
        // Syarat diskon tampil, misal: diskon ada dan harga memenuhi syarat
        return discounts.length > 0 && Number(s.service_price) >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0);
      });
    },
    // List diskon per jasa, hasilnya: { [service_id]: [ {discount_type, value, name}, ... ] }
    serviceDiscountMap() {
      const map = {};
      this.serviceDiscounts.forEach(item => {
        map[item.service_id] = item.discounts;
      });
      return map;
    },
    // Hitung semua kombinasi diskon (misal: opsi a dan b)
    serviceDiscountOptions() {
      // Untuk setiap jasa, buat array kemungkinan harga setelah diskon
      const perServiceOptions = this.models.services.map(s => {
        const price = Number(s.service_price);
        const discounts = this.serviceDiscountMap[s.service_id] || [];
        // Jika ada diskon, buat array harga setelah diskon
        if (discounts.length > 0 && price >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0)) {
          return discounts.map(d => {
            if (d.discount_type === 'percent') {
              return price - (price * Number(d.value) / 100);
            } else if (d.discount_type === 'nominal') {
              return price - Number(d.value);
            } else {
              return price;
            }
          });
        } else {
          // Jika tidak ada diskon, hanya harga asli
          return [price];
        }
      });
      // Hitung semua kombinasi (cartesian product)
      const combos = this.cartesianProduct(perServiceOptions);
      // Setiap kombinasi adalah array harga per jasa, jumlahkan
      return combos.map(combo => combo.reduce((a, b) => a + b, 0)).sort((a, b) => a - b);
    },
    // Grand total diskon (masing-masing opsi)
    grandTotalDiscountOptions() {
      const isStooring = this.models.type === 'Stooring';
      const stooringEstimation = isStooring && this.models.stooring_detail && this.models.stooring_detail.estimation_cost
        ? Number(this.models.stooring_detail.estimation_cost)
        : 0;
      // sort ascending
      return this.serviceDiscountOptions
        .map(opt => opt + Number(this.models.total_part || 0) + stooringEstimation)
        .sort((a, b) => a - b);
    },
    cloudBackground() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) {
        return '/img/cloud/morning.png';   // jam 5 pagi - jam 10
      } else if (hour >= 10 && hour < 15) {
        return '/img/cloud/noon.png';      // jam 10 - jam 15
      } else if (hour >= 15 && hour < 18) {
        return '/img/cloud/evening.png';   // jam 15 - jam 18
      } else {
        return '/img/cloud/night.png';     // jam 18 - jam 5 pagi
      }
    },
    weatherIcon() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) {
        return '/img/icon/cloud.png';          // jam 5 pagi - jam 10
      } else if (hour >= 10 && hour < 17) {
        return '/img/icon/day_mode.png';       // jam 10 pagi - jam 5 sore
      } else {
        return '/img/icon/cloudy_night.png';   // jam 5 sore - jam 5 pagi
      }
    },
  },
  methods: {
    // Tooltip pin Start (icon gear.png)  -> "Start : <formatDateTime>"
    pinStartTitle(item) {
      const value = (item && item.start_at)
        ? this.$options.filters.formatDateTime(item.start_at)
        : '-';
      return 'Start : ' + value;
    },
    // Tooltip pin Finish (icon vehicle_check.png) -> "Finish : <formatDateTime>"
    pinFinishTitle(item) {
      const value = (item && item.finish_at)
        ? this.$options.filters.formatDateTime(item.finish_at)
        : '-';
      return 'Finish : ' + value;
    },
    mechanicBadgeClass(status) {
      switch (status) {
        case 'waiting_queue':  return 'badge-warning';
        case 'on_progress':    return 'badge-info';
        case 'pause_progress': return 'badge-muted';
        case 'finish':         return 'badge-dark-green';
        case 'done':           return 'badge-success';
        case 'cancel':         return 'badge-danger';
        default:               return 'badge-muted';
      }
    },
    uploadSecondPart(event) {
      const _ = this;
      const file = event.target.files[0];
      _.FormData = new FormData();
      _.FormData.append('file', file);

      // Menu untuk used part image
      _.FormData.append('menu', 'wo_second_part');

      // Ambil branch_id dari work order
      const branch_id = _.models.branch_id || this.$cookies.get('branchId');
      _.FormData.append('branch_id', branch_id);

      // Path file lama jika ada
      if (_.models.files) {
        const oldFile = _.models.files.replace(/^.*\/storage\//, '');
        _.FormData.append('old_file', oldFile);
      }

      _.$axios.post(`${api.wo}/upload-second-part/${_.models.id}`, _.FormData)
        .then(() => {
          _.$emit('getById');
        });
    },
    uploadDpc(event) {
      const _ = this;
      const file = event.target.files[0];
      _.FormData = new FormData();
      _.FormData.append('file', file);

      // Tambahkan menu dan branch_id
      _.FormData.append('menu', 'wo_dpc');
      _.FormData.append('branch_id', _.models.branch_id || this.$cookies.get('branchId'));
      if (_.models.dpc) {
        const oldFile = _.models.dpc.replace(/^.*\/storage\//, '');
        _.FormData.append('old_file', oldFile);
      }

      _.$axios.post(`${api.wo}/upload-dpc/${_.models.id}`, _.FormData)
        .then(() => {
          _.$emit('getById');
        });
    },
    async fetchCustomerDeposits(customer_id) {
      const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
      // Ambil array deposit dari res.data.data.data
      const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
      this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    },
    async toggleCustApprove(part) {
      try {
        const newValue = !part.cust_approve;
        await this.$axios.post(`${api.wo}/work-order-part/${part.id}/cust-approve`, {
          cust_approve: newValue,
        });
        part.cust_approve = newValue; // update langsung di frontend
      } catch (e) {
        alert('Failed to update approval');
      }
    },
    openVehicleHistoryModal() {
      this.$bvModal.show('VehicleHistoryModal');
    },
    closeVehicleHistoryModal() {
      this.$bvModal.hide('VehicleHistoryModal');
    },
    async onToggleRequestStatus(request) {
      try {
        if (request.status === 'done') {
          // Jika sudah done, ubah ke reject
          await this.$axios.put(`${api.wo_request}/reject/${request.id}`);
          request.status = 'reject';
        } else {
          // Jika bukan done (open/reject), ubah ke done
          await this.$axios.put(`${api.wo_request}/done/${request.id}`);
          request.status = 'done';
        }
      } catch (e) {
        alert('Failed to update request status');
      }
    },
    async onRejectRequest(request) {
      try {
        await this.$axios.put(`${api.wo_request}/reject/${request.id}`);
        request.status = 'reject';
      } catch (e) {
        alert('Failed to update request status');
      }
    },
    async fetchServiceDiscounts() {
      const serviceIds = this.models.services.map(s => s.service_id);
      const customerTypeId = this.models.customer_detail && this.models.customer_detail.customer_type_id;
      if (!serviceIds.length || !customerTypeId) return;

      const res = await this.$axios.post(
        `${api.discount_service}/by-services`,
        { service_ids: serviceIds, customer_type_id: customerTypeId }
      );
      this.serviceDiscounts = res.data.data || [];

      // Inject diskon ke masing-masing jasa
      this.models.services.forEach(service => {
        const found = this.serviceDiscounts.find(d => d.service_id == service.service_id);
        service.discounts = found ? found.discounts : [];
      });
    },
    cartesianProduct(arr) {
      return arr.reduce((a, b) => a.flatMap(d => b.map(e => d.concat([e]))), [[]]);
    },
    tryFetchServiceDiscounts() {
      // Pastikan semua data yang dibutuhkan sudah ada
      if (
        this.models &&
        this.models.services &&
        this.models.services.length > 0 &&
        this.models.customer_detail &&
        this.models.customer_detail.customer_type_id
      ) {
        this.fetchServiceDiscounts();
      }
    },
    canCheckComplaint(complaint) {
      return this.role === 'foreman'
        && complaint
        && complaint.status === 'open'
        && this.models.status === 'checking_karu';
    },
    openStooringMaps() {
      const rawUrl = (this.models.stooring_detail && this.models.stooring_detail.maps || '').trim();
      const url = rawUrl
        ? (/^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`)
        : 'https://www.google.com/maps';
      const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(navigator.userAgent);
      if (isMobile) { window.location.href = url; return; }
      const width = 1200, height = 600;
      const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
      const top  = window.screenY + Math.max(0, (window.outerHeight - height) / 2);
      window.open(url, 'StooringMapsPopup', `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`);
    },
  },
};
