<template>
  <div class="view-sof-2 view-sof-tablet">

    <!-- ============================================================
         1. SUBCOLS — selalu tampil di atas (isi sama dengan desktop)
         ============================================================ -->
    <div class="sof2-subcols">

      <!-- ============ SUB KOLOM KIRI : INFORMASI FAKTUR ============ -->
      <div class="sof2-subcol sof2-subcol-l">
        <div class="area-box sof2-area">

          <!-- BARIS 1 : No faktur (kiri) | No SO + tanggal SO (kanan) -->
          <div class="sof2-row">
            <div class="sof2-cell-l">
              <span class="badge badge-primary sof2-no">{{ models.no || '-' }}</span>
            </div>
            <div class="sof2-cell-r">
              <p class="sof2-wo-no">{{ models.sales_order && models.sales_order.sales_number || '-' }}</p>
              <p class="sof2-wo-date mb-0 text-muted">{{ models.sales_order && models.sales_order.date | formatDate }}</p>
            </div>
          </div>

          <!-- BARIS 2 : Tanggal faktur (kiri) | Expired Date (kanan) -->
          <div class="sof2-row">
            <div class="sof2-cell-l sof2-date">Date : {{ models.date | formatDate }}</div>
            <div class="sof2-cell-r sof2-date">Expired Date : {{ models.expired_at | formatDate }}</div>
          </div>

        </div>
      </div>

      <!-- ============ SUB KOLOM KANAN : ARC + FOTO KASIR ============ -->
      <div class="sof2-subcol sof2-subcol-r">
        <div class="area-box sof2-area sof2-area-progress">

          <div class="sof2-row sof2-row3">
            <!-- KIRI : arc setengah lingkaran + persentase + status -->
            <div class="sof2-cell-l sof2-cell-arc">
              <div class="sof2-arc-block">
                <div class="sof2-arc">
                  <svg class="sof2-arc-svg" viewBox="0 0 200 110">
                    <defs>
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
                <div
                  v-if="models.status === 'cancel' && models.cancel_reason"
                  class="sof2-arc-cancel"
                >{{ models.cancel_reason }}</div>
              </div>
            </div>

            <!-- KANAN : foto kasir + role + nama -->
            <div class="sof2-cell-r">
              <div class="sof2-kasir">
                <div class="sof2-kasir-avatar">
                  <img :src="kasirPhoto" :alt="kasirName" />
                </div>
                <div class="sof2-kasir-info">
                  <span class="sof2-kasir-role">Created By</span>
                  <span class="sof2-kasir-name">{{ kasirName }}</span>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <!-- ============================================================
         2. TAB BAR — Details | Payment
         ============================================================ -->
    <div class="sof2-tab-bar">
      <button
        type="button"
        class="sof2-tab-btn"
        :class="{ 'is-active': activeTab === 'details' }"
        @click="activeTab = 'details'"
      >
        Details
      </button>
      <button
        type="button"
        class="sof2-tab-btn"
        :class="{ 'is-active': activeTab === 'payment' }"
        @click="activeTab = 'payment'"
      >
        Payment
      </button>
    </div>

    <!-- ============================================================
         3. TAB DETAILS — isi .sof2-col-left-main desktop
         ============================================================ -->
    <div v-if="activeTab === 'details'" class="sof2-tab-panel sof2-tab-details sof2-col-left-main">

      <!-- BARIS BARU : 2 KOLOM (info-5 customer | notes) -->
      <div class="sof2-newrow">

        <!-- KOLOM KIRI : info-5 -->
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
                    <p class="sof2-info5-line"><i class="fa fa-code-fork text-muted"></i> Type : {{ (sofCustomer.customer_type && sofCustomer.customer_type.name) ? sofCustomer.customer_type.name : '-' }}</p>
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

          <!-- BARIS 1 : consignment | status delivery -->
          <div class="sof2-newrow-1" v-if="showRow1">
            <div class="sof2-newcell-l">
              <span v-if="models.sales_order.consignment" class="badge badge-success">Consignment</span>
            </div>
            <div class="sof2-newcell-r" v-if="deliveryStatus">
              <span :class="getDeliveryStatusClass(deliveryStatus)" class="badge">
                {{ getDeliveryStatusLabel(deliveryStatus) }}
              </span>
            </div>
          </div>

          <!-- BARIS 2 : Sales Order Notes -->
          <div class="sof2-newrow-2" :class="{ 'sof2-newrow-2-expanded': !showRow1 }">
            <div class="sof2-note-block">
              <div class="sof2-note-row-header">
                <img class="sof2-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
                <span class="sof2-note-label">Sales Order Notes</span>
              </div>
              <div class="sof2-note-value mb-2">{{ (models.sales_order && models.sales_order.note) || '-' }}</div>
            </div>
          </div>

          <!-- BARIS 3 : Facture Notes -->
          <div class="sof2-newrow-3 area-box sof2-area">
            <div class="sof2-note-block">
              <div class="sof2-note-row-header">
                <img class="sof2-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
                <span class="sof2-note-label">Facture Notes</span>
              </div>
              <div class="sof2-note-value">{{ models.note || '-' }}</div>
            </div>
          </div>

        </div>
      </div>

      <!-- PART INFORMATION -->
      <div class="sof2-part-section area-box sof2-area">
        <h6 class="sof2-part-title">Part Information</h6>
        <div class="sof2-part-scroll">
          <table class="table b-table table-striped sof2-part-table">
            <thead>
              <tr>
                <th width="44%">Part</th>
                <th class="text-right" width="10%">Qty</th>
                <th class="text-right" width="13%">Price</th>
                <th class="text-left" width="6%"></th>
                <th v-if="hasDiscount" class="text-right" width="15%">Discount</th>
                <th class="text-right" width="15%">Total</th>
              </tr>
            </thead>
            <tbody>
              <template v-if="models.items && models.items.length > 0">
                <tr v-for="(v, k) in models.items" :key="k">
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
                      v-if="v.part_id"
                      class="fa fa-tags text-success ml-2"
                      style="cursor:pointer"
                      @click="openPriceHistory(v.part_id)"
                      title="History"
                    ></i>
                  </td>
                  <td v-if="hasDiscount" align="right">
                    {{ v.discount | currency }}
                    <span
                      v-if="v.discount_id"
                      style="cursor:pointer;color:#e67e22;margin-left:4px;"
                      @click="showDiscountDetail(v.discount_id)"
                    >
                      <i class="fa fa-exclamation-circle"></i>
                    </span>
                  </td>
                  <td align="right">{{ v.subtotal | currency }}</td>
                </tr>
              </template>
              <tr v-if="models.items && models.items.length === 0">
                <td :colspan="hasDiscount ? 6 : 5" align="center">No Data Available</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <!-- ============================================================
         4. TAB PAYMENT — isi .sof2-col-right + payment area
         ============================================================ -->
    <div v-if="activeTab === 'payment'" class="sof2-tab-panel sof2-tab-payment">

      <div class="sof2-col-right">

        <!-- BARIS 1 : PAYMENT INFORMATION -->
        <div
          v-if="$store.state.permission.payment || $store.state.permission.void"
          class="area-box sof2-area sof2-area-payment"
        >
          <div class="sof2-payment-header">
            <div class="sof2-payment-header-left">
              <span class="sof2-payment-title">Payment Information</span>
              <template v-if="showDepositInfo">
                <div class="text-success sof2-deposit-alert">
                  This customer has a deposits ! ! !<span v-if="depositCustName"> ({{ depositCustName }})</span>
                </div>
              </template>
            </div>
            <div class="sof2-payment-header-right">
              <button
                v-if="$store.state.permission.payment && models.status !== 'paid' && models.status !== 'cancel'"
                type="button"
                class="sof2-payment-plus"
                :aria-label="paymentAreaOpen ? 'Close Payment' : 'Add Payment'"
                @click.stop="paymentAreaOpen ? closePaymentArea() : openPaymentArea()"
              >
                <transition name="sof2-icon-swap" mode="out-in">
                  <i
                    :key="paymentAreaOpen ? 'close' : 'plus'"
                    class="fa"
                    :class="paymentAreaOpen ? 'fa-times text-danger' : 'fa-plus'"
                  ></i>
                </transition>
              </button>
              <button
                v-if="(models.sales_order_payment || []).length > 0"
                type="button"
                class="sof2-payment-chevrpn"
                :class="{ 'is-open': paymentExpanded }"
                aria-label="Toggle Payment"
                @click.stop="togglePayment"
              >
                <i class="fa" :class="paymentExpanded ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
              </button>
            </div>
          </div>

          <div v-if="paymentExpanded" class="sof2-payment-content">
            <div v-if="(models.sales_order_payment || []).length > 0" class="sof2-payment-list">
              <div v-for="(row, k) in models.sales_order_payment" :key="k" class="sof2-payment-card">
                <div class="sof2-payment-row">
                  <div class="sof2-pay-date">{{ row.date | formatDate }}</div>
                  <div class="sof2-pay-no">{{ row.no }}</div>
                  <div class="sof2-pay-center">
                    <img
                      class="sof2-pay-icon"
                      :src="paymentIcon(row.payment_method_detail)"
                      :alt="paymentMethodName(row.payment_method_detail)"
                    />
                    <div class="sof2-pay-details">
                      <div class="sof2-pay-amt">{{ row.payment_amount | currency }}</div>
                      <div class="sof2-pay-method">{{ paymentMethodName(row.payment_method_detail) }}</div>
                      <div
                        v-if="row.payment_method_detail && row.payment_method_detail.code === '05' && row.customer_deposit_id"
                        class="text-muted"
                        style="font-size: 0.8em;"
                      >
                        <span v-if="depositNumbers[row.customer_deposit_id]">
                          {{ depositNumbers[row.customer_deposit_id] }}
                        </span>
                        <span v-else>
                          <span v-if="fetchDepositNumber(row.customer_deposit_id)"></span>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="sof2-pay-kasir">
                    <img
                      class="sof2-kasir-sm"
                      :src="kasirPhotoFor(row.kasir)"
                      :alt="(row.kasir && row.kasir.name) || ''"
                    />
                    <span class="sof2-kasir-name-sm">{{ (row.kasir && row.kasir.name) || '-' }}</span>
                  </div>
                  <button
                    v-if="row.receipt_url || row.receipt"
                    type="button"
                    class="sof2-view-payment"
                    title="View Receipt"
                    @click.stop="viewReceipt(row)"
                  >
                    <i class="fa fa-file"></i>
                  </button>
                  <span v-else class="sof2-pay-slot" aria-hidden="true"></span>
                  <button
                    type="button"
                    class="sof2-view-payment"
                    title="View Payment"
                    @click.stop="viewPayment(row)"
                  >
                    <i class="fa fa-eye"></i>
                  </button>
                </div>
              </div>
            </div>
            <div v-else class="sof2-payment-empty">No Data Available</div>
          </div>
        </div>
        <!-- /AREA PAYMENT -->

        <!-- BARIS 2 : SUBTOTAL -->
        <div class="area-box sof2-area sof2-area-summary">
          <h6 class="area-title">Subtotal</h6>
          <div class="sof2-summary-row">
            <span class="sof2-summary-label">Subtotal</span>
            <span class="sof2-summary-value text-right">{{ models.subtotal | currency }}</span>
          </div>
        </div>

        <!-- BARIS 3 : DISKON -->
        <div class="area-box sof2-area sof2-area-discount" v-if="hasAnyDiscount">
          <h6 class="area-title">Discount</h6>
          <div class="sof2-disc-row" v-if="models.discount && models.discount != 0">
            <span class="sof2-disc-label">Discount</span>
            <span class="sof2-disc-value text-right">{{ models.discount | currency }}</span>
          </div>
          <div class="sof2-disc-row" v-if="models.voucher_discount && models.voucher_discount != 0">
            <span class="sof2-disc-label">Voucher Discount</span>
            <span class="sof2-disc-value text-right">{{ models.voucher_discount | currency }}</span>
          </div>
        </div>

        <!-- BARIS 4 : GRAND TOTAL -->
        <div class="area-box sof2-area sof2-area-grand-total" style="background: var(--uki-brand);">
          <div class="sof2-grand-total-row">
            <span class="sof2-grand-total-label">Grand Total</span>
            <span class="sof2-grand-total-value text-right">{{ models.grand_total | currency }}</span>
          </div>
        </div>

        <!-- BARIS 5 : SUMMARY PEMBAYARAN -->
        <div class="area-box sof2-area sof2-area-payment-summary">
          <h6 class="area-title">Summary</h6>
          <div class="sof2-pay-summary-row">
            <span class="sof2-pay-summary-label">Total Payment</span>
            <span class="sof2-pay-summary-value text-right">{{ models.total_payment | currency }}</span>
          </div>
          <div class="sof2-pay-summary-row">
            <span class="sof2-pay-summary-label">Payment Remaining</span>
            <span class="sof2-pay-summary-value text-right">{{ models.payment_remaining | currency }}</span>
          </div>
        </div>

      </div>
      <!-- /KOLOM KANAN -->

      <!-- Payment form muncul di bawah col-right dengan slide vertikal -->
      <transition name="sof2-slide-vertical">
        <div v-if="paymentAreaOpen" class="sof2-payment-area">
          <div class="area-box sof2-area">
            <div class="sof2-payment-area-header">
              <span class="sof2-payment-title">{{ paymentViewMode ? 'View Payment' : 'Payment' }}</span>
            </div>
            <div class="sof2-payment-area-body">
              <ResponseAlert ref="response" />

              <form class="form-horizontal" @submit.prevent="paymentViewMode ? null : addPayment()">
                <b-form-group label="Date">
                  <input type="date" class="form-control" v-model="paymentForm.date" required :disabled="paymentViewMode" />
                </b-form-group>

                <!-- ===== KARTU ATM (code 02 + wallet terpilih) ===== -->
                <div
                  v-if="paymentForm.payment_method && paymentForm.payment_method.code === '02' && selectedWallet"
                  class="sof2-atm-wrap"
                >
                  <div class="sof2-atm-card">
                    <div class="sof2-atm-top">
                      <img
                        v-if="branchSidebarLogoUrl"
                        :src="branchSidebarLogoUrl"
                        class="sof2-atm-logo"
                        alt="Branch Logo"
                      />
                      <span v-else class="sof2-atm-logo-fallback"></span>
                      <span class="sof2-atm-spinner" aria-hidden="true"></span>
                    </div>
                    <div class="sof2-atm-bottom">
                      <div class="sof2-atm-bottom-left">
                        <div class="sof2-atm-bank">{{ selectedWallet.bank_name || '-' }}</div>
                        <div class="sof2-atm-acct">{{ formatAccountNumber(selectedWallet.account_number) }}</div>
                        <div class="sof2-atm-name">{{ selectedWallet.account_name || '-' }}</div>
                      </div>
                      <div class="sof2-atm-bottom-right">
                        <img src="/img/icon/chip.png" class="sof2-atm-chip" alt="Chip" />
                      </div>
                    </div>
                  </div>
                  <button
                    type="button"
                    class="sof2-atm-fullsize"
                    title="Full size"
                    @click="$bvModal.show('sof2AtmTransferModal')"
                  >
                    <i class="fa fa-expand"></i>
                  </button>
                  <b-modal
                    id="sof2AtmTransferModal"
                    size="lg"
                    hide-footer
                    hide-header
                    centered
                    modal-class="sof2-atm-modal-tablet"
                  >
                    <b-card class="position-relative text-center">
                      <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('sof2AtmTransferModal')"></i>
                      <div class="sof2-atm-card sof2-atm-card--xl mt-2">
                        <div class="sof2-atm-top">
                          <img
                            v-if="branchSidebarLogoUrl"
                            :src="branchSidebarLogoUrl"
                            class="sof2-atm-logo"
                            alt="Branch Logo"
                          />
                          <span v-else class="sof2-atm-logo-fallback"></span>
                          <span class="sof2-atm-spinner" aria-hidden="true"></span>
                        </div>
                        <div class="sof2-atm-bottom">
                          <div class="sof2-atm-bottom-left">
                            <div class="sof2-atm-bank">{{ selectedWallet ? (selectedWallet.bank_name || '-') : '-' }}</div>
                            <div class="sof2-atm-acct">{{ selectedWallet ? formatAccountNumber(selectedWallet.account_number) : '-' }}</div>
                            <div class="sof2-atm-name">{{ selectedWallet ? (selectedWallet.account_name || '-') : '-' }}</div>
                          </div>
                          <div class="sof2-atm-bottom-right">
                            <img src="/img/icon/chip.png" class="sof2-atm-chip" alt="Chip" />
                          </div>
                        </div>
                      </div>
                      <div class="sof2-transfer-amount mt-3">
                        Amount : <b style="color: var(--uki-brand); font-size: 2rem;">{{ paymentForm.payment_amount | currency }}</b>
                      </div>
                    </b-card>
                  </b-modal>
                </div>

                <!-- ===== PAYMENT METHOD ===== -->
                <b-form-group label="">
                  <div class="sof2-pm-grid">
                    <div
                      v-for="(v, i) in masters.payment_methods"
                      :key="i"
                      class="sof2-pm-card"
                      :class="{
                        'is-active': paymentForm.payment_method && paymentForm.payment_method.id === v.id,
                        'is-disabled': paymentViewMode
                      }"
                      @click="paymentViewMode ? null : selectPaymentMethod(v)"
                    >
                      <img class="sof2-pm-icon" :src="paymentIcon(v)" :alt="v.name" />
                      <span class="sof2-pm-name">{{ v.name }}</span>
                    </div>
                  </div>
                  <input type="hidden" v-model="paymentForm.payment_method_id" />
                </b-form-group>

                <!-- ===== BANK TRANSFER (02) ===== -->
                <template v-if="paymentForm.payment_method && paymentForm.payment_method.code === '02'">
                  <div class="sof2-pay-fields">
                    <div class="sof2-pay-field-row sof2-pay-field-row-2">
                      <div class="sof2-pay-field">
                        <label class="sof2-pay-label">Bank Name</label>
                        <input type="text" v-model="paymentForm.payment_detail.bank_name" class="form-control" required :disabled="paymentViewMode" />
                      </div>
                      <div class="sof2-pay-field">
                        <label class="sof2-pay-label">Account Name</label>
                        <input type="text" v-model="paymentForm.payment_detail.account_name" class="form-control" required :disabled="paymentViewMode" />
                      </div>
                    </div>
                    <div class="sof2-pay-field sof2-pay-field-acct">
                      <label class="sof2-pay-label">Account Number</label>
                      <div class="sof2-pay-acct-line">
                        <input type="text" v-model="paymentForm.payment_detail.account_number" class="form-control" required :disabled="paymentViewMode" />
                        <div class="sof2-pay-upload">
                          <label
                            class="sof2-pay-upload-btn"
                            :title="paymentViewMode ? 'View Receipt' : 'Upload Receipt'"
                            @click="paymentViewMode && paymentForm.payment_detail.receipt_url ? openReceipt() : null"
                          >
                            <template v-if="!paymentViewMode">
                              <input type="file" accept="image/png, image/jpeg, image/jpg" class="sof2-pay-upload-input" @change="uploadFile($event)" />
                            </template>
                            <img
                              :src="paymentForm.payment_detail.receipt_url ? '/img/icon/file.png' : '/img/icon/clip.png'"
                              alt="Upload"
                              class="sof2-pay-upload-icon"
                            />
                          </label>
                          <a
                            v-if="paymentForm.payment_detail.receipt_url"
                            :href="paymentForm.payment_detail.receipt_url"
                            target="_blank"
                            class="sof2-pay-upload-view"
                          >View</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </template>

                <!-- ===== EDC / CREDIT CARD (03 / 04) ===== -->
                <template v-if="paymentForm.payment_method && (paymentForm.payment_method.code === '03' || paymentForm.payment_method.code === '04')">
                  <div class="sof2-pay-field sof2-pay-field-acct">
                    <label class="sof2-pay-label">Card Number</label>
                    <div class="sof2-pay-acct-line">
                      <input type="text" v-model="paymentForm.payment_detail.card_number" class="form-control" required :disabled="paymentViewMode" />
                      <div class="sof2-pay-upload">
                        <label
                          class="sof2-pay-upload-btn"
                          :title="paymentViewMode ? 'View Receipt' : 'Upload Receipt'"
                          @click="paymentViewMode && paymentForm.payment_detail.receipt_url ? openReceipt() : null"
                        >
                          <template v-if="!paymentViewMode">
                            <input type="file" accept="image/png, image/jpeg, image/jpg" class="sof2-pay-upload-input" @change="uploadFile($event)" />
                          </template>
                          <img
                            :src="paymentForm.payment_detail.receipt_url ? '/img/icon/file.png' : '/img/icon/clip.png'"
                            alt="Upload"
                            class="sof2-pay-upload-icon"
                          />
                        </label>
                        <a
                          v-if="paymentForm.payment_detail.receipt_url"
                          :href="paymentForm.payment_detail.receipt_url"
                          target="_blank"
                          class="sof2-pay-upload-view"
                        >View</a>
                      </div>
                    </div>
                  </div>
                </template>

                <!-- ===== DEPOSIT (05) ===== -->
                <b-form-group v-if="paymentForm.payment_method && paymentForm.payment_method.code === '05'" label="Deposit No">
                  <select v-model="paymentForm.customer_deposit_id" @change="onSelectDeposit" class="form-control" required :disabled="paymentViewMode">
                    <option value="">Select Deposit</option>
                    <option v-for="d in masters.customer_deposits" :value="d.id" :key="d.id">
                      {{ d.no }} | {{ d.cust_name || '' }} | {{ d.remaining_amount | currency }} | ({{ d.used_status }}) | {{ d.branch ? d.branch.name : '-' }}
                    </option>
                  </select>
                </b-form-group>

                <b-form-group
                  v-if="paymentForm.payment_method && paymentForm.payment_method.code === '05' && selectedDeposit"
                  label="Deposit Remaining"
                >
                  {{ selectedDeposit.remaining_amount | currency }}
                </b-form-group>

                <!-- ===== POINT (06) ===== -->
                <b-form-group v-if="paymentForm.payment_method && paymentForm.payment_method.code === '06'" label="Point Remaining">
                  {{ (models.customer && models.customer.point) | currency }}
                </b-form-group>

                <!-- ===== WALLET ===== -->
                <b-form-group
                  v-if="paymentForm.payment_method && paymentForm.payment_method.code && paymentForm.payment_method.code !== '05' && paymentForm.payment_method.code !== '06'"
                  label="Wallet"
                  style="margin-top: 1rem;"
                >
                  <div class="sof2-wallet-radios">
                    <label
                      v-for="(v, i) in masters.wallets"
                      :key="i"
                      class="sof2-wallet-radio"
                      :class="{ 'is-active': String(paymentForm.wallet_id) === String(v.id) }"
                    >
                      <input
                        type="radio"
                        class="sof2-wallet-radio-input"
                        name="sof2_wallet"
                        :value="v.id"
                        v-model="paymentForm.wallet_id"
                        required
                        :disabled="paymentViewMode"
                      />
                      <span class="sof2-wallet-radio-label">{{ v.name }}</span>
                    </label>
                  </div>
                </b-form-group>

                <b-form-group label="Amount">
                  <money class="form-control" v-model="paymentForm.payment_amount" :disabled="paymentViewMode" required></money>
                </b-form-group>

                <div class="d-flex justify-content-between align-items-center">
                  <button type="button" @click="closePaymentArea" class="btn-action text-muted">
                    <i class="fa fa-arrow-right mr-2"></i>
                    Back to Details
                  </button>
                  <div v-if="paymentViewMode" class="d-flex justify-content-end align-items-center gap-2">
                    <button
                      v-if="$store.state.permission.void"
                      type="button"
                      @click="voidPayment"
                      variant="danger"
                      class="btn-action text-danger mr-2"
                    >
                      <i class="fa fa-money mr-2"></i>Void
                    </button>
                    <button type="button" @click="printReceipt" class="btn btn-dark-blue pull-right">
                      <i class="fa fa-print"></i>
                    </button>
                  </div>
                  <b-button v-if="!paymentViewMode" type="submit" variant="primary" class="btn-min-width float-right">
                    <i class="fa fa-save mr-2"></i>
                    Save
                  </b-button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </transition>

    </div>

  </div>
</template>

<script>
/* =============================================================
   view2-tablet.vue — LAYOUT TABLET halaman view SALES ORDER FACTURE
   -------------------------------------------------------------
   - Baris 1 : .sof2-subcols (isi sama dengan desktop)
   - Baris 2 : .sof2-tab-bar (Details | Payment)
   - Tab Details  : isi .sof2-col-left-main desktop
   - Tab Payment  : isi .sof2-col-right desktop + form payment
                    (muncul dengan slide vertikal seperti WOF tablet)
   SEMUA data/computed/method tetap dari view2-mixin.js
   ============================================================= */
import sofView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderFactureViewTablet',
  mixins: [sofView2],
  data() {
    return {
      activeTab: 'details', // 'details' | 'payment'
    };
  },
  methods: {
    /* Buka form payment + pindah ke tab Payment */
    openPaymentArea() {
      this.activeTab = 'payment';
      sofView2.methods.openPaymentArea.call(this);
    },
    /* Lihat detail payment (mode view) + pastikan tab Payment aktif */
    viewPayment(row) {
      this.activeTab = 'payment';
      sofView2.methods.viewPayment.call(this, row);
    },
  },
};
</script>

<style scoped>
/* ============================================================
   KNOB BLOCK (TABLET) — semua nilai bisa di-adjust di sini.
   Variabel di bawah hanya berlaku untuk tablet view.
   ============================================================ */
.view-sof-2.view-sof-tablet {
  /* --- subcols (2 area atas) --- */
  --sof2-subcol-l-grow: 1;        /* bobot lebar subkolom kiri (info faktur) */
  --sof2-subcol-r-grow: 1;        /* bobot lebar subkolom kanan (arc + kasir) */
  --sof2-subcol-gap: 10px;        /* jarak antar 2 subkolom */
  --sof2-subcols-wrap: nowrap;    /* nowrap = sejajar; wrap = turun baris */

  /* --- subcol kiri : isi & font --- */
  --sof2-subcol-l-font: inherit;          /* font dasar subkolom kiri */
  --sof2-subcol-l-cell-l-font: inherit;   /* font .sof2-cell-l di kiri */
  --sof2-subcol-l-cell-r-font: inherit;   /* font .sof2-cell-r di kiri */
  --sof2-no-size: 14px;                   /* ukuran badge No Faktur */
  --sof2-no-pad: 6px 14px;                /* padding badge No Faktur */
  --sof2-wo-no-size: 14px;                /* ukuran No SO */
  --sof2-date-size: 13px;                 /* ukuran teks tanggal (kiri & kanan) */
  --sof2-subcol-l-gap: 12px;              /* gap antar area di subkolom kiri */
  --sof2-subcol-l-area-pad: 12px 14px;    /* padding area-box subkolom kiri */
  --sof2-subcol-l-row-gap: 4px;           /* row-gap baris subkolom kiri */

  /* --- subcol kanan : isi & font --- */
  --sof2-subcol-r-font: inherit;          /* font dasar subkolom kanan */
  --sof2-subcol-r-cell-l-font: inherit;   /* font .sof2-cell-l (arc) */
  --sof2-subcol-r-cell-r-font: inherit;   /* font .sof2-cell-r (kasir) */
  --sof2-arc-w: 150px;                    /* lebar arc */
  --sof2-arc-pct-size: 24px;              /* ukuran persentase arc */
  --sof2-arc-status-size: 12px;           /* ukuran status di dalam arc */
  --sof2-arc-cancel-size: 11px;           /* ukuran alasan cancel */
  --sof2-kasir-avatar: 48px;              /* diameter foto kasir */
  --sof2-kasir-role-size: 11px;           /* ukuran role kasir */
  --sof2-kasir-name-size: 14px;           /* ukuran nama kasir */
  --sof2-subcol-r-gap: 12px;              /* gap antar area subkolom kanan */
  --sof2-subcol-r-area-pad: 12px 14px;    /* padding area-box subkolom kanan */

  /* --- subcol kanan : gap & posisi cell (arc <-> kasir) --- */
  --sof2-subcol-r-cell-gap: 12px;               /* jarak horizontal cell-l & cell-r */
  --sof2-subcol-r-cell-l-grow: 1;               /* flex-grow cell-l (arc) */
  --sof2-subcol-r-cell-l-pad: 0px;              /* padding cell-l (arc) */
  --sof2-subcol-r-cell-r-pad: 0px;              /* padding cell-r (kasir) */
  --sof2-subcol-r-cell-l-justify: center;       /* posisi arc: flex-start/center/flex-end */
  --sof2-subcol-r-row-gap: 4px;                 /* row-gap saat wrap */

  /* --- kasir : arah & perataan --- */
  --sof2-kasir-dir: column;               /* column (gaya WOF tablet) / row (gaya desktop) */
  --sof2-kasir-gap: 6px;                  /* jarak vertikal avatar/role/nama */
  --sof2-kasir-align: center;             /* perataan: flex-start / center / flex-end */
  --sof2-kasir-text-align: center;        /* text-align: left / center / right */

  /* --- tab bar & panel --- */
  --sof2-tab-gap: 12px;                   /* jarak tab bar & panel dari subcols */
  --sof2-tab-pad: 10px 12px;              /* padding tombol tab */
  --sof2-tab-radius: 8px;                 /* sudut tombol tab */
  --sof2-tab-active-bg: var(--uki-brand, rgba(185, 77, 31, 0.8));

  /* --- tab payment : lebar col-right --- */
  --sof2-col-right-w: 100%;               /* 100% = isi penuh lebar tab */

  /* --- lebar kolom payment card (khusus tablet) --- */
  --sof2-pay-col-date: 105px;             /* kolom tanggal */
  --sof2-pay-col-no: 135px;               /* kolom no payment */
  --sof2-pay-col-kasir: 160px;            /* kolom kasir */

  /* --- info-5 (customer) --- */
  --sof2-info5-min: 200px;                /* tinggi minimum info-5 */
  --sof2-info5-avatar: 62px;              /* diameter avatar customer */
  --sof2-info5-name-size: 16px;           /* ukuran nama customer */
  --sof2-info5-line-size: 12px;           /* ukuran Phone/Type */
  --sof2-info5-address-size: 12px;        /* ukuran alamat */
  --sof2-info5-weather-size: 45px;        /* ukuran icon cuaca */
  --sof2-info5-content-gap: 12px;         /* gap vertikal isi info-5 */
  --sof2-info5-customer-gap: 12px;        /* gap avatar <-> nama */
  --sof2-info5-address-gap: 8px;          /* gap icon <-> teks alamat */

  /* --- part information --- */
  --sof2-part-maxh: none;                 /* isi mis. 320px kalau mau scroll vertikal */

  /* --- ATM card (ukuran versi kecil) --- */
  --sof2-atm-h: 170px;
  --sof2-atm-maxw: 275px;
  --sof2-atm-logo-h: 38px;
  --sof2-atm-spinner-size: 28px;
  --sof2-atm-bank-size: 13px;
  --sof2-atm-acct-size: 20px;
  --sof2-atm-name-size: 13px;
  --sof2-atm-chip-h: 28px;
}

/* ============================================================
   KOLOM KANAN (tab payment) : non-sticky + full width
   ============================================================ */
.view-sof-tablet .sof2-col-right {
  position: static;
  top: auto;
  width: var(--sof2-col-right-w, 100%);
  max-width: 100%;
}

/* ============================================================
   SUBCOLS
   ============================================================ */
.view-sof-tablet .sof2-subcols {
  gap: var(--sof2-subcol-gap, 10px);
  flex-wrap: var(--sof2-subcols-wrap, nowrap);
}
.view-sof-tablet .sof2-subcol-l {
  flex: var(--sof2-subcol-l-grow, 1) 1 0;
}
.view-sof-tablet .sof2-subcol-r {
  flex: var(--sof2-subcol-r-grow, 1) 1 0;
}

/* ============================================================
   SUBCOL KANAN : gap & posisi cell (arc <-> kasir)
   ============================================================ */
.view-sof-tablet .sof2-subcol-r .sof2-row {
  gap: var(--sof2-subcol-r-cell-gap, 12px);
  row-gap: var(--sof2-subcol-r-row-gap, 4px);
}
.view-sof-tablet .sof2-subcol-r .sof2-row3 .sof2-cell-l {
  flex: var(--sof2-subcol-r-cell-l-grow, 1) 1 0;
  padding: var(--sof2-subcol-r-cell-l-pad, 0px);
  justify-content: var(--sof2-subcol-r-cell-l-justify, center);
}
.view-sof-tablet .sof2-subcol-r .sof2-cell-r {
  padding: var(--sof2-subcol-r-cell-r-pad, 0px);
  align-items: var(--sof2-kasir-align, center);
}

/* ============================================================
   KASIR : vertikal (avatar / role / nama) — seperti WOF tablet
   Ubah --sof2-kasir-dir: row untuk kembali seperti desktop.
   ============================================================ */
.view-sof-tablet .sof2-subcol-r .sof2-kasir {
  flex-direction: var(--sof2-kasir-dir, column);
  align-items: var(--sof2-kasir-align, center);
  gap: var(--sof2-kasir-gap, 6px);
  text-align: var(--sof2-kasir-text-align, center);
}
.view-sof-tablet .sof2-subcol-r .sof2-kasir-info {
  align-items: var(--sof2-kasir-align, center);
  text-align: var(--sof2-kasir-text-align, center);
}

/* ============================================================
   SUBCOL KIRI : font & ukuran
   ============================================================ */
.view-sof-tablet .sof2-subcol-l {
  font-size: var(--sof2-subcol-l-font, inherit);
  gap: var(--sof2-subcol-l-gap, 12px);
}
.view-sof-tablet .sof2-subcol-l .sof2-area {
  padding: var(--sof2-subcol-l-area-pad, 12px 14px);
}
.view-sof-tablet .sof2-subcol-l .sof2-row {
  row-gap: var(--sof2-subcol-l-row-gap, 4px);
}
.view-sof-tablet .sof2-subcol-l .sof2-cell-l {
  font-size: var(--sof2-subcol-l-cell-l-font, inherit);
}
.view-sof-tablet .sof2-subcol-l .sof2-cell-r {
  font-size: var(--sof2-subcol-l-cell-r-font, inherit);
}
.view-sof-tablet .sof2-subcol-l .sof2-no {
  font-size: var(--sof2-no-size, 16px);
  padding: var(--sof2-no-pad, 6px 14px);
}
.view-sof-tablet .sof2-subcol-l .sof2-wo-no {
  font-size: var(--sof2-wo-no-size, 16px);
}
.view-sof-tablet .sof2-subcol-l .sof2-date {
  font-size: var(--sof2-date-size, 14px);
}

/* ============================================================
   SUBCOL KANAN : font & ukuran
   ============================================================ */
.view-sof-tablet .sof2-subcol-r {
  font-size: var(--sof2-subcol-r-font, inherit);
  gap: var(--sof2-subcol-r-gap, 12px);
}
.view-sof-tablet .sof2-subcol-r .sof2-area {
  padding: var(--sof2-subcol-r-area-pad, 12px 14px);
}
.view-sof-tablet .sof2-subcol-r .sof2-cell-l {
  font-size: var(--sof2-subcol-r-cell-l-font, inherit);
}
.view-sof-tablet .sof2-subcol-r .sof2-cell-r {
  font-size: var(--sof2-subcol-r-cell-r-font, inherit);
}
.view-sof-tablet .sof2-subcol-r .sof2-arc-pct {
  font-size: var(--sof2-arc-pct-size, 24px);
}
.view-sof-tablet .sof2-subcol-r .sof2-arc-status {
  font-size: var(--sof2-arc-status-size, 12px);
}
.view-sof-tablet .sof2-subcol-r .sof2-arc-cancel {
  font-size: var(--sof2-arc-cancel-size, 11px);
}
.view-sof-tablet .sof2-subcol-r .sof2-kasir-avatar img {
  width: var(--sof2-kasir-avatar, 56px);
  height: var(--sof2-kasir-avatar, 56px);
}
.view-sof-tablet .sof2-subcol-r .sof2-kasir-role {
  font-size: var(--sof2-kasir-role-size, 11px);
}
.view-sof-tablet .sof2-subcol-r .sof2-kasir-name {
  font-size: var(--sof2-kasir-name-size, 14px);
}

/* ============================================================
   TAB UI
   ============================================================ */
.view-sof-tablet .sof2-tab-bar {
  display: flex;
  gap: 8px;
  margin-top: var(--sof2-tab-gap, 12px);
}

.view-sof-tablet .sof2-tab-btn {
  flex: 1 1 0;
  padding: var(--sof2-tab-pad, 10px 12px);
  border: none;
  border-radius: var(--sof2-tab-radius, 8px);
  background: rgba(255, 255, 255, 0.6);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s, color 0.2s, transform 0.2s;
}

.view-sof-tablet .sof2-tab-btn:hover {
  transform: translateY(-1px);
}

.view-sof-tablet .sof2-tab-btn.is-active {
  background: var(--sof2-tab-active-bg, var(--uki-brand, rgba(185, 77, 31, 0.8)));
  color: #ffffff;
}

.view-sof-tablet .sof2-tab-panel {
  margin-top: var(--sof2-tab-gap, 12px);
  min-width: 0;
}

/* .sof2-newrow sudah punya margin-top sendiri -> hindari jarak dobel */
.view-sof-tablet .sof2-tab-details .sof2-newrow {
  margin-top: 0;
}

/* ============================================================
   TRANSISI SLIDE VERTIKAL (payment area, sama seperti WOF tablet)
   ============================================================ */
.sof2-slide-vertical-enter-active,
.sof2-slide-vertical-leave-active {
  transition: transform 0.35s ease, opacity 0.35s ease;
}
.sof2-slide-vertical-enter {
  transform: translateY(-24px);
  opacity: 0;
}
.sof2-slide-vertical-enter-to {
  transform: translateY(0);
  opacity: 1;
}
.sof2-slide-vertical-leave {
  transform: translateY(0);
  opacity: 1;
}
.sof2-slide-vertical-leave-to {
  transform: translateY(-24px);
  opacity: 0;
}

/* ============================================================
   PAYMENT CARD : lebar kolom mengikuti knob tablet
   (shared masih hard-code 88px/118px)
   ============================================================ */
.view-sof-tablet .sof2-payment-row {
  grid-template-columns:
    var(--sof2-pay-col-date, 88px)
    var(--sof2-pay-col-no, 118px)
    minmax(0, 1fr)
    var(--sof2-pay-col-kasir, 118px)
    28px
    28px;
}

/* ============================================================
   INFO-5 & PART INFORMATION : tinggi mengikuti knob
   ============================================================ */
.view-sof-tablet .sof2-info5 {
  min-height: var(--sof2-info5-min, 200px);
}

.view-sof-tablet .sof2-part-scroll {
  max-height: var(--sof2-part-maxh, none);
}

/* ============================================================
   ATM CARD : ukuran versi kecil (kartu di dalam form)
   Catatan: variabel dideklarasikan di .sof2-atm-card (shared),
   jadi override HARUS menargetkan .sof2-atm-card juga.
   ============================================================ */
.view-sof-tablet .sof2-atm-card {
  --sof2-atm-h: var(--sof2-atm-h, 170px);
  --sof2-atm-maxw: 275px;
  --sof2-atm-radius: 16px;
  --sof2-atm-logo-h: 38px;
  --sof2-atm-spinner-size: 28px;
  --sof2-atm-spinner-thickness: 4px;
  --sof2-atm-bank-size: 13px;
  --sof2-atm-acct-size: 20px;
  --sof2-atm-name-size: 13px;
  --sof2-atm-chip-h: 28px;
  --sof2-atm-gap: 8px;
}
</style>
