/* =============================================================
   view2-mixin.js — "OTAK" BERSAMA halaman view WORK ORDER FACTURE
   -------------------------------------------------------------
   Dipakai oleh : view2-desktop.vue, view2-tablet.vue, view2-mobile.vue
   Isinya SELURUH logika lama device/view/view2-desktop.vue :
   props, data, watcher, computed, methods (aksi).
   Anak view cukup tulis:  mixins: [wofView2]
   sehingga template mereka TIDAK perlu memanggil helper apa pun.
   ResponseAlert WAJIB ada di template tiap device (ref="response").
   ============================================================= */
import VehiclePic from '@/components/vehicle_pic.vue';
import ReportUnitService from '@/views/report/unit_service/index.vue';
import api from '@/utils/api.js';
import moment from 'moment';
import ResponseAlert from '@/components/response_alert';

export default {
  components: {
    VehiclePic,
    ReportUnitService,
    ResponseAlert,
  },
  props: {
    models: { type: Object, default: () => ({}) },
    roles: { type: Array, default: () => [] },
    payments: { type: Array, default: () => [] },
    showDepositInfo: { type: Boolean, default: false },
    depositCustName: { type: String, default: '' },
  },
  data() {
    return {
      kasirPhotoError: false,
      paymentExpanded: false,
      depositNumbers: {},
      specialDiscountUnlocked: false,
      loadingSpecialDiscount: false,
      specialDiscountLoadingMessage: '',
      maxSpecialDiscount: 0,
      pph21Switch: false,
      pph21Manual: false,
      pph21Value: 0,
      serviceDiscountSwitch: false,
      serviceDiscountValue: 0,
      serviceDiscountNote: '',
      showServiceDiscountRow: false,
      paymentAreaOpen: false,
      paymentViewMode: false,
      paymentForm: {
        date: '',
        work_order_id: null,
        work_order_facture_id: null,
        customer_id: null,
        payment_amount: 0,
        payment_method: {},
        payment_method_id: '',
        payment_detail: {},
        wallet_id: 0,
        receipt: '',
        receipt_url: '',
        customer_deposit_id: '',
      },
      masters: {
        payment_methods: [],
        wallets: [],
        customer_deposits: [],
      },
      selectedDeposit: null,
      userBranchId: this.$cookies.get('branchId'),
    };
  },
  watch: {
    'models.pph21_active': {
      handler(val) {
        this.pph21Switch = !!val;
        if (val) {
          this.pph21Value = this.models.pph21;
        } else {
          this.pph21Value = 0;
        }
      },
      immediate: true
    },
  },
  created() {
    this.showServiceDiscountRow = !!this.models.service_discount_active;
  },
  mounted() {
    const host = document.querySelector('.app-body');
    if (host) host.classList.add('wof2-sticky-host');
  },
  beforeDestroy() {
    const host = document.querySelector('.app-body');
    if (host) host.classList.remove('wof2-sticky-host');
  },
  computed: {
    kasir() {
      return this.models.kasir_detail || {};
    },
    kasirName() {
      return this.kasir.name || '-';
    },
    kasirPhoto() {
      if (this.kasir.gender === 'L' || this.kasir.gender === 'Male') {
        return '/img/avatars/male.jpeg';
      }
      return '/img/avatars/female.jpeg';
    },
    kasirRoleName() {
      const found = (this.roles || []).find(
        r => Number(r.id) === Number(this.kasir.role_id)
      );
      return found ? found.name : '-';
    },
    serviceAdvisor() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.created_by || {};
    },
    serviceAdvisorName() {
      return this.serviceAdvisor.name || '-';
    },
    serviceAdvisorPhoto() {
      return this.kasirPhotoFor(this.serviceAdvisor);
    },
    serviceAdvisorRoleName() {
      const found = (this.roles || []).find(
        r => Number(r.id) === Number(this.serviceAdvisor.role_id)
      );
      return found ? found.name : '-';
    },
    foreman() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.karu_detail || {};
    },
    foremanName() {
      return this.foreman.name || '-';
    },
    foremanPhoto() {
      return this.kasirPhotoFor(this.foreman);
    },
    foremanRoleName() {
      const found = (this.roles || []).find(
        r => Number(r.id) === Number(this.foreman.role_id)
      );
      return found ? found.name : '-';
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
    vehiclePicModels() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return {
        vehicle_detail: wod.vehicle_detail || {},
        odometer_in: wod.odometer_in,
      };
    },
    factureCustomer() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return this.models.customer || wod.customer_detail || {};
    },
    picName() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.pic_name || '-';
    },
    picPhone() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.pic_phone || '-';
    },
    vehicleNumber() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return (wod.vehicle_detail && wod.vehicle_detail.vehicle_number) || '';
    },
    cloudBackground() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/cloud/morning.png';
      else if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
      else if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
      else return '/img/cloud/night.png';
    },
    weatherIcon() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/icon/cloud.png';
      else if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
      else return '/img/icon/cloudy_night.png';
    },
    stooringVisitIcon() {
      const sd =
        this.models.work_order_detail &&
        this.models.work_order_detail.stooring_detail
          ? this.models.work_order_detail.stooring_detail
          : null;
      const visit = (sd && sd.visit_by) ? String(sd.visit_by).toLowerCase() : '';
      if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
      if (visit === 'car')        return '/img/icon/van.png';
      if (visit === 'towing')     return '/img/icon/towing.png';
      return null;
    },
    hasServiceDiscount() {
      return (this.models.services || []).some(
        s => s.discount && Number(s.discount) !== 0
      );
    },
    hasPartDiscount() {
      return (this.models.parts || []).some(
        p => p.discount && Number(p.discount) !== 0
      );
    },
    totalService() {
      return (this.models.services || []).reduce(
        (sum, s) => sum + Number(s.subtotal || 0),
        0
      );
    },
    totalParts() {
      return (this.models.parts || []).reduce(
        (sum, p) => sum + Number(p.subtotal || 0),
        0
      );
    },
    hasAnyDiscount() {
      const m = this.models || {};
      if (m.status === 'waiting_payment') return true;
      let any = false;
      if (m.voucher_discount && Number(m.voucher_discount) !== 0) any = true;
      if (m.coupon_discount && Number(m.coupon_discount) !== 0) any = true;
      if (m.service_discount && Number(m.service_discount) !== 0) any = true;
      if (m.special_discount && Number(m.special_discount) !== 0) any = true;
      return any;
    },
    hasAnyTax() {
      const m = this.models || {};
      const custType = Number(m.customer_type_id || (m.customer && m.customer.customer_type_id));
      const pphEligible = [2, 3, 4, 8, 9].includes(custType);
      if (m.status === 'waiting_payment' && pphEligible) return true;
      let any = false;
      if (pphEligible && m.pph21 && Number(m.pph21) !== 0) any = true;
      if (m.tax && Number(m.tax) !== 0) any = true;
      if (m.materai && Number(m.materai) !== 0) any = true;
      return any;
    },
    selectedWallet() {
      const id = this.paymentForm.wallet_id;
      if (!id && id !== 0) return null;
      return (this.masters.wallets || []).find(
        w => String(w.id) === String(id)
      ) || null;
    },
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
    openVehicleHistoryModal() {
      this.$bvModal.show('WofVehicleHistoryModal');
    },
    openStooringMaps() {
      const stooring =
        this.models &&
        this.models.work_order_detail &&
        this.models.work_order_detail.stooring_detail
          ? this.models.work_order_detail.stooring_detail
          : null;
      const maps = stooring ? stooring.maps : null;
      if (maps) window.open(maps);
    },
    showDiscountDetail(id) {
      if (this.$parent && typeof this.$parent.showDiscountDetail === 'function') {
        this.$parent.showDiscountDetail(id);
      }
    },
    viewPayment(row) {
      this.openViewPaymentArea(row);
    },
    viewReceipt(payment) {
      const url = payment && (payment.receipt_url || payment.receipt);
      if (url) {
        window.open(url, '_blank');
      }
    },
    kasirPhotoFor(kasir) {
      if (!kasir) {
        return '/img/avatars/male.jpeg';
      }
      const g = String(kasir.gender || '');
      if (g === 'L' || g === 'Male') return kasir.photo || '/img/avatars/male.jpeg';
      return kasir.photo || '/img/avatars/female.jpeg';
    },
    togglePayment() {
      this.paymentExpanded = !this.paymentExpanded;
    },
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
    paymentMethodName(pm) {
      if (!pm) return '-';
      return pm.name || '-';
    },
    fetchDepositNumber(depositId) {
      if (!depositId) return;
      if (this.depositNumbers[depositId]) return;
      try {
        this.$axios.get(`/customer-deposit/${depositId}`)
          .then(res => {
            this.$set(this.depositNumbers, depositId, res.data.data.no);
          })
          .catch(() => {
            this.$set(this.depositNumbers, depositId, '-');
          });
      } catch (e) {
        this.$set(this.depositNumbers, depositId, '-');
      }
    },
    updateSpecialDiscount() {
      const _ = this;
      if (_.maxSpecialDiscount && Number(_.models.special_discount) > Number(_.maxSpecialDiscount)) {
        _.models.special_discount = _.maxSpecialDiscount;
      }
      if (_.models.special_discount == 0) {
        _.specialDiscountUnlocked = false;
      }
      _.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
        special_discount: _.models.special_discount,
      })
      .then(() => {
        if (this.$parent && typeof this.$parent.getById === 'function') {
          this.$parent.getById();
        }
      });
    },
    async startSpecialDiscountLoading() {
      const _ = this;
      _.loadingSpecialDiscount = true;
      _.specialDiscountLoadingMessage = "ask to management programs. . .";
      setTimeout(() => {
        _.specialDiscountLoadingMessage = "system trying to calculate this facture. . .";
        setTimeout(() => {
          _.specialDiscountLoadingMessage = "looking into the possibility of giving a discount. . .";
          setTimeout(() => {
            _.specialDiscountLoadingMessage = "waiting for calculate discount. . .";
            setTimeout(async () => {
              await _.unlockAndCalculateSpecialDiscount();
              _.loadingSpecialDiscount = false;
              _.specialDiscountLoadingMessage = '';
            }, 5000);
          }, 3000);
        }, 3000);
      }, 4000);
    },
    async unlockAndCalculateSpecialDiscount() {
      const _ = this;
      try {
        const res = await _.$axios.post(`${api.wo_facture}/calculate-special-discount/${_.$route.params.id}`);
        const maxDiscount = res.data.data.special_discount;
        _.models.special_discount = maxDiscount;
        _.specialDiscountUnlocked = true;
        _.maxSpecialDiscount = maxDiscount;
        await _.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
          special_discount: maxDiscount,
        });
        if (this.$parent && typeof this.$parent.getById === 'function') {
          await this.$parent.getById();
        }
      } catch (e) {
        if (_.$refs.response) {
          _.$refs.response.setResponse('Failed to calculate special discount', 'danger');
        }
      }
    },
    async updatePph21() {
      const _ = this;
      await _.$axios.post(`${api.wo_facture}/update-pph21/${_.$route.params.id}`, {
        pph21: _.pph21Value,
        pph21_active: _.pph21Switch,
      });
      if (this.$parent && typeof this.$parent.getById === 'function') {
        await this.$parent.getById();
      }
    },
    onTogglePph21(val) {
      this.pph21Switch = val;
      if (val) {
        const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        const coupon = Number(this.models.coupon_discount || 0);
        this.pph21Value = Math.round(0.025 * (subtotalService - coupon));
        this.models.pph21 = this.pph21Value;
      } else {
        this.pph21Value = 0;
        this.models.pph21 = 0;
      }
      this.updatePph21();
    },
    onManualPph21Input(val) {
      this.pph21Value = val;
      this.updatePph21();
    },
    async updateServiceDiscount() {
      const _ = this;
      await _.$axios.post(`${api.wo_facture}/update-service-discount/${_.$route.params.id}`, {
        service_discount: _.serviceDiscountValue,
        service_discount_active: _.serviceDiscountSwitch,
      });
      if (this.$parent && typeof this.$parent.getById === 'function') {
        await this.$parent.getById();
      }
    },
    onToggleServiceDiscount(val) {
      this.serviceDiscountSwitch = val;
      if (val) {
        const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        const coupon = Number(this.models.coupon_discount || 0);
        const afterCoupon = subtotalService - coupon;
        const percentage = this.models.branch && this.models.branch.service_discount_percentage
          ? Number(this.models.branch.service_discount_percentage)
          : 0;
        if (afterCoupon < 200000) {
          this.serviceDiscountValue = 5000;
        } else {
          this.serviceDiscountValue = Math.round(percentage / 100 * afterCoupon);
        }
      } else {
        this.serviceDiscountValue = 0;
      }
      this.updateServiceDiscount();
    },
    onManualServiceDiscountInput(val) {
      const max = this.getMaxServiceDiscount();
      if (Number(val) > max) {
        this.serviceDiscountValue = max;
      } else {
        this.serviceDiscountValue = val;
      }
      this.updateServiceDiscount();
    },
    onInputServiceDiscount(val) {
      const max = this.getMaxServiceDiscount();
      if (Number(val) > max) {
        this.serviceDiscountValue = max;
      } else {
        this.serviceDiscountValue = val;
      }
    },
    getMaxServiceDiscount() {
      const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
      const coupon = Number(this.models.coupon_discount || 0);
      const afterCoupon = subtotalService - coupon;
      const percentage = this.models.branch && this.models.branch.service_discount_percentage
        ? Number(this.models.branch.service_discount_percentage)
        : 0;
      if (afterCoupon < 200000) {
        return 5000;
      } else {
        return Math.round(percentage / 100 * afterCoupon);
      }
    },
    updateNote() {
      const _ = this;
      _.$axios.post(`${api.wo_facture}/update_note/${_.$route.params.id}`, {
        insurance_item: _.models.insurance_item,
      }).then(() => {
        if (this.$parent && typeof this.$parent.getById === 'function') {
          this.$parent.getById();
        }
      }).catch((e) => {
        if (this.$refs && this.$refs.response) {
          this.$refs.response.setResponse('Failed to update note', 'danger');
        }
      });
    },
    openPaymentArea() {
      this.paymentAreaOpen = true;
      this.paymentViewMode = false;
      this.resetPaymentForm();
      this.paymentForm = {
        date: moment().format('YYYY-MM-DD'),
        work_order_id: this.models.work_order_id,
        work_order_facture_id: Number(this.models.id) || Number(this.$route.params.id) || null,
        customer_id: this.models.customer ? this.models.customer.id : null,
        payment_amount: this.models.payment_remaining,
        payment_method: {},
        payment_method_id: '',
        payment_detail: {},
        wallet_id: 0,
        receipt: '',
        receipt_url: '',
        customer_deposit_id: '',
      };
      this.getPaymentMethods();
    },
    openViewPaymentArea(row) {
      this.paymentAreaOpen = true;
      this.paymentViewMode = true;
      this.resetPaymentForm();
      this.paymentForm = {
        date: row.date ? moment(row.date).format('YYYY-MM-DD') : '',
        work_order_id: row.work_order_id || this.models.work_order_id,
        work_order_facture_id: row.work_order_facture_id || Number(this.models.id) || Number(this.$route.params.id) || null,
        customer_id: row.customer_id || (this.models.customer ? this.models.customer.id : null),
        payment_amount: row.payment_amount,
        payment_method: row.payment_method_detail || {},
        payment_method_id: row.payment_method_id || (row.payment_method_detail && row.payment_method_detail.id) || '',
        payment_detail: row.payment_detail || {},
        wallet_id: row.wallet_id || 0,
        receipt: row.receipt || '',
        receipt_url: row.receipt_url || row.receipt || '',
        customer_deposit_id: row.customer_deposit_id || '',
        id: row.id,
        print_url: row.print_url || '',
      };
      this.getPaymentMethods();
      const code = (this.paymentForm.payment_method && this.paymentForm.payment_method.code) || '';
      if (code === '05') {
        this.getCustomerDeposits();
      }
      if (code === '01' || code === '02' || code === '03' || code === '04') {
        this.getWallets();
      }
    },
    closePaymentArea() {
      this.paymentAreaOpen = false;
      this.paymentViewMode = false;
      this.resetPaymentForm();
    },
    resetPaymentForm() {
      this.paymentForm = {
        date: '',
        work_order_id: null,
        work_order_facture_id: null,
        customer_id: null,
        payment_amount: 0,
        payment_method: {},
        payment_method_id: '',
        payment_detail: {},
        wallet_id: 0,
        receipt: '',
        receipt_url: '',
        customer_deposit_id: '',
        id: '',
        print_url: '',
      };
      this.selectedDeposit = null;
      this.masters = {
        payment_methods: [],
        wallets: [],
        customer_deposits: [],
      };
    },
    openReceipt() {
      if (this.paymentForm.receipt_url) {
        window.open(this.paymentForm.receipt_url, '_blank');
      }
    },
    getPaymentMethods() {
      const _ = this;
      _.$axios
        .get(`${api.payment_method}`, {
          params: {
            status: 'active',
            orderby: 'code',
            sort: 'asc',
          }
        })
        .then(res => _.masters.payment_methods = res.data.data.data);
    },
    getWallets() {
      const _ = this;
      _.$axios
        .get(`${api.wallet}`, {
          params: {
            branch_id: this.$cookies.get('branchId'),
            type: _.paymentForm.payment_method.code === '01' ? 'cash' : 'cashless',
            status: 'active',
            orderby: 'id',
            sort: 'asc',
          }
        })
        .then(res => _.masters.wallets = res.data.data.data);
    },
    setPaymentMethod() {
      this.paymentForm.payment_method_id = this.paymentForm.payment_method.id;
      this.paymentForm.wallet_id = 0;
      if (this.paymentForm.payment_method.code === '05') {
        this.getCustomerDeposits();
      }
      this.getWallets();
    },
    selectPaymentMethod(v) {
      this.paymentForm.payment_method = v;
      this.setPaymentMethod();
    },
    getCustomerDeposits() {
      const _ = this;
      _.$axios
        .get('customer-deposit/available', {
          params: { customer_id: _.paymentForm.customer_id || (_.models.customer && _.models.customer.id) }
        })
        .then(res => {
          _.masters.customer_deposits = res.data.data;
          if (_.paymentViewMode && _.paymentForm.customer_deposit_id) {
            _.selectedDeposit = _.masters.customer_deposits.find(
              d => String(d.id) === String(_.paymentForm.customer_deposit_id)
            ) || null;
          }
        });
    },
    onSelectDeposit() {
      this.selectedDeposit = this.masters.customer_deposits.find(
        d => d.id == this.paymentForm.customer_deposit_id
      ) || null;
    },
    uploadFile(event) {
      const _ = this;
      const file = event.target.files[0];
      _.FormData = new FormData();
      _.FormData.append('file', file);
      _.FormData.append('menu', 'work_order_facture_payment');
      _.FormData.append('branch_id', this.$cookies.get('branchId'));
      if (_.paymentForm.receipt) {
        const oldFileName = _.paymentForm.receipt.replace(/^.*\/storage\//, '');
        _.FormData.append('old_file', oldFileName);
      }
      _.$axios
        .post('upload', _.FormData)
        .then((resp) => {
          _.paymentForm.receipt = resp.data.data.file;
          _.paymentForm.receipt_url = resp.data.data.url;
        });
    },
    async addPayment() {
      const _ = this;
      if (
        _.paymentForm.payment_method.code === '05' &&
        _.selectedDeposit &&
        String(_.selectedDeposit.branch_id) !== String(_.userBranchId)
      ) {
        const branchName = _.selectedDeposit.branch && _.selectedDeposit.branch.name
          ? _.selectedDeposit.branch.name
          : '-';
        const confirmed = await this.$dialog.confirm(
          `This deposit from <b>${branchName}</b>.<br>Are you sure to use this?`,
          { html: true, okText: 'Yes', cancelText: 'No' }
        ).catch(() => false);
        if (!confirmed) return;
      }

      // ✅ VALIDASI RECEIPT
      // Cek di paymentForm.receipt / paymentForm.receipt_url (bukan payment_detail.receipt)
      if (
        _.paymentForm.payment_method.code !== '01' &&
        _.paymentForm.payment_method.code !== '05' &&
        _.paymentForm.payment_method.code !== '06' &&
        (!_.paymentForm.receipt || _.paymentForm.receipt === '') &&
        (!_.paymentForm.receipt_url || _.paymentForm.receipt_url === '')
      ) {
        alert('Receipt is required');
        return;
      }

      _.$axios
        .post(api.wo_facture_payment, _.paymentForm)
        .then(() => {
          _.$emit('getById');
          _.closePaymentArea();
          if (_.$refs.response) {
            _.$refs.response.setResponse('Payment saved successfully', 'success');
          }
        })
        .catch(error => {
          if (_.$refs.response) {
            _.$refs.response.setResponse(error.response.data.message, 'danger');
          }
        });
    },
    formatAccountNumber(val) {
      if (!val) return '-';
      const s = String(val).replace(/\s+/g, '');
      const grouped = s.match(/.{1,4}/g);
      return grouped ? grouped.join(' ') : s;
    },
    voidPayment(){
				const _ = this;
				_.$dialog.confirm(
                  `
                      <div class="delete-dialog-custom text-center">
                          <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                          <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to void this payment ?</div>
                      </div>
                  `,
                  {
                      okText: '<i class="fa fa-hand-paper-o"></i> Yes, Void',
                      okClass: 'btn btn-danger btn-delete-dialog',
                      cancelText: 'Cancel',
                      html: true
                  })
				.then(() => {
					_.$axios.delete(`${api.wo_facture_payment}/${_.paymentForm.id}`)
					.then(() => {
						_.get();
						_.$emit('getById');
						_.$bvModal.hide('viewPayment');
					})
          .catch((error) => {
            if (_.$refs.response) {
              _.$refs.response.setResponse(error.response.data.message, 'danger');
            }
          });
				});
		},
			printReceipt() {
				const _ = this
				window.open(_.paymentForm.print_url);
			},
  },
};
