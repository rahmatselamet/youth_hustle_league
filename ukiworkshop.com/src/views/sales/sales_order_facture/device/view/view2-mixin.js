/* =============================================================
   view2-mixin.js — "OTAK" BERSAMA halaman view SALES ORDER FACTURE
   -------------------------------------------------------------
   Dipakai oleh : view2-desktop.vue, view2-tablet.vue, view2-mobile.vue

   Isi file ini = SEMUA logika bersama:
     - state & form payment (buka/tutup, mode input / view)
     - master data (payment method, wallet, deposit)
     - aksi payment (simpan, upload receipt, void, print)
     - computed data faktur (status, arc, kasir, customer, diskon)
     - helper tampilan (badge delivery, icon payment, avatar kasir)

   Device view cukup menulis TEMPLATE + override kecil di <style scoped>.
   Tidak perlu menulis ulang method / computed di file device.

   Catatan:
   1. ResponseAlert wajib ada di template device (ref="response"),
      dipakai untuk menampilkan error simpan / void payment.
   2. Modal Discount Info & SalesOrderFactureItemModal TIDAK di sini,
      keduanya ada di container view2.vue (halaman).
   ============================================================= */
import api from '@/utils/api.js';
import ResponseAlert from '@/components/response_alert';

export default {
  name: 'SalesOrderFactureView2Mixin',
  components: {
    ResponseAlert,
  },
  props: {
    models: {
      type: Object,
      default: () => ({ items: [] })
    },
    showDepositInfo: {
      type: Boolean,
      default: false
    },
    depositCustName: {
      type: String,
      default: ''
    },
  },
  data() {
    return {
      /* ---------- state payment area ---------- */
      paymentAreaOpen: false,
      paymentExpanded: false,   // list payment tersembunyi sampai chevron diklik
      paymentViewMode: false,

      /* ---------- form payment ---------- */
      paymentForm: {
        id: '',
        date: '',
        payment_method: {},
        payment_method_id: '',
        payment_detail: {},
        wallet_id: 0,
        payment_amount: 0,
        customer_id: '',
        customer_deposit_id: '',
        print_url: ''
      },

      /* ---------- master data ---------- */
      masters: {
        payment_methods: [],
        wallets: [],
        customer_deposits: []
      },
      selectedDeposit: null,
      depositNumbers: {},
      userBranchId: this.$cookies ? this.$cookies.get('branchId') : '',
    };
  },
  mounted() {
    // longgarkan overflow .app-body supaya .sof2-col-right bisa sticky
    const host = document.querySelector('.app-body');
    if (host) host.classList.add('sof2-sticky-host');

    // siapkan master data payment (form + kartu ATM)
    this.getPaymentMethods();
    this.getWallets();
    this.getCustomerDeposits();
  },
  beforeDestroy() {
    // kembalikan seperti semula saat halaman ditinggalkan
    const host = document.querySelector('.app-body');
    if (host) host.classList.remove('sof2-sticky-host');
  },
  computed: {
    /* ---------- status & ringkasan ---------- */
    isSalesOrderDeliveryLocked() {
      const delivery = this.models.sales_order && this.models.sales_order.active_delivery_schedule;
      return !!(
        this.models.sales_order &&
        this.models.sales_order.delivery &&
        delivery &&
        ['on_delivery', 'delivered'].includes(delivery.status)
      );
    },
    statusDisplay() {
      const map = {
        waiting_payment: 'Waiting Payment',
        partial_payment: 'Partial Payment',
        paid: 'Paid',
        cancel: 'Cancel',
      };
      if (this.models && this.models.status && map[this.models.status]) return map[this.models.status];
      return (this.models && this.models.status_display) || '-';
    },
    paymentPercent() {
      const total = Number(this.models.grand_total) || 0;
      const paid = Number(this.models.total_payment) || 0;
      if (total <= 0) return 0;
      return Math.min(100, Math.max(0, Math.round((paid / total) * 100)));
    },
    arcLength() {
      return Math.PI * 90;
    },

    /* ---------- pembuat faktur (partman) ---------- */
    partman() {
      // partman_detail dari backend dikirim sebagai JSON string,
      // jadi perlu di-parse dulu baru bisa diakses propertinya.
      const raw = this.models.partman_detail;
      if (!raw) return {};
      if (typeof raw === 'string') {
        try {
          return JSON.parse(raw);
        } catch (e) {
          return {};
        }
      }
      return raw;
    },
    kasirPhoto() {
      const p = this.partman;
      const photo = p.photo || null;
      if (!photo || photo === 'null' || photo === '') {
        const gender = String(p.gender || '');
        if (gender === 'L' || gender === 'Male') return '/img/avatars/male.jpeg';
        return '/img/avatars/female.jpeg';
      }
      return photo;
    },
    kasirName() {
      return this.partman.name || '-';
    },

    /* ---------- customer & cuaca ---------- */
    sofCustomer() {
      return this.models.customer_detail || {};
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

    /* ---------- sales order & delivery ---------- */
    deliveryStatus() {
      return this.models.sales_order && this.models.sales_order.active_delivery_schedule
        ? this.models.sales_order.active_delivery_schedule.status
        : null;
    },
    hasDiscount() {
      return (this.models.items || []).some(i => i.discount && i.discount != 0);
    },
    hasAnyDiscount() {
      return !!(this.models.discount && this.models.discount != 0) ||
             !!(this.models.voucher_discount && this.models.voucher_discount != 0);
    },
    showRow1() {
      return !!(
        (this.models.sales_order && this.models.sales_order.consignment) ||
        this.deliveryStatus
      );
    },

    /* ---------- payment : wallet & logo cabang ---------- */
    // wallet terpilih untuk kartu ATM
    selectedWallet() {
      const id = this.paymentForm.wallet_id;
      if (!id && id !== 0) return null;
      return (this.masters.wallets || []).find(w => String(w.id) === String(id)) || null;
    },
    // logo cabang untuk kartu ATM (pola sama dengan WOF : models.branch.sidebar_logo)
    branchSidebarLogoUrl() {
      const branch = (this.models && this.models.branch) || {};
      const logo = branch.sidebar_logo;
      if (!logo) return null;
      let baseUrl = process.env.VUE_APP_API || '';
      baseUrl = baseUrl.replace(/\/api\/v1\/?$/, '');
      return `${baseUrl}/img/sidebar_logo/${logo}`;
    },
  },
  methods: {
    /* ---------- diskon & price history (diteruskan ke halaman) ---------- */
    openPriceHistory(partId) {
      this.$emit('openPriceHistory', partId);
    },
    showDiscountDetail(id) {
      // modal Discount Info ada di view2.vue
      this.$emit('showDiscountDetail', id);
    },

    /* ---------- delivery ---------- */
    getDeliveryStatusClass(status) {
      switch ((status || '').toLowerCase()) {
        case 'waiting_delivery': return 'badge badge-muted';
        case 'on_delivery': return 'badge badge-primary';
        case 'delivered': return 'badge badge-success';
        case 'cancel': return 'badge badge-danger';
        default: return 'badge badge-info';
      }
    },
    getDeliveryStatusLabel(status) {
      switch ((status || '').toLowerCase()) {
        case 'waiting_delivery': return 'Waiting Delivery';
        case 'on_delivery': return 'On Delivery';
        case 'delivered': return 'Delivered';
        case 'cancel': return 'Cancel';
        default: return 'Delivery';
      }
    },

    /* ---------- payment : toggle area ---------- */
    openPaymentArea() {
      this.paymentAreaOpen = true;
      this.paymentViewMode = false;
      this.paymentForm = {
        id: '',
        date: new Date().toISOString().split('T')[0],
        payment_method: {},
        payment_method_id: '',
        payment_detail: {},
        wallet_id: 0,
        payment_amount: Number(this.models.payment_remaining) || 0,
        customer_id: (this.models.customer && this.models.customer.id) || '',
        customer_deposit_id: '',
        print_url: ''
      };
      this.selectedDeposit = null;
      // pastikan master data terbaru tersedia saat form dibuka
      this.getPaymentMethods();
      this.getWallets();
    },
    closePaymentArea() {
      this.paymentAreaOpen = false;
      this.paymentViewMode = false;
    },
    togglePayment() {
      this.paymentExpanded = !this.paymentExpanded;
    },

    /* ---------- payment : master data ---------- */
    async getPaymentMethods() {
      try {
        const res = await this.$axios.get(`${api.payment_method}`, {
          params: { status: 'active', orderby: 'code', sort: 'asc' }
        });
        this.masters.payment_methods = res.data.data.data || [];
      } catch (e) {}
    },
    async getWallets() {
      try {
        const code = (this.paymentForm.payment_method || {}).code;
        const res = await this.$axios.get(`${api.wallet}`, {
          params: {
            branch_id: this.userBranchId,
            type: code === '01' ? 'cash' : 'cashless',
            status: 'active',
            orderby: 'id',
            sort: 'asc'
          }
        });
        this.masters.wallets = res.data.data.data || [];
      } catch (e) {}
    },
    async getCustomerDeposits() {
      if (!this.models.customer || !this.models.customer.id) return;
      try {
        const res = await this.$axios.get('/customer-deposit/available', {
          params: { customer_id: this.models.customer.id }
        });
        this.masters.customer_deposits = res.data.data || [];
        // saat mode view : setelah deposit termuat, resolve deposit yang dipakai
        if (this.paymentViewMode && this.paymentForm.customer_deposit_id) {
          this.selectedDeposit = this.masters.customer_deposits.find(
            d => String(d.id) === String(this.paymentForm.customer_deposit_id)
          ) || null;
        }
      } catch (e) {}
    },

    /* ---------- payment : form ---------- */
    selectPaymentMethod(method) {
      this.paymentForm.payment_method = method;
      this.paymentForm.payment_method_id = method.id;
      this.paymentForm.wallet_id = 0;
      if (method.code === '05') {
        this.getCustomerDeposits();
      }
      this.getWallets();
    },
    onSelectDeposit(event) {
      // event bisa berupa DOM event (<select @change>) maupun langsung nilai
      const selectedId = event && event.target ? event.target.value : this.paymentForm.customer_deposit_id;
      this.selectedDeposit = this.masters.customer_deposits.find(
        d => String(d.id) === String(selectedId)
      ) || null;
    },
    async uploadFile(event) {
      const file = event.target.files[0];
      if (!file) return;
      const formData = new FormData();
      formData.append('file', file);
      formData.append('menu', 'sales_order_facture_payment');
      formData.append('branch_id', this.userBranchId);
      // sertakan file lama supaya bisa dibersihkan backend saat replace
      const oldReceipt = this.paymentForm.payment_detail && this.paymentForm.payment_detail.receipt;
      if (oldReceipt) {
        formData.append('old_file', String(oldReceipt).replace(/^.*\/storage\//, ''));
      }
      try {
        const res = await this.$axios.post('upload', formData);
        // $set agar ikon / link receipt ikut reaktif
        this.$set(this.paymentForm.payment_detail, 'receipt', res.data.data.file);
        this.$set(this.paymentForm.payment_detail, 'receipt_url', res.data.data.url);
      } catch (e) {}
    },
    async addPayment() {
      const _ = this;
      const method = _.paymentForm.payment_method || {};
      const detail = _.paymentForm.payment_detail || {};

      // deposit dari cabang lain : minta konfirmasi
      if (method.code === '05' && _.selectedDeposit && String(_.selectedDeposit.branch_id) !== String(_.userBranchId)) {
        const branchName = _.selectedDeposit.branch && _.selectedDeposit.branch.name
          ? _.selectedDeposit.branch.name
          : '-';
        const confirmed = await _.$dialog.confirm(
          `This deposit from <b>${branchName}</b>.<br>Are you sure to use this?`,
          { html: true, okText: 'Yes', cancelText: 'No' }
        ).catch(() => false);
        if (!confirmed) return;
      }

      // receipt wajib untuk method selain cash / deposit / point
      if (
        method.code !== '01' &&
        method.code !== '05' &&
        method.code !== '06' &&
        !detail.receipt
      ) {
        alert('Receipt is required');
        return;
      }

      const payload = {
        date: _.paymentForm.date,
        sales_order_id: _.models.sales_order_id,
        sales_order_facture_id: Number(_.models.id),
        customer_id: _.paymentForm.customer_id || (_.models.customer && _.models.customer.id),
        payment_method_id: _.paymentForm.payment_method_id,
        payment_detail: detail,
        wallet_id: (method.code === '05' || method.code === '06') ? 0 : _.paymentForm.wallet_id,
        payment_amount: _.paymentForm.payment_amount,
        customer_deposit_id: method.code === '05' ? _.paymentForm.customer_deposit_id : null
      };

      try {
        await _.$axios.post(api.sales_order_facture_payment, payload);
        _.$emit('refresh');
        _.closePaymentArea();
        if (_.$refs.response) {
          _.$refs.response.setResponse('Payment saved successfully', 'success');
        }
      } catch (error) {
        if (_.$refs.response) {
          _.$refs.response.setResponse(error.response.data.message, 'danger');
        }
      }
    },

    /* ---------- payment : helper tampilan ---------- */
    paymentIcon(pm) {
      const map = {
        '01': '/img/icon/money.png',
        '02': '/img/icon/transfer.png',
        '03': '/img/icon/edc.png',
        '04': '/img/icon/credit.png',
        '05': '/img/icon/deposit.png',
        '06': '/img/icon/point.png',
      };
      if (!pm || !pm.code) return '/img/icon/money.png';
      const c = String(pm.code).padStart(2, '0');
      return map[c] || '/img/icon/money.png';
    },
    paymentMethodName(detail) {
      if (!detail) return '-';
      return detail.name || '-';
    },
    // grouping nomor rekening 4 digit untuk kartu ATM
    formatAccountNumber(val) {
      if (!val) return '-';
      const s = String(val).replace(/\s+/g, '');
      const grouped = s.match(/.{1,4}/g);
      return grouped ? grouped.join(' ') : s;
    },
    // foto kasir pada kartu payment; kalau foto tidak ada -> avatar sesuai gender
    kasirPhotoFor(kasir) {
      if (!kasir) {
        return '/img/avatars/male.jpeg';
      }
      const g = String(kasir.gender || '');
      // photo bisa null / "" / string "null" (data lama) -> anggap tidak ada foto
      const photo = (kasir.photo && kasir.photo !== 'null') ? kasir.photo : null;
      if (g === 'L' || g === 'Male') return photo || '/img/avatars/male.jpeg';
      return photo || '/img/avatars/female.jpeg';
    },

    /* ---------- payment : view / void / print ---------- */
    async viewPayment(row) {
      // payment_detail dari API berupa string JSON -> harus di-parse dulu
      let detail = row.payment_detail || {};
      if (typeof detail === 'string') {
        try { detail = JSON.parse(detail); } catch (e) { detail = {}; }
      }
      if (!detail || typeof detail !== 'object') detail = {};

      this.paymentAreaOpen = true;
      this.paymentViewMode = true;
      this.paymentForm = {
        id: row.id,
        date: row.date ? String(row.date).substring(0, 10) : '',
        payment_method: row.payment_method_detail || {},
        payment_method_id: row.payment_method_id || (row.payment_method_detail && row.payment_method_detail.id) || '',
        payment_detail: detail,
        wallet_id: row.wallet_id || 0,
        payment_amount: row.payment_amount,
        customer_id: row.customer_id || (this.models.customer && this.models.customer.id) || '',
        customer_deposit_id: row.customer_deposit_id || '',
        print_url: row.print_url || ''
      };

      // lengkapi data receipt agar ikon & link "View" tampil di mode view
      if (row.receipt && !this.paymentForm.payment_detail.receipt) {
        this.$set(this.paymentForm.payment_detail, 'receipt', row.receipt);
      }
      if (row.receipt_url && !this.paymentForm.payment_detail.receipt_url) {
        this.$set(this.paymentForm.payment_detail, 'receipt_url', row.receipt_url);
      }

      this.selectedDeposit = null;
      this.getPaymentMethods();
      this.getWallets();
      const code = (this.paymentForm.payment_method && this.paymentForm.payment_method.code) || '';
      if (code === '05') {
        this.getCustomerDeposits();
      }
    },
    async voidPayment() {
      const confirmed = await this.$dialog.confirm(
        '<div class="delete-dialog-custom text-center">' +
          '<i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>' +
          '<div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to void this payment ?</div>' +
        '</div>',
        {
          okText: 'Yes, Void',
          okClass: 'btn btn-danger btn-delete-dialog',
          cancelText: 'Cancel',
          html: true
        }
      ).catch(() => false);
      if (!confirmed) return;

      try {
        await this.$axios.delete(`${api.sales_order_facture_payment}/${this.paymentForm.id || ''}`);
        this.$emit('refresh');
        this.closePaymentArea();
      } catch (error) {
        if (this.$refs.response) {
          this.$refs.response.setResponse(error.response.data.message, 'danger');
        }
      }
    },
    async printReceipt() {
      if (this.paymentForm.print_url) {
        window.open(this.paymentForm.print_url);
      }
    },
    async openReceipt() {
      const url = this.paymentForm.payment_detail && this.paymentForm.payment_detail.receipt_url;
      if (url) window.open(url);
    },
    async fetchDepositNumber(depositId) {
      if (!depositId) return;
      if (this.depositNumbers[depositId]) return;
      try {
        const res = await this.$axios.get(`/customer-deposit/${depositId}`);
        this.$set(this.depositNumbers, depositId, res.data.data.no);
      } catch (e) {
        this.$set(this.depositNumbers, depositId, '-');
      }
    },
    async viewReceipt(row) {
      if (row.receipt_url) window.open(row.receipt_url);
      else if (row.receipt) window.open(row.receipt);
    },
  },
};