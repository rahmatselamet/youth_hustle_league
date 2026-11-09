<template>
  <div class="view-wof-2 wo-r-wrap view-wof-mobile">

    <!-- ============================================================
         1. SUBCOLS (MOBILE : ditumpuk vertikal)
           baris 1 = wof2-subcol-l  (Facture Information)
           baris 2 = wof2-subcol-r  (Progress + Foto Kasir)
    ============================================================ -->
    <div class="wof2-subcols">

      <!-- ============ AREA KIRI : FACTURE INFORMATION ============ -->
      <div class="wof2-subcol wof2-subcol-l">
        <div class="area-box wof2-area">

          <!-- BARIS 1 : No facture (kiri) | No WO + tipe WO (kanan) -->
          <div class="wof2-row">
            <div class="wof2-cell-l">
              <span class="badge badge-primary wof2-no">{{ models.no || '-' }}</span>
            </div>
            <div class="wof2-cell-r">
              <p class="wof2-wo-no">{{ (models.work_order_detail && models.work_order_detail.no) || '-' }}</p>
              <p v-if="models.work_order_detail && models.work_order_detail.wo_return_number" class="text-danger mb-0" style="font-size: 8px;">
                {{ models.work_order_detail.wo_return_number }}
              </p>
              <p class="wof2-wo-type">{{ (models.work_order_detail && models.work_order_detail.type) || '-' }}</p>
            </div>
          </div>

          <!-- BARIS 2 : Tanggal facture (kiri) | Expired (kanan) -->
          <div class="wof2-row">
            <div class="wof2-cell-l wof2-date"><i class="fa fa-calendar mr-2"></i>{{ models.date | formatDate }}</div>
            <div class="wof2-cell-r wof2-date">Exp : {{ models.expired_at | formatDate }}</div>
          </div>

        </div>
      </div>

      <!-- ============ AREA KANAN : PROGRESS + FOTO KASIR ============ -->
      <div class="wof2-subcol wof2-subcol-r">
        <div class="area-box wof2-area wof2-area-progress">

          <!-- BARIS : ARC progress + status (kiri) | foto kasir (kanan) -->
          <div class="wof2-row wof2-row3">
            <!-- KIRI : arc setengah lingkaran + persentase di tengah -->
            <div class="wof2-cell-l wof2-cell-arc">
              <div class="wof2-arc-block">
                <div class="wof2-arc">
                  <svg class="wof2-arc-svg" viewBox="0 0 200 110">
                    <defs>
                      <linearGradient id="wofArcGradD" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#006400" />
                        <stop offset="50%" stop-color="#32cd32" />
                        <stop offset="100%" stop-color="#a8ff78" />
                      </linearGradient>
                    </defs>
                    <path class="wof2-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />
                    <path
                      class="wof2-arc-fill"
                      d="M 10 100 A 90 90 0 0 1 190 100"
                      :style="{
                        strokeDasharray: arcLength,
                        strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                      }"
                    />
                  </svg>
                  <div class="wof2-arc-pct">{{ paymentPercent }}%</div>
                  <div class="wof2-arc-status">{{ models.status_display || '-' }}</div>
                </div>
                <div
                  v-if="models.status === 'cancel' && models.cancel_reason"
                  class="wof2-arc-cancel"
                >{{ models.cancel_reason }}</div>
              </div>
            </div>

            <!-- KANAN : foto kasir + role + nama -->
            <div class="wof2-cell-r">
              <div class="wof2-kasir">
                <div class="wof2-kasir-avatar">
                  <img :src="kasirPhoto" :alt="kasirName" @error="kasirPhotoError = true" />
                </div>
                <div class="wof2-kasir-info">
                  <span class="wof2-kasir-role">{{ kasirRoleName }}</span>
                  <span class="wof2-kasir-name">{{ kasirName }}</span>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <!-- ============================================================
         2. TAB BAR
    ============================================================ -->
    <div class="wof2-tab-bar">
      <button type="button" class="wof2-tab-btn" :class="{ 'is-active': activeTab === 'details' }" @click="activeTab = 'details'">
        Details
      </button>
      <button type="button" class="wof2-tab-btn" :class="{ 'is-active': activeTab === 'payment' }" @click="activeTab = 'payment'">
        Payment
      </button>
    </div>

    <!-- ============================================================
         3. TAB DETAILS : 4 baris (vehicle-pic, wo-info, issue, stooring)
    ============================================================ -->
    <div v-if="activeTab === 'details'" class="wof2-tab-panel wof2-tab-details">
      <!-- ===== SERVICE ADVISOR & FOREMAN ===== -->
      <div class="wof2-row-users">
        <div class="wof2-user-block">
          <div class="wof2-user-avatar">
            <img :src="serviceAdvisorPhoto" :alt="serviceAdvisorName" />
          </div>
          <div class="wof2-user-info">
            <span class="wof2-user-role">{{ serviceAdvisorRoleName }}</span>
            <span class="wof2-user-name">{{ serviceAdvisorName }}</span>
          </div>
        </div>

        <div class="wof2-user-block">
          <div class="wof2-user-avatar">
            <img :src="foremanPhoto" :alt="foremanName" />
          </div>
          <div class="wof2-user-info">
            <span class="wof2-user-role">{{ foremanRoleName }}</span>
            <span class="wof2-user-name">{{ foremanName }}</span>
          </div>
        </div>
      </div>

      <!-- Baris 1 : Vehicle Pic -->
      <div class="wof2-row-veh-mobile">
        <vehicle-pic :models="vehiclePicModels" @open-history="openVehicleHistoryModal" />
      </div>

      <!-- Baris 2 : WO Info (customer + note + insurance item) -->
      <div class="wo-info wof2-wo-info wof2-wo-info-mobile">
        <div class="info-5 wof2-info5">
          <div
            class="area-box area-box-info-5"
            :style="{ backgroundImage: 'url(' + cloudBackground + ')' }"
          >
            <div class="wo-info5-weather">
              <img :src="weatherIcon" alt="Weather" />
            </div>
            <div class="wo-info5-overlay"></div>
            <div class="wo-info5-content" v-if="factureCustomer && factureCustomer.name">
              <div class="wo-info5-customer">
                <div class="wo-info5-avatar">
                  <img src="/img/user.png" alt="Customer" />
                </div>
                <div class="wo-info5-nama">
                  <p class="wo-info5-name">{{ factureCustomer.name }}</p>
                  <p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ factureCustomer.phone }}</p>
                  <p class="wo-info5-line" style="white-space: wrap;"><i class="fa fa-user text-muted"></i> PIC : {{ picName }} | {{ picPhone }}</p>
                </div>
              </div>
              <div class="wo-info5-address">
                <i class="fa fa-map-marker text-danger"></i>
                <span>
                  {{ factureCustomer.address }}<br>
                  <template v-if="factureCustomer.city && factureCustomer.province">
                    {{ factureCustomer.city.name }} - {{ factureCustomer.province.name }}
                  </template>
                </span>
              </div>
            </div>
          </div>
        </div>

        <div class="wof2-note-block">
          <div class="wof2-note-row">
            <label class="wof2-note-label" title="Note">
              <img src="/img/icon/sticky_notes.png" alt="Note" class="wof2-note-icon" />
            </label>
            <p class="wof2-note-value">{{ models.note || "-" }}</p>
          </div>
          <div class="wof2-note-row">
            <label class="wof2-note-label" title="Insurance Item">
              <img src="/img/icon/box.png" alt="Insurance Item" class="wof2-note-icon" />
            </label>
            <div v-if="$store.state.permission.payment && models.status !== 'paid'" class="wof2-note-value wof2-note-value-input">
              <input type="text" v-model="models.insurance_item" @blur="updateNote" class="form-control wof2-note-input" placeholder="Insurance Item"/>
            </div>
            <p v-else class="wof2-note-value">{{ models.insurance_item || "-" }}</p>
          </div>
        </div>
      </div>

       <!-- Baris 3 : Issue Information (card list, samakan dengan WO mobile) -->
      <div class="wof2-row-issue mt-0">
        <div class="area-box wof2-area-issue">
          <h6 class="area-title">Issue Information</h6>
          <template
            v-if="
              models.work_order_detail
              && models.work_order_detail.complaints
              && models.work_order_detail.complaints.length > 0
            "
          >
            <div
              class="wo-r-card"
              v-for="(v, k) in models.work_order_detail.complaints"
              :key="'iss' + k"
            >
              <div class="wo-r-card-head">
                <b class="wo-r-card-title">{{ v.complaint }}</b>
                <span
                  :class="
                    'badge ' +
                    (v.status === 'done' ? 'badge-success' : 'badge-info')
                  "
                >
                  {{ v.status }}
                </span>
              </div>
            </div>
          </template>
          <div v-else class="wo-r-empty">No Data Available</div>
          <div class="wo-r-instr">
            <h6 class="area-title">Instruction</h6>
            <div class="wo-r-instr-text">{{ (models.work_order_detail && models.work_order_detail.instruction) || "-" }}</div>
          </div>
        </div>
      </div>

      <!-- Baris 4 : Stooring Information (hanya tipe Stooring) -->
      <div
        class="wof2-row-stooring"
        v-if="
          models.work_order_detail
          && models.work_order_detail.type === 'Stooring'
          && models.work_order_detail.stooring_detail
        "
      >
        <div class="area-box wof2-area-stooring">
          <h6 class="area-title">Stooring Information</h6>

          <div class="wof2-st-top">
            <div class="wof2-st-distance">
              {{ models.work_order_detail.stooring_detail.distance }} Km
            </div>

            <div class="wof2-st-track">
              <span class="wof2-st-node"></span>
              <div class="wof2-st-bar">
                <div class="wof2-st-bar-fill"></div>
              </div>
              <span
                class="fa fa-map-marker text-danger wof2-st-pin"
                :class="{ 'is-empty': !(models.work_order_detail.stooring_detail.maps) }"
                :title="
                  models.work_order_detail.stooring_detail.maps
                    ? 'Open Location'
                    : 'No maps link'
                "
                @click="openStooringMaps"
              ></span>
            </div>

            <div class="wof2-st-labels">
              <span class="wof2-st-label-time" title="Hour of Departure">
                <i class="fa fa-clock-o"></i>
                {{ models.work_order_detail.stooring_detail.hour_of_departure }}
              </span>
              <span class="wof2-st-label-loc" title="Location">
                {{ models.work_order_detail.stooring_detail.location }}
              </span>
            </div>
          </div>

          <div class="wof2-st-bottom">
            <div class="wof2-st-item text-muted">
              <div class="wof2-st-icon">
                <img v-if="stooringVisitIcon" :src="stooringVisitIcon" alt="Visit By" />
                <i v-else class="fa fa-truck"></i>
              </div>
              <div class="wof2-st-info">
                <p class="wof2-st-title">Visit By</p>
                <p class="wof2-st-value">
                  {{ models.work_order_detail.stooring_detail.visit_by }}
                </p>
              </div>
            </div>

            <div class="wof2-st-cost">
              <img class="wof2-st-cost-icon" src="/img/icon/money.png" alt="Stooring Est." title="Stooring Est." />
              <span>Est.</span>
              <strong>
                {{ models.work_order_detail.stooring_detail.estimation_cost | currency }}
              </strong>
            </div>
          </div>
        </div>
      </div>

      <!-- Baris 5 : Service Information (card list, samakan dengan WO mobile) -->
      <div class="wof2-row-service mt-0">
        <div class="area-box wof2-area-service">
          <h6 class="area-title">Service Information</h6>
          <template v-if="(models.services || []).length > 0">
            <div class="wo-r-card" v-for="(v, k) in models.services" :key="'svc'+k">
              <div class="wo-r-card-head">
                <div class="wo-r-card-title wof2-svc-head-title">
                  <template v-if="v.service_detail">
                    <b>{{ v.service_detail.code }}</b>
                    <div>{{ v.service_detail.service_name }}</div>
                    <div class="wo-r-sub" v-if="v.service_detail.other_name">{{ v.service_detail.other_name }}</div>
                    <div v-if="v.service_detail.other_information">{{ v.service_detail.other_information }}</div>
                    <div class="wo-r-sub" v-if="v.outcome_number">Outcome No: <b>{{ v.outcome_number }}</b></div>
                    <span class="text-muted" v-if="v.reason && v.reason.trim() !== ''"><b>Reason :</b> {{ v.reason }}</span>
                  </template>
                </div>
                <div class="wo-r-price wof2-svc-head-price" style="font-size: 12px; font-weight: 600;">{{ v.service_price | currency }}</div>
              </div>
              <div class="wo-r-card-foot" v-if="hasServiceDiscount && v.discount">
                <span>Discount</span>
                <div class="wo-r-price wo-r-price-under text-muted" style="font-size: 12px; font-weight: 300;">
                  <span v-if="v.discount_id" class="wof2-discount-link" @click="showDiscountDetail(v.discount_id)"><i class="fa fa-exclamation-circle"></i></span>
                  {{ v.discount | currency }}
                </div>
              </div>
              <div class="mt-2" style="border-top: dashed 1px;"></div>
              <div class="wo-r-card-foot">
                <span>Subtotal</span>
                <div class="wo-r-price wo-r-price-under" style="font-size: 16px;">{{ v.subtotal | currency }}</div>
              </div>
            </div>
          </template>
          <div v-else class="wo-r-empty">No Data Available</div>
          <div class="wof2-service-footer">
            <div class="wof2-service-footer-right">
              <div class="wof2-service-total">Total Service : <strong>{{ totalService | currency }}</strong></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Baris 6 : Parts Information (card list, samakan dengan WO mobile) -->
      <div class="wof2-row-parts mt-0">
        <div class="area-box wof2-area-parts">
          <h6 class="area-title">Parts Information</h6>
          <template v-if="(models.parts || []).length > 0">
            <div class="wo-r-card" v-for="(v, k) in models.parts" :key="'prt'+k">
              <div class="wo-r-card-head">
                <div class="wof2-part-cell">
                  <img v-if="v.part_detail && v.part_detail.photo" class="wof2-part-thumb" :src="v.part_detail.photo" alt="Part" />
                  <div class="wof2-part-info">
                    <b>{{ v.part_detail ? v.part_detail.barcode : '-' }}</b>
                    <div style="font-size: 12px;">{{ v.part_detail ? v.part_detail.part_name : '-' }}</div>
                  </div>
                </div>
              </div>
              <div class="wo-r-card-foot">
                <span>Qty : <b>{{ v.qty }}</b></span>
                <div class="wo-r-price wo-r-price-under" style="font-size: 12px; font-weight: 600;">{{ v.price | currency }}</div>
              </div>
              <div class="wo-r-card-foot" v-if="models.parts.some(p => p.discount && p.discount != 0)">
                <span>Discount</span>
                <div class="wo-r-price wo-r-price-under text-muted" style="font-size: 12px; font-weight: 300;">
                  <span v-if="v.discount_id" class="wof2-discount-link" @click="showDiscountDetail(v.discount_id)"><i class="fa fa-exclamation-circle"></i></span>
                  {{ v.discount | currency }}
                </div>
              </div>
              <div class="mt-2" style="border-top: dashed 1px;"></div>
              <div class="wo-r-card-foot">
                <span>Subtotal</span>
                <div class="wo-r-price wo-r-price-under" style="font-size: 16px;">{{ v.subtotal | currency }}</div>
              </div>
            </div>
          </template>
          <div v-else class="wo-r-empty">No Data Available</div>
          <div class="wof2-parts-footer">
            <div class="wof2-parts-footer-right">
              Total Parts : <strong>{{ totalParts | currency }}</strong>
            </div>
          </div>
        </div>
      </div>
    </div>

      <!-- 4. TAB PAYMENT : isi .wof2-col-right + payment area di bawah -->
    <div v-if="activeTab === 'payment'" class="wof2-tab-panel wof2-tab-payment">
      <div class="wof2-col-right">
        <!-- ============ AREA PAYMENT INFORMATION ============ -->
        <div class="area-box wof2-area wof2-area-payment">
          <!-- HEADER : Judul + Chevron toggle -->
          <div class="wof2-payment-header">
            <div class="wof2-payment-header-left">
              <span class="wof2-payment-title">Payment Information</span>
              <template v-if="showDepositInfo">
                <div class="text-success wof2-deposit-alert">
                  This customer has a deposits ! ! !<span v-if="depositCustName"> ({{ depositCustName }})</span>
                </div>
              </template>
            </div>
            <div class="wof2-payment-header-right">
              <button
                v-if="$store.state.permission.payment && models.status !== 'paid' && models.status !== 'cancel'"
                type="button"
                class="wof2-payment-plus"
                :aria-label="paymentAreaOpen ? 'Close Payment' : 'Add Payment'"
                @click.stop="paymentAreaOpen ? closePaymentArea() : openPaymentArea()"
              >
                <transition name="wof2-icon-swap" mode="out-in">
                  <i
                    :key="paymentAreaOpen ? 'close' : 'plus'"
                    class="fa"
                    :class="paymentAreaOpen ? 'fa-times text-danger' : 'fa-plus'"
                  ></i>
                </transition>
              </button>
              <button
                v-if="(payments || []).length > 0"
                type="button"
                class="wof2-payment-chevrpn"
                :class="{ 'is-open': paymentExpanded }"
                aria-label="Toggle Payment"
                @click.stop="togglePayment"
              >
                <i class="fa" :class="paymentExpanded ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
              </button>
            </div>
          </div>

          <!-- ISI CARD PAYMENT (muncul saat chevron terbuka) -->
          <div v-if="paymentExpanded" class="wof2-payment-content">
            <div v-if="(payments || []).length > 0" class="wof2-payment-list">
              <div v-for="(row, k) in payments" :key="k" class="wof2-payment-card">
  <!-- BARIS 1 : kiri = date (atas) + no (bawah) | kanan = kasir -->
  <div class="wof2-pay-row1">
    <div class="wof2-pay-row1-left">
      <div class="wof2-pay-date">{{ row.date | formatDate }}</div>
      <div class="wof2-pay-no">{{ row.no }}</div>
    </div>
    <div class="wof2-pay-kasir">
      <img class="wof2-kasir-sm" :src="kasirPhotoFor(row.kasir_detail)" :alt="row.kasir_detail ? row.kasir_detail.name : ''" @error="kasirPhotoError = true" />
      <span class="wof2-kasir-name-sm">{{ row.kasir_detail ? row.kasir_detail.name : '-' }}</span>
    </div>
  </div>

  <!-- BARIS 2 : kiri = center (icon+amount+method) | kanan = tombol receipt & eye -->
  <div class="wof2-pay-row2">
    <div class="wof2-pay-center">
      <img class="wof2-pay-icon" :src="paymentIcon(row.payment_method_detail)" :alt="paymentMethodName(row.payment_method_detail)" />
      <div class="wof2-pay-details">
        <div class="wof2-pay-amt">{{ row.payment_amount | currency }}</div>
        <div class="wof2-pay-method">{{ paymentMethodName(row.payment_method_detail) }}</div>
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
    <div class="wof2-pay-actions">
      <button
        v-if="row.receipt_url || row.receipt"
        type="button"
        class="wof2-view-payment"
        title="View Receipt"
        @click.stop="viewReceipt(row)"
      >
        <i class="fa fa-file"></i>
      </button>
      <span v-else class="wof2-pay-slot" aria-hidden="true"></span>
      <button type="button" class="wof2-view-payment" title="View Payment" @click.stop="viewPayment(row)">
        <i class="fa fa-eye"></i>
      </button>
    </div>
  </div>
</div>
            </div>
            <div v-else class="wof2-payment-empty">
              No Data Available
            </div>
          </div>
        </div>
        <!-- /AREA PAYMENT -->

        <!-- ===== AREA RINGKASAN TAGIHAN ===== -->
        <div class="area-box wof2-area wof2-area-summary">
          <h6 class="area-title">Subtotal</h6>
          <div class="wof2-summary-row"v-if="models.work_order_detail
            && models.work_order_detail.type === 'Stooring'
            && models.work_order_detail.stooring_detail"
          >
            <span class="wof2-summary-label">Stooring</span>
            <span class="wof2-summary-value text-right">{{ models.work_order_detail.stooring_detail.estimation_cost | currency }}</span>
          </div>
          <div class="wof2-summary-row">
            <span class="wof2-summary-label">Total Service</span>
            <span class="wof2-summary-value text-right">{{ totalService | currency }}</span>
          </div>
          <div class="wof2-summary-row">
            <span class="wof2-summary-label">Total Parts</span>
            <span class="wof2-summary-value text-right">{{ totalParts | currency }}</span>
          </div>
          <div class="wof2-summary-row wof2-summary-subtotal">
            <span class="wof2-summary-label">Subtotal</span>
            <span class="wof2-summary-value text-right">{{ models.subtotal | currency }}</span>
          </div>
        </div>

        <!-- ===== AREA DISKON ===== -->
        <div class="area-box wof2-area wof2-area-discount" v-if="hasAnyDiscount">
          <h6 class="area-title">Discount</h6>

          <!-- Special Discount -->
          <div class="wof2-disc-row" v-if="models.status === 'waiting_payment' || (models.special_discount && Number(models.special_discount) !== 0)">
            <span class="wof2-disc-label">Special Discount:</span>
            <div v-if="$store.state.permission.payment && models.status === 'waiting_payment'" class="wof2-disc-input-wrap">
              <money
                v-model="models.special_discount"
                @blur.native="updateSpecialDiscount"
                class="form-control text-right wof2-disc-input"
                :readonly="!specialDiscountUnlocked"
                :disabled="!specialDiscountUnlocked"
              />
              <div class="ml-2 d-flex align-items-center">
                <b-button
                  v-if="!specialDiscountUnlocked && !loadingSpecialDiscount && $store.state.permission.payment && models.status === 'waiting_payment'"
                  size="sm"
                  variant="link"
                  class="p-0"
                  @click="startSpecialDiscountLoading"
                >
                  <i class="fa fa-paper-plane"></i>
                </b-button>
              </div>
            </div>
            <p v-else class="wof2-disc-value text-right">{{ models.special_discount | currency }}</p>
          </div>
          <span v-if="loadingSpecialDiscount" class="d-flex align-items-center wof2-disc-loading-row">
            <i class="fa fa-spinner fa-spin mr-2"></i>
            <span style="font-size:13px;">{{ specialDiscountLoadingMessage }}</span>
          </span>

          <!-- Voucher Discount -->
          <div class="wof2-disc-row" v-if="models.voucher_discount && models.voucher_discount != 0">
            <span class="wof2-disc-label">Voucher Discount</span>
            <span class="wof2-disc-value text-right">{{ models.voucher_discount | currency }}</span>
          </div>

          <!-- Coupon Discount -->
          <div class="wof2-disc-row" v-if="models.coupon_discount && models.coupon_discount != 0">
            <span class="wof2-disc-label">Coupon Discount</span>
            <span class="wof2-disc-value text-right">{{ models.coupon_discount | currency }}</span>
          </div>

          <!-- Service Discount (tampil nilai saat bukan waiting_payment) -->
          <div class="wof2-disc-row" v-if="models.status !== 'waiting_payment' && models.service_discount && Number(models.service_discount) !== 0">
            <span class="wof2-disc-label">Service Discount</span>
            <span class="wof2-disc-value text-right">{{ models.service_discount | currency }}</span>
          </div>

          <!-- Service Discount Row -->
          <div class="wof2-disc-row wof2-disc-mt-2" v-if="models.status === 'waiting_payment'">
            <span style="color: var(--uki-text-secondary, #333);">
              {{ (models.branch && models.branch.service_note) ? models.branch.service_note : '-' }}
            </span>
            <p class="text-right">
              <b-form-checkbox
                v-model="showServiceDiscountRow"
                switch
                class=""
                :disabled="models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
              ></b-form-checkbox>
            </p>
          </div>

          <div v-if="showServiceDiscountRow && models.status === 'waiting_payment'" class="wof2-disc-row wof2-disc-align">
            <label class="wof2-disc-label">Service Discount</label>
            <div class="wof2-disc-input-wrap">
              <b-form-checkbox
                v-model="serviceDiscountSwitch"
                switch
                @change="onToggleServiceDiscount"
                :disabled="!showServiceDiscountRow || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
                class="ml-2"
              />
              <money
                v-model="serviceDiscountValue"
                :readonly="!serviceDiscountSwitch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
                :disabled="!serviceDiscountSwitch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
                @input="onInputServiceDiscount"
                @blur.native="onManualServiceDiscountInput(serviceDiscountValue)"
                class="form-control text-right mb-2 wof2-disc-input"
              />
            </div>
          </div>
        </div>

        <!-- ===== AREA PAJAK ===== -->
        <div class="area-box wof2-area wof2-area-tax" v-if="hasAnyTax">
          <h6 class="area-title">Tax</h6>

          <!-- PPh 21 -->
          <div class="wof2-disc-row" v-if="[2,3,4,8,9].includes(Number(models.customer_type_id || (models.customer && models.customer.customer_type_id))) && (models.status === 'waiting_payment' || (models.pph21 && models.pph21 != 0))">
            <label class="wof2-disc-label">PPh 21</label>
            <div class="wof2-disc-input-wrap">
              <b-form-checkbox
                v-model="pph21Switch"
                switch
                @change="onTogglePph21"
                :disabled="models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
                class="ml-2"
              />
              <money
                v-model="pph21Value"
                :readonly="!pph21Switch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
                :disabled="!pph21Switch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
                @blur.native="onManualPph21Input(pph21Value)"
                class="form-control text-right mb-2 wof2-disc-input"
              />
            </div>
          </div>
          <small v-if="models.pph21 && models.pph21 != 0" class="text-danger wof2-disc-note">always check the results</small>

          <!-- Tax -->
          <div class="wof2-disc-row" v-if="models.tax && models.tax != 0">
            <span class="wof2-disc-label">Tax</span>
            <span class="wof2-disc-value text-right">{{ models.tax | currency }}</span>
          </div>

          <!-- Materai -->
          <div class="wof2-disc-row" v-if="models.materai && models.materai != 0">
            <span class="wof2-disc-label">Materai</span>
            <span class="wof2-disc-value text-right">{{ models.materai | currency }}</span>
          </div>
        </div>

        <!-- ===== AREA GRAND TOTAL ===== -->
        <div class="area-box wof2-area wof2-area-grand-total" style="background: var(--uki-brand);">
          <!-- <h6 class="area-title">Grand Total</h6> -->
          <div class="wof2-grand-total-row">
            <span class="wof2-grand-total-label">Grand Total</span>
            <span class="wof2-grand-total-value text-right">{{ models.grand_total | currency }}</span>
          </div>
        </div>

        <!-- ===== AREA RINGKASAN PEMBAYARAN ===== -->
        <div class="area-box wof2-area wof2-area-payment-summary">
          <h6 class="area-title">Summary</h6>
          <div class="wof2-pay-summary-row">
            <span class="wof2-pay-summary-label">Total Payment</span>
            <span class="wof2-pay-summary-value text-right">{{ models.total_payment | currency }}</span>
          </div>
          <div class="wof2-pay-summary-row">
            <span class="wof2-pay-summary-label">Payment Remaining</span>
            <span class="wof2-pay-summary-value text-right">{{ models.payment_remaining | currency }}</span>
          </div>
        </div>

        <!-- AREA BERIKUTNYA (baris 2-6) : MENYUSUL -->
      </div>


      <!-- Payment form muncul di bawah col-right dengan slide vertikal -->
      <transition name="wof2-slide-vertical">
        <div v-if="paymentAreaOpen" class="wof2-payment-area">
          <div class="area-box wof2-area">
              <div class="wof2-payment-area-header">
                <span class="wof2-payment-title">{{ paymentViewMode ? 'View Payment' : 'Payment' }}</span>
                <!-- <button type="button" class="wof2-payment-chevrpn" aria-label="Close Payment" @click="closePaymentArea">
                  <i class="fa fa-times"></i>
                </button> -->
              </div>
              <div class="wof2-payment-area-body">
                <ResponseAlert ref="response" />

                <form class="form-horizontal" @submit.prevent="paymentViewMode ? null : addPayment()">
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
                  <b-modal id="wof2AtmTransferModal" size="lg" hide-footer hide-header centered modal-class="wof2-atm-modal-mobile">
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
                      <!-- <span class="wof2-pm-name">{{ v.name }}</span> -->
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
                  <select v-model="paymentForm.wallet_id" required class="form-control" :disabled="paymentViewMode">
                    <option :value="0">Select Wallet</option>
                    <option v-for="(v, i) in masters.wallets" :value="v.id" :key="i">
                      {{ v.name }}
                    </option>
                  </select>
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
                    <button
                      type="button"
                      @click="printReceipt"
                      class="btn btn-dark-blue pull-right"
                    >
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

    <!-- ============================================================
         4. MODAL Vehicle History
    ============================================================ -->
    <b-modal id="WofVehicleHistoryModal" size="xl" hide-footer hide-header>
      <b-card class="position-relative">
        <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('WofVehicleHistoryModal')"></i>
        <h5 class="my-4 form-subtitle">Vehicle History</h5>
        <ReportUnitService
          v-if="vehicleNumber"
          :vehicleNumber="vehicleNumber"
          :fromViewWo="true"
          @close="$bvModal.hide('WofVehicleHistoryModal')"
        />
      </b-card>
    </b-modal>

  </div>
</template>

<script>
import wofView2 from './view2-mixin.js';
import FabSpeedDial from '@/components/fab_speed_dial.vue';

export default {
  name: 'ViewWofMobile',
  mixins: [wofView2],
  components: {
    FabSpeedDial,
  },
  data() {
    return {
      activeTab: 'details',
    };
  },
  methods: {
    openPaymentArea() {
      this.activeTab = 'payment';
      wofView2.methods.openPaymentArea.call(this);
    },
    openViewPaymentArea(row) {
      this.activeTab = 'payment';
      wofView2.methods.openViewPaymentArea.call(this, row);
    },
  },
};
</script>

<style scoped>
.view-wof-mobile {
  /* ============================================================
     KNOB BLOCK (MOBILE) — wof2-subcol-l & wof2-subcol-r
     ============================================================ */

  /* --- subcols (mobile: ditumpuk vertikal) --- */
  --wof2-subcol-gap: 10px;

  /* --- subcol kiri : isi & font (adjustable) --- */
  --wof2-subcol-l-font: inherit;
  --wof2-subcol-l-cell-l-font: inherit;
  --wof2-subcol-l-cell-r-font: inherit;
  --wof2-no-size: 13px;
  --wof2-no-pad: 6px 12px;
  --wof2-wo-no-size: 12px;
  --wof2-wo-type-size: 11px;
  --wof2-date-size: 12px;
  --wof2-subcol-l-gap: 10px;
  --wof2-subcol-l-area-pad: 10px 12px;
  --wof2-subcol-l-row-gap: 4px;

  /* --- subcol kanan : isi & font (adjustable) --- */
  --wof2-subcol-r-font: inherit;
  --wof2-subcol-r-cell-l-font: inherit;
  --wof2-subcol-r-cell-r-font: inherit;
  --wof2-arc-pct-size: 22px;
  --wof2-arc-status-size: 11px;
  --wof2-arc-cancel-size: 10px;
  --wof2-kasir-avatar: 38px;
  --wof2-kasir-role-size: 10px;
  --wof2-kasir-name-size: 13px;
  --wof2-subcol-r-gap: 10px;
  --wof2-subcol-r-area-pad: 10px 12px;
  --wof2-subcol-r-cell-gap: 10px;         /* jarak horizontal antara cell-l (arc) & cell-r (kasir) */
  --wof2-subcol-r-row-gap: 4px;           /* row-gap saat wrap */
  --wof2-kasir-gap: 4px;                  /* jarak vertikal antar avatar, role, nama */
  --wof2-kasir-align: center;             /* perataan kasir: flex-start / center / flex-end */

  /* --- subcol kanan : posisi cell (arc <-> kasir) adjustable --- */
  --wof2-subcol-r-cell-l-grow: 1;         /* bobot lebar cell-l (arc) */
  --wof2-subcol-r-cell-l-pad: 0px;        /* padding dalam cell-l (arc) */
  --wof2-subcol-r-cell-r-pad: 0px;        /* padding dalam cell-r (kasir) */
  --wof2-subcol-r-cell-l-justify: center; /* perataan arc dalam cell-l: flex-start / center / flex-end / space-between */

  /* --- existing mobile vars --- */
  --wof2-arc-w: 130px;
  --wof2-info5-min: 180px;
  --wof2-info5-avatar: 58px;
  --wof2-info5-name-size: 13px;
  --wof2-info5-line-size: 11px;
  --wof2-info5-address-size: 10px;
  --wof2-issue-min: 160px;
  --wof2-service-maxh: 260px;
  --wof2-parts-maxh: 260px;
  --wof2-table-font: 12px;

  /* --- payment card columns (mobile) --- */
  --wof2-pay-col-date: 80px;     /* KNOB: lebar kolom tanggal di payment card */
  --wof2-pay-col-no: 100px;      /* KNOB: lebar kolom no payment di payment card */
  --wof2-pay-col-kasir: 95px;    /* KNOB: lebar kolom kasir di payment card */

  /* Service Information : lebar kolom head (persentase) */
  --wof2-svc-head-title-w: 72%;
  --wof2-svc-head-price-w: 24%;

  /* --- Tab Payment : font-size (adjustable, tanpa slide-vertical) --- */
  --wof2-tabpay-payment-title-size: 14px;     /* judul "Payment Information" */
  --wof2-tabpay-deposit-alert-size: 10px;     /* alert deposit */
  --wof2-tabpay-pay-date-size: 12px;          /* tanggal payment card */
  --wof2-tabpay-pay-no-size: 12px;            /* no payment */
  --wof2-tabpay-pay-amt-size: 12px;           /* amount payment card */
  --wof2-tabpay-pay-method-size: 10px;        /* metode payment */
  --wof2-tabpay-kasir-name-size: 10px;        /* nama kasir payment card */
  --wof2-tabpay-empty-size: 13px;             /* empty state */
  --wof2-tabpay-area-title-size: 14px;        /* judul area (Subtotal/Discount/Tax/Summary) */
  --wof2-tabpay-summary-row-size: 13px;       /* baris summary */
  --wof2-tabpay-disc-row-size: 13px;          /* baris diskon/pajak */
  --wof2-tabpay-disc-note-size: 13px;         /* catatan pajak */
  --wof2-tabpay-grand-total-size: 14px;       /* label grand total */
  --wof2-tabpay-grand-total-value-size: 18px; /* nilai grand total */
  --wof2-tabpay-pay-summary-row-size: 13px;   /* baris payment summary */

  /* --- payment card rows (mobile, 2 baris) --- */
  --wof2-pay-m-row-gap: 8px;          /* jarak antar baris 1 & 2 */
  --wof2-pay-m-row1-left: 1fr;        /* lebar kolom kiri baris 1 (date+no) */
  --wof2-pay-m-row1-right: auto;      /* lebar kolom kanan baris 1 (kasir) */
  --wof2-pay-m-row1-gap: 8px;         /* gap kolom baris 1 */
  --wof2-pay-m-row2-left: 1fr;        /* lebar kolom kiri baris 2 (center) */
  --wof2-pay-m-row2-right: auto;      /* lebar kolom kanan baris 2 (actions) */
  --wof2-pay-m-row2-gap: 8px;         /* gap kolom baris 2 */
  --wof2-pay-m-actions-gap: 6px;      /* gap antar tombol di kanan baris 2 */
}

/* ============================================================
   SUBCOLS (mobile: ditumpuk vertikal)
   ============================================================ */
.view-wof-mobile .wof2-subcols {
  flex-direction: column;
  gap: var(--wof2-subcol-gap, 10px);
}

.view-wof-mobile .wof2-subcol-l,
.view-wof-mobile .wof2-subcol-r {
  flex: 1 1 auto;
  width: 100%;
}

/* ============================================================
   SUBCOL KIRI : isi & font adjustable
   ============================================================ */
.view-wof-mobile .wof2-subcol-l {
  font-size: var(--wof2-subcol-l-font, inherit);
  gap: var(--wof2-subcol-l-gap, 10px);
}
.view-wof-mobile .wof2-subcol-l .wof2-area {
  padding: var(--wof2-subcol-l-area-pad, 10px 12px);
}
.view-wof-mobile .wof2-subcol-l .wof2-row {
  row-gap: var(--wof2-subcol-l-row-gap, 4px);
}
.view-wof-mobile .wof2-subcol-l .wof2-cell-l {
  font-size: var(--wof2-subcol-l-cell-l-font, inherit);
}
.view-wof-mobile .wof2-subcol-l .wof2-cell-r {
  font-size: var(--wof2-subcol-l-cell-r-font, inherit);
}
.view-wof-mobile .wof2-subcol-l .wof2-no {
  font-size: var(--wof2-no-size, 14px);
  padding: var(--wof2-no-pad, 6px 12px);
}
.view-wof-mobile .wof2-subcol-l .wof2-wo-no {
  font-size: var(--wof2-wo-no-size, 14px);
}
.view-wof-mobile .wof2-subcol-l .wof2-wo-type {
  font-size: var(--wof2-wo-type-size, 11px);
}
.view-wof-mobile .wof2-subcol-l .wof2-date {
  font-size: var(--wof2-date-size, 12px);
}

/* ============================================================
   SUBCOL KANAN : isi & font adjustable
   ============================================================ */
.view-wof-mobile .wof2-subcol-r {
  font-size: var(--wof2-subcol-r-font, inherit);
  gap: var(--wof2-subcol-r-gap, 10px);
}
.view-wof-mobile .wof2-subcol-r .wof2-area {
  padding: var(--wof2-subcol-r-area-pad, 10px 12px);
}
.view-wof-mobile .wof2-subcol-r .wof2-row {
  gap: var(--wof2-subcol-r-cell-gap, 10px);
  row-gap: var(--wof2-subcol-r-row-gap, 4px);
}
.view-wof-mobile .wof2-subcol-r .wof2-cell-l {
  font-size: var(--wof2-subcol-r-cell-l-font, inherit);
}
.view-wof-mobile .wof2-subcol-r .wof2-cell-r {
  font-size: var(--wof2-subcol-r-cell-r-font, inherit);
}
.view-wof-mobile .wof2-subcol-r .wof2-arc-pct {
  font-size: var(--wof2-arc-pct-size, 22px);
}
.view-wof-mobile .wof2-subcol-r .wof2-arc-status {
  font-size: var(--wof2-arc-status-size, 11px);
}
.view-wof-mobile .wof2-subcol-r .wof2-arc-cancel {
  font-size: var(--wof2-arc-cancel-size, 10px);
}
.view-wof-mobile .wof2-subcol-r .wof2-kasir-avatar img {
  width: var(--wof2-kasir-avatar, 44px);
  height: var(--wof2-kasir-avatar, 44px);
}
.view-wof-mobile .wof2-subcol-r .wof2-kasir-role {
  font-size: var(--wof2-kasir-role-size, 10px);
}
.view-wof-mobile .wof2-subcol-r .wof2-kasir-name {
  font-size: var(--wof2-kasir-name-size, 13px);
}

/* ============================================================
   SUBCOL KANAN : posisi cell (arc <-> kasir)
   Mobile: arc di KIRI, kasir di KANAN (sama seperti tablet)
   ============================================================ */
.view-wof-mobile .wof2-subcol-r .wof2-row3 .wof2-cell-l {
  order: 1;
  flex: var(--wof2-subcol-r-cell-l-grow, 1) 1 0;
  padding: var(--wof2-subcol-r-cell-l-pad, 0px);
  justify-content: var(--wof2-subcol-r-cell-l-justify, center);
}
.view-wof-mobile .wof2-subcol-r .wof2-row3 .wof2-cell-r {
  order: 2;
  padding: var(--wof2-subcol-r-cell-r-pad, 0px);
  align-items: var(--wof2-kasir-align, center);
}

/* ============================================================
   KASIR : vertikal (Avatar / role / nama) — sama seperti tablet
   ============================================================ */
.view-wof-mobile .wof2-subcol-r .wof2-kasir {
  flex-direction: column;
  gap: var(--wof2-kasir-gap, 4px);
  align-items: var(--wof2-kasir-align, center);
  text-align: center;
}
.view-wof-mobile .wof2-subcol-r .wof2-kasir-info {
  align-items: var(--wof2-kasir-align, center);
  text-align: center;
}

/* ============================================================
   row-veh (mobile): vehicle-pic & wo-info sejajar (lebih kecil)
   ============================================================ */
.view-wof-mobile .wo-row-up.wof2-row-veh {
  flex-wrap: nowrap;
  gap: 0;
}
.view-wof-mobile .wo-row-up.wof2-row-veh .wo-vehicle-pic {
  width: 40%;
  flex: 0 0 40%;
}
.view-wof-mobile .wo-row-up.wof2-row-veh .wo-info.wof2-wo-info {
  width: 60%;
  flex: 1 1 60%;
}
.view-wof-mobile .vehicle-pic {
  --veh-img-h: 90px;
  --veh-card-h: 220px;
}

.view-wof-mobile .wo-info5-content {
  left: 10px;
  right: 10px;
  bottom: 2px;
  gap: 4px;
}

/* ============================================================
   TAB BAR (mobile)
   ============================================================ */
.view-wof-mobile .wof2-tab-bar {
  display: flex;
  gap: 8px;
  margin: 0px 0;
}
.view-wof-mobile .wof2-tab-btn {
  flex: 1 1 0;
  padding: 8px 10px;
  border: none;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.6);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  font-weight: 600;
  cursor: pointer;
}
.view-wof-mobile .wof2-tab-btn.is-active {
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
}

.view-wof-mobile .wo-info5-weather {
  top: 8px;
  right: 8px;
}

.view-wof-mobile .wo-info5-weather img {
  width: 34px;
  height: 34px;
}

/* ============================================================
   col-right full width (mobile)
   disable sticky agar payment area di bawah tidak tertutup
   ============================================================ */
.view-wof-mobile .wof2-col-right {
  position: static;
  top: auto;
  width: 100%;
  max-width: 100%;
}

/* ============================================================
   TAB DETAILS (mobile) : 4 baris stacked (full width)
   ============================================================ */
.view-wof-mobile .wof2-tab-details {
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 10px);
  /* margin-top: var(--wof2-area-gap, 10px); */
  min-width: 0;
}

/* Baris 1 : vehicle-pic full width */
.view-wof-mobile .wof2-row-veh-mobile {
  width: 100%;
  min-width: 0;
}
.view-wof-mobile .wof2-row-veh-mobile .wo-vehicle-pic {
  width: 100%;
  min-width: 0;
  padding: 0;
  height: auto;
}
.view-wof-mobile .wof2-row-veh-mobile .vehicle-pic {
  --veh-img-h: 160px;
  --veh-card-h: 320px;
}

/* Baris 2 : wo-info full width (customer card + note) */
.view-wof-mobile .wof2-wo-info-mobile {
  width: 100%;
  max-width: 100%;          /* override .wo-info global max-width:65% */
  padding: 0;               /* override .wo-info global padding-left:6px */
  min-width: 0;
  justify-content: flex-start;
  gap: var(--wof2-area-gap, 10px);
}

/* customer card (info-5) full width + tinggi tetap (mobile tidak pakai flex-basis) */
.view-wof-mobile .wof2-wo-info-mobile .info-5,
.view-wof-mobile .wof2-wo-info-mobile .wof2-info5 {
  width: 100%;
  max-width: 100%;
  flex: 0 0 auto;
  min-width: 0;
  min-height: var(--wof2-info5-min, 180px);
  height: var(--wof2-info5-min, 180px);
}

/* issue & stooring sudah full width via shared; pastikan gap konsisten */
.view-wof-mobile .wof2-tab-details .wof2-row-issue,
.view-wof-mobile .wof2-tab-details .wof2-row-stooring,
.view-wof-mobile .wof2-tab-details .wof2-row-service,
.view-wof-mobile .wof2-tab-details .wof2-row-parts {
  width: 100%;
  min-width: 0;
}

/* ============================================================
   ISSUE & STOORING : samakan tampilan dengan WO mobile (<=540px)
   ============================================================ */
.view-wof-mobile .wof2-row-issue .area-box.wof2-area-issue,
.view-wof-mobile .wof2-row-stooring .area-box.wof2-area-stooring,
.view-wof-mobile .wof2-row-service .area-box.wof2-area-service,
.view-wof-mobile .wof2-row-parts .area-box.wof2-area-parts {
  padding: 12px;
  min-height: 0;
}

.view-wof-mobile .wof2-row-issue .area-title,
.view-wof-mobile .wof2-row-stooring .area-title,
.view-wof-mobile .wof2-row-service .area-title,
.view-wof-mobile .wof2-row-parts .area-title {
  font-size: 15px;
  margin: 0 0 6px 0;
  padding-bottom: 4px;
}

.view-wof-mobile .wo-r-card {
  box-shadow: 0 3px 10px var(--uki-focus, rgba(31, 38, 135, 0.06));
}

.view-wof-mobile .wof2-row-service .wo-r-card-head {
  align-items: flex-start;
  gap: 8px;
}

.view-wof-mobile .wof2-row-service .wo-r-card-head .wof2-svc-head-title {
  flex: 0 0 var(--wof2-svc-head-title-w, 72%);
  max-width: var(--wof2-svc-head-title-w, 72%);
  min-width: 0;
}

.view-wof-mobile .wof2-row-service .wo-r-card-head .wof2-svc-head-price {
  flex: 0 0 var(--wof2-svc-head-price-w, 24%);
  max-width: var(--wof2-svc-head-price-w, 24%);
  text-align: center;
  white-space: nowrap;
  align-self: center;
}

/* Stooring: samakan dengan WO mobile (track gap 2px, icon visit 28px, icon biaya 16px, nilai 16px) */
.view-wof-mobile .wof2-row-stooring .wof2-area-stooring {
  --wof2-st-track-gap: 2px;
}
.view-wof-mobile .wof2-row-stooring .wof2-st-icon img {
  width: 28px;
  height: 28px;
}
.view-wof-mobile .wof2-row-stooring .wof2-st-cost {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
}
.view-wof-mobile .wof2-row-stooring .wof2-st-cost-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  flex: 0 0 auto;
}
.view-wof-mobile .wof2-row-stooring .wof2-st-cost strong {
  font-size: 16px;
}

.view-wof-mobile .wof2-tab-payment {
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 10px);
}

/* ============================================================
   TRANSISI SLIDE VERTIKAL
   ============================================================ */
.wof2-slide-vertical-enter-active,
.wof2-slide-vertical-leave-active {
  transition: transform 0.35s ease, opacity 0.35s ease;
}

.wof2-slide-vertical-enter {
  transform: translateY(-24px);
  opacity: 0;
}

.wof2-slide-vertical-enter-to {
  transform: translateY(0);
  opacity: 1;
}

.wof2-slide-vertical-leave {
  transform: translateY(0);
  opacity: 1;
}

.wof2-slide-vertical-leave-to {
  transform: translateY(-24px);
  opacity: 0;
}

.view-wof-mobile .wof2-payment-area {
  position: relative;
  z-index: 2;
}

.wof2-atm-modal-mobile {
  --wof2-atm-modal-maxw: 400px;   /* KNOB: lebar modal ATM mobile */
}
.wof2-atm-modal-mobile .modal-dialog {
  max-width: var(--wof2-atm-modal-maxw) !important;
}

/* ====== MODAL ATM (mobile) : skala kartu --xl agar pas (KNOB) ====== */
.wof2-atm-modal-mobile .wof2-atm-card.wof2-atm-card--xl {
  --wof2-atm-maxw: 320px;         /* KNOB */
  --wof2-atm-h: 185px;            /* KNOB */
  --wof2-atm-radius: 16px;
  --wof2-atm-pad: 12px;
  --wof2-atm-logo-h: 44px;
  --wof2-atm-spinner-size: 24px;
  --wof2-atm-spinner-thickness: 3px;
  --wof2-atm-bank-size: 12px;
  --wof2-atm-acct-size: 22px;
  --wof2-atm-name-size: 14px;
  --wof2-atm-chip-h: 32px;
  --wof2-atm-gap: 8px;
  margin: 0 auto 12px auto;
}

.wof2-atm-modal-mobile .wof2-transfer-amount b {
  font-size: 1.2rem;   /* KNOB */
}

/* ============================================================
   TAB PAYMENT : font-size adjustable (mobile, tanpa slide-vertical)
   Dibatasi ke .wof2-col-right agar form payment tidak ikut berubah.
   ============================================================ */
.view-wof-mobile .wof2-col-right .wof2-payment-title {
  font-size: var(--wof2-tabpay-payment-title-size, 18px);
}
.view-wof-mobile .wof2-col-right .wof2-deposit-alert {
  font-size: var(--wof2-tabpay-deposit-alert-size, 13px);
}
.view-wof-mobile .wof2-col-right .wof2-pay-date {
  font-size: var(--wof2-tabpay-pay-date-size, 13px);
}
.view-wof-mobile .wof2-col-right .wof2-pay-no {
  font-size: var(--wof2-tabpay-pay-no-size, 13px);
}
.view-wof-mobile .wof2-col-right .wof2-pay-center .wof2-pay-amt {
  font-size: var(--wof2-tabpay-pay-amt-size, 13px);
}
.view-wof-mobile .wof2-col-right .wof2-pay-center .wof2-pay-method {
  font-size: var(--wof2-tabpay-pay-method-size, 11px);
}
.view-wof-mobile .wof2-col-right .wof2-kasir-name-sm {
  font-size: var(--wof2-tabpay-kasir-name-size, 12px);
}
.view-wof-mobile .wof2-col-right .wof2-payment-empty {
  font-size: var(--wof2-tabpay-empty-size, 13px);
}
.view-wof-mobile .wof2-col-right .area-title {
  font-size: var(--wof2-tabpay-area-title-size, 18px);
}
.view-wof-mobile .wof2-col-right .wof2-summary-row {
  font-size: var(--wof2-tabpay-summary-row-size, 16px);
}
.view-wof-mobile .wof2-col-right .wof2-disc-row {
  font-size: var(--wof2-tabpay-disc-row-size, 16px);
}
.view-wof-mobile .wof2-col-right .wof2-disc-note {
  font-size: var(--wof2-tabpay-disc-note-size, 13px);
}
.view-wof-mobile .wof2-col-right .wof2-grand-total-row {
  font-size: var(--wof2-tabpay-grand-total-size, 16px);
}
.view-wof-mobile .wof2-col-right .wof2-grand-total-value {
  font-size: var(--wof2-tabpay-grand-total-value-size, 20px);
}
.view-wof-mobile .wof2-col-right .wof2-pay-summary-row {
  font-size: var(--wof2-tabpay-pay-summary-row-size, 16px);
}

.view-wof-mobile .wof2-payment-card {
  gap: var(--wof2-pay-m-row-gap, 6px);
}

.view-wof-mobile .wof2-pay-row1 {
  display: grid;
  grid-template-columns: var(--wof2-pay-m-row1-left, 1fr) var(--wof2-pay-m-row1-right, auto);
  align-items: center;
  gap: var(--wof2-pay-m-row1-gap, 8px);
  min-width: 0;
}

.view-wof-mobile .wof2-pay-row1-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 2px;
  min-width: 0;
}

.view-wof-mobile .wof2-pay-row2 {
  display: grid;
  grid-template-columns: var(--wof2-pay-m-row2-left, 1fr) var(--wof2-pay-m-row2-right, auto);
  align-items: center;
  gap: var(--wof2-pay-m-row2-gap, 8px);
  min-width: 0;
}

.view-wof-mobile .wof2-pay-actions {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: var(--wof2-pay-m-actions-gap, 6px);
  flex: 0 0 auto;
}

/* wof2-pay-kasir: photo di atas, nama di bawah */
.view-wof-mobile .wof2-pay-kasir {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 2px;
  flex: 0 0 auto;
}

/* ====== ATM card in-form (mobile) : knob isi komponen ====== */
.view-wof-mobile .wof2-atm-card {
  --wof2-atm-maxw: 280px;          /* KNOB: lebar maks kartu in-form */
  --wof2-atm-h: 160px;             /* KNOB: tinggi kartu */
  --wof2-atm-radius: 14px;         /* KNOB: sudut membulat */
  --wof2-atm-pad: 12px;            /* KNOB: padding dalam kartu */
  --wof2-atm-logo-h: 34px;         /* KNOB: tinggi logo cabang */
  --wof2-atm-spinner-size: 26px;   /* KNOB: diameter spinner */
  --wof2-atm-spinner-thickness: 3px;
  --wof2-atm-bank-size: 12px;      /* KNOB: font bank */
  --wof2-atm-acct-size: 18px;      /* KNOB: font nomor rekening */
  --wof2-atm-name-size: 12px;      /* KNOB: font nama */
  --wof2-atm-chip-h: 28px;         /* KNOB: tinggi chip */
  --wof2-atm-gap: 6px;             /* KNOB: jarak antar elemen */
}

/* ====== PAYMENT METHOD CARDS (mobile only) : berbaris ke bawah, icon kanan nama ====== */
.view-wof-mobile .wof2-pm-grid {
  
  flex-wrap: nowrap;
}

.view-wof-mobile .wof2-pm-card {
  flex: 1 1 auto;
  width: 35px;
  min-width: 0;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 12px 14px;
  height: 35px;
}

.view-wof-mobile .wof2-pm-icon {
  order: 1;
  flex: 0 0 auto;
  width: 20px;
  height: 20px;
}

.view-wof-mobile .wof2-pm-name {
  order: 0;
  flex: 1 1 auto;
  min-width: 0;
  text-align: left;
}

/* Service Advisor & Foreman (mobile, independen) */
.view-wof-mobile .wof2-row-users {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: var(--wof2-users-gap, 10px);
}

.view-wof-mobile .wof2-user-block {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: var(--wof2-user-gap, 8px);
    flex: 1 1 0;
    min-width: 0;
}

.view-wof-mobile .wof2-user-avatar img {
    width: var(--wof2-user-avatar, 28px);
    height: var(--wof2-user-avatar, 28px);
    border-radius: 50%;
    object-fit: cover;
    display: block;
    background: rgba(255, 255, 255, 0.6);
    border: 2px solid #ffffff;
    box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.15);
}

.view-wof-mobile .wof2-user-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    min-width: 0;
    text-align: left;
}

.view-wof-mobile .wof2-user-role {
    font-size: var(--wof2-user-role-size, 8px);
    font-weight: 500;
    color: #888;
    line-height: 1.2;
}

.view-wof-mobile .wof2-user-name {
    font-size: var(--wof2-user-name-size, 10px);
    font-weight: 700;
    line-height: 1.3;
    overflow-wrap: break-word;
    word-break: break-word;
}
</style>