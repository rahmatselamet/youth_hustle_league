<template>
  <div class="view-sof-2 view-sof-form view-sof-form-desktop">

    <!-- ============================================================
         STEP 1 : SEARCH SALES ORDER (ADD mode - belum dipilih)
         Pola sama dengan work_order_facture/device/form/form2-desktop.vue
         ============================================================ -->
    <div v-if="!isEdit && !models.sales_order_id" class="sof2-start-picker">
      <div class="area-box sof2-start-box">
        <div class="sof2-start-content">
          <p>Search to start {{ $route.meta.label }}</p>
          <button type="button" class="btn btn-light btn-lg" @click="searchSalesOrder">
            <img class="sof2-start-icon mr-2" src="/img/icon/search.png" alt="Search Sales Order" />
            Search Sales Order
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
         STEP 2 : FULL FORM (edit, atau add setelah SO dipilih)
         ============================================================ -->
    <div v-else class="sof2-cols">

      <!-- ==================== KOLOM KIRI ==================== -->
      <div class="sof2-col-left">

        <!-- BARIS PERTAMA : 2 subkolom berdampingan -->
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
                  <!-- Tombol ganti SO (hanya ADD) : sama fungsinya dengan
                       tombol "Search Sales Order" di form.vue lama -->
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

          <!-- SUB KOLOM KANAN : Arc Progress + Foto / Created By / Nama -->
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

                <!-- KANAN : FOTO / CREATED BY / NAMA -->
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
        <!-- /2 area berdampingan -->

        <!-- BARIS BARU : 2 KOLOM DI BAWAH sof2-subcols -->
        <div class="sof2-newrow">

          <!-- KOLOM KIRI : info-5 (customer) -->
          <div class="sof2-newcol-left">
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

          <!-- KOLOM KANAN : 3 BARIS -->
          <div class="sof2-newcol-right">

            <!-- BARIS 1 : Consignment | Status Sales Order -->
            <div class="sof2-newrow-1">
              <div class="sof2-newcell-l">
                <span v-if="soDetail.consignment" class="badge badge-success">Consignment</span>
              </div>
              <div class="sof2-newcell-r">
                <span class="badge badge-info">{{ soDetail.status_display || '-' }}</span>
              </div>
            </div>

            <!-- BARIS 2 : Sales Order Notes (readonly) -->
            <div class="sof2-newrow-2">
              <div class="sof2-note-block">
                <div class="sof2-note-row-header">
                  <img class="sof2-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
                  <span class="sof2-note-label">Sales Order Notes</span>
                </div>
                <div class="sof2-note-value mb-2">{{ soDetail.note || '-' }}</div>
              </div>
            </div>

            <!-- BARIS 3 : Facture Notes (input) -->
            <div class="sof2-newrow-3 area-box sof2-area">
              <div class="sof2-note-block">
                <div class="sof2-note-row-header">
                  <img class="sof2-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
                  <span class="sof2-note-label">Facture Notes</span>
                </div>
                <textarea
                  v-model="models.note"
                  rows="3"
                  class="form-control sof2-note-textarea"
                  placeholder="Facture Notes"
                ></textarea>
              </div>
            </div>

          </div>
        </div>

        <!-- PART INFORMATION (editable) -->
        <div class="sof2-part-section area-box sof2-area">
          <h6 class="sof2-part-title">Part Information</h6>
          <div class="sof2-part-scroll">
            <table class="table b-table table-striped sof2-part-table sof2-part-table-form">
              <thead>
                <tr>
                  <th width="28%">Part</th>
                  <th class="text-right" width="12%">Qty</th>
                  <th class="text-right" width="15%">Price</th>
                  <th class="text-left" width="4%"></th>
                  <th class="text-right" width="20%">Discount</th>
                  <th class="text-right" width="14%">Subtotal</th>
                  <th width="7%"></th>
                </tr>
              </thead>
              <tbody>
                <template v-if="models.items && models.items.length > 0">
                  <tr v-for="(v, k) in models.items" :key="k">
                    <!-- PART -->
                    <td align="left">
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
                    </td>

                    <!-- QTY (input) -->
                    <td align="right">
                      <input
                        type="number"
                        min="0.01"
                        step="any"
                        :max="v.max_qty"
                        class="form-control text-right"
                        v-model.number="v.qty"
                        @change="onQtyChange(k)"
                      />
                    </td>

                    <!-- PRICE (input) -->
                    <td align="right">
                      <money v-model="v.price" required class="form-control text-right" />
                    </td>

                    <!-- HISTORY -->
                    <td align="left">
                      <i
                        v-if="partIdOf(v)"
                        class="fa fa-tags text-success ml-1"
                        style="cursor:pointer"
                        @click="openPriceHistory(partIdOf(v))"
                        title="History"
                      ></i>
                    </td>

                    <!-- DISCOUNT -->
                    <td align="right">
                      <div class="input-group">
                        <money
                          readonly
                          class="form-control text-right"
                          v-model="v.discount"
                        />
                        <div class="input-group-append">
                          <span
                            v-if="!Number(v.discount)"
                            class="input-group-text"
                            title="Search Discount"
                            @click="openDiscountModal(k)"
                          >
                            <i class="fa fa-search"></i>
                            <span
                              v-if="hasPartDiscount(partIdOf(v))"
                              class="sof2-dot-green"
                            ></span>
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
                    </td>

                    <!-- SUBTOTAL -->
                    <td align="right">{{ itemSubtotal(v) | currency }}</td>

                    <!-- REMOVE -->
                    <td align="center">
                      <a
                        class="btn btn-danger btn-sm sof2-item-remove"
                        href="javascript:void(0)"
                        title="Remove"
                        @click="removeItem(k)"
                      >
                        <i class="fa fa-trash"></i>
                      </a>
                    </td>
                  </tr>
                </template>
                <tr v-else>
                  <td colspan="7" align="center">No part available</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
      <!-- /KOLOM KIRI -->

      <!-- ==================== KOLOM KANAN ==================== -->
      <div class="sof2-col-right">
        <div class="sof2-right-scroll">

          <!-- CALCULATION : Force Limit + Branch Limits -->
          <div class="area-box sof2-area sof2-area-payment">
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

          <!-- SUBTOTAL -->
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

          <!-- DISCOUNT : Voucher (input) -->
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

          <!-- GRAND TOTAL -->
          <div class="area-box sof2-area sof2-area-grand-total" style="background: var(--uki-brand);">
            <div class="sof2-grand-total-row">
              <span class="sof2-grand-total-label">Grand Total</span>
              <span class="sof2-grand-total-value text-right">{{ models.grand_total | currency }}</span>
            </div>
          </div>

        </div>
      </div>
      <!-- /KOLOM KANAN -->

    </div>
  </div>
</template>

<script>
/* =============================================================
   form2-desktop.vue — LAYOUT DESKTOP halaman FORM
   SALES ORDER FACTURE (form2.vue)
   -------------------------------------------------------------
   File ini HANYA berisi template + mixin.
   SEMUA data & aksi ada di form2.vue (halaman);
   computed tampilan & handler input ada di form2-mixin.js.
   ============================================================= */
import sofForm2 from './form2-mixin.js';

export default {
  name: 'SalesOrderFactureFormDesktop',
  mixins: [sofForm2],
};
</script>

<style scoped>
/* KNOB DESKTOP KHUSUS FORM.
   Kalau ingin daftar part punya scroll internal (tidak memanjangkan
   kolom kiri), aktifkan baris di bawah. Default = sama dengan view2. */
.view-sof-form-desktop {
  /* --sof2-part-maxh: 420px; */
}
</style>
