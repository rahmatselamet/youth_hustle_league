<template>
  <div class="view-sof-2 view-sof-mobile">

    <!-- ============================================================
         1. SUBCOLS (MOBILE : ditumpuk vertikal)
           baris 1 = .sof2-subcol-l  (Informasi Faktur)
           baris 2 = .sof2-subcol-r  (Arc + Foto Kasir)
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
         3. TAB DETAILS — customer + notes (ditumpuk) + Part (card)
         ============================================================ -->
    <div v-if="activeTab === 'details'" class="sof2-tab-panel sof2-tab-details">

      <!-- BARIS : customer + notes (mobile ditumpuk vertikal) -->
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

        <!-- KOLOM KANAN : consignment / delivery + notes -->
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

          <!-- BARIS 2 : Sales Order Notes (card di mobile) -->
          <div class="sof2-newrow-2 area-box sof2-area" :class="{ 'sof2-newrow-2-expanded': !showRow1 }">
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

      <!-- PART INFORMATION — CARD (bukan tabel) -->
      <div class="sof2-part-section area-box sof2-area">
        <h6 class="area-title">Part Information</h6>

        <template v-if="models.items && models.items.length > 0">
          <div class="sof2-part-card" v-for="(v, k) in models.items" :key="k">

            <!-- HEAD : foto + barcode + nama + icon history -->
            <div class="sof2-part-card-head">
              <div class="so-part-cell">
                <img
                  v-if="v.part_detail && v.part_detail.photo"
                  class="so-part-thumb"
                  :src="v.part_detail.photo"
                  alt="Part"
                />
                <div class="so-part-info">
                  <p class="m-0 fw-700">{{ v.part_detail ? v.part_detail.barcode : '-' }}</p>
                  <p class="m-0">{{ v.part_detail ? v.part_detail.part_name : '-' }}</p>
                </div>
              </div>
              <i
                v-if="v.part_id"
                class="fa fa-tags text-success sof2-part-history"
                @click="openPriceHistory(v.part_id)"
                title="History"
              ></i>
            </div>

            <!-- FOOT 1 : Qty | Price -->
            <div class="sof2-part-card-foot">
              <span>Qty : <b>{{ v.qty }}</b></span>
              <div class="sof2-part-price">{{ v.price | currency }}</div>
            </div>

            <!-- FOOT 2 : Discount (mengikuti logika tabel: tampil jika ada diskon) -->
            <div class="sof2-part-card-foot" v-if="hasDiscount">
              <span>Discount</span>
              <div class="sof2-part-price">
                {{ v.discount | currency }}
                <span
                  v-if="v.discount_id"
                  class="sof2-part-disc-link"
                  @click="showDiscountDetail(v.discount_id)"
                >
                  <i class="fa fa-exclamation-circle"></i>
                </span>
              </div>
            </div>

            <div class="sof2-part-card-divider"></div>

            <!-- FOOT 3 : Total -->
            <div class="sof2-part-card-foot">
              <span>Total</span>
              <div class="sof2-part-price sof2-part-price-total">{{ v.subtotal | currency }}</div>
            </div>

          </div>
        </template>

        <div v-else class="sof2-part-empty">No Data Available</div>
      </div>

    </div>

    <!-- ============================================================
         4. TAB PAYMENT — isi .sof2-col-right + form payment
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

                <!-- BARIS 1 : kiri = date + no | kanan = kasir -->
                <div class="sof2-pay-row1">
                  <div class="sof2-pay-row1-left">
                    <div class="sof2-pay-date">{{ row.date | formatDate }}</div>
                    <div class="sof2-pay-no">{{ row.no }}</div>
                  </div>
                  <div class="sof2-pay-kasir">
                    <img
                      class="sof2-kasir-sm"
                      :src="kasirPhotoFor(row.kasir)"
                      :alt="(row.kasir && row.kasir.name) || ''"
                    />
                    <span class="sof2-kasir-name-sm">{{ (row.kasir && row.kasir.name) || '-' }}</span>
                  </div>
                </div>

                <!-- BARIS 2 : kiri = icon + amount + method | kanan = actions -->
                <div class="sof2-pay-row2">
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
                  <div class="sof2-pay-actions">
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

      <!-- Form payment muncul di bawah col-right dengan slide vertikal -->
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
                    modal-class="sof2-atm-modal-mobile"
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
   view2-mobile.vue — LAYOUT MOBILE halaman view SALES ORDER FACTURE
   -------------------------------------------------------------
   - Layout mengikuti WOF mobile (subcols ditumpuk, tab bar,
     details / payment, payment area slide vertikal)
   - Isi komponen sama dengan tablet/desktop
   - Part Information ditampilkan sebagai CARD (bukan tabel)
   SEMUA data/computed/method tetap dari view2-mixin.js
   ============================================================= */
import sofView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderFactureViewMobile',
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
   KNOB BLOCK (MOBILE) — semua nilai bisa di-adjust di sini.
   Variabel di bawah hanya berlaku untuk mobile view (<=540px).
   ============================================================ */
.view-sof-mobile {
  /* --- subcols (mobile: ditumpuk vertikal) --- */
  --sof2-subcol-gap: 10px;

  /* --- subcol kiri : isi & font --- */
  --sof2-subcol-l-font: inherit;
  --sof2-subcol-l-cell-l-font: inherit;
  --sof2-subcol-l-cell-r-font: inherit;
  --sof2-no-size: 13px;
  --sof2-no-pad: 6px 12px;
  --sof2-wo-no-size: 12px;
  --sof2-date-size: 12px;
  --sof2-subcol-l-gap: 10px;
  --sof2-subcol-l-area-pad: 10px 12px;
  --sof2-subcol-l-row-gap: 4px;

  /* --- subcol kanan : isi & font --- */
  --sof2-subcol-r-font: inherit;
  --sof2-subcol-r-cell-l-font: inherit;
  --sof2-subcol-r-cell-r-font: inherit;
  --sof2-arc-w: 130px;
  --sof2-arc-pct-size: 22px;
  --sof2-arc-status-size: 11px;
  --sof2-arc-cancel-size: 10px;
  --sof2-kasir-avatar: 38px;
  --sof2-kasir-role-size: 10px;
  --sof2-kasir-name-size: 13px;
  --sof2-subcol-r-gap: 10px;
  --sof2-subcol-r-area-pad: 10px 12px;

  /* --- subcol kanan : gap & posisi cell (arc <-> kasir) --- */
  --sof2-subcol-r-cell-gap: 10px;
  --sof2-subcol-r-cell-l-grow: 1;
  --sof2-subcol-r-cell-l-pad: 0px;
  --sof2-subcol-r-cell-r-pad: 0px;
  --sof2-subcol-r-cell-l-justify: center;
  --sof2-subcol-r-row-gap: 4px;

  /* --- kasir : vertikal --- */
  --sof2-kasir-dir: column;
  --sof2-kasir-gap: 4px;
  --sof2-kasir-align: center;
  --sof2-kasir-text-align: center;

  /* --- info-5 --- */
  --sof2-info5-min: 180px;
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
  --sof2-mobile-info5-content-bottom: 6px;

  /* --- notes --- */
  --sof2-note-so-maxh: 90px;
  --sof2-note-facture-maxh: 90px;
  --sof2-mobile-note-pad: 10px 12px;

  /* --- tab bar & panel --- */
  --sof2-tab-gap: 10px;
  --sof2-tab-pad: 8px 10px;
  --sof2-tab-radius: 8px;
  --sof2-tab-active-bg: var(--uki-brand, rgba(185, 77, 31, 0.8));

  /* --- judul area di tab details --- */
  --sof2-mobile-area-title-size: 15px;

  /* --- part card --- */
  --sof2-part-card-gap: 8px;
  --sof2-part-card-pad: 10px 12px;
  --sof2-part-card-radius: 12px;
  --sof2-part-thumb-size: 50px;
  --sof2-part-name-size: 13px;
  --sof2-part-sub-size: 11px;
  --sof2-part-qty-size: 12px;
  --sof2-part-price-size: 14px;
  --sof2-part-total-size: 16px;

  /* --- tab payment : col-right --- */
  --sof2-col-right-w: 100%;

  /* --- tab payment : font --- */
  --sof2-tabpay-payment-title-size: 14px;
  --sof2-tabpay-deposit-alert-size: 10px;
  --sof2-tabpay-pay-date-size: 12px;
  --sof2-tabpay-pay-no-size: 12px;
  --sof2-tabpay-pay-amt-size: 12px;
  --sof2-tabpay-pay-method-size: 10px;
  --sof2-tabpay-kasir-name-size: 10px;
  --sof2-tabpay-empty-size: 13px;
  --sof2-tabpay-area-title-size: 14px;
  --sof2-tabpay-summary-row-size: 13px;
  --sof2-tabpay-disc-row-size: 13px;
  --sof2-tabpay-grand-total-size: 14px;
  --sof2-tabpay-grand-total-value-size: 18px;
  --sof2-tabpay-pay-summary-row-size: 13px;

  /* --- payment card (2 baris) --- */
  --sof2-pay-m-row-gap: 8px;
  --sof2-pay-m-row1-left: 1fr;
  --sof2-pay-m-row1-right: auto;
  --sof2-pay-m-row1-gap: 8px;
  --sof2-pay-m-row2-left: 1fr;
  --sof2-pay-m-row2-right: auto;
  --sof2-pay-m-row2-gap: 8px;
  --sof2-pay-m-actions-gap: 6px;

  /* --- payment method card (mobile) --- */
  --sof2-mobile-pm-cols: 3;          /* jumlah kolom payment method */
  --sof2-mobile-pm-icon: 24px;
  --sof2-mobile-pm-name-size: 10px;

  /* --- ATM card in-form --- */
  --sof2-atm-maxw: 280px;
  --sof2-atm-h: 160px;
  --sof2-atm-radius: 14px;
  --sof2-atm-pad: 12px;
  --sof2-atm-logo-h: 34px;
  --sof2-atm-spinner-size: 26px;
  --sof2-atm-spinner-thickness: 3px;
  --sof2-atm-bank-size: 12px;
  --sof2-atm-acct-size: 18px;
  --sof2-atm-name-size: 12px;
  --sof2-atm-chip-h: 28px;
  --sof2-atm-gap: 6px;
}

/* ============================================================
   SUBCOLS (mobile: ditumpuk vertikal)
   ============================================================ */
.view-sof-mobile .sof2-subcols {
  flex-direction: column;
  gap: var(--sof2-subcol-gap, 10px);
}
.view-sof-mobile .sof2-subcol-l,
.view-sof-mobile .sof2-subcol-r {
  flex: 1 1 auto;
  width: 100%;
}

/* ============================================================
   SUBCOL KIRI : font & ukuran
   ============================================================ */
.view-sof-mobile .sof2-subcol-l {
  font-size: var(--sof2-subcol-l-font, inherit);
  gap: var(--sof2-subcol-l-gap, 10px);
}
.view-sof-mobile .sof2-subcol-l .sof2-area {
  padding: var(--sof2-subcol-l-area-pad, 10px 12px);
}
.view-sof-mobile .sof2-subcol-l .sof2-row {
  row-gap: var(--sof2-subcol-l-row-gap, 4px);
}
.view-sof-mobile .sof2-subcol-l .sof2-cell-l {
  font-size: var(--sof2-subcol-l-cell-l-font, inherit);
}
.view-sof-mobile .sof2-subcol-l .sof2-cell-r {
  font-size: var(--sof2-subcol-l-cell-r-font, inherit);
}
.view-sof-mobile .sof2-subcol-l .sof2-no {
  font-size: var(--sof2-no-size, 13px);
  padding: var(--sof2-no-pad, 6px 12px);
}
.view-sof-mobile .sof2-subcol-l .sof2-wo-no {
  font-size: var(--sof2-wo-no-size, 12px);
}
.view-sof-mobile .sof2-subcol-l .sof2-date {
  font-size: var(--sof2-date-size, 12px);
}

/* ============================================================
   SUBCOL KANAN : font & ukuran
   ============================================================ */
.view-sof-mobile .sof2-subcol-r {
  font-size: var(--sof2-subcol-r-font, inherit);
  gap: var(--sof2-subcol-r-gap, 10px);
}
.view-sof-mobile .sof2-subcol-r .sof2-area {
  padding: var(--sof2-subcol-r-area-pad, 10px 12px);
}
.view-sof-mobile .sof2-subcol-r .sof2-row {
  gap: var(--sof2-subcol-r-cell-gap, 10px);
  row-gap: var(--sof2-subcol-r-row-gap, 4px);
}
.view-sof-mobile .sof2-subcol-r .sof2-row3 .sof2-cell-l {
  flex: var(--sof2-subcol-r-cell-l-grow, 1) 1 0;
  padding: var(--sof2-subcol-r-cell-l-pad, 0px);
  justify-content: var(--sof2-subcol-r-cell-l-justify, center);
}
.view-sof-mobile .sof2-subcol-r .sof2-cell-r {
  padding: var(--sof2-subcol-r-cell-r-pad, 0px);
  align-items: var(--sof2-kasir-align, center);
}
.view-sof-mobile .sof2-subcol-r .sof2-cell-l {
  font-size: var(--sof2-subcol-r-cell-l-font, inherit);
}
.view-sof-mobile .sof2-subcol-r .sof2-cell-r {
  font-size: var(--sof2-subcol-r-cell-r-font, inherit);
}
.view-sof-mobile .sof2-subcol-r .sof2-arc-pct {
  font-size: var(--sof2-arc-pct-size, 22px);
}
.view-sof-mobile .sof2-subcol-r .sof2-arc-status {
  font-size: var(--sof2-arc-status-size, 11px);
}
.view-sof-mobile .sof2-subcol-r .sof2-arc-cancel {
  font-size: var(--sof2-arc-cancel-size, 10px);
}
.view-sof-mobile .sof2-subcol-r .sof2-kasir-avatar img {
  width: var(--sof2-kasir-avatar, 38px);
  height: var(--sof2-kasir-avatar, 38px);
}
.view-sof-mobile .sof2-subcol-r .sof2-kasir-role {
  font-size: var(--sof2-kasir-role-size, 10px);
}
.view-sof-mobile .sof2-subcol-r .sof2-kasir-name {
  font-size: var(--sof2-kasir-name-size, 13px);
}

/* KASIR : vertikal (Avatar / role / nama) */
.view-sof-mobile .sof2-subcol-r .sof2-kasir {
  flex-direction: var(--sof2-kasir-dir, column);
  gap: var(--sof2-kasir-gap, 4px);
  align-items: var(--sof2-kasir-align, center);
  text-align: var(--sof2-kasir-text-align, center);
}
.view-sof-mobile .sof2-subcol-r .sof2-kasir-info {
  align-items: var(--sof2-kasir-align, center);
  text-align: var(--sof2-kasir-text-align, center);
}

/* ============================================================
   TAB BAR & PANEL
   ============================================================ */
.view-sof-mobile .sof2-tab-bar {
  display: flex;
  gap: 8px;
  margin-top: var(--sof2-tab-gap, 10px);
}
.view-sof-mobile .sof2-tab-btn {
  flex: 1 1 0;
  padding: var(--sof2-tab-pad, 8px 10px);
  border: none;
  border-radius: var(--sof2-tab-radius, 8px);
  background: rgba(255, 255, 255, 0.6);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s, color 0.2s, transform 0.2s;
}
.view-sof-mobile .sof2-tab-btn:hover {
  transform: translateY(-1px);
}
.view-sof-mobile .sof2-tab-btn.is-active {
  background: var(--sof2-tab-active-bg, var(--uki-brand, rgba(185, 77, 31, 0.8)));
  color: #ffffff;
}
.view-sof-mobile .sof2-tab-panel {
  margin-top: var(--sof2-tab-gap, 10px);
  min-width: 0;
}

/* ============================================================
   TAB DETAILS : ditumpuk dengan gap konsisten
   ============================================================ */
.view-sof-mobile .sof2-tab-details {
  display: flex;
  flex-direction: column;
  gap: var(--sof2-area-gap, 10px);
  min-width: 0;
}
.view-sof-mobile .sof2-tab-details .sof2-newrow {
  flex-direction: column;
  align-items: stretch;
  gap: var(--sof2-area-gap, 10px);
  margin-top: 0;                 /* jarak sudah dari gap tab panel */
  width: 100%;
}
.view-sof-mobile .sof2-tab-details .sof2-newcol-left,
.view-sof-mobile .sof2-tab-details .sof2-newcol-right {
  width: 100%;
  min-width: 0;
}
.view-sof-mobile .sof2-tab-details .sof2-newcol-right {
  gap: var(--sof2-area-gap, 10px);
}
.view-sof-mobile .sof2-tab-details .sof2-newrow-1,
.view-sof-mobile .sof2-tab-details .sof2-newrow-2,
.view-sof-mobile .sof2-tab-details .sof2-newrow-3 {
  flex: 0 0 auto;                /* tidak memakai proporsi 15/40/45 di mobile */
  min-height: 0;
}
/* Catatan : di mobile kedua note dibuat card penuh */
.view-sof-mobile .sof2-tab-details .sof2-newrow-2,
.view-sof-mobile .sof2-tab-details .sof2-newrow-3 {
  padding: var(--sof2-mobile-note-pad, 10px 12px);
  align-items: stretch;
}
.view-sof-mobile .sof2-tab-details .sof2-newrow-2-expanded {
  flex: 0 0 auto;                /* netralkan 55% dari shared */
}
.view-sof-mobile .sof2-tab-details .area-title {
  font-size: var(--sof2-mobile-area-title-size, 15px);
  margin: 0 0 6px 0;
  padding-bottom: 4px;
}

/* ============================================================
   INFO-5 (mobile)
   ============================================================ */
.view-sof-mobile .sof2-info5 {
  min-height: var(--sof2-info5-min, 180px);
  height: var(--sof2-info5-min, 180px);
}
.view-sof-mobile .sof2-info5-content {
  left: var(--sof2-mobile-info5-content-left, 10px);
  right: var(--sof2-mobile-info5-content-right, 10px);
  bottom: var(--sof2-mobile-info5-content-bottom, 6px);
  gap: var(--sof2-info5-content-gap, 6px);
}
.view-sof-mobile .sof2-info5-avatar img {
  width: var(--sof2-info5-avatar, 58px);
  height: var(--sof2-info5-avatar, 58px);
}
.view-sof-mobile .sof2-info5-name {
  font-size: var(--sof2-info5-name-size, 13px);
}
.view-sof-mobile .sof2-info5-line {
  font-size: var(--sof2-info5-line-size, 11px);
}
.view-sof-mobile .sof2-info5-address {
  font-size: var(--sof2-info5-address-size, 10px);
}
.view-sof-mobile .sof2-info5-weather {
  top: 8px;
  right: 8px;
}
.view-sof-mobile .sof2-info5-weather img {
  width: var(--sof2-info5-weather-size, 34px);
  height: var(--sof2-info5-weather-size, 34px);
}

/* ============================================================
   PART INFORMATION : CARD (mobile)
   ============================================================ */
.view-sof-mobile .sof2-part-section {
  margin-top: 0;                 /* jarak dari gap tab panel */
  min-width: 0;
}
.view-sof-mobile .sof2-part-card {
  background: rgba(255, 255, 255, 0.45);
  border: 1px solid rgba(255, 255, 255, 0.45);
  border-radius: var(--sof2-part-card-radius, 12px);
  padding: var(--sof2-part-card-pad, 10px 12px);
  margin-bottom: var(--sof2-part-card-gap, 8px);
  box-shadow: 0 3px 10px var(--uki-focus, rgba(31, 38, 135, 0.06));
  box-sizing: border-box;
  min-width: 0;
}
.view-sof-mobile .sof2-part-card:last-of-type {
  margin-bottom: 0;
}
.view-sof-mobile .sof2-part-card-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 10px;
  min-width: 0;
}
.view-sof-mobile .sof2-part-history {
  flex: 0 0 auto;
  cursor: pointer;
  font-size: 14px;
  margin-top: 2px;
}
.view-sof-mobile .sof2-part-card-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 8px;
  font-size: var(--sof2-part-qty-size, 12px);
  color: #666;
  min-width: 0;
}
.view-sof-mobile .sof2-part-price {
  font-size: var(--sof2-part-price-size, 14px);
  font-weight: 700;
  white-space: nowrap;
  text-align: right;
  color: var(--uki-text-body, #666);
}
.view-sof-mobile .sof2-part-price-total {
  font-size: var(--sof2-part-total-size, 16px);
  color: #333;
}
.view-sof-mobile .sof2-part-card-divider {
  margin-top: 8px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}
.view-sof-mobile .sof2-part-disc-link {
  cursor: pointer;
  color: #e67e22;
  margin-left: 4px;
  display: inline-flex;
  align-items: center;
}
.view-sof-mobile .sof2-part-empty {
  text-align: center;
  font-size: 13px;
  color: #888;
  padding: 12px 0;
}
/* isi cell part mengikuti ukuran mobile (pakai class shared .so-part-*) */
.view-sof-mobile .so-part-thumb {
  width: var(--sof2-part-thumb-size, 50px);
  height: var(--sof2-part-thumb-size, 50px);
  object-fit: cover;
  border-radius: 6px;
  border: 1px solid #e0e0e0;
  flex-shrink: 0;
  background: #fafafa;
}
.view-sof-mobile .so-part-info {
  min-width: 0;
}
.view-sof-mobile .so-part-info p {
  white-space: normal;
  overflow: visible;
  overflow-wrap: anywhere;
  line-height: 1.25;
}
.view-sof-mobile .so-part-info .fw-700 {
  font-size: var(--sof2-part-name-size, 13px);
  font-weight: 700;
}
.view-sof-mobile .so-part-info p:not(.fw-700) {
  font-size: var(--sof2-part-sub-size, 11px);
  color: #666;
}

/* ============================================================
   TAB PAYMENT : col-right full width + gap konsisten
   ============================================================ */
.view-sof-mobile .sof2-tab-payment {
  display: flex;
  flex-direction: column;
  gap: var(--sof2-area-gap, 10px);
  min-width: 0;
}
.view-sof-mobile .sof2-col-right {
  position: static;
  top: auto;
  width: var(--sof2-col-right-w, 100%);
  max-width: 100%;
}
/* area di col-right sudah diberi gap oleh tab panel -> netralkan margin */
.view-sof-mobile .sof2-tab-payment .sof2-col-right > .area-box {
  margin-top: 0;
}
/* payment area juga ikut gap tab panel */
.view-sof-mobile .sof2-tab-payment .sof2-payment-area {
  margin-top: 0;
}

/* ============================================================
   TAB PAYMENT : font-size (dibatasi ke .sof2-col-right agar
   form payment tidak ikut berubah)
   ============================================================ */
.view-sof-mobile .sof2-col-right .sof2-payment-title {
  font-size: var(--sof2-tabpay-payment-title-size, 14px);
}
.view-sof-mobile .sof2-col-right .sof2-deposit-alert {
  font-size: var(--sof2-tabpay-deposit-alert-size, 10px);
}
.view-sof-mobile .sof2-col-right .sof2-pay-date {
  font-size: var(--sof2-tabpay-pay-date-size, 12px);
}
.view-sof-mobile .sof2-col-right .sof2-pay-no {
  font-size: var(--sof2-tabpay-pay-no-size, 12px);
}
.view-sof-mobile .sof2-col-right .sof2-pay-center .sof2-pay-amt {
  font-size: var(--sof2-tabpay-pay-amt-size, 12px);
}
.view-sof-mobile .sof2-col-right .sof2-pay-center .sof2-pay-method {
  font-size: var(--sof2-tabpay-pay-method-size, 10px);
}
.view-sof-mobile .sof2-col-right .sof2-kasir-name-sm {
  font-size: var(--sof2-tabpay-kasir-name-size, 10px);
}
.view-sof-mobile .sof2-col-right .sof2-payment-empty {
  font-size: var(--sof2-tabpay-empty-size, 13px);
}
.view-sof-mobile .sof2-col-right .area-title {
  font-size: var(--sof2-tabpay-area-title-size, 14px);
}
.view-sof-mobile .sof2-col-right .sof2-summary-row {
  font-size: var(--sof2-tabpay-summary-row-size, 13px);
}
.view-sof-mobile .sof2-col-right .sof2-disc-row {
  font-size: var(--sof2-tabpay-disc-row-size, 13px);
}
.view-sof-mobile .sof2-col-right .sof2-grand-total-row {
  font-size: var(--sof2-tabpay-grand-total-size, 14px);
}
.view-sof-mobile .sof2-col-right .sof2-grand-total-value {
  font-size: var(--sof2-tabpay-grand-total-value-size, 18px);
}
.view-sof-mobile .sof2-col-right .sof2-pay-summary-row {
  font-size: var(--sof2-tabpay-pay-summary-row-size, 13px);
}

/* ============================================================
   PAYMENT CARD : 2 baris (mobile)
   ============================================================ */
.view-sof-mobile .sof2-payment-card {
  gap: var(--sof2-pay-m-row-gap, 8px);
  padding: 8px 10px;
}
.view-sof-mobile .sof2-pay-row1 {
  display: grid;
  grid-template-columns: var(--sof2-pay-m-row1-left, 1fr) var(--sof2-pay-m-row1-right, auto);
  align-items: center;
  gap: var(--sof2-pay-m-row1-gap, 8px);
  min-width: 0;
}
.view-sof-mobile .sof2-pay-row1-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 2px;
  min-width: 0;
}
.view-sof-mobile .sof2-pay-row2 {
  display: grid;
  grid-template-columns: var(--sof2-pay-m-row2-left, 1fr) var(--sof2-pay-m-row2-right, auto);
  align-items: center;
  gap: var(--sof2-pay-m-row2-gap, 8px);
  min-width: 0;
}
.view-sof-mobile .sof2-pay-actions {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: var(--sof2-pay-m-actions-gap, 6px);
  flex: 0 0 auto;
}
/* foto kasir di atas, nama di bawah */
.view-sof-mobile .sof2-pay-kasir {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 2px;
  flex: 0 0 auto;
}

/* ============================================================
   PAYMENT METHOD CARDS (mobile) : ikon + nama, multi kolom
   ============================================================ */
.view-sof-mobile .sof2-pm-grid {
  flex-wrap: wrap;
  gap: 8px;
}
.view-sof-mobile .sof2-pm-card {
  flex: 1 1 calc((100% / var(--sof2-mobile-pm-cols, 3)) - 8px);
  min-width: 0;
  padding: 8px 6px;
  gap: 4px;
  border-radius: 10px;
}
.view-sof-mobile .sof2-pm-icon {
  width: var(--sof2-mobile-pm-icon, 24px);
  height: var(--sof2-mobile-pm-icon, 24px);
}
.view-sof-mobile .sof2-pm-name {
  font-size: var(--sof2-mobile-pm-name-size, 10px);
}
.view-sof-mobile .sof2-wallet-radio {
  padding: 6px 10px;
  font-size: 12px;
}

/* ============================================================
   ATM CARD : ukuran versi kecil (di dalam form payment)
   Catatan: variabel dideklarasikan di .sof2-atm-card (shared),
   jadi override HARUS menargetkan .sof2-atm-card juga.
   ============================================================ */
.view-sof-mobile .sof2-atm-card {
  --sof2-atm-maxw: 280px;
  --sof2-atm-h: var(--sof2-atm-h, 160px);
  --sof2-atm-radius: 14px;
  --sof2-atm-pad: var(--sof2-atm-pad, 12px);
  --sof2-atm-logo-h: 34px;
  --sof2-atm-spinner-size: 26px;
  --sof2-atm-spinner-thickness: 3px;
  --sof2-atm-bank-size: 12px;
  --sof2-atm-acct-size: 18px;
  --sof2-atm-name-size: 12px;
  --sof2-atm-chip-h: 28px;
  --sof2-atm-gap: 6px;
}

/* ============================================================
   TRANSISI SLIDE VERTIKAL (payment area)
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
</style>
