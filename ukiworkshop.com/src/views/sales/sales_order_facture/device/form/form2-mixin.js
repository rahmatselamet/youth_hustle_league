/* =============================================================
   form2-mixin.js — LOGIKA BERSAMA DEVICE halaman FORM
   SALES ORDER FACTURE (form2.vue)
   -------------------------------------------------------------
   Dipakai oleh : form2-desktop.vue, form2-tablet.vue, form2-mobile.vue

   Pembagian tugas :
     - form2.vue (halaman) = PEMILIK DATA (models, discountMap,
       branchLimits, showForceLimitToggle) + semua aksi yang butuh
       $refs modal / $validator / $axios / $router.
     - file ini            = props + computed tampilan + handler input
       yang meneruskan aksi ke halaman lewat $emit.
     - file device         = template + override <style scoped>.

   Catatan :
     1. `models` dimutasi langsung lewat v-model (pola yang sama dengan
        sales_order/device/form/form2-desktop.vue). Yang TIDAK boleh
        adalah men-assign ulang prop-nya (this.models = ...).
     2. `errors` dipass dari halaman (form2.vue) karena field required
        (Sales Order & Customer) didaftarkan di halaman supaya
        $validator.validate() di save() benar-benar memeriksanya.
   ============================================================= */

export default {
  name: 'SalesOrderFactureForm2Mixin',
  props: {
    models: {
      type: Object,
      required: true
    },
    isEdit: {
      type: Boolean,
      default: false
    },
    // { parts: [part_id, ...] } -> untuk titik hijau "ada diskon"
    discountMap: {
      type: Object,
      default: () => ({ parts: [] })
    },
    // switch Force Credit Limit (muncul setelah error credit limit)
    showForceLimitToggle: {
      type: Boolean,
      default: false
    },
    // hutang customer di cabang lain
    branchLimits: {
      type: Array,
      default: () => []
    },
    // error bag vee-validate milik HALAMAN (form2.vue).
    // Sengaja TIDAK dinamai "errors" : vee-validate sudah membuat computed
    // bernama "errors" (ScopedValidator) sehingga akan muncul warning
    // "computed property errors is already defined as a prop".
    validationErrors: {
      type: Object,
      default: () => ({})
    }
  },
  computed: {
    /* ---------- data SO & customer ---------- */
    soDetail() {
      return this.models.sales_order_detail || {};
    },
    sofCustomer() {
      return this.models.customer_detail || {};
    },

    /* ---------- status faktur ---------- */
    statusDisplay() {
      const map = {
        waiting_payment: 'Waiting Payment',
        partial_payment: 'Partial Payment',
        paid: 'Paid',
        cancel: 'Cancel',
      };
      if (this.models && this.models.status && map[this.models.status]) {
        return map[this.models.status];
      }
      return (this.models && this.models.status_display) || '-';
    },
    // statusBadgeClass() {
    //   const map = {
    //     waiting_payment: 'badge badge-warning',
    //     partial_payment: 'badge badge-primary',
    //     paid: 'badge badge-success',
    //     cancel: 'badge badge-danger',
    //   };
    //   return map[this.models.status] || 'badge badge-secondary';
    // },

    /* ---------- ARC : persentase pembayaran (sama dengan view2-mixin) ---------- */
    paymentPercent() {
      const total = Number(this.models.grand_total) || 0;
      const paid = Number(this.models.total_payment) || 0;
      if (total <= 0) return 0;
      return Math.min(100, Math.max(0, Math.round((paid / total) * 100)));
    },
    arcLength() {
      return Math.PI * 90;
    },

    /* ---------- CREATED BY (partman) ----------
       models.partman = isi kolom partman_detail (JSON string) saat EDIT.
       Saat ADD nilainya null -> area "Created By" tampil kosong ('-'). */
    partman() {
      const raw = this.models.partman;
      if (!raw) return {};
      if (typeof raw === 'string') {
        try {
          return JSON.parse(raw) || {};
        } catch (e) {
          return {};
        }
      }
      return raw;
    },
    creatorName() {
      return this.partman.name || '-';
    },
    creatorPhoto() {
      const p = this.partman;
      const photo = p.photo;
      if (!photo || photo === 'null' || photo === '') {
        if (!p.name) return '/img/user.png';           // ADD : kosong
        const gender = String(p.gender || '');
        if (gender === 'L' || gender === 'Male') return '/img/avatars/male.jpeg';
        return '/img/avatars/female.jpeg';
      }
      return photo;
    },

    /* ---------- background & icon cuaca (sama dengan view2-mixin) ---------- */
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
    /* ---------- helper baris part ---------- */
    // di EDIT item punya `part` (hasil mapping part_detail),
    // di ADD `available-items` juga mengirim `part`
    partOf(row) {
      if (!row) return {};
      return row.part || row.part_detail || {};
    },
    partIdOf(row) {
      if (!row) return null;
      return row.part_id
        || (row.part && row.part.id)
        || (row.part_detail && row.part_detail.id)
        || null;
    },
    // apakah part ini punya diskon aktif (untuk titik hijau)
    hasPartDiscount(partId) {
      if (!partId) return false;
      return (this.discountMap.parts || []).includes(partId);
    },
    // subtotal per baris (identik dengan form.vue : (qty * price) - discount)
    itemSubtotal(row) {
      if (!row) return 0;
      const price = Number(row.price) || 0;
      const qty = Number(row.qty) || 0;
      const discount = Number(row.discount) || 0;
      return (price * qty) - discount;
    },

    /* ---------- aksi input -> halaman (form2.vue) ---------- */
    searchSalesOrder() {
      this.$emit('search-sales-order');
    },
    onDateChange() {
      this.$emit('date-change');
    },
    onQtyChange(index) {
      this.$emit('qty-change', index);
    },
    openDiscountModal(key) {
      this.$emit('open-discount', key);
    },
    openVoucherModal() {
      this.$emit('open-voucher');
    },
    removeDiscount(key) {
      this.$emit('remove-discount', key);
    },
    removeItem(index) {
      this.$emit('remove-item', index);
    },
    openPriceHistory(partId) {
      this.$emit('open-price-history', partId);
    },
  },
};
