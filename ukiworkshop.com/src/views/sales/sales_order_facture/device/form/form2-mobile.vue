<template>
  <div class="view-sof-2 view-sof-form view-sof-form-mobile">

    <!-- ============================================================
         STEP 1 : SEARCH SALES ORDER (ADD mode - belum dipilih)
         ============================================================ -->
    <div v-if="!isEdit && !models.sales_order_id" class="sof2-start-picker">
      <div class="area-box sof2-start-box">
        <div class="sof2-start-content">
          <p>Search to start<br>{{ $route.meta.label }}</p>
          <button type="button" class="btn btn-light btn-lg" @click="searchSalesOrder">
            <img class="sof2-start-icon mr-2" src="/img/icon/search.png" alt="Search Sales Order" />
            Sales Order
          </button>
          <p v-if="errors && errors.has && errors.has('Sales Order')" class="sof2-form-error">
            {{ errors.first('Sales Order') }}
          </p>
          <p v-if="errors && errors.has && errors.has('Customer')" class="sof2-form-error">
            {{ errors.first('Customer') }}
          </p>
        </div>
      </div>
    </div>

    <!-- ============================================================
         STEP 2 : FULL FORM (MOBILE - semua section ditumpuk, tanpa tab)
         ============================================================ -->
    <div v-else class="sof2-mobile-rows">

      <!-- ============ SUBCOLS (ditumpuk vertikal) ============ -->
      <div class="sof2-subcols">

        <!-- SUB KOLOM KIRI : Informasi Faktur -->
        <div class="sof2-subcol sof2-subcol-l">
          <div class="area-box sof2-area">

            <!-- BARIS 1 : No faktur (kiri) | No SO + tanggal (kanan) -->
            <div class="sof2-row">
              <div class="sof2-cell-l">
                <span class="badge badge-primary sof2-no">{{ models.no || '-' }}</span>
              </div>
              <div class="sof2-cell-r">
                <div class="sof2-wo-line">
                  <button
                    v-if="!isEdit"
                    type="button"
                    class="sof2-change-so"
                    title="Change Sales Order"
                    @click="searchSalesOrder"
                  >
                    <img
                      src="/img/icon/change.png"
                      alt="Change Sales Order"
                      class="sof2-change-so-icon"
                    />
                  </button>
                  <p class="sof2-wo-no">{{ soDetail.sales_number || '-' }}</p>
                </div>
                <p class="sof2-wo-date mb-0 text-muted">{{ soDetail.date | formatDate }}</p>
              </div>
            </div>

            <!-- BARIS 2 : Date | Due Date (input) -->
            <div class="sof2-row">
              <div class="sof2-cell-l sof2-date sof2-date-col">
                <span class="sof2-date-label">Date :</span>
                <input
                  type="date"
                  class="form-control sof2-date-input"
                  v-model="models.date"
                  @change="onDateChange"
                  required
                />
              </div>
              <div class="sof2-cell-r sof2-date sof2-date-col sof2-date-col-r">
                <span class="sof2-date-label">Due Date :</span>
                <input
                  type="date"
                  class="form-control sof2-date-input"
                  v-model="models.expired_at"
                  required
                />
              </div>
            </div>

            <!-- Error validator (jika ada) -->
            <p v-if="errors && errors.has && errors.has('Sales Order')" class="sof2-form-error mt-2">
              {{ errors.first('Sales Order') }}
            </p>
            <p v-if="errors && errors.has && errors.has('Customer')" class="sof2-form-error mt-1">
              {{ errors.first('Customer') }}
            </p>

          </div>
        </div>

        <!-- SUB KOLOM KANAN : Arc Progress + Created By (VERTIKAL) -->
        <div class="sof2-subcol sof2-subcol-r">
          <div class="area-box sof2-area sof2-area-progress">
            <div class="sof2-row sof2-row3">

              <!-- KIRI : ARC -->
              <div class="sof2-cell-l sof2-cell-arc">
                <div class="sof2-arc-block">
                  <div class="sof2-arc">
                    <svg class="sof2-arc-svg" viewBox="0 0 200 110">
                      <defs>
                        <!-- id WAJIB "sofArcGradD" : dirujuk oleh .sof2-arc-fill di SCSS -->
                        <linearGradient id="sofArcGradD" x1="0%" y1="0%" x2="100%" y2="0%">
                          <stop offset="0%" stop-color="#006400" />
                          <stop offset="50%" stop-color="#32cd32" />
                          <stop offset="100%" stop-color="#a8ff78" />
                        </linearGradient>
                      </defs>
                      <path class="sof2-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />
                      <path
                        class="sof2-arc-fill"
                        d="M 10 100 A 90 90 0 0 1 190 100"
                        :style="{
                          strokeDasharray: arcLength,
                          strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                        }"
                      />
                    </svg>
                    <div class="sof2-arc-pct">{{ paymentPercent }}%</div>
                    <div class="sof2-arc-status">{{ statusDisplay }}</div>
                  </div>
                  <div v-if="models.status === 'cancel' && models.cancel_reason" class="sof2-arc-cancel">
                    {{ models.cancel_reason }}
                  </div>
                </div>
              </div>

              <!-- KANAN : FOTO / CREATED BY / NAMA (vertikal) -->
              <div class="sof2-cell-r">
                <div class="sof2-kasir">
                  <div class="sof2-kasir-avatar">
                    <img :src="creatorPhoto" :alt="creatorName" />
                  </div>
                  <div class="sof2-kasir-info">
                    <span class="sof2-kasir-role">Created By</span>
                    <span class="sof2-kasir-name">{{ creatorName }}</span>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
      <!-- /SUBCOLS -->

      <!-- ============ CUSTOMER (info-5) ============ -->
      <div class="area-box sof2-mobile-info5-wrap">
        <div class="info-5 sof2-info5">
          <div
            class="area-box area-box-info-5"
            :style="{ backgroundImage: 'url(' + cloudBackground + ')' }"
          >
            <div class="sof2-info5-weather">
              <img :src="weatherIcon" alt="Weather" />
            </div>
            <div class="sof2-info5-overlay"></div>
            <div class="sof2-info5-content" v-if="sofCustomer && sofCustomer.name">
              <div class="sof2-info5-customer">
                <div class="sof2-info5-avatar">
                  <img src="/img/user.png" alt="Customer" />
                </div>
                <div class="sof2-info5-nama">
                  <p class="sof2-info5-name">{{ sofCustomer.name }}</p>
                  <p class="sof2-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ sofCustomer.phone }}</p>
                  <p class="sof2-info5-line">
                    <i class="fa fa-code-fork text-muted"></i>
                    Type : {{ (sofCustomer.customer_type && sofCustomer.customer_type.name) ? sofCustomer.customer_type.name : '-' }}
                  </p>
                </div>
              </div>
              <div class="sof2-info5-address" v-if="sofCustomer.address">
                <i class="fa fa-map-marker text-danger"></i>
                <span>
                  {{ sofCustomer.address }}<br>
                  <template v-if="sofCustomer.city && sofCustomer.province">
                    {{ sofCustomer.city.name }} - {{ sofCustomer.province.name }}
                  </template>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ============ CONSIGNMENT | STATUS SALES ORDER ============ -->
      <div class="area-box sof2-area sof2-mobile-badges">
        <span v-if="soDetail.consignment" class="badge badge-success" style="font-size: 10px;">Consignment</span>
        <span class="badge badge-info" style="font-size: 10px;">{{ soDetail.status_display || '-' }}</span>
      </div>

      <!-- ============ SALES ORDER NOTES (readonly) ============ -->
      <div class="area-box sof2-area sof2-mobile-note">
        <div class="sof2-note-block">
          <div class="sof2-note-row-header">
            <img class="sof2-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
            <span class="sof2-note-label">Sales Order Notes</span>
          </div>
          <div class="sof2-note-value">{{ soDetail.note || '-' }}</div>
        </div>
      </div>

      <!-- ============ FACTURE NOTES (input) ============ -->
      <div class="area-box sof2-area sof2-mobile-note">
        <div class="sof2-note-block">
          <div class="sof2-note-row-header">
            <img class="sof2-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
            <span class="sof2-note-label">Facture Notes</span>
          </div>
          <textarea
            v-model="models.note"
            rows="3"
            class="form-control sof2-mobile-note-textarea"
            placeholder="Facture Notes"
          ></textarea>
        </div>
      </div>

      <!-- ============ PART INFORMATION (CARD) ============ -->
      <div class="area-box sof2-area sof2-part-section">
        <h6 class="area-title">Part Information</h6>

        <template v-if="models.items && models.items.length > 0">
          <div class="sof2-part-card" v-for="(v, k) in models.items" :key="k">

            <!-- HEAD : part info + HAPUS (kanan atas) -->
            <div class="sof2-part-card-head">
              <div class="so-part-cell">
                <img
                  v-if="partOf(v).photo"
                  class="so-part-thumb"
                  :src="partOf(v).photo"
                  alt="Part"
                />
                <div class="so-part-info">
                  <p class="m-0 fw-700">{{ partOf(v).barcode || '-' }}</p>
                  <p class="m-0">{{ partOf(v).part_name || '-' }}</p>
                </div>
              </div>
              <a
                class="btn btn-danger btn-sm sof2-part-remove"
                href="javascript:void(0)"
                title="Remove"
                @click="removeItem(k)"
              >
                <i class="fa fa-trash"></i>
              </a>
            </div>

            <!-- QTY -->
            <div class="sof2-part-card-foot">
              <span>Qty :</span>
              <input
                type="number"
                min="0.01"
                step="any"
                :max="v.max_qty"
                class="form-control text-right sof2-part-input sof2-part-qty-input"
                v-model.number="v.qty"
                @change="onQtyChange(k)"
              />
            </div>

            <!-- PRICE (+ history) -->
            <div class="sof2-part-card-foot">
              <span>
                Price :
                <i
                  v-if="partIdOf(v)"
                  class="fa fa-tags text-success sof2-part-history"
                  @click="openPriceHistory(partIdOf(v))"
                  title="History"
                ></i>
              </span>
              <money v-model="v.price" required class="form-control text-right sof2-part-input" />
            </div>

            <!-- DISCOUNT -->
            <div class="sof2-part-card-foot">
              <span>Discount :</span>
              <div class="input-group sof2-part-disc-group">
                <money readonly class="form-control text-right" v-model="v.discount" />
                <div class="input-group-append">
                  <span
                    v-if="!Number(v.discount)"
                    class="input-group-text"
                    title="Search Discount"
                    @click="openDiscountModal(k)"
                  >
                    <i class="fa fa-search"></i>
                    <span v-if="hasPartDiscount(partIdOf(v))" class="sof2-dot-green"></span>
                  </span>
                  <span
                    v-else
                    class="input-group-text"
                    title="Remove Discount"
                    @click="removeDiscount(k)"
                  >
                    <i class="fa fa-close"></i>
                  </span>
                </div>
              </div>
            </div>

            <div class="sof2-part-card-divider"></div>

            <!-- SUBTOTAL -->
            <div class="sof2-part-card-foot">
              <span>Subtotal</span>
              <div class="sof2-part-price sof2-part-price-total">{{ itemSubtotal(v) | currency }}</div>
            </div>

          </div>
        </template>

        <div v-else class="sof2-part-empty">No part available</div>
      </div>

      <!-- ============ CALCULATION (Force limit + branch limits) ============ -->
      <div class="area-box sof2-area sof2-mobile-calc">
        <span class="sof2-payment-title">Calculation</span>

        <div class="d-flex align-items-center mt-2" v-if="showForceLimitToggle">
          <p class="w-75 fw-700 m-0 d-flex align-items-center">
            <b-form-checkbox v-model="models.force_limit" switch size="sm">
              Force Credit Limit
            </b-form-checkbox>
          </p>
        </div>

        <div class="d-flex mt-2" v-if="branchLimits.length > 0">
          <div class="w-100">
            <div class="alert alert-danger p-2 mb-0 text-left">
              <b>This customer has reached the credit limit at another branch.</b>
              <ul class="mb-0 pl-3">
                <li v-for="b in branchLimits" :key="b.branch_id">
                  {{ b.branch_name }} : {{ b.debit | currency }}
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- ============ SUBTOTAL ============ -->
      <div class="area-box sof2-area sof2-area-summary">
        <h6 class="area-title">Subtotal</h6>
        <div class="sof2-summary-row">
          <span class="sof2-summary-label">Subtotal</span>
          <span class="sof2-summary-value text-right">{{ models.subtotal | currency }}</span>
        </div>
        <div class="sof2-summary-row">
          <span class="sof2-summary-label">Discount</span>
          <span class="sof2-summary-value text-right">{{ models.discount | currency }}</span>
        </div>
      </div>

      <!-- ============ DISCOUNT : Voucher ============ -->
      <div class="area-box sof2-area sof2-area-discount">
        <h6 class="area-title">Discount</h6>
        <div class="sof2-disc-row sof2-disc-row-align">
          <span class="sof2-disc-label">Voucher</span>
          <div class="sof2-disc-input-wrap">
            <money
              readonly
              v-model="models.voucher_discount"
              class="form-control text-right sof2-disc-input"
            />
            <span
              v-if="!Number(models.voucher_discount)"
              class="input-group-text"
              title="Search Voucher"
              @click="openVoucherModal"
            >
              <i class="fa fa-search"></i>
            </span>
            <span
              v-else
              class="input-group-text"
              title="Remove Voucher"
              @click="removeDiscount('voucher_discount')"
            >
              <i class="fa fa-close"></i>
            </span>
          </div>
        </div>
      </div>

      <!-- ============ GRAND TOTAL ============ -->
      <div class="area-box sof2-area sof2-area-grand-total" style="background: var(--uki-brand);">
        <div class="sof2-grand-total-row">
          <span class="sof2-grand-total-label">Grand Total</span>
          <span class="sof2-grand-total-value text-right">{{ models.grand_total | currency }}</span>
        </div>
      </div>

    </div>
  </div>
</template>

<script>
/* =============================================================
   form2-mobile.vue — LAYOUT MOBILE halaman FORM
   SALES ORDER FACTURE (form2.vue)
   -------------------------------------------------------------
   - Tanpa tab, semua section ditumpuk vertikal (pola WOF mobile)
   - Subcols ditumpuk (info faktur, lalu arc + Created By vertikal)
   - Part Information = CARD (pola sales_order form2-mobile.vue)
     dengan tombol hapus di kanan atas card, Qty & Price baris
     terpisah, Discount + Subtotal di bawahnya
   - Save / Back sudah disediakan FAB di form2.vue (isMobileView)
   SEMUA data & aksi tetap dari form2.vue + form2-mixin.js
   ============================================================= */
import sofForm2 from './form2-mixin.js';

export default {
  name: 'SalesOrderFactureFormMobile',
  mixins: [sofForm2],
};
</script>

<style scoped>
/* ============================================================
   KNOB BLOCK (MOBILE) — semua nilai bisa di-adjust di sini.
   Hanya berlaku untuk form mobile (.view-sof-form-mobile),
   sehingga desktop, tablet, dan view TIDAK terpengaruh.
   ============================================================ */
.view-sof-2.view-sof-form-mobile {
  /* --- jarak antar section mobile --- */
  --sof2-mobile-rows-gap: 10px;
  --sof2-mobile-subcol-gap: 10px;

  /* --- subcol kiri : font --- */
  --sof2-no-size: 13px;
  --sof2-no-pad: 6px 12px;
  --sof2-wo-no-size: 12px;
  --sof2-date-size: 12px;
  --sof2-subcol-l-area-pad: 10px 12px;

  /* --- subcol kanan : arc & created by --- */
  --sof2-arc-w: 130px;
  --sof2-arc-pct-size: 22px;
  --sof2-arc-status-size: 11px;
  --sof2-arc-cancel-size: 10px;
  --sof2-kasir-avatar: 38px;
  --sof2-kasir-role-size: 10px;
  --sof2-kasir-name-size: 12px;
  --sof2-kasir-gap: 4px;
  --sof2-subcol-r-area-pad: 10px 12px;

  /* --- info-5 (customer) --- */
  --sof2-info5-height: 180px;
  --sof2-info5-avatar: 58px;
  --sof2-info5-name-size: 13px;
  --sof2-info5-line-size: 11px;
  --sof2-info5-address-size: 10px;
  --sof2-info5-weather-size: 34px;
  --sof2-info5-content-gap: 6px;
  --sof2-info5-customer-gap: 10px;
  --sof2-info5-address-gap: 8px;
  --sof2-mobile-info5-content-left: 10px;
  --sof2-mobile-info5-content-right: 10px;
  --sof2-mobile-info5-content-bottom: 8px;

  /* --- notes --- */
  --sof2-mobile-note-pad: 10px 12px;
  --sof2-mobile-note-maxh: 90px;
  --sof2-mobile-note-textarea-h: 70px;

  /* --- part card --- */
  --sof2-part-card-gap: 8px;
  --sof2-part-card-pad: 10px 12px;
  --sof2-part-card-radius: 12px;
  --sof2-part-thumb-size: 50px;
  --sof2-part-name-size: 13px;
  --sof2-part-sub-size: 11px;
  --sof2-part-row-size: 12px;
  --sof2-part-input-w: 130px;
  --sof2-part-qty-w: 90px;
  --sof2-part-input-h: 30px;
  --sof2-part-input-font: 12px;
  --sof2-part-disc-w: 150px;
  --sof2-part-total-size: 16px;

  /* --- area ringkasan (subtotal/discount/grand total) --- */
  --sof2-mobile-area-title-size: 15px;
  --sof2-mobile-summary-font: 13px;
  --sof2-mobile-grand-font: 14px;
  --sof2-mobile-grand-value-font: 18px;
}

/* ============================================================
   WRAPPER MOBILE : semua section ditumpuk
   ============================================================ */
.view-sof-form-mobile .sof2-mobile-rows {
  display: flex;
  flex-direction: column;
  gap: var(--sof2-mobile-rows-gap, 10px);
  width: 100%;
  min-width: 0;
}
/* jarak sudah dipegang gap -> netralkan margin-top bawaan shared */
.view-sof-form-mobile .sof2-mobile-rows > .area-box {
  margin-top: 0;
}

/* ============================================================
   SUBCOLS : ditumpuk vertikal
   ============================================================ */
.view-sof-form-mobile .sof2-subcols {
  flex-direction: column;
  gap: var(--sof2-mobile-subcol-gap, 10px);
}
.view-sof-form-mobile .sof2-subcol {
  width: 100%;
  min-width: 0;
  gap: var(--sof2-mobile-subcol-gap, 10px);
}

/* subcol kiri : font & padding */
.view-sof-form-mobile .sof2-subcol-l .sof2-area {
  padding: var(--sof2-subcol-l-area-pad, 10px 12px);
}
.view-sof-form-mobile .sof2-subcol-l .sof2-no {
  font-size: var(--sof2-no-size, 13px);
  padding: var(--sof2-no-pad, 6px 12px);
}
.view-sof-form-mobile .sof2-subcol-l .sof2-wo-no {
  font-size: var(--sof2-wo-no-size, 12px);
}
.view-sof-form-mobile .sof2-subcol-l .sof2-date {
  font-size: var(--sof2-date-size, 12px);
}

/* subcol kanan : arc + Created By vertikal */
.view-sof-form-mobile .sof2-subcol-r .sof2-area {
  padding: var(--sof2-subcol-r-area-pad, 10px 12px);
}
.view-sof-form-mobile .sof2-arc-block {
  width: var(--sof2-arc-w, 130px);
}
.view-sof-form-mobile .sof2-arc-pct {
  font-size: var(--sof2-arc-pct-size, 22px);
}
.view-sof-form-mobile .sof2-arc-status {
  font-size: var(--sof2-arc-status-size, 11px);
}
.view-sof-form-mobile .sof2-arc-cancel {
  font-size: var(--sof2-arc-cancel-size, 10px);
}
.view-sof-form-mobile .sof2-subcol-r .sof2-cell-r {
  align-items: center;
}
.view-sof-form-mobile .sof2-subcol-r .sof2-kasir {
  flex-direction: column;
  align-items: center;
  gap: var(--sof2-kasir-gap, 4px);
  text-align: center;
}
.view-sof-form-mobile .sof2-subcol-r .sof2-kasir-info {
  align-items: center;
  text-align: center;
}
.view-sof-form-mobile .sof2-subcol-r .sof2-kasir-avatar img {
  width: var(--sof2-kasir-avatar, 38px);
  height: var(--sof2-kasir-avatar, 38px);
}
.view-sof-form-mobile .sof2-subcol-r .sof2-kasir-role {
  font-size: var(--sof2-kasir-role-size, 10px);
}
.view-sof-form-mobile .sof2-subcol-r .sof2-kasir-name {
  font-size: var(--sof2-kasir-name-size, 13px);
}

/* ============================================================
   INFO-5 (customer) : card penuh
   ============================================================ */
.view-sof-form-mobile .sof2-mobile-info5-wrap {
  padding: 0;
  background: transparent;
  border: none;
  box-shadow: none;
  min-width: 0;
}
.view-sof-form-mobile .sof2-info5 {
  width: 100%;
  min-height: var(--sof2-info5-height, 180px);
  height: var(--sof2-info5-height, 180px);
}
.view-sof-form-mobile .sof2-info5-content {
  left: var(--sof2-mobile-info5-content-left, 10px);
  right: var(--sof2-mobile-info5-content-right, 10px);
  bottom: var(--sof2-mobile-info5-content-bottom, 8px);
  gap: var(--sof2-info5-content-gap, 6px);
}
.view-sof-form-mobile .sof2-info5-customer {
  gap: var(--sof2-info5-customer-gap, 10px);
}
.view-sof-form-mobile .sof2-info5-avatar img {
  width: var(--sof2-info5-avatar, 58px);
  height: var(--sof2-info5-avatar, 58px);
}
.view-sof-form-mobile .sof2-info5-name {
  font-size: var(--sof2-info5-name-size, 13px);
}
.view-sof-form-mobile .sof2-info5-line {
  font-size: var(--sof2-info5-line-size, 11px);
}
.view-sof-form-mobile .sof2-info5-address {
  font-size: var(--sof2-info5-address-size, 10px);
  gap: var(--sof2-info5-address-gap, 8px);
}
.view-sof-form-mobile .sof2-info5-weather {
  top: 8px;
  right: 8px;
}
.view-sof-form-mobile .sof2-info5-weather img {
  width: var(--sof2-info5-weather-size, 34px);
  height: var(--sof2-info5-weather-size, 34px);
}

/* ============================================================
   BADGES : Consignment | Status SO
   ============================================================ */
.view-sof-form-mobile .sof2-mobile-badges {
  display: flex;
  flex-direction: row;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
  padding: 10px 12px;
}

/* ============================================================
   NOTES (Sales Order Notes & Facture Notes)
   ============================================================ */
.view-sof-form-mobile .sof2-mobile-note {
  padding: var(--sof2-mobile-note-pad, 10px 12px);
  min-width: 0;
}
.view-sof-form-mobile .sof2-mobile-note .sof2-note-block {
  min-height: 0;
}
.view-sof-form-mobile .sof2-mobile-note .sof2-note-value {
  max-height: var(--sof2-mobile-note-maxh, 90px);
}
.view-sof-form-mobile .sof2-mobile-note-textarea {
  width: 100%;
  height: var(--sof2-mobile-note-textarea-h, 70px);
  font-size: 13px;
  line-height: 1.35;
  resize: vertical;
}

/* ============================================================
   AREA TITLE (mobile)
   ============================================================ */
.view-sof-form-mobile .area-title {
  font-size: var(--sof2-mobile-area-title-size, 15px);
  margin: 0 0 6px 0;
  padding-bottom: 4px;
}

/* ============================================================
   PART INFORMATION : CARD (seperti sales_order form2-mobile)
   ============================================================ */
.view-sof-form-mobile .sof2-part-section {
  margin-top: 0;
  min-width: 0;
}
.view-sof-form-mobile .sof2-part-card {
  background: rgba(255, 255, 255, 0.45);
  border: 1px solid rgba(255, 255, 255, 0.45);
  border-radius: var(--sof2-part-card-radius, 12px);
  padding: var(--sof2-part-card-pad, 10px 12px);
  margin-bottom: var(--sof2-part-card-gap, 8px);
  box-shadow: 0 3px 10px var(--uki-focus, rgba(31, 38, 135, 0.06));
  box-sizing: border-box;
  min-width: 0;
}
.view-sof-form-mobile .sof2-part-card:last-of-type {
  margin-bottom: 0;
}
.view-sof-form-mobile .sof2-part-card-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 10px;
  min-width: 0;
}
.view-sof-form-mobile .sof2-part-remove {
  flex: 0 0 auto;
  padding: 3px 7px;
  font-size: 11px;
  margin: 0;
}
.view-sof-form-mobile .sof2-part-card-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 6px;
  font-size: var(--sof2-part-row-size, 12px);
  color: #666;
  min-width: 0;
}
.view-sof-form-mobile .sof2-part-price {
  font-size: var(--sof2-part-row-size, 12px);
  font-weight: 700;
  white-space: nowrap;
  text-align: right;
  color: var(--uki-text-body, #666);
}
.view-sof-form-mobile .sof2-part-price-total {
  font-size: var(--sof2-part-total-size, 16px);
  color: #333;
}
.view-sof-form-mobile .sof2-part-card-divider {
  margin-top: 8px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}
.view-sof-form-mobile .sof2-part-empty {
  text-align: center;
  font-size: 13px;
  color: #888;
  padding: 12px 0;
}
.view-sof-form-mobile .sof2-part-history {
  cursor: pointer;
  font-size: 13px;
  margin-left: 4px;
}

/* isi part (foto + barcode + nama) memakai class shared .so-part-* */
.view-sof-form-mobile .so-part-thumb {
  width: var(--sof2-part-thumb-size, 50px);
  height: var(--sof2-part-thumb-size, 50px);
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e0e0e0;
  flex-shrink: 0;
  background: #fafafa;
}
.view-sof-form-mobile .so-part-info {
  min-width: 0;
}
.view-sof-form-mobile .so-part-info p {
  margin: 0;
  white-space: normal;
  overflow: visible;
  overflow-wrap: anywhere;
  line-height: 1.25;
  text-align: left;
}
.view-sof-form-mobile .so-part-info .fw-700 {
  font-size: var(--sof2-part-name-size, 13px);
  font-weight: 700;
}
.view-sof-form-mobile .so-part-info p:not(.fw-700) {
  font-size: var(--sof2-part-sub-size, 11px);
  color: #666;
}

/* input Qty / Price / Discount di card */
.view-sof-form-mobile .sof2-part-input {
  width: var(--sof2-part-input-w, 130px);
  height: var(--sof2-part-input-h, 30px);
  padding: 2px 6px;
  font-size: var(--sof2-part-input-font, 12px);
  box-sizing: border-box;
  flex: 0 0 auto;
}
.view-sof-form-mobile .sof2-part-qty-input {
  width: var(--sof2-part-qty-w, 90px);
}
.view-sof-form-mobile .sof2-part-disc-group {
  width: var(--sof2-part-disc-w, 150px);
  flex: 0 0 auto;
  flex-wrap: nowrap;
}
.view-sof-form-mobile .sof2-part-disc-group .form-control {
  height: var(--sof2-part-input-h, 30px);
  padding: 2px 6px;
  font-size: var(--sof2-part-input-font, 12px);
  min-width: 0;
}
.view-sof-form-mobile .sof2-part-disc-group .input-group-text {
  padding: 2px 6px;
  font-size: 11px;
  cursor: pointer;
}
.view-sof-form-mobile .sof2-part-disc-group .input-group-text .sof2-dot-green {
  width: 6px;
  height: 6px;
  margin-left: 2px;
}

/* ============================================================
   CALCULATION (Force limit + branch limits)
   ============================================================ */
.view-sof-form-mobile .sof2-mobile-calc .sof2-payment-title {
  font-size: 14px;
}

/* ============================================================
   SUBTOTAL / DISCOUNT / GRAND TOTAL : font mobile
   ============================================================ */
.view-sof-form-mobile .sof2-summary-row,
.view-sof-form-mobile .sof2-disc-row {
  font-size: var(--sof2-mobile-summary-font, 13px);
}
.view-sof-form-mobile .sof2-grand-total-row {
  font-size: var(--sof2-mobile-grand-font, 14px);
}
.view-sof-form-mobile .sof2-grand-total-value {
  font-size: var(--sof2-mobile-grand-value-font, 18px);
}
.view-sof-form-mobile .sof2-disc-input-wrap {
  gap: 6px;
}
.view-sof-form-mobile .sof2-disc-input {
  width: 130px;
  height: 32px;
}
</style>
