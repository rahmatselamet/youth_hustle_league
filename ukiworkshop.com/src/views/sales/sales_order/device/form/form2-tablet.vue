<template>
  <div class="view-so-2 view-so-form-tablet">
    <div class="so-cols">

      <!-- ==================== KOLOM KIRI ==================== -->
      <div class="so-col-left">

        <!-- BARIS ATAS : 3 KOLOM BERDAMPINGAN (Sales Number | ARC | Delivery) -->
        <div class="so-top-row" :class="{ 'no-delivery': !hasDelivery }">
          <!-- KOLOM 1 : Sales Number, Date, Consignment, Pickup By -->
          <div class="area-box so-area so-top-col1">
            <!-- BARIS 1 : Sales Number (kiri) + Date Input (kanan) -->
            <div class="so-row so-row-header">
              <span class="badge badge-primary so-no">{{ models.sales_number || '-' }}</span>
              <span class="so-date-info">
                <input type="date" v-model="models.date" class="form-control" style="width: 150px; display: inline-block;" />
              </span>
            </div>

            <div class="mt-2 mb-2" style="border-top: 3px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));"></div>

            <!-- BARIS 2 : Consignment (kiri) + Pickup By (kanan) -->
            <div class="so-row so-row-meta ml-2">
              <!-- Consignment Toggle (mirip form.vue) -->
              <b-form-checkbox
                v-if="showConsignmentToggle"
                v-model="models.consignment"
                switch
                size="sm"
                :true-value="true"
                :false-value="false"
                :disabled="isEdit"
              >
                Consignment
              </b-form-checkbox>
              <span class="so-meta-right">
                <i class="fa fa-user"></i>
                <input type="text" v-model="models.pickup_by" class="form-control" placeholder="Salesman . . ." style="width: 150px; box-sizing: border-box;" />
              </span>
            </div>

            <!-- Error Validasi Customer -->
            <div v-if="errors && errors.has('customer_id')" class="mt-2">
              <p class="text-danger text-center" style="font-size: 13px;">{{ errors.first('customer_id') }}</p>
            </div>
          </div>

          <!-- KOLOM 2 : ARC STATUS PROGRESS + Delivery Toggle -->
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

            <!-- Delivery Schedule Toggle (di bawah ARC, di dalam so-top-col2) -->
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

          <!-- KOLOM 3 : Delivery Status (hanya jika ada active_delivery_schedule) -->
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
            <div class="so-info5-content" v-if="models.customer_detail && models.customer_detail.id">
              <div class="so-info5-customer">
                <div class="so-info5-avatar">
                  <img src="/img/user.png" alt="Customer" />
                </div>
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

            <!-- Tombol Ganti Customer (hanya mode ADD) -->
            <button
              v-if="!isEdit"
              class="so-info5-change-customer"
              @click="changeCustomer"
              title="Ganti Customer"
            >
              <img class="so-info5-change-img" src="/img/icon/change.png" alt="Change Customer" />
            </button>
          </div>

          <!-- KOLOM 2 : Note (textarea input) -->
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

      </div>

      <!-- ==================== KOLOM KANAN ==================== -->
      <div class="so-col-right">
        <div class="so-right-scroll">

          <!-- PART INFORMATION -->
          <div class="area-box so-area" style="box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));">
            <h6 class="area-title">Part Information</h6>
            <table class="table b-table table-striped">
              <thead>
                <tr>
                  <th class="text-left" width="44%">Part</th>
                  <th class="text-right" width="10%">Qty</th>
                  <th class="text-right" width="15%">Price</th>
                  <th class="text-left" width="1%"></th>
                  <th class="text-right" width="15%">Total</th>
                  <th class="text-center" width="15%"></th>
                </tr>
              </thead>
              <tbody>
                <template v-if="models.items.length > 0">
                  <tr v-for="(v, k) in models.items" :key="k">
                    <td>
                      <div class="form-group-border">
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
                    </td>
                    <td>
                      <input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any" />
                    </td>
                    <td align="right">{{ v.price | currency }}</td>
                    <td align="left">
                      <i v-if="v.part.id" class="fa fa-tags text-success ml-2" style="cursor: pointer" @click="openPriceHistory(v.part.id)" title="History"></i>
                    </td>
                    <td align="right">{{ ((v.price * v.qty) - v.discount) | currency }}</td>
                    <td align="center">
                      <a class="btn btn-success btn-sm my-1" v-if="(k + 1) === models.items.length" href="javascript:void(0)" @click="addParts">
                        <i class="fa fa-plus"></i>
                      </a>
                      <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="removeItem(k)">
                        <i class="fa fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                </template>
                <tr v-else>
                  <td colspan="6" align="center">
                    <a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm">
                      <i class="fa fa-plus mr-2"></i> Part
                    </a>
                  </td>
                </tr>
              </tbody>
            </table>

            <b-button
              v-if="models.items.length > 0 && models.consignment"
              variant="secondary"
              class="mb-2"
              @click="emitDuplicatePartsToNotes"
            >
              <i class="fa fa-copy mr-1"></i> Copy All Parts to Notes
            </b-button>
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
                <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="item.id">
                  <td align="left">
                    <div class="so-part-cell">
                      <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                      <div class="size12 text-gray-500">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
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
                <tr v-for="item in partNotes.filter(n => n.status === 'pending')" :key="item.id">
                  <td align="left">
                    <div class="so-part-cell">
                      <div class="fw-700">{{ item.part ? item.part.barcode : '-' }}</div>
                      <div class="size12 text-gray-500">{{ item.part ? item.part.part_name : '-' }}</div>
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

        </div>
        <!-- /WRAPPER SCROLL -->

        <!-- GRAND TOTAL (selalu di bawah, tidak ikut scroll) -->
        <div class="area-box so-area so-area-grand-total" style="background: var(--uki-brand, rgba(185, 77, 31, 0.8));">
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
import formSalesOrder2 from './form2-mixin.js';

export default {
  name: 'FormSalesOrderTablet',
  mixins: [formSalesOrder2],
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
  }
};
</script>

<style scoped>
.view-so-form-tablet {
  width: 100%;
}

.view-so-form-tablet .so-cols {
  flex-direction: column;
  align-items: stretch;
  gap: var(--so-col-gap, 12px);
}

.view-so-form-tablet .so-col-left,
.view-so-form-tablet .so-col-right {
  width: 100%;
  min-width: 0;
  align-self: stretch;
}

/* BARIS ATAS : 3 KOLOM BERDAMPINGAN */
.view-so-form-tablet .so-top-row {
  display: flex;
  flex-direction: row;
  gap: var(--so-col-gap, 12px);
  margin-bottom: var(--so-area-gap, 10px);
  width: 100%;
  align-items: stretch;
}

.view-so-form-tablet .so-top-row > .so-top-col1 {
  width: 55%;
  min-width: 0;
  justify-content: space-between;
}

.view-so-form-tablet .so-top-row > .so-top-col2 {
  width: 35%;
  min-width: 0;
}

.view-so-form-tablet .so-top-row > .so-top-col3 {
  width: 10%;
  min-width: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}

.view-so-form-tablet .so-top-row.no-delivery > .so-top-col1 {
  flex: 1 1 auto;
  width: auto;
}

/* .view-so-form-tablet .so-no {
  font-size: 20px;
  font-weight: 700;
  padding: 6px 10px;
} */

.view-so-form-tablet .so-delivery-badge {
  writing-mode: vertical-rl;
  text-orientation: mixed;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.view-so-form-tablet .so-arc-block {
  width: 85%;
  max-width: 100%;
}

/* Kolom kanan: layout vertikal */
.view-so-form-tablet .so-col-right {
  display: flex;
  flex-direction: column;
  gap: var(--so-area-gap, 10px);
}

.view-so-form-tablet .so-col-right .so-right-scroll {
  flex: 0 0 auto;
  min-height: 0;
  overflow-y: visible;
  display: flex;
  flex-direction: column;
  gap: var(--so-area-gap, 10px);
  padding: 6px;
  box-sizing: border-box;
}

.view-so-form-tablet .so-col-right .so-right-scroll .area-box {
  flex: 0 0 auto;
  min-width: 0;
}

.view-so-form-tablet .so-col-right .so-area.so-area-grand-total {
  flex: 0 0 auto;
  flex-shrink: 0;
  min-height: 0;
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
  padding: 12px 14px;
}

.view-so-form-tablet .so-grand-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #ffffff;
  gap: 10px;
}

.view-so-form-tablet .so-grand-total-label {
  color: #ffffff;
}

.view-so-form-tablet .so-grand-total-value {
  color: #ffffff;
  white-space: nowrap;
  font-size: 20px;
  font-weight: 700;
  text-align: right;
}

/* AREA BOX 1 : Sales Number & Meta */
.view-so-form-tablet .so-area > .so-row.so-row-header,
.view-so-form-tablet .so-area > .so-row.so-row-meta {
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  gap: 0;
  border: none;
  padding: 0;
  margin: 0;
}

.view-so-form-tablet .so-area > .so-row.so-row-header + .so-row.so-row-meta {
  border-top: none !important;
  margin-top: 0 !important;
  padding-top: 0 !important;
}

.view-so-form-tablet .so-date-info {
  font-size: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
  white-space: nowrap;
}

.view-so-form-tablet .so-meta-right {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  white-space: nowrap;
  margin-left: auto;
}

/* ARC */
.view-so-form-tablet .so-arc-pct {
  font-size: var(--so-arc-pct-size, 30px);
}

.view-so-form-tablet .so-arc-status {
  font-size: var(--so-arc-status-size, 13px);
}

.view-so-form-tablet .so-arc-cancel {
  font-size: var(--so-arc-cancel-size, 11px);
}

/* Input agar tidak melebihi area box */
.view-so-form-tablet .so-area input[type="date"],
.view-so-form-tablet .so-area input[type="text"] {
  max-width: 100%;
  box-sizing: border-box;
}

/* Override padding-left bawaan Bootstrap custom-switch */
.view-so-form-tablet :deep(.custom-control.custom-switch .custom-control-label) {
  padding-left: 0 !important;
}

.view-so-form-tablet :deep(.custom-control.custom-switch) {
  padding-left: 0 !important;
}

/* Tombol Ganti Customer */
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

/* Info-5 tablet */
.view-so-form-tablet .so-info5-avatar img {
  width: 60px;
  height: 60px;
}

.view-so-form-tablet .so-info5-name {
  font-size: 16px;
}

.view-so-form-tablet .so-info5-line {
  font-size: 13px;
}

.view-so-form-tablet .so-info5-address {
  font-size: 13px;
}

.view-so-form-tablet .so-note-body {
  font-size: 13px;
  max-height: 130px;
}

.view-so-form-tablet .so-info-row {
  display: flex;
  flex-direction: row;
  gap: var(--so-col-gap, 12px);
  margin-bottom: var(--so-area-gap, 10px);
  width: 100%;
  align-items: stretch;
}

.view-so-form-tablet .so-info-row > .so-info-col1 {
  width: 60%;
  min-width: 0;
}

.view-so-form-tablet .so-info-row > .so-info-col2 {
  width: 40%;
  min-width: 0;
}

.view-so-form-tablet .so-part-cell {
  display: flex;
  flex-direction: column;      /* <<< KUNCI : code di atas, nama di bawah */
  align-items: flex-start;
  justify-content: center;
  gap: 0;
  min-width: 0;
}
.view-so-form-tablet .so-part-cell > div {
  width: 100%;
  text-align: left;
  line-height: 1.25;
}
</style>
