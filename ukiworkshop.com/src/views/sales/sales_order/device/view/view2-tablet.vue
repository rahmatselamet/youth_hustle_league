<template>
  <div class="view-so-2 view-so-tablet">
    <div class="so-cols">
      <!-- ==================== KOLOM KIRI : 100% (stack di tablet) ==================== -->
      <div class="so-col-left">

        <!-- BARIS ATAS : 3 KOLOM BERDAMPINGAN (Sales Number | ARC | Delivery) -->
        <div class="so-top-row" :class="{ 'no-delivery': !hasDelivery }">
          <!-- KOLOM 1 : Sales Number (area-box) -->
          <div class="area-box so-area so-top-col1">
            <!-- BARIS 1 : Sales Number (kiri) + Icon Calendar + Date (kanan) -->
            <div class="so-row so-row-header">
              <span class="badge badge-primary so-no">{{ models.sales_number || '-' }}</span>
              <span class="so-date-info">
                <i class="fa fa-calendar"></i> {{ models.date | formatDate }}
              </span>
            </div>

            <div class="mt-2 mb-2" style="border-top: 3px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));"></div>

            <!-- BARIS 2 : Consignment (kiri, kondisional) + Pickup By / User (kanan) -->
            <div class="so-row so-row-meta">
              <span v-if="models.consignment" class="badge badge-success" style="font-size: 16px;">Consignment</span>
              <span class="so-meta-right">
                <i class="fa fa-user"></i> {{ models.pickup_by || '-' }}
              </span>
            </div>
          </div>

          <!-- KOLOM 2 : ARC STATUS PROGRESS (area-box) -->
          <div class="area-box so-area so-area-progress so-top-col2">
            <div class="so-row">
              <div class="so-arc-block">
                <div class="so-arc">
                  <svg class="so-arc-svg" viewBox="0 0 200 110">
                    <defs>
                      <linearGradient id="soArcGradD" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#006400" />
                        <stop offset="50%" stop-color="#32cd32" />
                        <stop offset="100%" stop-color="#a8ff78" />
                      </linearGradient>
                    </defs>

                    <!-- TRACK (abu, penuh) -->
                    <path
                      class="so-arc-track"
                      d="M 10 100 A 90 90 0 0 1 190 100"
                    />

                    <!-- ISI (hijau, mengikuti persentase status) -->
                    <path
                      class="so-arc-fill"
                      d="M 10 100 A 90 90 0 0 1 190 100"
                      :style="{
                        strokeDasharray: arcLength,
                        strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                      }"
                    />
                  </svg>

                  <!-- PERSENTASE : di tengah -->
                  <div class="so-arc-pct">{{ paymentPercent }}%</div>

                  <!-- STATUS : di dalam arc, rata bawah -->
                  <div class="so-arc-status">{{ statusDisplay || '-' }}</div>

                  <!-- ALASAN CANCEL : tetap di bawah arc -->
                  <div
                    v-if="models.status === 'cancel' && models.cancel_reason"
                    class="so-arc-cancel"
                  >{{ models.cancel_reason }}</div>
                </div>
              </div>
            </div>
          </div>

          <!-- KOLOM 3 : Delivery Status (TANPA area-box, teks vertikal) -->
          <div v-if="models.active_delivery_schedule" class="so-top-col3">
            <span
              class="so-delivery-badge"
              :class="getDeliveryStatusClass(models.active_delivery_schedule.status)"
            >
              {{ getDeliveryStatusLabel(models.active_delivery_schedule.status) }}
            </span>
          </div>
        </div>

        <!-- BARIS INFO : Customer Info + Note berdampingan -->
        <div class="so-info-row">
          <!-- KOLOM 1 : Customer Info (area-box) -->
          <div class="area-box so-area-info-5 so-info-col1"
            :style="{ backgroundImage: 'url(' + cloudBackground + ')' }">
            <div class="so-info5-weather">
              <img :src="weatherIcon" alt="Weather" />
            </div>
            <div class="so-info5-overlay"></div>
            <div class="so-info5-content" v-if="models.customer_detail">
              <div class="so-info5-customer">
                <div class="so-info5-avatar">
                  <img src="/img/user.png" alt="Customer" />
                </div>
                <div class="so-info5-nama">
                  <p class="so-info5-name">{{ models.customer_detail.name }}</p>
                  <p class="so-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ models.customer_detail.phone }}</p>
                  <p class="so-info5-line"><i class="fa fa-code-fork text-muted"></i> Type : {{ models.customer_type && models.customer_type.name ? models.customer_type.name : '-' }}</p>
                </div>
              </div>
              <div class="so-info5-address">
                <i class="fa fa-map-marker text-danger"></i>
                <span>
                  {{ models.customer_detail.address }}<br>
                  <template v-if="models.customer_detail.city && models.customer_detail.province">
                    {{ models.customer_detail.city.name }} - {{ models.customer_detail.province.name }}
                  </template>
                </span>
              </div>
            </div>
          </div>

          <!-- KOLOM 2 : Note (area-box) -->
          <div class="area-box so-area so-area-note so-info-col2">
            <div class="so-note-header">
              <img class="so-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
              <span class="so-note-title">Notes</span>
            </div>
            <div class="so-note-body">
              {{ models.note }}
            </div>
          </div>
        </div>

        <!-- ===== AREA BOX BERIKUTNYA : MENYUSUL ===== -->
      </div>

      <!-- ==================== KOLOM KANAN : 100% (stack di bawah kiri di tablet) ==================== -->
      <div class="so-col-right">

        <!-- WRAPPER SCROLL untuk semua tabel part -->
        <div class="so-right-scroll">

          <!-- PART INFORMATION -->
          <div class="area-box so-area" style="box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));">
            <h6 class="area-title">Part Information</h6>
            <table class="table b-table table-striped">
              <thead>
                <tr>
                  <th class="text-left" width="25%">Part</th>
                  <th class="text-right" width="15%">Qty</th>
                  <th class="text-right" width="15%">Price</th>
                  <th class="text-left" width="1%"></th>
                  <th class="text-right" width="15%">Total</th>
                </tr>
              </thead>
              <tbody>
                <template v-if="models.items.length > 0">
                  <tr v-for="(v,k) in models.items" :key="k">
                    <td align="left">
                      <div class="so-part-cell">
                        <img
                          v-if="v.part_detail && v.part_detail.photo"
                          class="so-part-thumb"
                          :src="v.part_detail.photo"
                          alt="Part"
                        />
                        <div class="so-part-info">
                          <p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
                          <p class="m-0">{{ v.part_detail.part_name }}</p>
                        </div>
                      </div>
                    </td>
                    <td align="right">{{ v.qty }}</td>
                    <td align="right">{{ v.price | currency }}</td>
                    <td align="left">
                      <i
                        v-if="v.part.id"
                        class="fa fa-tags text-success ml-2"
                        style="cursor:pointer"
                        @click="$emit('openPriceHistory', v.part.id)"
                        title="History"
                      ></i>
                    </td>
                    <td align="right">{{ v.subtotal | currency }}</td>
                  </tr>
                </template>
                <tr v-else>
                  <td colspan="6" align="center">No Data Available</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- CUSTOMER ORDER PART -->
          <div v-if="customerDeposits.length > 0" class="area-box so-area">
            <h6 class="area-title">Customer Order Part</h6>
            <table class="table b-table table-striped">
              <thead>
                <tr>
                  <th class="text-left" width="40%">Part</th>
                  <th width="15%">Qty</th>
                  <th width="15%">Price</th>
                  <th width="20%">Available Stock</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="item in customerDeposits.flatMap(d => d.items)"
                  :key="item.id"
                >
                  <td align="left">
                    <div class="so-part-cell">
                      <img
                        v-if="item.part_detail && item.part_detail.photo"
                        class="so-part-thumb"
                        :src="item.part_detail.photo"
                        alt="Part"
                      />
                      <div class="so-part-info">
                        <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                        <div class="size12 text-gray-500">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ item.qty }}</td>
                  <td>{{ item.price | currency }}</td>
                  <td>
                    <span
                      :class="{
                        'badge badge-success': item.available_stock === 'ready stock',
                        'badge badge-warning': item.available_stock === 'limited stock',
                        'badge badge-danger': item.available_stock === 'out of stock'
                      }"
                    >
                      {{ item.available_stock }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- PART NOTES -->
          <div v-if="partNotes.length > 0" class="area-box so-area">
            <h6 class="area-title">Part Notes</h6>
            <table class="table b-table table-striped">
              <thead>
                <tr>
                  <th class="text-left" width="40%">Part</th>
                  <th width="15%">Qty</th>
                  <th width="25%">Note</th>
                  <th width="15%">Status</th>
                </tr>
              </thead>
              <tbody>
                <tr
                  v-for="item in partNotes.filter(n => n.status === 'pending')"
                  :key="item.id"
                >
                  <td align="left">
                    <div class="so-part-cell">
                      <img
                        v-if="item.part && item.part.photo"
                        class="so-part-thumb"
                        :src="item.part.photo"
                        alt="Part"
                      />
                      <div class="so-part-info">
                        <div class="fw-700">{{ item.part ? item.part.barcode : '-' }}</div>
                        <div class="size12 text-gray-500">{{ item.part ? item.part.part_name : '-' }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ item.qty }}</td>
                  <td>{{ item.note || '-' }}</td>
                  <td>
                    <span
                      :class="{
                        'badge badge-success': item.status === 'completed',
                        'badge badge-warning': item.status === 'pending'
                      }"
                    >
                      {{ item.status }}
                    </span>
                  </td>
                </tr>
                <tr v-if="partNotes.filter(n => n.status === 'pending').length === 0">
                  <td colspan="4" class="text-center">No pending part notes</td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- RETURN CONSIGNMENT -->
          <div v-if="returnConsignments.length > 0" class="area-box so-area">
            <h6 class="area-title">Return Consignment</h6>
            <table class="table b-table table-striped">
              <thead>
                <tr>
                  <th class="text-left" width="60%">Part</th>
                  <th width="20%">Qty Return</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="item in returnConsignments" :key="item.id">
                  <td align="left">
                    <div class="so-part-cell">
                      <img
                        v-if="item.part && item.part.photo"
                        class="so-part-thumb"
                        :src="item.part.photo"
                        alt="Part"
                      />
                      <div class="so-part-info">
                        <div class="fw-700">{{ item.part ? item.part.barcode : '-' }}</div>
                        <div class="size12 text-gray-500">{{ item.part ? item.part.part_name : '-' }}</div>
                      </div>
                    </div>
                  </td>
                  <td>{{ item.qty_return }}</td>
                </tr>
                <tr v-if="returnConsignments.length === 0">
                  <td colspan="2" class="text-center">No return consignment data</td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
        <!-- /WRAPPER SCROLL -->

        <!-- AREA GRAND TOTAL (model WOF: label kiri, nilai kanan, tetap di bawah) -->
        <div class="area-box so-area so-area-grand-total" style="background: var(--uki-brand);">
          <div class="so-grand-total-row">
            <span class="so-grand-total-label">Grand Total</span>
            <span class="so-grand-total-value text-right">{{ models.grand_total | currency }}</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script>
import salesOrderView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderViewTablet',
  mixins: [salesOrderView2],
  props: {
    models: {
      type: Object,
      default: () => ({ items: [] })
    },
    customerDeposits: {
      type: Array,
      default: () => []
    },
    partNotes: {
      type: Array,
      default: () => []
    },
    returnConsignments: {
      type: Array,
      default: () => []
    }
  },
  computed: {
    statusDisplay() {
      const map = {
        waiting_facture: 'Waiting Facture',
        waiting_payment: 'Waiting Payment',
        partial_payment: 'Partial Payment',
        paid: 'Paid',
        cancel: 'Cancel',
      };

      if (this.models && this.models.status && map[this.models.status]) {
        return map[this.models.status];
      }

      // fallback: cek status_display kalau ada
      return (this.models && this.models.status_display) || '-';
    },

    paymentPercent() {
      const map = {
        waiting_facture: 25,
        waiting_payment: 50,
        partial_payment: 75,
        paid: 100,
        cancel: 0,
      };

      return map[this.models.status] || 0;
    },

    arcLength() {
      return Math.PI * 90;
    },

    hasDelivery() {
      return !!(this.models && this.models.active_delivery_schedule);
    },
  },
  mounted() {
    this.$nextTick(() => {
      this.syncHeights();
      window.addEventListener('resize', this.syncHeights);
    });
  },
  beforeUnmount() {
    window.removeEventListener('resize', this.syncHeights);
  },
  watch: {
    customerDeposits: 'syncHeights',
    partNotes: 'syncHeights',
    returnConsignments: 'syncHeights',
    'models.items': 'syncHeights',
    'models.grand_total': 'syncHeights',
  },
  methods: {
    syncHeights() {
      this.$nextTick(() => {
        const right = this.$el.querySelector('.so-col-right');
        const scroll = this.$el.querySelector('.so-right-scroll');

        if (!right || !scroll) return;

        // Biarkan tinggi kolom kanan mengikuti isinya secara natural
        right.style.display = 'flex';
        right.style.flexDirection = 'column';
        right.style.height = 'auto';   // ← tidak dipaksa sama tinggi kiri

        scroll.style.height = 'auto';
        scroll.style.overflowY = 'visible';
        scroll.style.flex = '0 0 auto'; // ← tetap natural
        scroll.style.minHeight = '0';
      });
    },
  },
}
</script>

<style scoped>
/* ===== BARIS ATAS TABLET : 2 AREA BOX BERDAMPINGAN 50% : 50% ===== */
.view-so-tablet {
  --so-top-left-w: 50%;   /* lebar area kiri (Sales Number) */
  --so-top-right-w: 50%;  /* lebar area kanan (ARC Progress) */
  --so-info-col1-w: 65%;   /* lebar kolom Customer Info */
  --so-info-col2-w: 35%;   /* lebar kolom Note */
}

/* Agar ARC tidak melebihi lebar 50% box di tablet */
.view-so-tablet .so-arc-block {
  width: 50%;
  max-width: 100%;
}

/* ===== KOLOM KANAN & KIRI : Stack vertikal di tablet ===== */
.view-so-tablet .so-cols {
  flex-direction: column;
  align-items: stretch;
  gap: var(--so-col-gap, 12px);
}

.view-so-tablet .so-col-left,
.view-so-tablet .so-col-right {
  width: 100%;
  min-width: 0;
  align-self: stretch;
}

/* ===== BARIS ATAS TABLET : 3 KOLOM BERDAMPINGAN ===== */
.view-so-tablet {
  --so-top-col1-w: 55%;   /* lebar kolom 1 : Sales Number */
  --so-top-col2-w: 35%;   /* lebar kolom 2 : ARC Progress */
  --so-top-col3-w: 10%;   /* lebar kolom 3 : Delivery Status */
}

.view-so-tablet .so-top-row {
  display: flex;
  flex-direction: row;
  gap: var(--so-col-gap, 12px);
  margin-bottom: var(--so-area-gap, 10px);
  width: 100%;
  align-items: stretch;
}

.view-so-tablet .so-top-row > .so-top-col1 {
  width: var(--so-top-col1-w, 45%);
  min-width: 0;
  justify-content: space-between;
}

.view-so-tablet .so-top-row > .so-top-col2 {
  width: var(--so-top-col2-w, 45%);
  min-width: 0;
}

.view-so-tablet .so-top-row > .so-top-col3 {
  width: var(--so-top-col3-w, 10%);
  min-width: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.view-so-tablet .so-top-row.no-delivery > .so-top-col1 {
  flex: 1 1 auto;
  width: auto;
}

.view-so-tablet .so-no {
  font-size: 18px;
  font-weight: 600;
  padding: 6px 10px;
}

/* Delivery badge : teks vertikal (bawah ke atas) */
.view-so-tablet .so-delivery-badge {
  writing-mode: vertical-rl;
  text-orientation: mixed;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

/* Agar ARC tidak melebihi lebar kolom */
.view-so-tablet .so-arc-block {
  width: 85%;
  max-width: 100%;
}

/* Kolom kanan: layout vertikal agar scroll wrapper bisa mengisi sisa ruang */
.view-so-tablet .so-col-right {
  display: flex;
  flex-direction: column;
  gap: var(--so-area-gap, 10px);
}

/* Wrapper scroll : di tablet tidak usah scroll, tampilkan semua tabel */
.view-so-tablet .so-col-right .so-right-scroll {
  flex: 0 0 auto;      /* ← diubah dari 1 1 auto */
  min-height: 0;
  overflow-y: visible;
  display: flex;
  flex-direction: column;
  gap: var(--so-area-gap, 10px);
  padding: 6px;
  box-sizing: border-box;
}

.view-so-tablet .so-col-right .so-right-scroll .area-box {
  flex: 0 0 auto;
  min-width: 0;
}

/* Grand Total : model WOF - selalu di paling bawah, tidak ikut stretch atau scroll */
.view-so-tablet .so-col-right .so-area.so-area-grand-total {
  flex: 0 0 auto;
  flex-shrink: 0;
  min-height: 0;
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
  padding: 12px 14px;
}

/* Baris Grand Total : label kiri, nilai kanan */
.view-so-tablet .so-grand-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #ffffff;
  gap: 10px;
}

.view-so-tablet .so-grand-total-label {
  color: #ffffff;
}

.view-so-tablet .so-grand-total-value {
  color: #ffffff;
  white-space: nowrap;
  font-size: 20px;
  font-weight: 700;
  text-align: right;
}

/* ===== AREA BOX 1 : Sales Number & Meta di Tablet ===== */
.view-so-tablet .so-area > .so-row.so-row-header,
.view-so-tablet .so-area > .so-row.so-row-meta {
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  gap: 0;
  border: none;
  padding: 0;
  margin: 0;
}

.view-so-tablet .so-area > .so-row.so-row-header + .so-row.so-row-meta {
  border-top: none !important;
  margin-top: 0 !important;
  padding-top: 0 !important;
}

/* Ikon calendar di sebelah kanan sales number */
.view-so-tablet .so-date-info {
  font-size: 18px;
  display: flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
}

/* Blok kanan baris 2 : ikon user + nama pickup */
.view-so-tablet .so-meta-right {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 16px;
  white-space: nowrap;
  margin-left: auto;
}

/* ===== KOLOM KANAN : tabel & judul area ===== */
.view-so-tablet .so-col-right .area-title {
  text-align: left;
  margin: 0 0 10px 0;
  font-weight: 600;
  color: #333;
}

.view-so-tablet .so-col-right .area-box {
  min-height: 0;
}

.view-so-tablet .so-col-right .table {
  font-size: 14px;
}

/* ===== SO-PART-CELL : Layout foto + detail part di tabel tablet ===== */
.so-part-cell {
  display: flex;
  align-items: center;
  gap: 8px;
  min-width: 0;
}

.so-part-thumb {
  width: 60px;
  height: 60px;
  object-fit: cover;
  border-radius: 4px;
  border: 1px solid #e0e0e0;
  flex-shrink: 0;
  background: #fafafa;
}

.so-part-info {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.so-part-info p,
.so-part-info div {
  margin: 0;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  line-height: 1.2;
}

.so-part-info .fw-700 {
  font-size: 13px;
}

.so-part-info .size12 {
  font-size: 13px;
  color: #666;
}

/* ===== AREA BOX INFO-5 di tablet (avatar lebih kecil supaya pas lebar) ===== */
.view-so-tablet .so-info5-avatar img {
  width: 60px;
  height: 60px;
}

.view-so-tablet .so-info5-name {
  font-size: 18px;
}

.view-so-tablet .so-info5-line {
  font-size: 14px;
}

.view-so-tablet .so-info5-address {
  font-size: 14px;
}

.view-so-tablet .so-note-body {
  font-size: 14px;
  max-height: 150px;
}

.view-so-tablet .so-info-row {
  display: flex;
  flex-direction: row;
  gap: var(--so-col-gap, 12px);
  margin-bottom: var(--so-area-gap, 10px);
  width: 100%;
  align-items: stretch;
}

.view-so-tablet .so-info-row > .so-info-col1 {
  width: var(--so-info-col1-w, 60%);
  min-width: 0;
}

.view-so-tablet .so-info-row > .so-info-col2 {
  width: var(--so-info-col2-w, 40%);
  min-width: 0;
}
</style>
