<template>
  <div class="view-so-2 wo-r-wrap view-so-form-mobile">
    <!-- FAB SPEED DIAL (tombol aksi di bawah layar, hanya saat form aktif) -->
    <fab-speed-dial
      v-if="isEdit || customerSelected"
      :items="fabItems"
      :show-back="true"
      :back-action="onBack"
    />

    <!-- BARIS 1 : Sales Number, Date, Consignment, Pickup By -->
    <div class="area-box so-area">
      <div class="so-row so-row-header">
        <span class="badge badge-primary so-no">{{ models.sales_number || '-' }}</span>
        <span class="so-date-info">
          <input type="date" v-model="models.date" class="form-control" style="width: 110px; height: 30px; font-size: 12px; display: inline-block;" />
        </span>
      </div>

      <div class="mt-2 mb-2" style="border-top: 3px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));"></div>

      <div class="so-row so-row-meta ml-2">
        <b-form-checkbox
          v-if="showConsignmentToggle"
          v-model="models.consignment"
          switch
          size="sm"
          :true-value="true"
          :false-value="false"
          :disabled="isEdit"
        >
          Cons
        </b-form-checkbox>
        <span class="so-meta-right">
          <i class="fa fa-user"></i>
          <input type="text" v-model="models.pickup_by" class="form-control" placeholder="Salesman . . ." style="width: 130px; height: 30px; font-size: 13px; box-sizing: border-box;" />
        </span>
      </div>

      <div v-if="errors && errors.has('customer_id')" class="mt-2">
        <p class="text-danger text-center" style="font-size: 13px;">{{ errors.first('customer_id') }}</p>
      </div>
    </div>

    <!-- BARIS 2 : ARC Progress + Delivery Toggle + Delivery Status -->
    <div class="so-top-row-mobile">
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
                <path class="so-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />
                <path
                  class="so-arc-fill"
                  d="M 10 100 A 90 90 0 0 1 190 100"
                  :style="{
                    strokeDasharray: arcLength,
                    strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                  }"
                />
              </svg>
              <div class="so-arc-pct">{{ paymentPercent }}%</div>
              <div class="so-arc-status">{{ models.sales_number ? statusDisplay : '' }}</div>
              <div v-if="models.status === 'cancel' && models.cancel_reason" class="so-arc-cancel">{{ models.cancel_reason }}</div>
            </div>
          </div>
        </div>

        <div class="so-row so-row-delivery-toggle">
          <b-form-checkbox
            v-model="models.delivery"
            switch
            size="sm"
            :true-value="true"
            :false-value="false"
            :disabled="isEdit"
          >
            List To Delivery Schedule
          </b-form-checkbox>
        </div>
      </div>

      <div v-if="models.active_delivery_schedule" class="so-top-col3-mobile">
        <span
          class="so-delivery-badge"
          :class="getDeliveryStatusClass(models.active_delivery_schedule.status)"
        >
          {{ getDeliveryStatusLabel(models.active_delivery_schedule.status) }}
        </span>
      </div>
    </div>

    <!-- BARIS 3 : Customer Info + Note berdampingan -->
    <div class="so-info-row-mobile">
      <div class="area-box so-area-info-5 so-info-col1" :style="{ backgroundImage: 'url(' + cloudBackground + ')' }">
        <div class="so-info5-weather"><img :src="weatherIcon" alt="Weather" /></div>
        <div class="so-info5-overlay"></div>
        <div class="so-info5-content" v-if="models.customer_detail && models.customer_detail.id">
          <div class="so-info5-customer">
            <div class="so-info5-avatar"><img src="/img/user.png" alt="Customer" /></div>
            <div class="so-info5-nama">
              <p class="so-info5-name">{{ models.customer_detail.name }}</p>
              <p class="so-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ models.customer_detail.phone }}</p>
              <p class="so-info5-line"><i class="fa fa-code-fork text-muted"></i> Type : {{ models.customer_detail.customer_type && models.customer_detail.customer_type.name ? models.customer_detail.customer_type.name : '-' }}</p>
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
        <div v-else class="so-info5-content text-center p-4">
          <p class="text-muted">Belum ada customer dipilih</p>
        </div>

        <button
          v-if="!isEdit"
          class="so-info5-change-customer"
          @click="changeCustomer"
          title="Ganti Customer"
        >
          <img class="so-info5-change-img" src="/img/icon/change.png" alt="Change Customer" />
        </button>
      </div>

      <div class="area-box so-area so-area-note so-info-col2">
        <div class="so-note-header">
          <img class="so-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
          <span class="so-note-title">Notes</span>
        </div>
        <textarea
          v-model="models.note"
          class="form-control"
          rows="6"
          style="resize: vertical; min-height: 115px;"
        ></textarea>
      </div>
    </div>

    <!-- BARIS 5 : Part Information (card list, mirip estimation mobile) -->
    <div class="area-box so-area" style="box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));">
      <h6 class="area-title">Part Information</h6>
      <template v-if="models.items.length > 0">
        <div class="so-part-card" v-for="(v, k) in models.items" :key="k">
          <div class="so-part-card-head">
            <div class="so-part-cell">
              <div v-if="!v.part.id" class="text-center">
                <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="openPartSearchModal(k)">
                  <i class="fa fa-search mr-2" /> Search Part
                </a>
              </div>
              <div v-else class="my-1 cursor-pointer" @click="openPartSearchModal(k)">
                <p class="m-0 fw-700">{{ v.part.barcode }}</p>
                <p class="m-0">{{ v.part.part_name }}</p>
                <p class="m-0">Stock : {{ v.part.stock }}</p>
              </div>
            </div>
          </div>
          <div class="so-part-card-foot">
            <span>Qty</span>
            <input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any" />
          </div>
          <div class="so-part-card-foot">
            <span>Price</span>
            <div class="so-part-price so-part-price-under">
                {{ v.price | currency }}
                <i v-if="v.part.id" class="fa fa-tags text-success ml-2" style="cursor: pointer" @click="openPriceHistory(v.part.id)" title="History"></i>
            </div>
          </div>
          <div class="so-part-card-foot">
            <span>Total</span>
            <div class="so-part-price so-part-price-under">{{ ((v.price * v.qty) - v.discount) | currency }}</div>
          </div>
          <div class="so-part-card-actions">
            <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="removeItem(k)">
              <i class="fa fa-trash"></i>
            </a>
            <a
              class="btn btn-success btn-sm my-1"
              v-if="(k + 1) === models.items.length"
              href="javascript:void(0)"
              @click="addParts"
            >
              <i class="fa fa-plus"></i>
            </a>
          </div>
        </div>
      </template>
      <div v-else class="so-part-empty">
        <a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm">
          <i class="fa fa-plus mr-2"></i> Part
        </a>
      </div>
    </div>

    <!-- BARIS 6 : Customer Order Part (card list) -->
    <div v-if="customerDeposits.length > 0" class="area-box so-area">
      <h6 class="area-title">Customer Order Part</h6>
      <div
        class="so-part-card"
        v-for="item in customerDeposits.flatMap(d => d.items)"
        :key="item.id"
        style="padding-right: 27px;"
      >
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

    <!-- BARIS 7 : Part Notes (card list) -->
    <div v-if="partNotes.length > 0" class="area-box so-area">
      <h6 class="area-title">Part Notes</h6>
      <div
        class="so-part-card"
        v-for="item in partNotes.filter(n => n.status === 'pending')"
        :key="item.id"
        style="padding-right: 27px;"
      >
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

    <!-- BARIS TERAKHIR : Grand Total -->
    <div class="area-box so-area so-area-grand-total" style="background: var(--uki-brand, rgba(185, 77, 31, 0.8));">
      <div class="so-grand-total-row">
        <span class="so-grand-total-label">Grand Total</span>
        <span class="so-grand-total-value text-right">{{ models.grand_total | currency }}</span>
      </div>
    </div>

  </div>
</template>

<script>
import formSalesOrder2 from './form2-mixin.js';
import FabSpeedDial from '@/components/fab_speed_dial.vue';

export default {
  name: 'FormSalesOrderMobile',
  mixins: [formSalesOrder2],
  components: {
    FabSpeedDial
  },
  props: {
    models: {
      type: Object,
      required: true
    },
    isEdit: {
      type: Boolean,
      default: false
    },
    showConsignmentToggle: {
      type: Boolean,
      default: false
    },
    customerDeposits: {
      type: Array,
      default: () => []
    },
    partNotes: {
      type: Array,
      default: () => []
    },
    errors: {
      type: Object,
      default: () => ({})
    }
  },
  computed: {
    hasDelivery() {
      return !!(this.models && this.models.active_delivery_schedule);
    },
    paymentPercent() {
      const map = {
        waiting_facture: 25,
        waiting_payment: 50,
        partial_payment: 75,
        paid: 100,
        cancel: 0,
      };
      if (!this.isEdit) return 0;
      return map[this.models.status] || 0;
    },
    arcLength() {
      return Math.PI * 90;
    },
    fabItems() {
      const items = [
        {
          icon: 'fa fa-save',
          title: 'Save',
          class: 'is-primary',
          click: () => this.$emit('save')
        }
      ];
      if (this.models.consignment) {
        items.push({
          icon: 'fa fa-sticky-note',
          title: 'Notes Part',
          click: () => this.$emit('show-part-notes')
        });
      }
      return items;
    }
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
    'models.items': 'syncHeights',
    'models.grand_total': 'syncHeights',
  },
  methods: {
    openPartSearchModal(index) {
      this.$emit('open-part-modal', index);
    },
    selectPart(index, part) {
      this.$emit('select-part', index, part);
    },
    addParts() {
      this.$emit('add-parts');
    },
    removeItem(index) {
      this.$emit('remove-item', index);
    },
    openPriceHistory(partId) {
      this.$emit('open-price-history', partId);
    },
    emitDuplicatePartsToNotes() {
      this.$emit('duplicate-parts-to-notes');
    },
    toggleConsignment() {
      this.$emit('toggle-consignment');
    },
    toggleDelivery() {
      this.$emit('toggle-delivery');
    },
    syncHeights() {
      this.$nextTick(() => {
        const right = this.$el.querySelector('.so-col-right');
        const scroll = this.$el.querySelector('.so-right-scroll');
        if (!right || !scroll) return;
        right.style.display = 'flex';
        right.style.flexDirection = 'column';
        right.style.height = 'auto';
        scroll.style.height = 'auto';
        scroll.style.overflowY = 'visible';
        scroll.style.flex = '0 0 auto';
        scroll.style.minHeight = '0';
      });
    },
    changeCustomer() {
      this.$emit('open-customer-modal');
    },
    onBack() {
      this.$emit('back');
    }
  }
};
</script>

<style scoped>
.view-so-form-mobile {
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

.view-so-form-mobile .so-top-row-mobile {
  display: flex;
  flex-direction: row;
  gap: 16px;
  margin-top: 8px;
  width: 100%;
  align-items: stretch;
}

.view-so-form-mobile .so-top-col2 {
  flex: 1 1 0;
  min-width: 0;
}

.view-so-form-mobile .so-top-col3-mobile {
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.view-so-form-mobile .so-delivery-badge {
  writing-mode: vertical-rl;
  text-orientation: mixed;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  padding: 4px 6px;
}

.view-so-form-mobile .so-arc-block {
  width: 100%;
  max-width: 180px;
}

.view-so-form-mobile .so-arc-pct {
  font-size: 24px;
}

.view-so-form-mobile .so-arc-status {
  font-size: 14px;
}

.view-so-form-mobile .so-no {
  font-size: 12px;
  padding: 5px 10px;
}

.view-so-form-mobile .so-date-info {
  font-size: 12px;
}

.view-so-form-mobile .so-meta-right {
  font-size: 12px;
}

.view-so-form-mobile .so-row.so-row-header,
.view-so-form-mobile .so-row.so-row-meta {
  flex-direction: row !important;
  justify-content: space-between !important;
  align-items: center !important;
  gap: 0 !important;
  margin: 0 !important;
  padding: 0 !important;
}

.view-so-form-mobile .so-area-info-5,
.view-so-form-mobile .so-area.so-area-note {
  width: 100%;
  min-width: 0;
}

.view-so-form-mobile .so-info5-avatar img {
  width: var(--mobile-info5-avatar);
  height: var(--mobile-info5-avatar);
}

.view-so-form-mobile .so-info5-name {
  font-size: var(--mobile-info5-name);
}

.view-so-form-mobile .so-info5-line {
  font-size: var(--mobile-info5-line);
}

.view-so-form-mobile .so-info5-address {
  font-size: var(--mobile-info5-address);
}

.view-so-form-mobile .so-info5-weather img {
  width: var(--mobile-info5-weather);
  height: var(--mobile-info5-weather);
}

.view-so-form-mobile .so-area-info-5 {
  min-height: var(--mobile-info5-min-height);
}

.view-so-form-mobile .so-info5-overlay {
  border-bottom-left-radius: 12px;
  border-bottom-right-radius: 12px;
}

.view-so-form-mobile .so-note-header {
  margin-bottom: 6px;
}

.view-so-form-mobile .so-note-title {
  font-size: 13px;
}

.view-so-form-mobile .so-note-body {
  min-height: var(--mobile-note-min-height);
  max-height: var(--mobile-note-min-height);
  font-size: var(--mobile-note-font);
}

.view-so-form-mobile .area-title {
  text-align: left;
}

/* PART CARD */
.view-so-form-mobile .so-part-card {
  background: rgba(255, 255, 255, 0.45);
  border: 1px solid rgba(255, 255, 255, 0.45);
  border-radius: var(--so-part-card-radius);
  padding: var(--so-part-card-pad);
  margin-bottom: var(--so-part-card-gap);
  box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));
  position: relative;
}
.view-so-form-mobile .so-part-card:last-of-type {
  margin-bottom: 0;
}

.view-so-form-mobile .so-part-card-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  min-width: 0;
}

.view-so-form-mobile .so-part-stock-side {
  position: absolute;
  right: 0;
  top: 0;
  bottom: 0;
  width: 15px;
  border-radius: 0 var(--so-part-card-radius) var(--so-part-card-radius) 0;
  display: flex;
  align-items: center;
  justify-content: center;
  writing-mode: vertical-rl;
  text-orientation: mixed;
  font-size: 10px;
  font-weight: 500;
  color: #ffffff;
  padding: 4px 2px;
  box-sizing: border-box;
  z-index: 2;
  min-height: auto;
}

.view-so-form-mobile .so-stock-ready   { background: #28a745; }
.view-so-form-mobile .so-stock-limited { background: #ffc107; color: #212529; font-weight: 700; }
.view-so-form-mobile .so-stock-out     { background: #dc3545; }

.view-so-form-mobile .so-part-cell {
  display: flex;
  align-items: center;
  gap: 8px;
  min-width: 0;
}

.view-so-form-mobile .so-part-thumb {
  width: var(--so-part-thumb-size);
  height: var(--so-part-thumb-size);
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e0e0e0;
  flex-shrink: 0;
  background: #fafafa;
}

.view-so-form-mobile .so-part-info {
  min-width: 0;
}
.view-so-form-mobile .so-part-info p,
.view-so-form-mobile .so-part-info div {
  margin: 0;
  overflow: hidden;
  text-align: left;
  text-overflow: ellipsis;
  white-space: wrap;
  line-height: 1.2;
}

.view-so-form-mobile .so-part-info .fw-700 {
  font-size: var(--so-part-name-size);
  font-weight: 700;
}
.view-so-form-mobile .so-part-info .size12 {
  font-size: var(--so-part-sub-size);
  color: #666;
}

.view-so-form-mobile .so-part-card-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 12px;
  font-size: var(--so-part-qty-size);
  color: #666;
}

.view-so-form-mobile .so-part-price {
  font-size: var(--so-part-price-size);
  font-weight: 700;
  white-space: nowrap;
}

.view-so-form-mobile .so-part-price-under {
  text-align: right;
  color: var(--uki-text-body, #666);
}

.view-so-form-mobile .so-part-status {
  position: absolute;
  right: 0;
  top: 0;
  bottom: 0;
  width: 15px;
  border-radius: 0 var(--so-part-card-radius) var(--so-part-card-radius) 0;
  display: flex;
  align-items: center;
  justify-content: center;
  writing-mode: vertical-rl;
  text-orientation: mixed;
  font-size: 10px;
  font-weight: 500;
  color: #ffffff;
  padding: 4px 2px;
  box-sizing: border-box;
  z-index: 2;
  min-height: auto;
}

.view-so-form-mobile .so-part-status-completed {
  background: #1da000;
}

.view-so-form-mobile .so-part-status-pending {
  background: #ffd500;
  color: #212529;
  font-weight: 700;
}

.view-so-form-mobile .so-part-empty {
  text-align: center;
  font-size: 13px;
  color: #888;
  padding: 12px 0;
}

/* Grand Total */
.view-so-form-mobile .so-area.so-area-grand-total {
  flex: 0 0 auto;
  flex-shrink: 0;
  min-height: 0;
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
  padding: 12px 14px;
}

.view-so-form-mobile .so-grand-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #ffffff;
  gap: 10px;
}

.view-so-form-mobile .so-grand-total-label {
  color: #ffffff;
}

.view-so-form-mobile .so-grand-total-value {
  color: #ffffff;
  white-space: nowrap;
  font-size: 20px;
  font-weight: 700;
  text-align: right;
}

/* Info-5 mobile */
.view-so-form-mobile .so-info5-avatar img {
  width: 60px;
  height: 60px;
}

.view-so-form-mobile .so-info5-name {
  font-size: 16px;
}

.view-so-form-mobile .so-info5-line {
  font-size: 13px;
}

.view-so-form-mobile .so-info5-address {
  font-size: 13px;
}

.view-so-form-mobile .so-note-body {
  font-size: 13px;
  max-height: 130px;
}

.view-so-form-mobile .so-info-row-mobile {
  display: flex;
  flex-direction: row;
  gap: var(--so-col-gap, 12px);
  margin-bottom: var(--so-area-gap, 10px);
  width: 100%;
  align-items: stretch;
}

.view-so-form-mobile .so-info-row-mobile > .so-info-col1 {
  width: 60%;
  min-width: 0;
}

.view-so-form-mobile .so-info-row-mobile > .so-info-col2 {
  width: 40%;
  min-width: 0;
}

.view-so-form-mobile :deep(.custom-control.custom-switch .custom-control-label) {
  padding-left: 0 !important;
}
.view-so-form-mobile :deep(.custom-control.custom-switch) {
  padding-left: 0 !important;
}

.so-info5-change-customer {
  position: absolute;
  bottom: 12px;
  right: 12px;
  z-index: 3;
  border: none;
  background: rgba(255, 255, 255, 0.55);
  border-radius: 8px;
  padding: 6px;
  cursor: pointer;
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
}

.so-info5-change-customer:hover {
  background: rgba(192, 192, 192, 0.55);
  transform: translateY(-2px);
}

.so-info5-change-img {
  width: 18px;
  height: 18px;
  object-fit: contain;
  display: block;
}
</style>
