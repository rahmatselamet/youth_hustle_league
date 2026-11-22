<template>
  <div class="view-sof-2">
    <div class="sof2-cols">
      <!-- ==================== KOLOM KIRI ==================== -->
      <div class="sof2-col-left">

            <!-- BARIS PERTAMA : 2 subkolom berdampingan -->
            <div class="sof2-subcols">

              <!-- SUB KOLOM KIRI : Informasi Faktur -->
              <div class="sof2-subcol sof2-subcol-l">
                <div class="area-box sof2-area">
                  <div class="sof2-row">
                    <div class="sof2-cell-l">
                      <span class="badge badge-primary sof2-no">{{ models.no || '-' }}</span>
                    </div>
                    <div class="sof2-cell-r">
                      <p class="sof2-wo-no">{{ models.sales_order && models.sales_order.sales_number || '-' }}</p>
                      <p class="sof2-wo-date mb-0 text-muted">{{ models.sales_order && models.sales_order.date | formatDate }}</p>
                    </div>
                  </div>
                  <div class="sof2-row">
                    <div class="sof2-cell-l sof2-date">Date : {{ models.date | formatDate }}</div>
                    <div class="sof2-cell-r sof2-date">Expired Date : {{ models.expired_at | formatDate }}</div>
                  </div>
                </div>
              </div>

              <!-- SUB KOLOM KANAN : Arc Progress + Foto / Created By / Nama -->
              <div class="sof2-subcol sof2-subcol-r">
                <div class="area-box sof2-area sof2-area-progress">
                  <div class="sof2-row sof2-row3">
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
                            <path class="sof2-arc-fill" d="M 10 100 A 90 90 0 0 1 190 100" :style="{ strokeDasharray: arcLength, strokeDashoffset: arcLength * (100 - paymentPercent) / 100 }" />
                          </svg>
                          <div class="sof2-arc-pct">{{ paymentPercent }}%</div>
                          <div class="sof2-arc-status">{{ statusDisplay }}</div>
                        </div>
                        <div v-if="models.status === 'cancel' && models.cancel_reason" class="sof2-arc-cancel">{{ models.cancel_reason }}</div>
                      </div>
                    </div>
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

        <transition name="sof2-fade-slide" mode="out-in">
          <div v-if="!paymentAreaOpen" key="main" class="sof2-col-left-main">

            <!-- BARIS BARU : 2 KOLOM DI BAWAH sof2-subcols -->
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

                <!-- BARIS 1 -->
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

                <!-- BARIS 2 -->
                <div class="sof2-newrow-2" :class="{ 'sof2-newrow-2-expanded': !showRow1 }">
                  <div class="sof2-note-block">
                    <div class="sof2-note-row-header">
                      <img class="sof2-note-icon" src="/img/icon/sticky_notes.png" alt="Note" />
                      <span class="sof2-note-label">Sales Order Notes</span>
                    </div>
                    <div class="sof2-note-value">{{ models.sales_order.note || '-' }}</div>
                  </div>
                </div>

                <!-- BARIS 3 -->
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
              <table class="table b-table table-striped sof2-part-table">
                <thead>
                  <tr>
                    <th width="30%">Part</th>
                    <th class="text-right" width="15%">Qty</th>
                    <th class="text-right" width="15%">Price</th>
                    <th class="text-left" width="1%"></th>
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
                        <i v-if="v.part_id" class="fa fa-tags text-success ml-2" style="cursor:pointer" @click="openPriceHistory(v.part_id)" title="History"></i>
                      </td>
                      <td v-if="hasDiscount" align="right">
                        {{ v.discount | currency }}
                        <span v-if="v.discount_id" style="cursor:pointer;color:#e67e22;margin-left:4px;" @click="showDiscountDetail(v.discount_id)">
                          <i class="fa fa-exclamation-circle"></i>
                        </span>
                      </td>
                      <td align="right">{{ v.subtotal | currency }}</td>
                    </tr>
                  </template>
                  <tr v-if="models.items && models.items.length === 0">
                    <td colspan="6" align="center">No Data Available</td>
                  </tr>
                </tbody>
              </table>
            </div>

          </div>
          <!-- /MAIN CONTENT -->

          <!-- PAYMENT AREA (tampilkan saat paymentAreaOpen = true) -->
          <div v-else key="payment" class="sof2-payment-area">
            <div class="area-box sof2-area">
              <div class="sof2-payment-area-header">
                <span class="sof2-payment-title">{{ paymentViewMode ? 'View Payment' : 'Payment' }}</span>
              </div>
              <div class="sof2-payment-area-body">
                <ResponseAlert ref="response" />

                <form class="form-horizontal" @submit.prevent="paymentViewMode ? null : addPayment">
                  <b-form-group label="Date">
                    <input type="date" class="form-control" v-model="paymentForm.date" required :disabled="paymentViewMode" />
                  </b-form-group>

                  <!-- ===== KARTU ATM (baris sendiri, terpusat, hanya code 02 + wallet terpilih) ===== -->
                <div
                  v-if="paymentForm.payment_method && paymentForm.payment_method.code === '02' && selectedWallet"
                  class="wof2-atm-wrap"
                >
                  <div class="wof2-atm-card">
                    <div class="wof2-atm-top">
                      <img
                        v-if="branchSidebarLogoUrl"
                        :src="branchSidebarLogoUrl"
                        class="wof2-atm-logo"
                        alt="Branch Logo"
                      />
                      <span v-else class="wof2-atm-logo-fallback"></span>
                      <span class="wof2-atm-spinner" aria-hidden="true"></span>
                    </div>
                    <div class="wof2-atm-bottom">
                      <div class="wof2-atm-bottom-left">
                        <div class="wof2-atm-bank">{{ selectedWallet.bank_name || '-' }}</div>
                        <div class="wof2-atm-acct">{{ formatAccountNumber(selectedWallet.account_number) }}</div>
                        <div class="wof2-atm-name">{{ selectedWallet.account_name || '-' }}</div>
                      </div>
                      <div class="wof2-atm-bottom-right">
                        <img src="/img/icon/chip.png" class="wof2-atm-chip" alt="Chip" />
                      </div>
                    </div>
                  </div>
                  <button
                    type="button"
                    class="wof2-atm-fullsize"
                    title="Full size"
                    @click="$bvModal.show('wof2AtmTransferModal')"
                  >
                    <i class="fa fa-expand"></i>
                  </button>
                  <b-modal id="wof2AtmTransferModal" size="xl" hide-footer hide-header centered modal-class="wof2-atm-modal-desktop">
                    <b-card class="position-relative text-center">
                      <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('wof2AtmTransferModal')"></i>
                      <div class="wof2-atm-card wof2-atm-card--xl mt-2">
                        <div class="wof2-atm-top">
                          <img
                            v-if="branchSidebarLogoUrl"
                            :src="branchSidebarLogoUrl"
                            class="wof2-atm-logo"
                            alt="Branch Logo"
                          />
                          <span v-else class="wof2-atm-logo-fallback"></span>
                          <span class="wof2-atm-spinner" aria-hidden="true"></span>
                        </div>
                        <div class="wof2-atm-bottom">
                          <div class="wof2-atm-bottom-left">
                            <div class="wof2-atm-bank">{{ selectedWallet ? (selectedWallet.bank_name || '-') : '-' }}</div>
                            <div class="wof2-atm-acct">{{ selectedWallet ? formatAccountNumber(selectedWallet.account_number) : '-' }}</div>
                            <div class="wof2-atm-name">{{ selectedWallet ? (selectedWallet.account_name || '-') : '-' }}</div>
                          </div>
                          <div class="wof2-atm-bottom-right">
                            <img src="/img/icon/chip.png" class="wof2-atm-chip" alt="Chip" />
                          </div>
                        </div>
                      </div>
                      <div class="wof2-transfer-amount mt-3">
                        Amount : <b style="color: var(--uki-brand); font-size: 2rem;">{{ paymentForm.payment_amount | currency }}</b>
                      </div>
                    </b-card>
                  </b-modal>
                </div>

                <b-form-group label="">
                  <div class="wof2-pm-grid">
                    <div
                      v-for="(v, i) in masters.payment_methods"
                      :key="i"
                      class="wof2-pm-card"
                      :class="{ 'is-active': paymentForm.payment_method && paymentForm.payment_method.id === v.id, 'is-disabled': paymentViewMode }"
                      @click="paymentViewMode ? null : selectPaymentMethod(v)"
                    >
                      <img class="wof2-pm-icon" :src="paymentIcon(v)" :alt="v.name" />
                      <span class="wof2-pm-name">{{ v.name }}</span>
                    </div>
                  </div>
                  <input type="hidden" v-model="paymentForm.payment_method_id" />
                </b-form-group>

                <template v-if="paymentForm.payment_method && paymentForm.payment_method.code === '02'">
                  <div class="wof2-pay-fields">
                    <div class="wof2-pay-field-row wof2-pay-field-row-2">
                      <div class="wof2-pay-field">
                        <label class="wof2-pay-label">Bank Name</label>
                        <input type="text" v-model="paymentForm.payment_detail.bank_name" class="form-control" required :disabled="paymentViewMode"/>
                      </div>
                      <div class="wof2-pay-field">
                        <label class="wof2-pay-label">Account Name</label>
                        <input type="text" v-model="paymentForm.payment_detail.account_name" class="form-control" required :disabled="paymentViewMode"/>
                      </div>
                    </div>
                    <div class="wof2-pay-field wof2-pay-field-acct">
                      <label class="wof2-pay-label">Account Number</label>
                      <div class="wof2-pay-acct-line">
                        <input type="text" v-model="paymentForm.payment_detail.account_number" class="form-control" required :disabled="paymentViewMode"/>
                        <div class="wof2-pay-upload">
                          <label class="wof2-pay-upload-btn" :title="paymentViewMode ? 'View Receipt' : 'Upload Receipt'" @click="paymentViewMode && paymentForm.receipt_url ? openReceipt() : null">
                            <template v-if="!paymentViewMode">
                              <input type="file" accept="image/png, image/jpeg, image/jpg" class="wof2-pay-upload-input" @change="uploadFile($event)" />
                            </template>
                            <img :src="paymentForm.receipt_url ? '/img/icon/file.png' : '/img/icon/clip.png'" alt="Upload" class="wof2-pay-upload-icon" />
                          </label>
                          <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view">View</a>
                        </div>
                      </div>
                      <!-- <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view">View</a> -->
                    </div>
                  </div>
                </template>

                <template v-if="paymentForm.payment_method && (paymentForm.payment_method.code === '03' || paymentForm.payment_method.code === '04')">
                  <div class="wof2-pay-field wof2-pay-field-acct">
                    <label class="wof2-pay-label">Card Number</label>
                    <div class="wof2-pay-acct-line">
                      <input type="text" v-model="paymentForm.payment_detail.card_number" class="form-control" required :disabled="paymentViewMode"/>
                      <div class="wof2-pay-upload">
                        <label class="wof2-pay-upload-btn" :title="paymentViewMode ? 'View Receipt' : 'Upload Receipt'" @click="paymentViewMode && paymentForm.receipt_url ? openReceipt() : null">
                          <template v-if="!paymentViewMode">
                            <input type="file" accept="image/png, image/jpeg, image/jpg" class="wof2-pay-upload-input" @change="uploadFile($event)" />
                          </template>
                          <img :src="paymentForm.receipt_url ? '/img/file.png' : '/img/icon/clip.png'" alt="Upload" class="wof2-pay-upload-icon" />
                        </label>
                        <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view">View</a>
                      </div>
                    </div>
                    <!-- <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view">View</a> -->
                  </div>
                </template>

                <b-form-group v-if="paymentForm.payment_method && paymentForm.payment_method.code === '05'" label="Deposit No">
                  <select v-model="paymentForm.customer_deposit_id" @change="onSelectDeposit" class="form-control" required :disabled="paymentViewMode">
                    <option value="">Select Deposit</option>
                    <option v-for="d in masters.customer_deposits" :value="d.id" :key="d.id">
                      {{ d.no }} | {{ d.cust_name || '' }} | {{ d.remaining_amount | currency }} | ({{ d.used_status }}) | {{ d.branch ? d.branch.name : '-' }}
                    </option>
                  </select>
                </b-form-group>

                <b-form-group v-if="paymentForm.payment_method && paymentForm.payment_method.code === '05' && selectedDeposit" label="Deposit Remaining">
                  {{ selectedDeposit.remaining_amount | currency }}
                </b-form-group>

                <b-form-group v-if="paymentForm.payment_method && paymentForm.payment_method.code === '06'" label="Point Remaining">
                  {{ models.customer.point | currency }}
                </b-form-group>

                <b-form-group
                  v-if="paymentForm.payment_method && paymentForm.payment_method.code && paymentForm.payment_method.code !== '05' && paymentForm.payment_method.code !== '06'"
                  label="Wallet"
                  style="margin-top: 1rem;"
                >
                  <div class="wof2-wallet-radios">
                    <label
                      v-for="(v, i) in masters.wallets"
                      :key="i"
                      class="wof2-wallet-radio"
                      :class="{ 'is-active': paymentForm.wallet_id === v.id }"
                    >
                      <input
                        type="radio"
                        class="wof2-wallet-radio-input"
                        name="wof2_wallet"
                        :value="v.id"
                        v-model="paymentForm.wallet_id"
                        required
                        :disabled="paymentViewMode"
                      />
                      <span class="wof2-wallet-radio-label">{{ v.name }}</span>
                    </label>
                  </div>
                </b-form-group>

                  <b-form-group label="Amount">
                    <money class="form-control" v-model="paymentForm.payment_amount" :disabled="paymentViewMode" required></money>
                  </b-form-group>

                  <div class="d-flex justify-content-between align-items-center">
                    <button type="button" @click="closePaymentArea" class="btn-action text-muted">
                      <i class="fa fa-arrow-right mr-2"></i> Back to Details
                    </button>
                    <div v-if="paymentViewMode" class="d-flex justify-content-end align-items-center gap-2">
                      <button
                        v-if="$store.state.permission.void"
                        type="button"
                        @click="voidPayment"
                        variant="danger"
                        class="btn-action text-danger mr-2"
                      >
                        <i class="fa fa-money mr-2"></i> Void
                      </button>
                      <button
                        type="button"
                        @click="printReceipt"
                        class="btn btn-dark-blue pull-right"
                      >
                        <i class="fa fa-print"></i>
                      </button>
                    </div>
                    <b-button v-if="!paymentViewMode" type="submit" variant="primary" class="btn-min-width float-right">
                      <i class="fa fa-save mr-2"></i> Save
                    </b-button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </transition>
      </div>
      <!-- /KOLOM KIRI -->

      <!-- ==================== KOLOM KANAN ==================== -->
      <div class="sof2-col-right">
        <!-- WRAPPER SCROLL -->
        <div class="sof2-right-scroll">

          <!-- BARIS 1 : PAYMENT INFORMATION -->
          <div class="area-box sof2-area sof2-area-payment">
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
                      <img class="sof2-pay-icon" :src="paymentIcon(row.payment_method_detail)" :alt="paymentMethodName(row.payment_method_detail)" />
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
                      <img class="sof2-kasir-sm" :src="kasirPhotoFor(row.kasir)" :alt="row.kasir ? row.kasir.name : ''" />
                      <span class="sof2-kasir-name-sm">{{ row.kasir ? row.kasir.name : '-' }}</span>
                    </div>
                    <button v-if="row.receipt_url || row.receipt" type="button" class="sof2-view-payment" title="View Receipt" @click.stop="viewReceipt(row)">
                      <i class="fa fa-file"></i>
                    </button>
                    <span v-else class="sof2-pay-slot" aria-hidden="true"></span>
                    <button type="button" class="sof2-view-payment" title="View Payment" @click.stop="viewPayment(row)">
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
        <!-- /WRAPPER SCROLL -->
      </div>
      <!-- /KOLOM KANAN -->

    </div>
  </div>
</template>

<script>
import api from '@/utils/api.js';
import sofView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderFactureViewDesktop',
  mixins: [sofView2],
  props: {
    models: { type: Object, default: () => ({}) },
    showDepositInfo: { type: Boolean, default: false },
    depositCustName: { type: String, default: '' }
  },
  data() {
    return {
      discountDetailsMap: {},
      showDiscountInfo: false,
      selectedDiscount: null,

      // Payment area toggle
      paymentAreaOpen: false,
      paymentExpanded: false,
      paymentViewMode: false,

      // Payment form
      paymentForm: {
        date: '',
        payment_method: {},
        payment_detail: {},
        wallet_id: 0,
        payment_amount: 0,
        customer_id: '',
        customer_deposit_id: ''
      },
      masters: {
        payment_methods: [],
        wallets: [],
        customer_deposits: []
      },
      selectedWallet: null,
      selectedDeposit: null,
      depositNumbers: {},
      userBranchId: this.$cookies ? this.$cookies.get('branchId') : ''
    };
  },
  computed: {
    partman() {
      const raw = this.models.partman_detail;
      if (!raw) return {};
      if (typeof raw === 'string') {
        try { return JSON.parse(raw); } catch (e) { return {}; }
      }
      return raw;
    },
    kasirPhoto() {
      const p = this.partman;
      const photo = p.photo || null;
      if (!photo || photo === 'null' || photo === '') {
        const gender = String(p.gender || '');
        if (gender === 'L' || gender === 'Male') return '/img/avatars/male.jpeg';
        return '/img/avatars/female.jpeg';
      }
      return photo;
    },
    kasirName() {
      return this.partman.name || '-';
    },
    sofCustomer() {
      return this.models.customer_detail || {};
    },
    deliveryStatus() {
      return this.models.sales_order && this.models.sales_order.active_delivery_schedule
        ? this.models.sales_order.active_delivery_schedule.status
        : null;
    },
    hasDiscount() {
      return (this.models.items || []).some(i => i.discount && i.discount != 0);
    },
    hasAnyDiscount() {
      return !!(this.models.discount && this.models.discount != 0) || !!(this.models.voucher_discount && this.models.voucher_discount != 0);
    },
    showRow1() {
      return !!(
        (this.models.sales_order && this.models.sales_order.consignment) ||
        this.deliveryStatus
      );
    },
    paymentPercent() {
      const total = Number(this.models.grand_total) || 0;
      const paid = Number(this.models.total_payment) || 0;
      if (total <= 0) return 0;
      return Math.min(100, Math.max(0, Math.round((paid / total) * 100)));
    },
    arcLength() {
      return Math.PI * 90;
    },
    statusDisplay() {
      const map = {
        waiting_payment: 'Waiting Payment',
        partial_payment: 'Partial Payment',
        paid: 'Paid',
        cancel: 'Cancel'
      };
      if (this.models && this.models.status && map[this.models.status]) return map[this.models.status];
      return (this.models && this.models.status_display) || '-';
    }
  },
  watch: {
    'models.items': {
      handler() { this.fetchAllDiscountDetails(); },
      deep: true
    },
    'models.status': function() {
      if (this.models.customer && this.models.customer.id) {
        this.fetchCustomerDeposits(this.models.customer.id);
      }
    }
  },
  mounted() {
    this.fetchAllDiscountDetails();
    if (this.models.customer && this.models.customer.id) {
      this.fetchCustomerDeposits(this.models.customer.id);
    }
    this.getPaymentMethods();
    this.getWallets();
    this.getCustomerDeposits();
  },
  methods: {
    /* ---------- Diskon ---------- */
    openPriceHistory(partId) {
      this.$emit('openPriceHistory', partId);
    },
    async fetchAllDiscountDetails() {
      const ids = new Set();
      (this.models.items || []).forEach(item => { if (item.discount_id) ids.add(item.discount_id); });
      if (ids.size === 0) { this.discountDetailsMap = {}; return; }
      const map = {};
      await Promise.all(Array.from(ids).map(async id => {
        try {
          const res = await this.$axios.get(`${api.discount}/${id}`);
          if (res.data && res.data.data) map[id] = res.data.data;
        } catch (e) {}
      }));
      this.discountDetailsMap = { ...map };
    },
    showDiscountDetail(id) {
      this.selectedDiscount = this.discountDetailsMap[id] || null;
      this.showDiscountInfo = true;
      this.$emit('showDiscountDetail', id);
    },

    /* ---------- Delivery ---------- */
    getDeliveryStatusClass(status) {
      switch ((status || '').toLowerCase()) {
        case 'waiting_delivery': return 'badge badge-muted';
        case 'on_delivery': return 'badge badge-primary';
        case 'delivered': return 'badge badge-success';
        case 'cancel': return 'badge badge-danger';
        default: return 'badge badge-info';
      }
    },
    getDeliveryStatusLabel(status) {
      switch ((status || '').toLowerCase()) {
        case 'waiting_delivery': return 'Waiting Delivery';
        case 'on_delivery': return 'On Delivery';
        case 'delivered': return 'Delivered';
        case 'cancel': return 'Cancel';
        default: return 'Delivery';
      }
    },

    /* ---------- Payment Toggle ---------- */
    openPaymentArea() {
      this.paymentAreaOpen = true;
      this.paymentViewMode = false;
      this.paymentForm = {
        date: new Date().toISOString().split('T')[0],
        payment_method: {},
        payment_detail: {},
        wallet_id: 0,
        payment_amount: Number(this.models.payment_remaining) || 0,
        customer_id: (this.models.customer && this.models.customer.id) || '',
        customer_deposit_id: ''
      };
      this.selectedWallet = null;
      this.selectedDeposit = null;
    },
    closePaymentArea() {
      this.paymentAreaOpen = false;
      this.paymentViewMode = false;
    },
    togglePayment() {
      this.paymentExpanded = !this.paymentExpanded;
    },

    /* ---------- Payment Master Data ---------- */
    async getPaymentMethods() {
      try {
        const res = await this.$axios.get(`${api.payment_method}`, { params: { status: 'active', orderby: 'code', sort: 'asc' } });
        this.masters.payment_methods = res.data.data.data || [];
      } catch (e) {}
    },
    async getWallets() {
      try {
        const res = await this.$axios.get(`${api.wallet}`, {
          params: {
            branch_id: this.userBranchId,
            type: this.paymentForm.payment_method.code === '01' ? 'cash' : 'cashless',
            status: 'active',
            orderby: 'id',
            sort: 'asc'
          }
        });
        this.masters.wallets = res.data.data.data || [];
      } catch (e) {}
    },
    async getCustomerDeposits() {
      if (!this.models.customer || !this.models.customer.id) return;
      try {
        const res = await this.$axios.get('/customer-deposit/available', { params: { customer_id: this.models.customer.id } });
        this.masters.customer_deposits = res.data.data || [];
      } catch (e) {}
    },

    /* ---------- Payment Form Actions ---------- */
    selectPaymentMethod(method) {
      this.paymentForm.payment_method = method;
      this.paymentForm.payment_method_id = method.id;
      this.paymentForm.wallet_id = 0;
      if (method.code === '05') {
        this.getCustomerDeposits();
      }
      this.getWallets();
    },
    onSelectDeposit(val) {
      this.paymentForm.customer_deposit_id = val ? val.id : '';
      this.selectedDeposit = val || null;
    },
    async uploadFile(event) {
      const file = event.target.files[0];
      if (!file) return;
      const formData = new FormData();
      formData.append('file', file);
      formData.append('menu', 'sales_order_facture_payment');
      formData.append('branch_id', this.userBranchId);
      try {
        const res = await this.$axios.post('upload', formData);
        this.paymentForm.payment_detail.receipt = res.data.data.file;
        this.paymentForm.payment_detail.receipt_url = res.data.data.url;
      } catch (e) {}
    },
    async addPayment() {
      const _ = this;
      if (_.models.payment_method.code === '05' && _.selectedDeposit && String(_.selectedDeposit.branch_id) !== String(_.userBranchId)) {
        const confirmed = await this.$dialog.confirm(
          `This deposit from <b>${_.selectedDeposit.branch && _.selectedDeposit.branch.name ? _.selectedDeposit.branch.name : '-'}</b>.<br>Are you sure to use this?`,
          { html: true, okText: 'Yes', cancelText: 'No' }
        ).catch(() => false);
        if (!confirmed) return;
      }
      if (
        _.paymentForm.payment_method.code !== '01' &&
        _.paymentForm.payment_method.code !== '05' &&
        _.paymentForm.payment_method.code !== '06' &&
        !_.paymentForm.payment_detail.receipt
      ) {
        alert('Receipt is required');
        return;
      }
      try {
        const payload = {
          ..._.paymentForm,
          sales_order_id: _.models.sales_order_id,
          sales_order_facture_id: Number(_.models.id),
          payment_amount: _.paymentForm.payment_amount
        };
        await _.$axios.post(api.sales_order_facture_payment, payload);
        _.$emit('getById');
        _.closePaymentArea();
      } catch (error) {
        this.$refs.response.setResponse(error.response.data.message, 'danger');
      }
    },

    /* ---------- View / Void / Print ---------- */
    paymentMethodName(detail) {
      if (!detail) return '-';
      return detail.name || '-';
    },
    kasirPhotoFor(kasir) {
      if (!kasir) return '/img/user.png';
      return kasir.photo || '/img/user.png';
    },
    async viewPayment(row) {
      this.paymentAreaOpen = true;
      this.paymentViewMode = true;
      this.paymentForm = {
        id: row.id,
        date: row.date,
        payment_method: row.payment_method_detail || {},
        payment_detail: row.payment_detail || {},
        wallet_id: row.wallet_id || 0,
        payment_amount: row.payment_amount,
        customer_id: row.customer_id || '',
        customer_deposit_id: row.customer_deposit_id || ''
      };
      this.selectedWallet = row.wallet_detail || null;
      this.selectedDeposit = row.customer_deposit_id ? (this.masters.customer_deposits.find(d => d.id == row.customer_deposit_id) || null) : null;
    },
    async voidPayment() {
      try {
        await this.$axios.delete(`${api.sales_order_facture_payment}/${this.paymentForm.id || ''}`);
        this.$emit('getById');
        this.closePaymentArea();
      } catch (error) {
        this.$refs.response.setResponse(error.response.data.message, 'danger');
      }
    },
    async printReceipt() {
      if (this.paymentForm.print_url) {
        window.open(this.paymentForm.print_url);
      }
    },
    async openReceipt() {
      if (this.paymentForm.receipt_url) window.open(this.paymentForm.receipt_url);
    },
    async fetchDepositNumber(depositId) {
      if (!depositId) return;
      if (this.depositNumbers[depositId]) return;
      try {
        const res = await this.$axios.get(`/customer-deposit/${depositId}`);
        this.$set(this.depositNumbers, depositId, res.data.data.no);
      } catch (e) {
        this.$set(this.depositNumbers, depositId, '-');
      }
    },
    async viewReceipt(row) {
      if (row.receipt_url) window.open(row.receipt_url);
      else if (row.receipt) window.open(row.receipt);
    }
  }
};
</script>
<style scoped>

</style>