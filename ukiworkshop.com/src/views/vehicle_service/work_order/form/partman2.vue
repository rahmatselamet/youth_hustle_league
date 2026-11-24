<template>
  <form class="form-horizontal" @submit.prevent="save">
    <div class="animated fadeIn">
      <b-card>
        <ResponseAlert ref="response" />

        <!-- TAMPILAN MENYESUAIKAN LEBAR LAYAR -->
        <component
          :is="activeView"
          :models="models"
          :masters="masters"
          :customer-deposits="customerDeposits"
          :helpers="viewHelpers"
          :actions="viewActions"
          :errors="errors"
          :vehicle-selected="vehicleSelected"
        />

        <template #footer>
          <div v-if="!isMobileView" class="d-flex justify-content-between align-items-center">
            <div>
              <button type="button" class="btn-action text-muted" @click="$router.go(-1)">
                <i class="fa fa-arrow-left mr-2"></i>
                Back
              </button>
            </div>
            <div v-if="vehicleSelected">
              <b-button type="submit" variant="primary" class="btn-min-width float-right">
                <i class="fa fa-save mr-2"></i>
                Save
              </b-button>
            </div>
          </div>
        </template>
      </b-card>

      <fab-speed-dial v-if="isMobileView" :items="fabItems" />

      <!-- MODALS (tetap di dispatcher) -->
      <PartModal ref="part" @selectPart="selectPart"/>
      <b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
        <b-card class="position-relative">
          <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
          <h5 class="my-4 form-subtitle">Vehicle History</h5>
          <ReportUnitService
            :vehicleNumber="models.vehicle_detail.vehicle_number"
            :fromViewWo="true"
            @close="closeVehicleHistoryModal"
          />
        </b-card>
      </b-modal>
    </div>
  </form>
</template>

<!-- <script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PartModal from '@/components/modals/part';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
    import VehiclePic from '@/components/vehicle_pic.vue';

	export default {
		name: 'FormPartman',
		components: {
			ResponseAlert,
			PartModal,
			ReportUnitService,
            VehiclePic,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				showStatusDetail: false, // buka/tutup detail status-row
				models: {
					no: "",
					type: "",
					date: "",
					expired_at: "",
					submission_date: "",
					vehicle_id: "",
					vehicle_detail: {
						model_id: ''
					},
					customer_id: "",
					customer_detail: {},
					pic_name: "",
					pic_phone: "",
					grand_total: "",
					estimation_time: "",
					estimation_cost: "",
					estimation_note: "",
					status: "",
					status_display: "",
					status_payment_display: "",
					status_complaints: "",
					status_complaints_display: "",
					status_unit_checklist: "",
					status_unit_checklist_display: "",
					partman_status: "",
					partman_status_display: "",
					mechanic_status: "",
					mechanic_status_display: "",
					created_by: null,
					karu_detail: null,
					estimation_created_by: null,
					note: "",
					cancel_reason: "",
					wo_return_number: "",
					complaints: [],
					requests: [],
					assignments: [],
					parts: [],
					services: [],
					stooring_detail: {
						location: "",
						distance: "",
						visit_by: "",
						estimation_cost: 0,
						hour_of_departure: "",
						maps: "",
						latitude: "",
						longitude: "",
					},
					main_operation: "",
					ofp: "",
					service_history: "",
					form_delta: "",
					pwc: "",
					file_attacment: "",
					dpc: "",
					files: "",
					odometer_in: '',
					instruction: ""
				},
				masters: {
					total_service: 0,
					total_part: 0,
				},
				customerDeposits: [],
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
			// Vehicle sudah ter-load dari API?
			vehicleSelected() {
				return !!(this.models.vehicle_detail && this.models.vehicle_detail.id);
			},
			// Singkatan tipe WO (sama seperti view2.vue / sa2.vue)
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
			// Icon status (caution / check_3 / times)
			statusIcon() {
				switch (this.models && this.models.status) {
					case 'pending': return '/img/icon/caution.png';
					case 'close':   return '/img/icon/check_3.png';
					case 'cancel':  return '/img/icon/times.png';
					default:        return '';
				}
			},
			// Progress 8 indikator (logika identik view2.vue / sa2.vue)
			woProgressLevel() {
				const m = this.models || {};
				const status = m.status;
				const mech = m.mechanic_status;
				const checklistDone = m.status_unit_checklist === 'done';
				const partDone = m.partman_status === 'done';

				let level = 0;
				if (['on_progress', 'checking_karu', 'checking_sa', 'close'].includes(status)) level = 1;
				if (level >= 1 && checklistDone) level = 2;
				if (level >= 2 && partDone) level = 3;
				if (level >= 3 && ['waiting_queue', 'processing', 'review_foreman', 'done'].includes(mech)) level = 4;
				if (level >= 4 && mech === 'processing') level = 5;
				if (level >= 4 && (status === 'checking_karu' || mech === 'review_foreman')) level = 6;
				if (level >= 1 && status === 'checking_sa') level = 7;
				if (level >= 1 && status === 'close') level = 8;
				return level;
			},
			woProgressPercent() {
				return Math.round((this.woProgressLevel / 8) * 100);
			},
			// Background awan + icon cuaca (sama seperti view2.vue)
			cloudBackground() {
				const hour = new Date().getHours();
				if (hour >= 5 && hour < 10) return '/img/cloud/morning.png';
				if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
				if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
				return '/img/cloud/night.png';
			},
			weatherIcon() {
				const hour = new Date().getHours();
				if (hour >= 5 && hour < 10) return '/img/icon/cloud.png';
				if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
				return '/img/icon/cloudy_night.png';
			},
			// Icon "Visit By" pada Stooring (sama seperti view2.vue)
			stooringVisitIcon() {
				const visit = (this.models.stooring_detail && this.models.stooring_detail.visit_by)
					? String(this.models.stooring_detail.visit_by).toLowerCase()
					: '';
				if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
				if (visit === 'car')        return '/img/icon/van.png';
				if (visit === 'towing')     return '/img/icon/towing.png';
				return '';
			},
			// WARRANTY : 5 checkpoint (History 20 | Form Delta 40 | PWC 60 | Attachment 80 | DPC 100)
			warrantySteps() {
				const m = this.models || {};
				return [
					{ key: 'service_history', label: 'History',     value: 20,  file: m.service_history, done: !!m.service_history },
					{ key: 'form_delta',     label: 'Form Delta',   value: 40,  file: m.form_delta,     done: !!m.form_delta },
					{ key: 'pwc',            label: 'PWC',          value: 60,  file: m.pwc,            done: !!m.pwc },
					{ key: 'file_attacment', label: 'Attachment',   value: 80,  file: m.file_attacment, done: !!m.file_attacment },
					{ key: 'dpc',            label: 'DPC',          value: 100, file: m.dpc,            done: !!m.dpc },
				];
			},
			// persentase = checkpoint TERJAUH yang sudah ada file (kalau DPC ada -> 100%)
			warrantyProgress() {
				if (this.models && this.models.dpc) return 100;
				let progress = 0;
				this.warrantySteps.forEach(step => {
					if (step.done) progress = Math.max(progress, step.value);
				});
				return progress;
			},
			// warna bar hijau (sama seperti view2.vue)
			warrantyBarGradient() {
				return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
			},
			// MECHANICS : kelompokkan assignment per mekanik (sama seperti view2/sa2)
			mechanicGroups() {
				const groups = [];
				const map = {};
				(this.models.assignments || []).forEach(item => {
					if (!item.work_order_service) return;
					const key = item.mechanic_id ? item.mechanic_id : 0;
					if (!map[key]) {
						map[key] = {
							mechanic_id: key,
							mechanic: (item.mechanic && item.mechanic.name) ? item.mechanic : null,
							items: []
						};
						groups.push(map[key]);
					}
					map[key].items.push(item);
				});
				return groups;
			},
		},
		methods: {
			// =============================================================
			// LOAD DATA WO (read-only kecuali parts)
			// =============================================================
			async getById() {
				const _ = this;
				if (_.$route.params.id) {
					try {
						const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
						const { data } = res.data;
						_.models.no = data.no;
						_.models.wo_return_number = data.wo_return_number;
						_.models.type = data.type;
						_.models.date = data.date;
						_.models.expired_at = data.expired_at;
						_.models.submission_date = data.submission_date;
						_.models.vehicle_id = data.vehicle_id;
						_.models.vehicle_detail = data.vehicle_detail;
						_.models.customer_id = data.customer_id;
						_.models.customer_detail = data.customer_detail;
						_.models.stooring_detail = Object.assign(
							{ location: "", distance: "", visit_by: "", estimation_cost: 0, hour_of_departure: "", maps: "", latitude: "", longitude: "" },
							data.stooring_detail || {}
						);
						_.models.pic_name = data.pic_name;
						_.models.pic_phone = data.pic_phone;
						_.models.complaints = data.complaints;
						_.models.requests = data.requests || [];
						_.models.assignments = data.assignments || [];
						_.models.instruction = data.instruction;
						_.models.odometer_in = data.odometer_in;
						_.models.estimation_cost = data.estimation_cost;
						_.models.estimation_note = data.estimation_note;
						_.models.estimation_time = data.estimation_time;
						_.models.status = data.status;

						// STATUS ROW
						_.models.status_display = data.status_display || '';
						_.models.status_payment_display = data.status_payment_display || '';
						_.models.status_complaints = data.status_complaints || '';
						_.models.status_complaints_display = data.status_complaints_display || '';
						_.models.status_unit_checklist = data.status_unit_checklist || '';
						_.models.status_unit_checklist_display = data.status_unit_checklist_display || '';
						_.models.partman_status = data.partman_status || '';
						_.models.partman_status_display = data.partman_status_display || '';
						_.models.mechanic_status = data.mechanic_status || '';
						_.models.mechanic_status_display = data.mechanic_status_display || '';
						_.models.created_by = data.created_by || null;
						_.models.karu_detail = data.karu_detail || null;
						_.models.estimation_created_by = data.estimation_created_by || null;
						_.models.note = data.note || '';
						_.models.cancel_reason = data.cancel_reason || '';

						// WARRANTY
						_.models.main_operation = data.main_operation;
						_.models.ofp = data.ofp;
						_.models.service_history = data.service_history;
						_.models.form_delta = data.form_delta;
						_.models.pwc = data.pwc;
						_.models.file_attacment = data.file_attacment;
						_.models.dpc = data.dpc || "";
						_.models.files = data.files || "";

						// Kosongkan dulu sebelum push (hindari duplikasi saat reload)
						_.models.parts = [];
						_.models.services = [];

						(data.parts || []).forEach((v) => {
							v.part = v.part_detail;
							delete v.part_detail;
							_.models.parts.push(v);
						});

						(data.services || []).forEach((v) => {
							v.service = v.service_detail;
							if (v.service) {
								v.service.price = v.service_price;
							}
							delete v.service_detail;
							_.models.services.push(v);
						});
					} catch (e) {
						_.$router.push({ name: 'page404' });
					}
				}
			},
			// Tambah baris part baru (partman_status kosong -> bisa diedit)
			addParts(){
				this.models.parts.push({
					id: 0,
					part: {},
					price: 0,
					qty: 1,
					image: "",
					sa_status: 2
				});
			},
			selectPart(target, row){
				const _ = this;
				let price = row.price;
				if(_.models.customer_detail.customer_type.code === 'PS'){
					price = row.price_partshop;
				}
				if(_.models.customer_detail.customer_type.code === 'WS'){
					price = row.price_workshop;
				}
				_.models.parts[target].part = row;
				_.models.parts[target].price = price;
			},
			// Hitung total service / part / grand total.
			// Stooring estimation TIDAK dihitung ulang — pakai nilai dari SA
			// (formula cabang di sa2.vue sudah memperhitungkan visit_by & fee).
			calculate(){
				const _ = this;
				_.models.estimation_time = 0;
				_.models.grand_total = 0;
				_.masters.total_service = 0;
				_.masters.total_part = 0;

				_.models.services.forEach((v) => {
					if(v.service){
						_.masters.total_service += Number(v.service.price);
						_.models.estimation_time += Number(v.service.service_time);
						_.models.grand_total += Number(v.service.price);
					}
				});

				_.models.parts.forEach((v) => {
					if(v.part){
						_.masters.total_part += Number(v.price) * Number(v.qty);
						_.models.grand_total += Number(v.price) * Number(v.qty);
					}
				});

				_.models.estimation_time = parseFloat(Number(_.models.estimation_time).toFixed(3));

				if (_.models.type === 'Stooring' && _.models.stooring_detail) {
					_.models.grand_total += Number(_.models.stooring_detail.estimation_cost || 0);
				}
			},
			// Validasi dulu di frontend, lalu POST ke endpoint partman
			save() {
				const _ = this;

				if (_.models.parts.length === 0) {
					_.$bvToast.toast('Parts is required. Please add at least one part.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				// Semua baris part wajib sudah dipilih dari modal search
				const emptyPart = _.models.parts.find(v => !v.part || !v.part.id);
				if (emptyPart) {
					_.$bvToast.toast('Please select a part for all rows before saving.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				// Harga tidak boleh di bawah Base Price (HPP)
				const invalidPart = _.models.parts.find(v =>
					v.part && Number(v.price) < Number(v.part.hpp)
				);
				if (invalidPart) {
					_.$bvToast.toast(
						`${invalidPart.part.code} cannot be less than "Base Price".`,
						{
							title: 'Warning',
							variant: 'danger',
							solid: true,
						}
					);
					return;
				}

				// Harga tidak boleh di bawah Minimum Price (setelah diskon maksimal)
				const invalidDiscountPart = _.models.parts.find(v =>
					v.part &&
					v.part.price &&
					v.part.maximum_discount &&
					Number(v.price) <= (Number(v.part.price) - (Number(v.part.price) * Number(v.part.maximum_discount) / 100)) &&
					Number(v.price) !== Number(v.part.price_partshop) &&
					Number(v.price) !== Number(v.part.price_workshop)
				);
				if (invalidDiscountPart) {
					_.$bvToast.toast(
						`${invalidDiscountPart.part.code} cannot be less than "Minimum Price".`,
						{
							title: 'Warning',
							variant: 'danger',
							solid: true,
						}
					);
					return;
				}

				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post(`${api.wo}/partman/${_.$route.params.id}`, _.models)
							.then((resp) => {
								_.$router.push({
									name: "viewWorkOrder",
									params: {
										id: resp.data.data.work_order.id
									}
								})
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			async fetchCustomerDeposits(customer_id) {
				const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
				const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
				this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
			},
			// Tooltip pin Start (icon gears.png) -> "Start : <formatDateTime>"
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
			openVehicleHistoryModal() {
				this.$bvModal.show('VehicleHistoryModal');
			},
			closeVehicleHistoryModal() {
				this.$bvModal.hide('VehicleHistoryModal');
			},
			// Buka link Google Maps stooring di tab/popup baru
			// (sama seperti view2.vue / sa2.vue)
			openStooringMaps() {
				const rawUrl = (this.models.stooring_detail && this.models.stooring_detail.maps || '').trim();
				const url = rawUrl
					? (/^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`)
					: 'https://www.google.com/maps';
				const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(navigator.userAgent);
				if (isMobile) {
					window.location.href = url;
					return;
				}
				const width = 1200, height = 600;
				const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
				const top  = window.screenY + Math.max(0, (window.outerHeight - height) / 2);
				window.open(url, 'StooringMapsPopup', `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`);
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
		},
		watch:{
			'models.parts': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.customer_id': {
				immediate: true,
				handler(val) {
					if (val) this.fetchCustomerDeposits(val);
				}
			},
		}
	}
</script> -->
<style scooped>
@media (max-width: 540px) {
  .card-footer { display: none !important; }
}
.view-partman-mobile { --fab-size: 42px; --fab-radius: 90px; --fab-item-size: 42px; }
</style>

<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import PartModal from '@/components/modals/part';
import ReportUnitService from '@/views/report/unit_service/index.vue';
import FormPartmanDesktop from './device/partman/partman2-desktop.vue';
import FormPartmanTablet from './device/partman/partman2-tablet.vue';
import FormPartmanMobile from './device/partman/partman2-mobile.vue';
import FabSpeedDial from '@/components/fab_speed_dial.vue';

export default {
  name: 'FormPartman',
  components: {
    ResponseAlert,
    PartModal,
    ReportUnitService,
    FormPartmanDesktop,
    FormPartmanTablet,
    FormPartmanMobile,
    FabSpeedDial,
  },
  data() {
    return {
      config: { uri: this.$route.meta.permission.link },
      models: {
        no: "", type: "", date: "", expired_at: "", submission_date: "",
        vehicle_id: "", vehicle_detail: { model_id: '' },
        customer_id: "", customer_detail: {},
        pic_name: "", pic_phone: "",
        grand_total: "", estimation_time: "", estimation_cost: "", estimation_note: "",
        status: "", status_display: "", status_payment_display: "",
        status_complaints: "", status_complaints_display: "",
        status_unit_checklist: "", status_unit_checklist_display: "",
        partman_status: "", partman_status_display: "",
        mechanic_status: "", mechanic_status_display: "",
        created_by: null, karu_detail: null, estimation_created_by: null,
        note: "", cancel_reason: "", wo_return_number: "",
        complaints: [], requests: [], assignments: [], parts: [], services: [],
        stooring_detail: { location: "", distance: "", visit_by: "", estimation_cost: 0, hour_of_departure: "", maps: "", latitude: "", longitude: "" },
        main_operation: "", ofp: "", service_history: "", form_delta: "", pwc: "", file_attacment: "", dpc: "", files: "",
        odometer_in: '', instruction: ""
      },
      masters: { total_service: 0, total_part: 0 },
      customerDeposits: [],
      isTabletView: false,
      isMobileView: false,
      viewportQueries: null,
      viewportHandler: null,
    }
  },
  created() { this.getById(); },
  mounted() { this.bindViewport(); },
  beforeDestroy() { this.unbindViewport(); },
  computed: {
    vehicleSelected() { return !!(this.models.vehicle_detail && this.models.vehicle_detail.id); },
    activeView() {
      if (this.isMobileView) return 'FormPartmanMobile';
      if (this.isTabletView) return 'FormPartmanTablet';
      return 'FormPartmanDesktop';
    },
    viewHelpers() {
      const _ = this;
      return {
        typeAbbr: _.typeAbbr,
        estimatorName: _.estimatorName,
        statusIcon: _.statusIcon,
        woProgressLevel: _.woProgressLevel,
        woProgressPercent: _.woProgressPercent,
        cloudBackground: _.cloudBackground,
        weatherIcon: _.weatherIcon,
        stooringVisitIcon: _.stooringVisitIcon,
        warrantySteps: _.warrantySteps,
        warrantyProgress: _.warrantyProgress,
        warrantyBarGradient: _.warrantyBarGradient,
        mechanicGroups: _.mechanicGroups,
        mechanicBadgeClass: (s) => _.mechanicBadgeClass(s),
        pinStartTitle: (v) => _.pinStartTitle(v),
        pinFinishTitle: (v) => _.pinFinishTitle(v),
      };
    },
    viewActions() {
      const _ = this;
      return {
        openPartModal: (k, isExisting) => {
          if (isExisting) {
            _.$refs.part.show(k, _.models.vehicle_detail.model_id, _.models.vehicle_detail.brand_id, false);
          } else {
            _.$refs.part.show(k, _.models.vehicle_detail.model_id, _.models.vehicle_detail.brand_id, false, '', false, _.models.parts.filter(p => p.part && p.part.id).map(p => p.part.id));
          }
        },
        addParts: () => _.addParts(),
        openVehicleHistoryModal: () => _.openVehicleHistoryModal(),
        closeVehicleHistoryModal: () => _.closeVehicleHistoryModal(),
        openStooringMaps: () => _.openStooringMaps(),
      };
    },
    typeAbbr() {
      switch (this.models.type) {
        case 'General Service': return 'GR';
        case 'Stooring': return 'STO';
        case 'Warranty': return 'W-CL';
        case 'Warranty Claim': return 'W-CL';
        case 'Return': return 'RTN';
        default: return this.models.type;
      }
    },
    estimatorName() {
      const by = this.models.estimation_created_by;
      if (!by) return '-';
      if (typeof by === 'string') {
        try { const parsed = JSON.parse(by); return parsed && parsed.name ? parsed.name : '-'; }
        catch (e) { return '-'; }
      }
      return by.name || '-';
    },
    statusIcon() {
      switch (this.models && this.models.status) {
        case 'pending': return '/img/icon/caution.png';
        case 'close': return '/img/icon/check_3.png';
        case 'cancel': return '/img/icon/times.png';
        default: return '';
      }
    },
    woProgressLevel() {
      const m = this.models || {};
      const status = m.status; const mech = m.mechanic_status;
      const checklistDone = m.status_unit_checklist === 'done';
      const partDone = m.partman_status === 'done';
      let level = 0;
      if (['on_progress', 'checking_karu', 'checking_sa', 'close'].includes(status)) level = 1;
      if (level >= 1 && checklistDone) level = 2;
      if (level >= 2 && partDone) level = 3;
      if (level >= 3 && ['waiting_queue', 'processing', 'review_foreman', 'done'].includes(mech)) level = 4;
      if (level >= 4 && mech === 'processing') level = 5;
      if (level >= 4 && (status === 'checking_karu' || mech === 'review_foreman')) level = 6;
      if (level >= 1 && status === 'checking_sa') level = 7;
      if (level >= 1 && status === 'close') level = 8;
      return level;
    },
    woProgressPercent() { return Math.round((this.woProgressLevel / 8) * 100); },
    cloudBackground() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/cloud/morning.png';
      if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
      if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
      return '/img/cloud/night.png';
    },
    weatherIcon() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/icon/cloud.png';
      if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
      return '/img/icon/cloudy_night.png';
    },
    stooringVisitIcon() {
      const visit = (this.models.stooring_detail && this.models.stooring_detail.visit_by) ? String(this.models.stooring_detail.visit_by).toLowerCase() : '';
      if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
      if (visit === 'car') return '/img/icon/van.png';
      if (visit === 'towing') return '/img/icon/towing.png';
      return '';
    },
    warrantySteps() {
      const m = this.models || {};
      return [
        { key: 'service_history', label: 'History', value: 20, file: m.service_history, done: !!m.service_history },
        { key: 'form_delta', label: 'Form Delta', value: 40, file: m.form_delta, done: !!m.form_delta },
        { key: 'pwc', label: 'PWC', value: 60, file: m.pwc, done: !!m.pwc },
        { key: 'file_attacment', label: 'Attachment', value: 80, file: m.file_attacment, done: !!m.file_attacment },
        { key: 'dpc', label: 'DPC', value: 100, file: m.dpc, done: !!m.dpc },
      ];
    },
    warrantyProgress() {
      if (this.models && this.models.dpc) return 100;
      let progress = 0;
      this.warrantySteps.forEach(step => { if (step.done) progress = Math.max(progress, step.value); });
      return progress;
    },
    warrantyBarGradient() { return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)'; },
    mechanicGroups() {
      const groups = []; const map = {};
      (this.models.assignments || []).forEach(item => {
        if (!item.work_order_service) return;
        const key = item.mechanic_id ? item.mechanic_id : 0;
        if (!map[key]) { map[key] = { mechanic_id: key, mechanic: (item.mechanic && item.mechanic.name) ? item.mechanic : null, items: [] }; groups.push(map[key]); }
        map[key].items.push(item);
      });
      return groups;
    },
    fabItems() {
  const _ = this;
  const items = [];
  if (this.vehicleSelected) {
    items.push({ icon: 'fa fa-save', title: 'Save', class: 'is-primary', click: () => _.save() });
  }
  return items;
},
  },
  methods: {
    async getById() {
      const _ = this;
      if (_.$route.params.id) {
        try {
          const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
          const { data } = res.data;
          _.models.no = data.no;
          _.models.wo_return_number = data.wo_return_number;
          _.models.type = data.type;
          _.models.date = data.date;
          _.models.expired_at = data.expired_at;
          _.models.submission_date = data.submission_date;
          _.models.vehicle_id = data.vehicle_id;
          _.models.vehicle_detail = data.vehicle_detail;
          _.models.customer_id = data.customer_id;
          _.models.customer_detail = data.customer_detail;
          _.models.stooring_detail = Object.assign({ location: "", distance: "", visit_by: "", estimation_cost: 0, hour_of_departure: "", maps: "", latitude: "", longitude: "" }, data.stooring_detail || {});
          _.models.pic_name = data.pic_name;
          _.models.pic_phone = data.pic_phone;
          _.models.complaints = data.complaints;
          _.models.requests = data.requests || [];
          _.models.assignments = data.assignments || [];
          _.models.instruction = data.instruction;
          _.models.odometer_in = data.odometer_in;
          _.models.estimation_cost = data.estimation_cost;
          _.models.estimation_note = data.estimation_note;
          _.models.estimation_time = data.estimation_time;
          _.models.status = data.status;
          _.models.status_display = data.status_display || '';
          _.models.status_payment_display = data.status_payment_display || '';
          _.models.status_complaints = data.status_complaints || '';
          _.models.status_complaints_display = data.status_complaints_display || '';
          _.models.status_unit_checklist = data.status_unit_checklist || '';
          _.models.status_unit_checklist_display = data.status_unit_checklist_display || '';
          _.models.partman_status = data.partman_status || '';
          _.models.partman_status_display = data.partman_status_display || '';
          _.models.mechanic_status = data.mechanic_status || '';
          _.models.mechanic_status_display = data.mechanic_status_display || '';
          _.models.created_by = data.created_by || null;
          _.models.karu_detail = data.karu_detail || null;
          _.models.estimation_created_by = data.estimation_created_by || null;
          _.models.note = data.note || '';
          _.models.cancel_reason = data.cancel_reason || '';
          _.models.main_operation = data.main_operation;
          _.models.ofp = data.ofp;
          _.models.service_history = data.service_history;
          _.models.form_delta = data.form_delta;
          _.models.pwc = data.pwc;
          _.models.file_attacment = data.file_attacment;
          _.models.dpc = data.dpc || "";
          _.models.files = data.files || "";
          _.models.parts = [];
          _.models.services = [];
        //   (data.parts || []).forEach((v) => { v.part = v.part_detail; delete v.part_detail; _.models.parts.push(v); });
		
		(data.parts || []).forEach((v) => {
            v.part = v.part_detail;

            // === OPSI A: harga part lama yang desimal dibuat integer ===
            v.price = Math.ceil(Number(v.price) || 0);
            // ==========================================================

            delete v.part_detail;
            _.models.parts.push(v);
          });

          (data.services || []).forEach((v) => { v.service = v.service_detail; if (v.service) { v.service.price = v.service_price; } delete v.service_detail; _.models.services.push(v); });
        } catch (e) { _.$router.push({ name: 'page404' }); }
      }
    },
    addParts() { this.models.parts.push({ id: 0, part: {}, price: 0, qty: 1, image: "", sa_status: 2 }); },
    selectPart(target, row) {
      const _ = this; let price = row.price;
      if (_.models.customer_detail.customer_type.code === 'PS') { price = row.price_partshop; }
      if (_.models.customer_detail.customer_type.code === 'WS') { price = row.price_workshop; }

	  // === OPSI A: harga part yang masuk ke WO selalu integer ===
      price = Math.ceil(Number(price) || 0);
      // ===========================================================
	  
      _.models.parts[target].part = row;
      _.models.parts[target].price = price;
    },
    calculate() {
      const _ = this;
      _.models.estimation_time = 0; _.models.grand_total = 0;
      _.masters.total_service = 0; _.masters.total_part = 0;
      _.models.services.forEach((v) => { if (v.service) { _.masters.total_service += Number(v.service.price); _.models.estimation_time += Number(v.service.service_time); _.models.grand_total += Number(v.service.price); } });
      _.models.parts.forEach((v) => { if (v.part) { _.masters.total_part += Number(v.price) * Number(v.qty); _.models.grand_total += Number(v.price) * Number(v.qty); } });
      _.models.estimation_time = parseFloat(Number(_.models.estimation_time).toFixed(3));
      if (_.models.type === 'Stooring' && _.models.stooring_detail) { _.models.grand_total += Number(_.models.stooring_detail.estimation_cost || 0); }
    },
    save() {
      const _ = this;
      if (_.models.parts.length === 0) { _.$bvToast.toast('Parts is required. Please add at least one part.', { title: 'Warning', variant: 'danger', solid: true }); return; }
      const emptyPart = _.models.parts.find(v => !v.part || !v.part.id);
      if (emptyPart) { _.$bvToast.toast('Please select a part for all rows before saving.', { title: 'Warning', variant: 'danger', solid: true }); return; }
      const invalidPart = _.models.parts.find(v => v.part && Number(v.price) < Number(v.part.hpp));
      if (invalidPart) { _.$bvToast.toast(`${invalidPart.part.code} cannot be less than "Base Price".`, { title: 'Warning', variant: 'danger', solid: true }); return; }
      const invalidDiscountPart = _.models.parts.find(v => v.part && v.part.price && v.part.maximum_discount && Number(v.price) <= (Number(v.part.price) - (Number(v.part.price) * Number(v.part.maximum_discount) / 100)) && Number(v.price) !== Number(v.part.price_partshop) && Number(v.price) !== Number(v.part.price_workshop));
      if (invalidDiscountPart) { _.$bvToast.toast(`${invalidDiscountPart.part.code} cannot be less than "Minimum Price".`, { title: 'Warning', variant: 'danger', solid: true }); return; }
      _.$validator.validate().then(valid => {
        if (valid) {
          _.$axios.post(`${api.wo}/partman/${_.$route.params.id}`, _.models)
            .then((resp) => { _.$router.push({ name: "viewWorkOrder", params: { id: resp.data.data.work_order.id } }) })
            .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
        } else { window.scrollTo(0, 0); }
      });
    },
    async fetchCustomerDeposits(customer_id) {
      const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
      const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
      this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    },
    pinStartTitle(item) { const value = (item && item.start_at) ? this.$options.filters.formatDateTime(item.start_at) : '-'; return 'Start : ' + value; },
    pinFinishTitle(item) { const value = (item && item.finish_at) ? this.$options.filters.formatDateTime(item.finish_at) : '-'; return 'Finish : ' + value; },
    openVehicleHistoryModal() { this.$bvModal.show('VehicleHistoryModal'); },
    closeVehicleHistoryModal() { this.$bvModal.hide('VehicleHistoryModal'); },
    openStooringMaps() {
      const rawUrl = (this.models.stooring_detail && this.models.stooring_detail.maps || '').trim();
      const url = rawUrl ? (/^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`) : 'https://www.google.com/maps';
      const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(navigator.userAgent);
      if (isMobile) { window.location.href = url; return; }
      const width = 1200, height = 600;
      const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
      const top = window.screenY + Math.max(0, (window.outerHeight - height) / 2);
      window.open(url, 'StooringMapsPopup', `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`);
    },
    mechanicBadgeClass(status) {
      switch (status) {
        case 'waiting_queue': return 'badge-warning';
        case 'on_progress': return 'badge-info';
        case 'pause_progress': return 'badge-muted';
        case 'finish': return 'badge-dark-green';
        case 'done': return 'badge-success';
        case 'cancel': return 'badge-danger';
        default: return 'badge-muted';
      }
    },
    syncViewport() {
      const width = typeof window !== 'undefined' ? window.innerWidth : 999;
      this.isMobileView = width <= 540;
      this.isTabletView = width > 540 && width <= 1032;
    },
    bindViewport() {
      if (typeof window === 'undefined') return;
      this.syncViewport();
      if (window.matchMedia) {
        this.viewportQueries = [window.matchMedia('(max-width: 1032px)'), window.matchMedia('(max-width: 540px)')];
        this.viewportQueries.forEach(q => { if (q.addEventListener) q.addEventListener('change', this.syncViewport); else q.addListener(this.syncViewport); });
        return;
      }
      this.viewportHandler = this.syncViewport;
      window.addEventListener('resize', this.viewportHandler);
    },
    unbindViewport() {
      if (this.viewportQueries) {
        this.viewportQueries.forEach(q => { if (q.removeEventListener) q.removeEventListener('change', this.syncViewport); else q.removeListener(this.syncViewport); });
        this.viewportQueries = null;
      } else if (this.viewportHandler) { window.removeEventListener('resize', this.viewportHandler); this.viewportHandler = null; }
    },
  },
  watch: {
    'models.parts': { handler() { this.calculate() }, deep: true },
    'models.customer_id': { immediate: true, handler(val) { if (val) this.fetchCustomerDeposits(val); } },
  }
}
</script>