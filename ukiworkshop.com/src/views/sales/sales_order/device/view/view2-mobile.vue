<template>
  <div class="view-so-2 wo-r-wrap view-so-mobile">
    <!-- BARIS 1 : Sales Number (full width) -->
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
        <span v-if="models.consignment" class="badge badge-success" style="font-size: 12px;">Consignment</span>
        <span class="so-meta-right">
          <i class="fa fa-user"></i> {{ models.pickup_by || '-' }}
        </span>
      </div>
    </div>

    <!-- BARIS 2 : ARC Progress (kiri) + Delivery Status (kanan) -->
    <div class="so-top-row-mobile">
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
                <path class="so-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />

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
      <div v-if="models.active_delivery_schedule" class="so-top-col3-mobile">
        <span
          class="so-delivery-badge"
          :class="getDeliveryStatusClass(models.active_delivery_schedule.status)"
        >
          {{ getDeliveryStatusLabel(models.active_delivery_schedule.status) }}
        </span>
      </div>
    </div>

    <!-- BARIS 3 : Customer Info (area-box) -->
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

    <!-- BARIS 4 : Note (area-box) -->
    <div class="area-box so-area so-area-note so-info-col2">
      <div class="so-note-header">
        <img class="so-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
        <span class="so-note-title">Notes</span>
      </div>
      <div class="so-note-body">
        {{ models.note }}
      </div>
    </div>

    <!-- BARIS 5 : Part Information (card) -->
    <div class="area-box so-area" style="box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));">
      <h6 class="area-title">Part Information</h6>
      <template v-if="models.items.length > 0">
        <div class="so-part-card" v-for="(v,k) in models.items" :key="k">
          <div class="so-part-card-head">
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
          </div>
          <div class="so-part-card-foot">
            <span>Qty : <b>{{ v.qty }}</b></span>
            <div class="so-part-price so-part-price-under">{{ v.subtotal | currency }}
              <span
              v-if="v.part.id"
              class="fa fa-tags text-success ml-2"
              style="cursor:pointer"
              @click="$emit('openPriceHistory', v.part.id)"
              title="History"
            ></span>
            </div>
          </div>
        </div>
      </template>
      <div v-else class="so-part-empty">No Data Available</div>
    </div>

    <!-- BARIS 6 : Customer Order Part (card) -->
    <div v-if="customerDeposits.length > 0" class="area-box so-area">
      <h6 class="area-title">Customer Order Part</h6>
      <div
        class="so-part-card"
        v-for="item in customerDeposits.flatMap(d => d.items)"
        :key="item.id"
        style="padding-right: 27px;"
      >
        <!-- SIDE STOCK : menyatu di sisi kanan seperti priority border -->
        <div
          class="so-part-stock-side"
          :class="{
            'so-stock-ready': item.available_stock === 'ready stock',
            'so-stock-limited': item.available_stock === 'limited stock',
            'so-stock-out': item.available_stock === 'out of stock'
          }"
        >
          {{ item.available_stock }}
        </div>

        <div class="so-part-card-head">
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
        </div>
        <div class="so-part-card-foot">
          <span>Qty : <b>{{ item.qty }}</b></span>
          <div class="so-part-price so-part-price-under">{{ item.price | currency }}</div>
        </div>
      </div>
    </div>

    <!-- BARIS 7 : Part Notes (card) -->
    <div v-if="partNotes.length > 0" class="area-box so-area">
      <h6 class="area-title">Part Notes</h6>
      <div
        class="so-part-card"
        v-for="item in partNotes.filter(n => n.status === 'pending')"
        :key="item.id"
        style="padding-right: 27px;"
      >
        <!-- STATUS SIDE : posisi kanan vertikal seperti so-part-stock-side -->
        <span
          class="so-part-status"
          :class="{
            'so-part-status-completed': item.status === 'completed',
            'so-part-status-pending': item.status === 'pending'
          }"
        >
          {{ item.status }}
        </span>

        <div class="so-part-card-head">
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
        </div>
        <div class="so-part-card-foot">
          <span>Qty : <b>{{ item.qty }}</b></span>
          <div class="so-part-price so-part-price-under">{{ item.note || '-' }}</div>
        </div>
      </div>
      <div v-if="partNotes.filter(n => n.status === 'pending').length === 0" class="so-part-empty">No pending part notes</div>
    </div>

    <!-- BARIS 8 : Return Consignment (card) -->
    <div v-if="returnConsignments.length > 0" class="area-box so-area">
      <h6 class="area-title">Return Consignment</h6>
      <div class="so-part-card" v-for="item in returnConsignments" :key="item.id">
        <div class="so-part-card-head">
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
        </div>
        <div class="so-part-card-foot">
          <span>Qty Return : <b>{{ item.qty_return }}</b></span>
        </div>
      </div>
    </div>

    <!-- BARIS TERAKHIR : Grand Total (sama dengan tablet) -->
    <div class="area-box so-area so-area-grand-total" style="background: var(--uki-brand);">
      <div class="so-grand-total-row">
        <span class="so-grand-total-label">Grand Total</span>
        <span class="so-grand-total-value text-right">{{ models.grand_total | currency }}</span>
      </div>
    </div>

  </div>
</template>
<script>
import salesOrderView2 from './view2-mixin.js';
import FabSpeedDial from '@/components/fab_speed_dial.vue';

export default {
  name: 'SalesOrderViewMobile',
  mixins: [salesOrderView2],
  components: { FabSpeedDial },
  props: {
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
  data() {
    return { activeTab: 'details' };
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
  },
}
</script>
<style scoped>
.view-so-mobile {
  /* Container utama */
  padding: 8px;
  box-sizing: border-box;

  --mobile-info5-avatar: 58px;
  --mobile-info5-name: 13px;
  --mobile-info5-line: 11px;
  --mobile-info5-address: 10px;
  --mobile-info5-weather: 35px;
  --mobile-info5-min-height: 180px;
  --mobile-note-min-height: 150px;
  --mobile-note-font: 14px;

  /* KNOB PART CARD : mudah diadjust */
  --so-part-card-gap: 8px;
  --so-part-card-pad: 10px 12px;
  --so-part-card-radius: 12px;
  --so-part-thumb-size: 50px;
  --so-part-name-size: 13px;
  --so-part-sub-size: 11px;
  --so-part-qty-size: 12px;
  --so-part-price-size: 14px;
  --so-part-stock-size: 10px;
}

.view-so-mobile .so-top-row-mobile {
  display: flex;
  flex-direction: row;
  gap: 16px;
  margin-top: 8px;
  width: 100%;
  align-items: stretch;
}

.view-so-mobile .so-top-col2 {
  flex: 1 1 0;
  min-width: 0;
}

.view-so-mobile .so-top-col3-mobile {
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.view-so-mobile .so-delivery-badge {
  writing-mode: vertical-rl;
  text-orientation: mixed;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  padding: 4px 6px;
}

.view-so-mobile .so-arc-block {
  width: 100%;
  max-width: 180px;
}

.view-so-mobile .so-arc-pct {
  font-size: 24px;
}

.view-so-mobile .so-arc-status {
  font-size: 14px;
}

.view-so-mobile .so-no {
  font-size: 14px;
  padding: 5px 10px;
}

.view-so-mobile .so-date-info {
  font-size: 12px;
}

.view-so-mobile .so-meta-right {
  font-size: 12px;
}

.view-so-mobile .so-row.so-row-header,
.view-so-mobile .so-row.so-row-meta {
  flex-direction: row !important;
  justify-content: space-between !important;
  align-items: center !important;
  gap: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
}

.view-so-mobile .so-row.so-row-header + .so-row.so-row-meta {
  margin-top: 0 !important;
  padding-top: 0 !important;
  border-top: none !important;
}

.view-so-mobile .so-area-info-5,
.view-so-mobile .so-area.so-area-note {
  width: 100%;
  min-width: 0;
}

.view-so-mobile .so-info5-avatar img {
  width: var(--mobile-info5-avatar);
  height: var(--mobile-info5-avatar);
}

.view-so-mobile .so-info5-name {
  font-size: var(--mobile-info5-name);
}

.view-so-mobile .so-info5-line {
  font-size: var(--mobile-info5-line);
}

.view-so-mobile .so-info5-address {
  font-size: var(--mobile-info5-address);
}

.view-so-mobile .so-info5-weather img {
  width: var(--mobile-info5-weather);
  height: var(--mobile-info5-weather);
}

.view-so-mobile .so-area-info-5 {
  min-height: var(--mobile-info5-min-height);
}

.view-so-mobile .so-info5-overlay {
  border-bottom-left-radius: 12px;
  border-bottom-right-radius: 12px;
}

.view-so-mobile .so-note-header {
  margin-bottom: 6px;
}

.view-so-mobile .so-note-title {
  font-size: 13px;
}

.view-so-mobile .so-note-body {
  min-height: var(--mobile-note-min-height);
  max-height: var(--mobile-note-min-height);
  font-size: var(--mobile-note-font);
}

.view-so-mobile .area-title {
  text-align: left;
}

/* ===== PART CARD (gantikan table di mobile) ===== */
.view-so-mobile .so-part-card {
  background: rgba(255, 255, 255, 0.45);
  border: 1px solid rgba(255, 255, 255, 0.45);
  border-radius: var(--so-part-card-radius);
  padding: var(--so-part-card-pad);
  margin-bottom: var(--so-part-card-gap);
  box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));
  position: relative;
}
.view-so-mobile .so-part-card:last-of-type {
  margin-bottom: 0;
}

.view-so-mobile .so-part-card-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  min-width: 0;
}

/* SIDE STOCK : border vertikal kanan seperti priority-border */
.view-so-mobile .so-part-stock-side {
  position: absolute;
  right: 0;
  top: 0;
  bottom: 0;
  width: 15px;                                  /* lebar border */
  border-radius: 0 var(--so-part-card-radius) var(--so-part-card-radius) 0;
  display: flex;
  align-items: center;
  justify-content: center;
  writing-mode: vertical-rl;                   /* teks menurun vertikal */
  text-orientation: mixed;
  font-size: 10px;
  font-weight: 500;
  color: #ffffff;
  padding: 4px 2px;
  box-sizing: border-box;
  z-index: 2;
  min-height: auto;
}

/* Warna sesuai stok */
.view-so-mobile .so-stock-ready   { background: #28a745; }      /* hijau */
.view-so-mobile .so-stock-limited { background: #ffc107; color: #212529; font-weight: 700;} /* kuning */
.view-so-mobile .so-stock-out     { background: #dc3545; }      /* merah */

/* Hapus style lama yang sudah tidak dipakai (boleh dihapus file) */
.view-so-mobile .so-part-card-top { display: none; }
.view-so-mobile .so-part-stock { display: none; }

.view-so-mobile .so-part-cell {
  display: flex;
  align-items: center;
  gap: 8px;
  min-width: 0;
}

.view-so-mobile .so-part-thumb {
  width: var(--so-part-thumb-size);
  height: var(--so-part-thumb-size);
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e0e0e0;
  flex-shrink: 0;
  background: #fafafa;
}

.view-so-mobile .so-part-info {
  min-width: 0;
}
.view-so-mobile .so-part-info p,
.view-so-mobile .so-part-info div {
  margin: 0;
  overflow: hidden;
  text-align: left;
  text-overflow: ellipsis;
  white-space: wrap;
  line-height: 1.2;
}

.view-so-mobile .so-part-info .fw-700 {
  font-size: var(--so-part-name-size);
  font-weight: 700;
}
.view-so-mobile .so-part-info .size12 {
  font-size: var(--so-part-sub-size);
  color: #666;
}

.view-so-mobile .so-part-card-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 12px;
  font-size: var(--so-part-qty-size);
  color: #666;
}

.view-so-mobile .so-part-price {
  font-size: var(--so-part-price-size);
  font-weight: 700;
  white-space: nowrap;
}

.view-so-mobile .so-part-price-under {
  text-align: right;
  color: var(--uki-text-body, #666);
}

/* STATUS SIDE di Part Notes : sama dengan so-part-stock-side */
  .view-so-mobile .so-part-status {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 15px;                                  /* lebar border vertikal */
    border-radius: 0 var(--so-part-card-radius) var(--so-part-card-radius) 0;
    display: flex;
    align-items: center;
    justify-content: center;
    writing-mode: vertical-rl;                   /* teks berjalan ke bawah */
    text-orientation: mixed;
    font-size: 10px;
    font-weight: 500;
    color: #ffffff;
    padding: 4px 2px;
    box-sizing: border-box;
    z-index: 2;
    min-height: auto;
  }

  /* Warna background sesuai status */
  .view-so-mobile .so-part-status-completed {
    background: #1da000;   /* hijau */
  }

  .view-so-mobile .so-part-status-pending {
    background: #ffd500;   /* kuning/oranye */
    color: #212529;        /* teks gelap agar kontras pada kuning */
    font-weight: 700;
  }

.view-so-mobile .so-part-empty {
  text-align: center;
  font-size: 13px;
  color: #888;
  padding: 12px 0;
}

/* Grand Total mobile : sama dengan tablet */
.view-so-mobile .so-area.so-area-grand-total {
  flex: 0 0 auto;
  flex-shrink: 0;
  min-height: 0;
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
  padding: 12px 14px;
}

.view-so-mobile .so-grand-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #ffffff;
  gap: 10px;
}

.view-so-mobile .so-grand-total-label {
  color: #ffffff;
}

.view-so-mobile .so-grand-total-value {
  color: #ffffff;
  white-space: nowrap;
  font-size: 20px;
  font-weight: 700;
  text-align: right;
}
</style>
