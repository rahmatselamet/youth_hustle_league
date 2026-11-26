<template>
  <form class="form-horizontal" @submit.prevent="save">
    <div class="animated fadeIn">
      <b-card>
        <div class="display-table full-width mb-2">
          <strong class="card-title">{{ $route.meta.label }}</strong>
        </div>
        <ResponseAlert ref="response" />

        <!-- ============================================================
             TAMBAHAN : VALIDATOR TERSEMBUNYI (sama dengan form.vue lama)
             Didaftarkan di HALAMAN supaya $validator.validate() di save()
             benar-benar memeriksa Sales Order & Customer.
             ============================================================ -->
        <input type="hidden" v-validate="'required'" v-model="models.sales_order_id" data-vv-name="Sales Order" />
        <input type="hidden" v-validate="'required'" v-model="models.customer_id" data-vv-name="Customer" />

        <!-- ============================================================
             DISPATCHER DEVICE
             State & logika sengaja ditaruh di halaman ini (bukan di
             device) supaya input user TIDAK hilang saat device berganti
             (resize / rotasi). Device hanya template + emit.
             ============================================================ -->
        <component
          :is="activeForm"
          :models="models"
          :is-edit="isEdit"
          :discount-map="discountMap"
          :show-force-limit-toggle="showForceLimitToggle"
          :branch-limits="branchLimits"
          :validation-errors="$validator.errors"
          @date-change="setExpiredAt"
          @search-sales-order="openSalesOrderModal"
          @open-discount="openDiscountModal"
          @open-voucher="openVoucherModal"
          @remove-discount="removeDiscount"
          @remove-item="removeItem"
          @qty-change="validateQty"
          @open-price-history="openPriceHistory"
        />

        <!-- FOOTER BUTTONS (desktop & tablet) -->
        <template #footer>
          <div v-if="!isMobileView" class="d-flex justify-content-between align-items-center">
            <div>
              <button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
                <i class="fa fa-arrow-left mr-2"></i>
                Back
              </button>
            </div>
            <div>
              <b-button type="submit" variant="primary" class="btn-min-width float-right">
                <i class="fa fa-save mr-2"></i>
                Save
              </b-button>
            </div>
          </div>
        </template>
      </b-card>

      <!-- FAB (mobile only) : Save + Back -->
      <fab-speed-dial
        v-if="isMobileView"
        :items="fabItems"
        :show-back="true"
        :back-action="goBack"
      />
    </div>

    <!-- ============================================================
         MODALS (ref milik halaman, bukan milik device)
         ============================================================ -->
    <SalesOrderModal ref="sales_order" @selectSalesOrder="selectSalesOrder" />
    <DiscountModal ref="discount_modal" @selectDiscount="selectDiscount" />
    <SalesOrderFactureItemModal ref="so_facture_item" />
  </form>
</template>

<script>
import api from '@/utils/api.js'
import moment from 'moment';
import ResponseAlert from '@/components/response_alert';
import SalesOrderModal from '@/components/modals/sales_order';
import DiscountModal from '@/components/modals/discount';
import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';
import FabSpeedDial from '@/components/fab_speed_dial.vue';
import FormSalesOrderFactureDesktop from './device/form/form2-desktop.vue';
import FormSalesOrderFactureTablet from './device/form/form2-tablet.vue';
import FormSalesOrderFactureMobile from './device/form/form2-mobile.vue';

export default {
  name: 'FormSalesOrderFacture2',
  components: {
    ResponseAlert,
    SalesOrderModal,
    DiscountModal,
    SalesOrderFactureItemModal,
    FabSpeedDial,
    FormSalesOrderFactureDesktop,
    FormSalesOrderFactureTablet,
    FormSalesOrderFactureMobile,
  },
  data() {
    return {
      config: {
        uri: this.$route.meta.permission.link,
      },
      // ---------------------------------------------
      // SEMUA field ini sama dengan form.vue lama
      // ---------------------------------------------
      models: {
        no: "",                 // TAMBAHAN : badge No Faktur (edit)
        partman: null,          // TAMBAHAN : partman_detail (edit) untuk "Created By"
        total_payment: 0,       // TAMBAHAN : progress pembayaran untuk arc (edit)
        sales_order_id: "",
        sales_order_detail: {},
        customer_id: "",
        customer_detail: {},
        date: moment().format('YYYY-MM-DD'),
        expired_at: moment().format('YYYY-MM-DD'),
        items: [],
        note: "",
        check_limit: true,
        force_limit: false,
        status: "waiting_payment",
        discount: 0,
        voucher_discount: 0,
        subtotal: 0,
        grand_total: 0,
      },
      masters: {},
      discountMap: {
        parts: [],
      },
      showForceLimitToggle: false,
      branchLimits: [],

      // ---------- responsive ----------
      isTabletView: false,
      isMobileView: false,
      viewportQueries: null,
      viewportHandler: null,
    }
  },
  computed: {
    isEdit() {
      return !!this.$route.params.id;
    },
    activeForm() {
      if (this.isMobileView) return 'FormSalesOrderFactureMobile';
      if (this.isTabletView) return 'FormSalesOrderFactureTablet';
      return 'FormSalesOrderFactureDesktop';
    },
    fabItems() {
      const _ = this;
      return [
        {
          icon: 'fa fa-save',
          title: 'Save',
          class: 'is-primary',
          click: () => _.save(),
        },
      ];
    },
  },
  created() {
    this.getById();
    this.fetchDiscountMap();
  },
  mounted() {
    this.bindViewport();

    // TAMBAHAN : longgarkan overflow .app-body supaya .sof2-col-right
    // (kolom kanan) bisa sticky seperti halaman view2.
    const host = document.querySelector('.app-body');
    if (host) host.classList.add('sof2-sticky-host');
  },
  beforeDestroy() {
    this.unbindViewport();

    // TAMBAHAN : kembalikan seperti semula saat halaman ditinggalkan
    const host = document.querySelector('.app-body');
    if (host) host.classList.remove('sof2-sticky-host');
  },
  watch: {
    // recalculate kalau ada diskon bertipe percent (sama seperti form.vue)
    'models.items': {
      handler() {
        this.models.items.forEach((v) => {
          if (v.discount_detail && v.discount_detail.discount_type === 'percent') {
            const percent = Number(v.discount_detail.value) / 100;
            v.discount = Math.round(percent * Number(v.price) * Number(v.qty));
          }
        });
        this.calculate();
      },
      deep: true
    },
    'models.voucher_discount': {
      handler() {
        this.calculate();
      }
    },
  },
  methods: {
    /* ============================================================
       RESPONSIVE
       ============================================================ */
    syncViewport() {
      const width = typeof window !== 'undefined' ? window.innerWidth : 999;
      this.isMobileView = width <= 540;
      this.isTabletView = width > 540 && width <= 1032;
    },
    bindViewport() {
      if (typeof window === 'undefined') return;
      this.syncViewport();
      if (window.matchMedia) {
        this.viewportQueries = [
          window.matchMedia('(max-width: 1032px)'),
          window.matchMedia('(max-width: 540px)'),
        ];
        this.viewportQueries.forEach((q) => {
          if (q.addEventListener) q.addEventListener('change', this.syncViewport);
          else q.addListener(this.syncViewport);
        });
        return;
      }
      this.viewportHandler = this.syncViewport;
      window.addEventListener('resize', this.viewportHandler);
    },
    unbindViewport() {
      if (this.viewportQueries) {
        this.viewportQueries.forEach((q) => {
          if (q.removeEventListener) q.removeEventListener('change', this.syncViewport);
          else q.removeListener(this.syncViewport);
        });
        this.viewportQueries = null;
      } else if (this.viewportHandler) {
        window.removeEventListener('resize', this.viewportHandler);
        this.viewportHandler = null;
      }
    },
    goBack() {
      this.$router.go(-1);
    },

    /* ============================================================
       DATA
       ============================================================ */
    // --- identik dengan form.vue.getById ---
    async getById() {
      const _ = this;
      if (!_.$route.params.id) return;
      try {
        const res = await _.$axios.get(`${api.sales_order_facture}/${_.$route.params.id}`);
        const { data } = res.data;
        _.models.sales_order_id = data.sales_order_id;
        _.models.sales_order_detail = data.sales_order;
        _.models.date = data.date;
        _.models.expired_at = data.expired_at;
        _.models.customer_id = data.customer_id;
        _.models.customer_detail = data.customer_detail;
        _.models.subtotal = data.subtotal;
        _.models.discount = data.discount;
        _.models.voucher_discount = data.voucher_discount || 0;
        _.models.grand_total = data.grand_total;
        _.models.note = data.note;
        _.models.status = data.status;

        // TAMBAHAN : data pembuat faktur (area "Created By" di arc)
        // `partman` bukan kolom fillable, jadi aman tidak ikut mengubah data saat save.
        _.models.partman = data.partman_detail;
        // TAMBAHAN : progress pembayaran (arc) saat edit
        _.models.total_payment = data.total_payment;

        // hanya untuk badge No Faktur (nilai sama dengan DB,
        // jadi tidak mengubah data saat disimpan kembali)
        _.models.no = data.no;
        _.models.items = [];
        data.items.forEach((v) => {
          v.part = v.part_detail;
          delete v.part_detail;
          _.models.items.push(v);
        });

        // Ambil info hutang cabang lain
        if (_.models.customer_detail && _.models.sales_order_detail && _.models.sales_order_detail.branch_id) {
          const customerId = _.models.customer_detail.id;
          const branchId = _.models.sales_order_detail.branch_id;
          try {
            const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
            _.branchLimits = resCredit.data.data.branch_limits || [];
          } catch (e) {
            _.branchLimits = [];
          }
        }

        _.fetchDiscountMap();
      } catch (e) {
        _.$router.push({ name: 'page404' });
      }
    },

    // --- identik dengan form.vue.selectSalesOrder ---
    async selectSalesOrder(row) {
      const _ = this;
      _.models.sales_order_id = row.id;
      _.models.sales_order_detail = row;
      _.models.customer_detail = row.customer_detail;
      _.models.customer_id = row.customer_detail.id;
      _.models.subtotal = row.subtotal;
      _.models.discount = row.discount;
      _.models.voucher_discount = 0;
      _.models.grand_total = row.grand_total;

      // Ambil data sisa qty dari backend
      _.models.items = [];
      const res = await _.$axios.get(`/sales-order/${row.id}/available-items`);
      const availableItems = res.data.data; // [{ part_id, part, price, qty, max_qty, ... }]

      availableItems.forEach((v) => {
        _.models.items.push({
          ...v,
          qty: v.max_qty, // default: isi dengan sisa qty
          discount: 0,
          discount_detail: {},
        });
      });

      // Ambil info hutang cabang lain
      const customerId = row.customer_detail.id;
      const branchId = row.branch_id;
      try {
        const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
        _.branchLimits = resCredit.data.data.branch_limits || [];
      } catch (e) {
        _.branchLimits = [];
      }

      _.setExpiredAt();
      _.fetchDiscountMap();
    },

    /* ============================================================
       DISCOUNT & CALCULATION
       ============================================================ */
    // --- identik dengan form.vue.selectDiscount ---
    selectDiscount(target, row) {
      const _ = this;

      if (target.models === 'parts') {
        const max_discount_percent = Number(_.models.items[target.key].part.maximum_discount);
        const price = _.models.items[target.key].part.price;
        const baseAmount = Number(_.models.items[target.key].price) * Number(_.models.items[target.key].qty);

        const discount = row.discount_type === 'percent'
          ? Math.round(Number(row.value) / 100 * baseAmount)
          : Number(row.value);

        const max_discount = row.discount_type === 'percent'
          ? max_discount_percent
          : max_discount_percent / 100 * price;

        if (max_discount >= Number(row.value) || max_discount == 0) {
          _.models.items[target.key].discount = discount;
          _.models.items[target.key].discount_detail = row;
          _.models.items[target.key].discount_id = row.id;
          _.calculate();
        } else {
          alert("Discount is more than maximal discount of sparepart");
        }
        return;
      }

      if (target.models === 'voucher_discount') {
        _.models.voucher_discount = row.discount_type === 'percent'
          ? Math.round(Number(row.value) / 100 * Number(_.models.subtotal))
          : Number(row.value);
        _.calculate();
      }
    },

    // --- identik dengan form.vue.removeDiscount ---
    removeDiscount(key) {
      const _ = this;

      if (key === 'voucher_discount') {
        _.models.voucher_discount = 0;
        _.calculate();
        return;
      }

      _.models.items[key].discount = 0;
      _.models.items[key].discount_detail = {};
      _.models.items[key].discount_id = null;
      _.calculate();
    },

    // --- identik dengan form.vue.calculate ---
    calculate() {
      const _ = this;
      _.models.subtotal = 0;
      _.models.discount = 0;
      _.models.grand_total = 0;

      _.models.items.forEach((v) => {
        _.models.subtotal += (Number(v.price) * Number(v.qty));
        _.models.discount += Number(v.discount || 0);
      });

      _.models.grand_total = _.models.subtotal - _.models.discount - Number(_.models.voucher_discount || 0);
    },

    // --- identik dengan form.vue.setExpiredAt ---
    setExpiredAt() {
      const _ = this;
      let top = 0;
      if (_.models.customer_detail) {
        top = _.models.customer_detail.customer_type ? _.models.customer_detail.customer_type.top : 0;
      }
      _.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
    },

    /* ============================================================
       MODAL HANDLER (dipanggil dari device lewat emit)
       ============================================================ */
    openSalesOrderModal() {
      this.$refs.sales_order.show();
    },
    // --- identik dengan form.vue.openDiscountModal ---
    openDiscountModal(key) {
      const part = this.models.items[key];
      this.$refs.discount_modal.show(
        { models: 'parts', key },
        {
          type: 'Part',
          customer_type_id: this.models.customer_detail.customer_type_id,
          selectedPartId: part.part_id,
          key: part.part.barcode || part.part.part_name // auto isi search
        }
      );
    },
    // --- diambil dari inline template form.vue (Voucher) ---
    openVoucherModal() {
      this.$refs.discount_modal.show({ models: 'voucher_discount' }, { type: 'Voucher' });
    },
    // --- identik dengan form.vue.openPriceHistory ---
    openPriceHistory(partId) {
      const customerName = this.models.customer_detail && this.models.customer_detail.name
        ? this.models.customer_detail.name
        : '';
      if (this.$refs.so_facture_item) {
        this.$refs.so_facture_item.show(partId, customerName);
      }
    },

    /* ============================================================
       PART : DISCOUNT MAP & ITEM
       ============================================================ */
    // --- identik dengan form.vue.fetchDiscountMap ---
    async fetchDiscountMap() {
      const partIds = this.models.items.map(p => p.part_id);
      const customerTypeId = this.models.customer_detail.customer_type_id;
      let partDiscounts = [];
      if (partIds.length) {
        const res = await this.$axios.get(`${api.discount}?type=Part&part_ids=${partIds.join(',')}&active_period=true`);
        partDiscounts = res.data.data.data || [];
      }
      // Filter diskon sesuai customer_type_id
      const filterByCustomerType = d =>
        d.customer_type_id == customerTypeId || d.customer_type_id === 'all';
      this.discountMap.parts = [];
      partDiscounts.filter(filterByCustomerType).forEach(d => {
        d.parts.forEach(p => {
          if (!this.discountMap.parts.includes(p.part_id)) {
            this.discountMap.parts.push(p.part_id);
          }
        });
      });
    },

    // --- identik dengan form.vue.removeItem ---
    removeItem(idx) {
      this.models.items.splice(idx, 1);
    },

    // --- identik dengan form.vue.validateQty ---
    validateQty(idx) {
      const item = this.models.items[idx];
      if (item.qty > item.max_qty) {
        item.qty = item.max_qty;
        this.$refs.response.setResponse(
          `Quantity must not exceed the remaining amount of SO (${item.max_qty})`,
          'danger'
        );
      }
      if (item.qty < 1) {
        item.qty = 1;
      }
    },

    /* ============================================================
       SAVE (identik dengan form.vue.save)
       ============================================================ */
    save() {
      const _ = this;
      _.$validator.validate().then(valid => {
        if (valid) {

          // --- VALIDASI HARGA PART ---
          let priceError = "";
          _.models.items.forEach((v) => {
            if (v.part && v.price !== undefined && v.discount !== undefined && v.qty > 0) {
              const sellPrice = Number(v.part.price);
              const maxDiscount = Number(v.part.maximum_discount);
              const minPrice = sellPrice - (sellPrice * maxDiscount / 100);
              const userPrice = Number(v.price) - (Number(v.discount) / Number(v.qty));
              if (userPrice < minPrice) {
                priceError = `${v.part.code} hit the minimum price.`;
              }
            }
          });
          if (priceError) {
            _.$refs.response.setResponse(priceError, 'danger');
            window.scrollTo(0, 0);
            return;
          }

          _.models.check_limit = !_.models.force_limit;

          let request = "";
          if (!_.$route.params.id) {
            request = _.$axios.post(api.sales_order_facture, _.models);
          } else {
            request = _.$axios.post(`${api.sales_order_facture}/${_.$route.params.id}`, _.models);
          }
          request
            .then((resp) => {
              _.showForceLimitToggle = false;
              _.$router.push({
                name: "viewSalesOrderFacture",
                params: {
                  id: resp.data.data.id
                }
              })
            })
            .catch(error => {
              // cek error dari backend
              var msg = (error.response && error.response.data && error.response.data.message) ? error.response.data.message : "";
              _.$refs.response.setResponse(msg, 'danger');
              // tampilkan toggle hanya jika error limit
              if (msg.toLowerCase().includes('credit limit')) {
                _.showForceLimitToggle = true;
              }
              window.scrollTo(0, 0);
            });
        } else {
          window.scrollTo(0, 0);
        }
      });
    },
  },
}
</script>
