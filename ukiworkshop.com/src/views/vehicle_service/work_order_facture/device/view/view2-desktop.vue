<template>
  <div class="view-wof-2">
    <!-- ============================================================
         DESKTOP (>= 1033px) — mode lihat WORK ORDER FACTURE
         2 KOLOM : kiri 55% | kanan 45% (menyusul)
         DI DALAM KOLOM KIRI ada 2 AREA berdampingan :
           - AREA kiri  = FACTURE INFORMATION (baris 1 + baris 2)
           - AREA kanan = ARC progress + foto kasir (role & nama)
    ============================================================= -->
    <div class="wof2-cols">

      <!-- ==================== KOLOM KIRI : 55% ==================== -->
      <div class="wof2-col-left">
        <!-- ===== 2 AREA BERDAMPINGAN : kiri | kanan (selalu tampil) ===== -->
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
                  <p class="wof2-wo-type">{{ (models.work_order_detail && models.work_order_detail.type) || '-' }}</p>
                </div>
              </div>

              <!-- BARIS 2 : Tanggal facture (kiri) | Expired (kanan) -->
              <div class="wof2-row">
                <div class="wof2-cell-l wof2-date">Date : {{ models.date | formatDate }}</div>
                <div class="wof2-cell-r wof2-date">Expired Date : {{ models.expired_at | formatDate }}</div>
              </div>

            </div>
            <!-- AREA BERIKUTNYA DI SUB KOLOM KIRI : MENYUSUL -->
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
                        <!-- TRACK (abu, penuh) -->
                        <path
                          class="wof2-arc-track"
                          d="M 10 100 A 90 90 0 0 1 190 100"
                        />
                        <!-- ISI (hijau, mengikuti persentase bayar) -->
                        <path
                          class="wof2-arc-fill"
                          d="M 10 100 A 90 90 0 0 1 190 100"
                          :style="{
                            strokeDasharray: arcLength,
                            strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                          }"
                        />
                      </svg>
                      <!-- PERSENTASE : tepat di tengah setengah lingkaran -->
                      <div class="wof2-arc-pct">{{ paymentPercent }}%</div>
                      <!-- STATUS : DI DALAM arc, rata bawah di bawah persentase -->
                      <div class="wof2-arc-status">{{ models.status_display || '-' }}</div>
                    </div>
                    <!-- ALASAN CANCEL : tetap di bawah arc (di luar) -->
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
                      <img
                        :src="kasirPhoto"
                        :alt="kasirName"
                        @error="kasirPhotoError = true"
                      />
                    </div>
                    <div class="wof2-kasir-info">
                      <span class="wof2-kasir-role">{{ kasirRoleName }}</span>
                      <span class="wof2-kasir-name">{{ kasirName }}</span>
                    </div>
                  </div>
                </div>
              </div>

            </div>
            <!-- AREA BERIKUTNYA DI SUB KOLOM KANAN : MENYUSUL -->
          </div>

        </div>
        <!-- /2 area berdampingan -->

        <transition name="wof2-fade-slide" mode="out-in">
          <div v-if="!paymentAreaOpen" key="main" class="wof2-col-left-main">
        <!-- ===== BARIS BARU : VEHICLE PIC (kiri) + CUSTOMER/PIC info-5 (kanan) ===== -->
        <!-- rangka .wo-row-up dipakai ulang dari WO : vehicle 40% | info 60% -->
        <div class="wo-row-up wof2-row-veh">
          <vehicle-pic :models="vehiclePicModels" @open-history="openVehicleHistoryModal" />

          <div class="wo-info wof2-wo-info">
            <!-- ATAS : area kosong -> judul (mengisi sisa ruang di atas info-5) -->
            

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
                      <p class="wo-info5-line"><i class="fa fa-user text-muted"></i> PIC : {{ picName }} | {{ picPhone }}</p>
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
                  <input type="text" v-model="models.insurance_item" @blur="updateNote" class="form-control wof2-note-input"/>
                </div>
                <p v-else class="wof2-note-value">{{ models.insurance_item || "-" }}</p>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== BARIS BARU : ISSUE INFORMATION (di bawah wof2-row-veh) ===== -->
        <div class="wof2-row-issue">
          <div class="area-box wof2-area-issue">
            <h6 class="area-title">Issue Information</h6>
            <div class="wof2-issue-scroll">
              <table class="table b-table table-striped wof2-issue-table">
                <thead>
                  <tr>
                    <th width="65%">Issue</th>
                    <th width="35%">Status</th>
                  </tr>
                </thead>
                <tbody>
                  <template
                    v-if="
                      models.work_order_detail
                      && models.work_order_detail.complaints
                      && models.work_order_detail.complaints.length > 0
                    "
                  >
                    <tr v-for="(v, k) in models.work_order_detail.complaints" :key="k">
                      <td>{{ v.complaint }}</td>
                      <td>
                        <span
                          :class="
                            'badge ' +
                            (v.status === 'done' ? 'badge-success' : 'badge-info')
                          "
                        >
                          {{ v.status }}
                        </span>
                      </td>
                    </tr>
                  </template>
                  <tr v-else>
                    <td colspan="2" align="center">No Data Available</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="wof2-issue-instruction" v-if="models.work_order_detail.instruction">
              <h6 class="area-title">Instruction</h6>
              <div class="wof2-issue-instr-text">{{models.work_order_detail.instruction || "-"}}</div>
            </div>
          </div>
        </div>

        <!-- ===== STOORING INFORMATION (hanya tipe Stooring) ===== -->
        <div class="wof2-row-stooring"
             v-if="models.work_order_detail
                     && models.work_order_detail.type === 'Stooring'
                     && models.work_order_detail.stooring_detail">
          <div class="area-box wof2-area-stooring">
            <h6 class="area-title">Stooring Information</h6>

            <!-- BARIS ATAS : jarak tempuh + progress bar -->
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
                  <i class="fa fa-clock-o"></i> start :
                  {{ models.work_order_detail.stooring_detail.hour_of_departure }}
                </span>
                <span class="wof2-st-label-loc" title="Location">
                  {{ models.work_order_detail.stooring_detail.location }}
                </span>
              </div>
            </div>

            <!-- BARIS BAWAH : Visit By + Stooring Est. -->
            <div class="wof2-st-bottom">
              <div class="wof2-st-item">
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
                <i class="fa fa-money mr-1"></i>
                <span>Stooring Est.</span>
                <strong>
                  {{ models.work_order_detail.stooring_detail.estimation_cost | currency }}
                </strong>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== SERVICE INFORMATION ===== -->
        <div class="wof2-row-service">
          <div class="area-box wof2-area-service">
            <h6 class="area-title">Service Information</h6>
            <div class="wof2-service-scroll">
              <table class="table b-table table-striped wof2-service-table">
                <thead>
                  <tr>
                    <th width="35%">Service</th>
                    <th class="text-right" width="20%">Price</th>
                    <th v-if="hasServiceDiscount" class="text-right" width="15%">Discount</th>
                    <th class="text-right" width="20%">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <template v-if="(models.services || []).length > 0">
                    <template v-for="(v, k) in models.services">
                      <tr :key="k">
                        <td>
                          <template v-if="v.service_detail">
                            <p class="m-0 fw-700">{{ v.service_detail.code }}</p>
                            <p class="m-0 fw-500">{{ v.service_detail.service_name }}</p>
                            {{ v.service_detail.other_information }}
                            <div class="wof2-muted-small">{{ v.service_detail.other_name }}</div>
                            <!-- <i class="fa fa-clock-o mr-1"></i>
                            <b>{{ v.service_detail.service_time }} Hours</b> -->
                            <div v-if="v.outcome_number" class="wof2-muted-small">
                              Outcome No: <b>{{ v.outcome_number }}</b>
                            </div>
                            <span class="text-muted mt-2" v-if="v.reason && v.reason.trim() !== ''">
                              <b><br>Reason price under database :</b><br>{{ v.reason }}
                            </span>
                          </template>
                        </td>
                        <td class="text-right">{{ v.service_price | currency }}</td>
                        <td v-if="hasServiceDiscount" class="text-right">
                          {{ v.discount | currency }}
                          <span
                            v-if="v.discount_id"
                            class="wof2-discount-link"
                            @click="showDiscountDetail(v.discount_id)"
                          >
                            <i class="fa fa-exclamation-circle"></i>
                          </span>
                        </td>
                        <td class="text-right">{{ v.subtotal | currency }}</td>
                      </tr>
                      <!-- <tr :key="'note' + k" class="wof2-advice-row">
                        <td colspan="4" class="no-border py-0">
                          <img class="wof2-advice-icon" src="/img/icon/sticky_notes.png" alt="Note" />
                          : {{ v.advice || "-" }}
                        </td>
                      </tr> -->
                    </template>
                  </template>
                  <tr v-else>
                    <td colspan="4" align="center">No Data Available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- ===== PARTS INFORMATION ===== -->
        <div class="wof2-row-parts">
          <div class="area-box wof2-area-parts">
            <h6 class="area-title">Parts Information</h6>
            <div class="wof2-parts-scroll">
              <table class="table b-table table-striped wof2-parts-table">
                <thead>
                  <tr>
                    <th class="text-left" width="39%">Part</th>
                    <th class="text-right" width="10%">Qty</th>
                    <th class="text-right" width="13%">Price</th>
                    <th v-if="models.parts.some(p => p.discount && p.discount != 0)" class="text-right" width="15%">Discount</th>
                    <th class="text-right" width="13%">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <template v-if="(models.parts || []).length > 0">
                    <tr v-for="(v, k) in models.parts" :key="k">
                      <td>
                        <div class="wof2-part-cell">
                          <img
                            v-if="v.part_detail && v.part_detail.photo"
                            class="wof2-part-thumb"
                            :src="v.part_detail.photo"
                            alt="Part"
                          />
                          <div class="wof2-part-info">
                            <p class="m-0 fw-700">{{ v.part_detail ? v.part_detail.barcode : '-' }}</p>
                            <p class="m-0">{{ v.part_detail ? v.part_detail.part_name : '-' }}</p>
                          </div>
                        </div>
                      </td>
                      <td align="right">{{ v.qty }}</td>
                      <td align="right">{{ v.price | currency }}</td>
                      <td v-if="models.parts.some(p => p.discount && p.discount != 0)" align="right">
											  {{ v.discount | currency }}
											  <span v-if="v.discount_id" style="cursor:pointer;color:#e67e22;margin-left:4px;"
        									  	@click="showDiscountDetail(v.discount_id)">
    									  	<i class="fa fa-exclamation-circle"></i>
  										  </span>
										  </td>
                      <td align="right">{{ v.subtotal | currency }}</td>
                    </tr>
                  </template>
                  <tr v-else>
                    <td colspan="4" align="center">No Data Available</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- AREA LAIN (full width) DI KOLOM KIRI : MENYUSUL -->
         
          </div>
          <div v-else key="payment" class="wof2-payment-area">
            <div class="area-box wof2-area">
              <div class="wof2-payment-area-header">
                <span class="wof2-payment-title">{{ paymentViewMode ? 'View Payment' : 'Payment' }}</span>
                <!-- <button type="button" class="wof2-payment-chevrpn" aria-label="Close Payment" @click="closePaymentArea">
                  <i class="fa fa-times"></i>
                </button> -->
              </div>
              <div class="wof2-payment-area-body">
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
      <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view" @click.stop>View</a>
    </label>
  </div>
</div>
          <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view">View</a>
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
      <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view" @click.stop>View</a>
    </label>
  </div>
</div>
          <a v-if="paymentForm.receipt_url" :href="paymentForm.receipt_url" target="_blank" class="wof2-pay-upload-view">View</a>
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
        <i class="fa fa-arrow-left mr-2"></i>
        Back
      </button>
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

        <!-- MODAL : Vehicle History (lokal di file ini, pola WO) -->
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
      <!-- /kiri 55% -->

      <!-- ==================== KOLOM KANAN : 45% ==================== -->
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
                <!-- BARIS ATAS : Tanggal | No | Icon+Amount+Metode | Foto+Nama | Eye -->
                <div class="wof2-payment-row">
                    <div class="wof2-pay-date">{{ row.date | formatDate }}</div>
                    <div class="wof2-pay-no">{{ row.no }}</div>
                    <div class="wof2-pay-center">
                      <img class="wof2-pay-icon" :src="paymentIcon(row.payment_method_detail)" :alt="paymentMethodName(row.payment_method_detail)" />
                      <div class="wof2-pay-details">
                        <div class="wof2-pay-amt">{{ row.payment_amount | currency }}</div>
                        <div class="wof2-pay-method">{{ paymentMethodName(row.payment_method_detail) }}</div>
                        <!-- DETAIL DEPOSIT (kode 05) -->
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
                    <div class="wof2-pay-kasir">
                      <img class="wof2-kasir-sm" :src="kasirPhotoFor(row.kasir_detail)" :alt="row.kasir_detail ? row.kasir_detail.name : ''" @error="kasirPhotoError = true" />
                      <span class="wof2-kasir-name-sm">{{ row.kasir_detail ? row.kasir_detail.name : '-' }}</span>
                    </div>
                    <button type="button" class="wof2-view-payment" title="View Payment" @click="viewPayment(row)">
                      <i class="fa fa-eye"></i>
                    </button>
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
      <!-- /kanan 45% -->

    </div>
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';
import ReportUnitService from '@/views/report/unit_service/index.vue';
import api from '@/utils/api.js';
import moment from 'moment';
import ResponseAlert from '@/components/response_alert';

export default {
  name: 'ViewWofDesktop',
  components: {
    VehiclePic,
    ReportUnitService,
    ResponseAlert,
  },
  props: {
    models: { type: Object, default: () => ({}) },
    roles: { type: Array, default: () => [] },
    payments: { type: Array, default: () => [] },
    showDepositInfo: { type: Boolean, default: false },
    depositCustName: { type: String, default: '' },
  },
  data() {
    return {
      kasirPhotoError: false,   // photo error -> fallback male/female.jpeg
      paymentExpanded: false,
      depositNumbers: {},
      // State untuk interaksi diskon dan pajak (sama seperti view.vue)
      specialDiscountUnlocked: false,
      loadingSpecialDiscount: false,
      specialDiscountLoadingMessage: '',
      maxSpecialDiscount: 0,
      pph21Switch: false,
      pph21Manual: false,
      pph21Value: 0,
      serviceDiscountSwitch: false,
      serviceDiscountValue: 0,
      serviceDiscountNote: '',
      showServiceDiscountRow: false,
      paymentAreaOpen: false,
      paymentViewMode: false,
      paymentForm: {
        date: '',
        work_order_id: null,
        work_order_facture_id: null,
        customer_id: null,
        payment_amount: 0,
        payment_method: {},
        payment_method_id: '',
        payment_detail: {},
        wallet_id: 0,
        receipt: '',
        receipt_url: '',
        customer_deposit_id: '',
      },
      masters: {
        payment_methods: [],
        wallets: [],
        customer_deposits: [],
      },
      selectedDeposit: null,
      userBranchId: this.$cookies.get('branchId'),
    };
  },
  watch: {
    'models.pph21_active': {
      handler(val) {
        this.pph21Switch = !!val;
        if (val) {
          this.pph21Value = this.models.pph21;
        } else {
          this.pph21Value = 0;
        }
      },
      immediate: true
    },
  },
  created() {
    this.showServiceDiscountRow = !!this.models.service_discount_active;
  },
  mounted() {
    const host = document.querySelector('.app-body');
    if (host) host.classList.add('wof2-sticky-host');
  },
  beforeDestroy() {
    const host = document.querySelector('.app-body');
    if (host) host.classList.remove('wof2-sticky-host');
  },
  computed: {
    kasir() {
      return this.models.kasir_detail || {};
    },
    kasirName() {
      return this.kasir.name || '-';
    },
    // photo kasir ; kalau kosong/error -> ikut gender (pola dashboard.vue)
    kasirPhoto() {
      if (this.kasir.gender === 'L' || this.kasir.gender === 'Male') {
        return '/img/avatars/male.jpeg';
      }
      return '/img/avatars/female.jpeg';
    },
    // role_id (snapshot user) -> nama role dari master role
    kasirRoleName() {
      const found = (this.roles || []).find(
        r => Number(r.id) === Number(this.kasir.role_id)
      );
      return found ? found.name : '-';
    },
    // persentase bayar = total_payment / grand_total (0 s/d 100, dibulatkan)
    paymentPercent() {
      const total = Number(this.models.grand_total) || 0;
      const paid = Number(this.models.total_payment) || 0;
      if (total <= 0) return 0;
      return Math.min(100, Math.max(0, Math.round((paid / total) * 100)));
    },
    // keliling setengah lingkaran r=90  ->  pi * 90
    arcLength() {
      return Math.PI * 90;
    },
    vehiclePicModels() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return {
        vehicle_detail: wod.vehicle_detail || {},
        odometer_in: wod.odometer_in,
      };
    },
    // ---- CUSTOMER info-5 : relasi milik Facture, fallback ke snapshot WO ----
    factureCustomer() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return this.models.customer || wod.customer_detail || {};
    },
    // ---- PIC : kolom work_orders, adanya di dalam work_order_detail ----
    picName() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.pic_name || '-';
    },
    picPhone() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.pic_phone || '-';
    },
    vehicleNumber() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return (wod.vehicle_detail && wod.vehicle_detail.vehicle_number) || '';
    },
    // ---- BACKGROUND AWAN + ICON CUACA (salinan view2-mixin.js WO) ----
    cloudBackground() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/cloud/morning.png';
      else if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
      else if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
      else return '/img/cloud/night.png';
    },
    weatherIcon() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/icon/cloud.png';
      else if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
      else return '/img/icon/cloudy_night.png';
    },
    stooringVisitIcon() {
      const sd =
        this.models.work_order_detail &&
        this.models.work_order_detail.stooring_detail
          ? this.models.work_order_detail.stooring_detail
          : null;

      const visit = (sd && sd.visit_by) ? String(sd.visit_by).toLowerCase() : '';

      if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
      if (visit === 'car')        return '/img/icon/van.png';
      if (visit === 'towing')     return '/img/icon/towing.png';

      return null;   // fallback: template akan pakai <i class="fa fa-truck">
    },

    // ---- CEK ADAKA DISKON PADA SERVICE ----
    hasServiceDiscount() {
      return (this.models.services || []).some(
        s => s.discount && Number(s.discount) !== 0
      );
    },

    // ---- CEK ADAKA DISKON PADA PARTS ----
    hasPartDiscount() {
      return (this.models.parts || []).some(
        p => p.discount && Number(p.discount) !== 0
      );
    },
    // ---- TOTAL SERVICE (jumlah semua subtotal service) ----
    totalService() {
      return (this.models.services || []).reduce(
        (sum, s) => sum + Number(s.subtotal || 0),
        0
      );
    },

    // ---- TOTAL PARTS (jumlah semua subtotal parts) ----
    totalParts() {
      return (this.models.parts || []).reduce(
        (sum, p) => sum + Number(p.subtotal || 0),
        0
      );
    },
    hasAnyDiscount() {
      const m = this.models || {};
      if (m.status === 'waiting_payment') return true; // toggle tetap bisa diakses
      let any = false;
      if (m.voucher_discount && Number(m.voucher_discount) !== 0) any = true;
      if (m.coupon_discount && Number(m.coupon_discount) !== 0) any = true;
      if (m.service_discount && Number(m.service_discount) !== 0) any = true;
      if (m.special_discount && Number(m.special_discount) !== 0) any = true;
      return any;
    },
    hasAnyTax() {
      const m = this.models || {};
      const custType = Number(m.customer_type_id || (m.customer && m.customer.customer_type_id));
      const pphEligible = [2, 3, 4, 8, 9].includes(custType);
      if (m.status === 'waiting_payment' && pphEligible) return true; // toggle PPh 21 bisa diakses
      let any = false;
      if (pphEligible && m.pph21 && Number(m.pph21) !== 0) any = true;
      if (m.tax && Number(m.tax) !== 0) any = true;
      if (m.materai && Number(m.materai) !== 0) any = true;
      return any;
    },
    selectedWallet() {
  const id = this.paymentForm.wallet_id;
  if (!id && id !== 0) return null;
  return (this.masters.wallets || []).find(
    w => String(w.id) === String(id)
  ) || null;
},
branchSidebarLogoUrl() {
  const branch = (this.models && this.models.branch) || {};
  const logo = branch.sidebar_logo;
  if (!logo) return null;
  let baseUrl = process.env.VUE_APP_API || '';
  baseUrl = baseUrl.replace(/\/api\/v1\/?$/, '');
  return `${baseUrl}/img/sidebar_logo/${logo}`;
},
  },
  methods: {
    openVehicleHistoryModal() {
      this.$bvModal.show('WofVehicleHistoryModal');
    },
    openStooringMaps() {
      const stooring =
        this.models &&
        this.models.work_order_detail &&
        this.models.work_order_detail.stooring_detail
          ? this.models.work_order_detail.stooring_detail
          : null;
      const maps = stooring ? stooring.maps : null;
      if (maps) window.open(maps);
    },
    showDiscountDetail(id) {
      if (this.$parent && typeof this.$parent.showDiscountDetail === 'function') {
        this.$parent.showDiscountDetail(id);
      }
    },
    viewPayment(row) {
      this.openViewPaymentArea(row);
    },
    kasirPhotoFor(kasir) {
      if (!kasir) {
        return '/img/avatars/male.jpeg';
      }
      const g = String(kasir.gender || '');
      if (g === 'L' || g === 'Male') return kasir.photo || '/img/avatars/male.jpeg';
      return kasir.photo || '/img/avatars/female.jpeg';
    },
    togglePayment() {
        this.paymentExpanded = !this.paymentExpanded;
        console.log('Payment expanded:', this.paymentExpanded); // <-- hapus baris ini setelah berhasil
    },
    paymentIcon(pm) {
      const map = {
        '01': '/img/icon/money.png',
        '02': '/img/icon/transfer.png',
        '03': '/img/icon/edc.png',
        '04': '/img/icon/credit.png',
        '05': '/img/icon/deposit.png',
        '06': '/img/icon/point.png',
      };
      if (!pm || !pm.code) return '/img/icon/money.png';
      const c = String(pm.code).padStart(2, '0');
      return map[c] || '/img/icon/money.png';
    },
    paymentMethodName(pm) {
      if (!pm) return '-';
      return pm.name || '-';
    },
    fetchDepositNumber(depositId) {
      if (!depositId) return;
      if (this.depositNumbers[depositId]) return; // sudah di-load
      try {
        this.$axios.get(`/customer-deposit/${depositId}`)
          .then(res => {
            this.$set(this.depositNumbers, depositId, res.data.data.no);
          })
          .catch(() => {
            this.$set(this.depositNumbers, depositId, '-');
          });
      } catch (e) {
        this.$set(this.depositNumbers, depositId, '-');
      }
    },
    updateSpecialDiscount() {
      const _ = this;
      if (_.maxSpecialDiscount && Number(_.models.special_discount) > Number(_.maxSpecialDiscount)) {
        _.models.special_discount = _.maxSpecialDiscount;
      }
      if (_.models.special_discount == 0) {
        _.specialDiscountUnlocked = false;
      }
      _.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
        special_discount: _.models.special_discount,
      })
      .then(() => {
        _.getById ? _.getById() : null;
      });
    },

    async startSpecialDiscountLoading() {
      const _ = this;
      _.loadingSpecialDiscount = true;
      _.specialDiscountLoadingMessage = "ask to management programs. . .";
      setTimeout(() => {
        _.specialDiscountLoadingMessage = "system trying to calculate this facture. . .";
        setTimeout(() => {
          _.specialDiscountLoadingMessage = "looking into the possibility of giving a discount. . .";
          setTimeout(() => {
            _.specialDiscountLoadingMessage = "waiting for calculate discount. . .";
            setTimeout(async () => {
              await _.unlockAndCalculateSpecialDiscount();
              _.loadingSpecialDiscount = false;
              _.specialDiscountLoadingMessage = '';
            }, 5000);
          }, 3000);
        }, 3000);
      }, 4000);
    },

    async unlockAndCalculateSpecialDiscount() {
      const _ = this;
      try {
        const res = await _.$axios.post(`${api.wo_facture}/calculate-special-discount/${_.$route.params.id}`);
        const maxDiscount = res.data.data.special_discount;
        _.models.special_discount = maxDiscount;
        _.specialDiscountUnlocked = true;
        _.maxSpecialDiscount = maxDiscount;
        await _.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
          special_discount: maxDiscount,
        });
        if (_.getById) _.getById();
      } catch (e) {
        if (_.$refs.response) {
          _.$refs.response.setResponse('Failed to calculate special discount', 'danger');
        }
      }
    },

    async updatePph21() {
      const _ = this;
      await _.$axios.post(`${api.wo_facture}/update-pph21/${_.$route.params.id}`, {
        pph21: _.pph21Value,
        pph21_active: _.pph21Switch,
      });
      // Refresh models dari backend agar models.pph21 ter-update
      // dan note "always check the results" muncul (paritas dengan view.vue)
      if (this.$parent && typeof this.$parent.getById === 'function') {
        await this.$parent.getById();
      }
    },

    onTogglePph21(val) {
      this.pph21Switch = val;
      if (val) {
        const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        const coupon = Number(this.models.coupon_discount || 0);
        this.pph21Value = Math.round(0.025 * (subtotalService - coupon));
        // tampilkan note segera (refresh backend tetap dilakukan di updatePph21)
        this.models.pph21 = this.pph21Value;
      } else {
        this.pph21Value = 0;
        this.models.pph21 = 0;
      }
      this.updatePph21();
    },

    onManualPph21Input(val) {
      this.pph21Value = val;
      this.updatePph21();
    },

    async updateServiceDiscount() {
      const _ = this;
      await _.$axios.post(`${api.wo_facture}/update-service-discount/${_.$route.params.id}`, {
        service_discount: _.serviceDiscountValue,
        service_discount_active: _.serviceDiscountSwitch,
      });
      if (_.getById) _.getById();
    },

    onToggleServiceDiscount(val) {
      this.serviceDiscountSwitch = val;
      if (val) {
        const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        const coupon = Number(this.models.coupon_discount || 0);
        const afterCoupon = subtotalService - coupon;
        const percentage = this.models.branch && this.models.branch.service_discount_percentage
          ? Number(this.models.branch.service_discount_percentage)
          : 0;
        if (afterCoupon < 200000) {
          this.serviceDiscountValue = 5000;
        } else {
          this.serviceDiscountValue = Math.round(percentage / 100 * afterCoupon);
        }
      } else {
        this.serviceDiscountValue = 0;
      }
      this.updateServiceDiscount();
    },

    onManualServiceDiscountInput(val) {
      const max = this.getMaxServiceDiscount();
      if (Number(val) > max) {
        this.serviceDiscountValue = max;
      } else {
        this.serviceDiscountValue = val;
      }
      this.updateServiceDiscount();
    },

    onInputServiceDiscount(val) {
      const max = this.getMaxServiceDiscount();
      if (Number(val) > max) {
        this.serviceDiscountValue = max;
      } else {
        this.serviceDiscountValue = val;
      }
    },

    getMaxServiceDiscount() {
      const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
      const coupon = Number(this.models.coupon_discount || 0);
      const afterCoupon = subtotalService - coupon;
      const percentage = this.models.branch && this.models.branch.service_discount_percentage
        ? Number(this.models.branch.service_discount_percentage)
        : 0;
      if (afterCoupon < 200000) {
        return 5000;
      } else {
        return Math.round(percentage / 100 * afterCoupon);
      }
    },
    updateNote() {
      const _ = this;
      _.$axios.post(`${api.wo_facture}/update_note/${_.$route.params.id}`, {
        insurance_item: _.models.insurance_item,
      }).then(() => {
        if (this.$parent && typeof this.$parent.getById === 'function') {
          this.$parent.getById();
        }
      }).catch((e) => {
        if (this.$refs && this.$refs.response) {
          this.$refs.response.setResponse('Failed to update note', 'danger');
        }
      });
    },
    openPaymentArea() {
  this.paymentAreaOpen = true;
  this.paymentViewMode = false;
  this.resetPaymentForm();
  this.paymentForm = {
    date: moment().format('YYYY-MM-DD'),
    work_order_id: this.models.work_order_id,
    work_order_facture_id: Number(this.models.id) || Number(this.$route.params.id) || null,
    customer_id: this.models.customer ? this.models.customer.id : null,
    payment_amount: this.models.payment_remaining,
    payment_method: {},
    payment_method_id: '',
    payment_detail: {},
    wallet_id: 0,
    receipt: '',
    receipt_url: '',
    customer_deposit_id: '',
  };
  this.getPaymentMethods();
},
openViewPaymentArea(row) {
  this.paymentAreaOpen = true;
  this.paymentViewMode = true;
  this.resetPaymentForm();
  this.paymentForm = {
    date: row.date ? moment(row.date).format('YYYY-MM-DD') : '',
    work_order_id: row.work_order_id || this.models.work_order_id,
    work_order_facture_id: row.work_order_facture_id || Number(this.models.id) || Number(this.$route.params.id) || null,
    customer_id: row.customer_id || (this.models.customer ? this.models.customer.id : null),
    payment_amount: row.payment_amount,
    payment_method: row.payment_method_detail || {},
    payment_method_id: row.payment_method_id || (row.payment_method_detail && row.payment_method_detail.id) || '',
    payment_detail: row.payment_detail || {},
    wallet_id: row.wallet_id || 0,
    receipt: row.receipt || '',
    receipt_url: row.receipt_url || row.receipt || '',
    customer_deposit_id: row.customer_deposit_id || '',
  };
  this.getPaymentMethods();
  const code = (this.paymentForm.payment_method && this.paymentForm.payment_method.code) || '';
  if (code === '05') {
    this.getCustomerDeposits();
  }
  if (code === '01' || code === '02' || code === '03' || code === '04') {
    this.getWallets();
  }
},

closePaymentArea() {
  this.paymentAreaOpen = false;
  this.paymentViewMode = false;
  this.resetPaymentForm();
},

resetPaymentForm() {
  this.paymentForm = {
    date: '',
    work_order_id: null,
    work_order_facture_id: null,
    customer_id: null,
    payment_amount: 0,
    payment_method: {},
    payment_method_id: '',
    payment_detail: {},
    wallet_id: 0,
    receipt: '',
    receipt_url: '',
    customer_deposit_id: '',
  };
  this.selectedDeposit = null;
  this.masters = {
    payment_methods: [],
    wallets: [],
    customer_deposits: [],
  };
},
openReceipt() {
  if (this.paymentForm.receipt_url) {
    window.open(this.paymentForm.receipt_url, '_blank');
  }
},

getPaymentMethods() {
  const _ = this;
  _.$axios
    .get(`${api.payment_method}`, {
      params: {
        status: 'active',
        orderby: 'code',
        sort: 'asc',
      }
    })
    .then(res => _.masters.payment_methods = res.data.data.data);
},

getWallets() {
  const _ = this;
  _.$axios
    .get(`${api.wallet}`, {
      params: {
        branch_id: this.$cookies.get('branchId'),
        type: _.paymentForm.payment_method.code === '01' ? 'cash' : 'cashless',
        status: 'active',
        orderby: 'id',
        sort: 'asc',
      }
    })
    .then(res => _.masters.wallets = res.data.data.data);
},

setPaymentMethod() {
  this.paymentForm.payment_method_id = this.paymentForm.payment_method.id;
  this.paymentForm.wallet_id = 0;
  if (this.paymentForm.payment_method.code === '05') {
    this.getCustomerDeposits();
  }
  this.getWallets();
},
selectPaymentMethod(v) {
  this.paymentForm.payment_method = v;
  this.setPaymentMethod();
},

getCustomerDeposits() {
  const _ = this;
  _.$axios
    .get('customer-deposit/available', {
      params: { customer_id: _.paymentForm.customer_id || (_.models.customer && _.models.customer.id) }
    })
    .then(res => {
      _.masters.customer_deposits = res.data.data;
      if (_.paymentViewMode && _.paymentForm.customer_deposit_id) {
        _.selectedDeposit = _.masters.customer_deposits.find(
          d => String(d.id) === String(_.paymentForm.customer_deposit_id)
        ) || null;
      }
    });
},

onSelectDeposit() {
  this.selectedDeposit = this.masters.customer_deposits.find(
    d => d.id == this.paymentForm.customer_deposit_id
  ) || null;
},

uploadFile(event) {
  const _ = this;
  const file = event.target.files[0];
  _.FormData = new FormData();
  _.FormData.append('file', file);
  _.FormData.append('menu', 'work_order_facture_payment');
  _.FormData.append('branch_id', this.$cookies.get('branchId'));

  if (_.paymentForm.receipt) {
    const oldFileName = _.paymentForm.receipt.replace(/^.*\/storage\//, '');
    _.FormData.append('old_file', oldFileName);
  }

  _.$axios
    .post('upload', _.FormData)
    .then((resp) => {
      _.paymentForm.receipt = resp.data.data.file;
      _.paymentForm.receipt_url = resp.data.data.url;
    });
},

async addPayment() {
  const _ = this;

  if (
    _.paymentForm.payment_method.code === '05' &&
    _.selectedDeposit &&
    String(_.selectedDeposit.branch_id) !== String(_.userBranchId)
  ) {
    const branchName = _.selectedDeposit.branch && _.selectedDeposit.branch.name
      ? _.selectedDeposit.branch.name
      : '-';

    const confirmed = await this.$dialog.confirm(
      `This deposit from <b>${branchName}</b>.<br>Are you sure to use this?`,
      {
        html: true,
        okText: 'Yes',
        cancelText: 'No'
      }
    ).catch(() => false);

    if (!confirmed) return;
  }

  if (
    _.paymentForm.payment_method.code !== '01' &&
    _.paymentForm.payment_method.code !== '05' &&
    _.paymentForm.payment_method.code !== '06' &&
    _.paymentForm.payment_detail.receipt == ''
  ) {
    alert('Receipt is required');
    return;
  }

  _.$axios
    .post(api.wo_facture_payment, _.paymentForm)
    .then(() => {
      _.$emit('getById');
      _.closePaymentArea();
      if (_.$refs.response) {
        _.$refs.response.setResponse('Payment saved successfully', 'success');
      }
    })
    .catch(error => {
      if (_.$refs.response) {
        _.$refs.response.setResponse(error.response.data.message, 'danger');
      }
    });
},
formatAccountNumber(val) {
      if (!val) return '-';
      const s = String(val).replace(/\s+/g, '');
      const grouped = s.match(/.{1,4}/g);
      return grouped ? grouped.join(' ') : s;
    },
  },
};
</script>

<style scoped>
/* =============================================================
   DESKTOP WORK ORDER FACTURE — KHUSUS halaman ini (root .view-wof-2)
   Layout 2 kolom (kiri 60% | kanan 40%) + AREA 1 Facture Info.
   Semua nilai pakai variabel/knob supaya gampang di-adjust.
   ============================================================= */
.view-wof-2 {
  width: 100%;
  box-sizing: border-box;

  /* ---------- KNOB : lebar 2 kolom ---------- */
  --wof2-left-w: 58%;
  --wof2-right-w: 40%;
  --wof2-col-gap: 12px;        /* jarak antar kolom */
  --wof2-area-gap: 10px;       /* jarak antar area (di kolom) */
  --wof2-area-pad: 12px 14px;  /* padding dalam area-box */
  /* ---------- KNOB : 2 area berdampingan di kolom kiri ---------- */
  --wof2-subcol-l-grow: 1;     /* bobot lebar area kiri  */
  --wof2-subcol-r-grow: 1;     /* bobot lebar area kanan */

  /* ---------- KNOB : ARC ---------- */
  --wof2-arc-w: 150px;         /* lebar arc (tinggi ikut rasio viewBox) */
  --wof2-arc-track-w: 14px;    /* tebal garis arc */
  --wof2-arc-track-bg: rgba(185, 77, 31, 0.15);
  --wof2-arc-pct-size: 24px;   /* ukuran tulisan persen */
  --wof2-arc-status-size: 12px;

  /* ---------- KNOB : foto kasir ---------- */
  --wof2-kasir-avatar: 56px;   /* diameter foto kasir */
  --wof2-info5-pct: 73;        /* porsi tinggi info-5 thd kolom wo-info (SATUAN: angka 0-100, tanpa %). Area judul otomatis = 100 - nilai ini */
  --wof2-info5-min: 220px;     /* pengaman: info-5 tidak boleh lebih pendek dari ini */

  /* ---------- KNOB : Issue Information (baris baru di bawah vehicle) ---------- */
  --wof2-issue-min: 220px;      /* tinggi minimum area issue */
  --wof2-issue-maxh: none;      /* batas tinggi maks (contoh: 400px) untuk scroll internal */
  --wof2-issue-gap: 12px;       /* jarak elemen di dalam area issue */

  /* ---------- KNOB : Stooring ---------- */
  --wof2-st-track-gap: 18px;       /* jarak progress bar dari kiri & kanan */
  --wof2-st-bar-height: 6px;       /* tebal bar progress */
  --wof2-st-progress: 100%;         /* panjang isi bar (0-100%) */

  /* ---------- KNOB : Service & Parts ---------- */
  --wof2-service-maxh: 400px;      /* batas tinggi tabel service sebelum scroll */
  --wof2-parts-maxh: 400px;        /* batas tinggi tabel parts sebelum scroll */

  --wof2-note-font-size: 12px;   /* KNOB: ukuran font Note & Insurance Item */

  /* ---------- KNOB : sticky kolom kanan ---------- */
  --wof2-right-sticky-top: 100px;  /* jarak dari atas viewport saat kolom kanan sticky (ubah untuk adjust) */
}

/* ----- KERANGKA 2 KOLOM ----- */
.wof2-cols {
  display: flex;
  flex-direction: row;
  align-items: flex-start;   /* kolom independen, tidak saling stretch */
  gap: var(--wof2-col-gap, 12px);
  width: 100%;
  box-sizing: border-box;
}
.wof2-col-left {
  width: var(--wof2-left-w, 60%);
  min-width: 0;
  display: flex;
  flex-direction: column;
  align-self: flex-start;                    /* jangan ikut stretch kolom kanan */
  /* gap: var(--wof2-area-gap, 12px); */
}
.wof2-col-right {
  width: var(--wof2-right-w, 40%);
  min-width: 0;
  display: flex;
  flex-direction: column;
  align-self: flex-start;                    /* wajib agar sticky bekerja di flex container */
  position: sticky;                          /* kolom kanan tetap saat halaman di-scroll */
  top: var(--wof2-right-sticky-top, 80px);   /* offset dari atas viewport */
  /* gap: var(--wof2-area-gap, 12px); */
  /* OPSIONAL (safety net jika konten kolom kanan lebih tinggi dari viewport):
     max-height: calc(100vh - var(--wof2-right-sticky-top, 80px) - 20px);
     overflow-y: auto; */
}

/* ----- AREA BOX (menimpa height:100% global -> ikut isi) ----- */
.wof2-area {
  height: auto;
  padding: var(--wof2-area-pad, 12px 14px);
  justify-content: flex-start;
}

/* =============================================================
   2 AREA BERDAMPINGAN DI DALAM KOLOM KIRI (kiri | kanan)
   ============================================================= */
.wof2-subcols {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  gap: var(--wof2-area-gap, 12px);
  min-width: 0;
  box-sizing: border-box;
}
.wof2-subcol {
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 12px);
}
.wof2-subcol-l {
  flex: var(--wof2-subcol-l-grow, 1) 1 0;
}
.wof2-subcol-r {
  flex: var(--wof2-subcol-r-grow, 1) 1 0;
}
/* kotak area ikut tinggi area yang paling tinggi (rata atas-bawah) */
.wof2-subcol > .wof2-area {
  flex: 1 1 auto;
}
/* isi area kanan (arc + foto) dipusatkan secara vertikal */
.wof2-area.wof2-area-progress {
  justify-content: center;
}
/* area kanan : arc & foto berdampingan; kalau ruang sempit foto turun
   baris (wrap) supaya tidak saling dorong */
.wof2-area-progress .wof2-row3 {
  flex-wrap: wrap;
  justify-content: center;
  row-gap: 10px;
}
/* area kiri : tanggal/WO boleh turun baris kalau ruang sempit */
.wof2-subcol-l .wof2-row {
  flex-wrap: wrap;
  row-gap: 4px;
}

/* =============================================================
   3 BARIS AREA 1
   ============================================================= */
.wof2-row {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  min-width: 0;
  box-sizing: border-box;
}
/* pemisah baris (dashed, sama nuansa dengan footer WO/estimation) */
.wof2-row + .wof2-row {
  margin-top: 8px;
  padding-top: 8px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}

/* sel kiri : isi rata kiri */
.wof2-cell-l {
  flex: 1 1 auto;
  min-width: 0;
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: flex-start;
  text-align: left;
}
/* sel kanan : isi rata kanan (tumpukan vertikal) */
.wof2-cell-r {
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  justify-content: center;
  text-align: right;
}

/* --- BARIS 1 --- */
.wof2-no {
  font-size: 16px;
  font-weight: 700;
  padding: 6px 14px;
  white-space: nowrap;
}
.wof2-wo-no {
  margin: 0;
  font-size: 16px;
  font-weight: 700;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
}
.wof2-wo-type {
  margin: 2px 0 0 0;
  font-size: 13px;
  font-weight: 600;
  color: #888;
}

/* --- BARIS 2 --- */
.wof2-date {
  font-size: 14px;
  font-weight: 600;
  white-space: nowrap;
}

/* =============================================================
   BARIS 3 KIRI : ARC SETENGAH LINGKARAN
   - SVG : viewBox 200x110, setengah lingkaran r=90 (M 10 100 A 90 90 0 0 1 190 100)
   - Persentase diabsolutkan DI TENGAH busur
   - status + cancel_reason di bawah persentase (mengikuti blok arc)
   ============================================================= */
.wof2-row3 .wof2-cell-arc {
  justify-content: center;      /* arc dipusatkan di kolom kiri */
}
.wof2-arc-block {
  width: var(--wof2-arc-w, 200px);
  max-width: 100%;
  text-align: center;
}
.wof2-arc {
  position: relative;
  width: 100%;
}
.wof2-arc-svg {
  display: block;
  width: 100%;
  height: auto;
}
.wof2-arc-track {
  fill: none;
  stroke: var(--wof2-arc-track-bg, rgba(185, 77, 31, 0.15));
  stroke-width: var(--wof2-arc-track-w, 14);
  stroke-linecap: round;
}
.wof2-arc-fill {
  fill: none;
  stroke: url(#wofArcGradD);     /* gradasi hijau (spt status bar WO) */
  stroke-width: var(--wof2-arc-track-w, 14);
  stroke-linecap: round;
  transition: stroke-dashoffset 0.6s ease;
}
/* PERSENTASE : pas di tengah setengah lingkaran */
.wof2-arc-pct {
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  font-size: var(--wof2-arc-pct-size, 30px);
  font-weight: 700;
  line-height: 1;
  white-space: nowrap;
  pointer-events: none;
}
/* STATUS : di DALAM arc, diabsolutkan rata bawah di bawah persentase.
   Dasar setengah lingkaran (chord) berada di y=100/110 => ±9% dari bawah,
   jadi bottom:8% membuat teks nempel rapi di dasar busur. */
.wof2-arc-status {
  position: absolute;
  left: 50%;
  bottom: 8%;                 /* KNOB : jarak status dari dasar arc */
  transform: translateX(-50%);
  width: 88%;                 /* batas lebar teks agar tidak keluar busur */
  font-size: var(--wof2-arc-status-size, 13px);
  font-weight: 700;
  text-align: center;
  line-height: 1.1;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  pointer-events: none;
}
.wof2-arc-cancel {
  margin-top: 2px;
  font-size: 11px;
  font-weight: 600;
  color: #d60000;
  overflow-wrap: break-word;
  word-break: break-word;
}

/* =============================================================
   BARIS 3 KANAN : FOTO KASIR (lingkaran) | role (atas) + nama (bawah)
   ============================================================= */
.wof2-kasir {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  min-width: 0;
}
.wof2-kasir-avatar img {
  width: var(--wof2-kasir-avatar, 64px);
  height: var(--wof2-kasir-avatar, 64px);
  border-radius: 50%;
  object-fit: cover;
  display: block;
  background: rgba(255, 255, 255, 0.6);
  border: 2px solid #ffffff;
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.15);
}
.wof2-kasir-info {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  min-width: 0;
  text-align: left;
}
.wof2-kasir-role {
  font-size: 11px;
  font-weight: 500;
  color: #888;
  line-height: 1.2;
}
.wof2-kasir-name {
  font-size: 14px;
  font-weight: 700;
  line-height: 1.3;
  overflow-wrap: break-word;
  word-break: break-word;
}

/* BARIS VEHICLE FACTURE : pakai rangka global WO (.wo-row-up = 40% | 60%).
   min-height global 400px dibatalkan supaya baris ikut isi (arc/kasir di atas
   yang menentukan tinggi kolom kiri). */
.view-wof-2 .wof2-row-veh {
  min-height: 0;
  max-height: none;
  margin-top: var(--wof2-area-gap, 12px);
}
/* KOLOM wo-info di baris vehicle : flex vertikal.
   Judul (atas) + info-5 (bawah, rata bawah) berbagi tinggi kolom
   sesuai knob --wof2-info5-pct. flex-basis 0 + grow proporsional =
   pembagian PERSIS mengikuti persen, bukan sekadar sisa ruang. */
.view-wof-2 .wof2-row-veh .wo-info.wof2-wo-info {
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  gap: var(--wof2-area-gap, 12px);
  align-self: stretch;
  min-height: 0;
  min-width: 0;
}
/* ATAS : area judul — porsi = 100 - info5-pct. Menimpa height:100% global. */
.view-wof-2 .wof2-cust-title {
  flex: calc(100 - var(--wof2-info5-pct, 65)) 1 0;
  min-height: 0;
  min-width: 0;
  height: auto;
  padding: var(--wof2-area-pad, 12px 14px);
  display: flex;
  justify-content: flex-start;   /* rata kiri */
  align-items: flex-start;       /* rata atas */
  overflow: hidden;
  text-align: left;
}

.view-wof-2 .wof2-note-block {
  width: 100%;
  font-size: var(--wof2-note-font-size, 14px);
}

.view-wof-2 .wof2-note-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  margin-bottom: 10px;
}

.view-wof-2 .wof2-note-label {
  flex: 0 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: left;
}

.view-wof-2 .wof2-note-icon {
  width: 24px;
  height: 24px;
  object-fit: contain;
  display: block;
}

.view-wof-2 .wof2-note-value {
  flex: 1 1 auto;
  min-width: 0;
  margin: 0;
  text-align: left;
  white-space: pre-wrap;
  word-break: break-word;
  overflow-wrap: anywhere;
}

.view-wof-2 .wof2-note-value-input {
  flex: 1 1 auto;
  min-width: 0;
}

.view-wof-2 .wof2-note-input {
  width: 100%;
  text-align: left;
  height: 32px;
}

.view-wof-2 .wof2-cust-title .area-title {
  margin: 0;
  font-size: 32px;
  font-weight: 700;
}
/* BAWAH : info-5 rata bawah — porsi = info5-pct. */
.view-wof-2 .wof2-info5 {
  width: 100%;
  flex: var(--wof2-info5-pct, 65) 1 0;
  min-height: var(--wof2-info5-min, 220px);
  min-width: 0;
  display: flex;
  flex-direction: column;
  padding: 0;
}
.view-wof-2 .wof2-info5 .area-box-info-5 {
  height: 100%;
  min-height: 0;
  flex: 1 1 auto;
}

/* SAMAKAN ukuran gambar vehicle dengan WO desktop.
   (Pola specificity sama seperti WO : .view-xxx .vehicle-pic 0-3-0
    menang atas scoped component 0-2-0, tidak bocor ke halaman lain.) */
.view-wof-2 .vehicle-pic {
  --veh-img-h: 140px;
  --veh-img-out: 0.54;
  --veh-card-h: 300px;
  --veh-plate-min-w: 45%;
}

/* =============================================================
   BARIS ISSUE INFORMATION (di bawah wof2-row-veh)
   ============================================================= */
.view-wof-2 .wof2-row-issue {
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 12px);
  margin-top: var(--wof2-area-gap, 12px);
  min-height: 0;
  min-width: 0;
}

.view-wof-2 .wof2-area-issue {
  height: auto;
  min-height: var(--wof2-issue-min, 220px);
  padding: var(--wof2-area-pad, 12px 14px);
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-issue-gap, 12px);
}

.view-wof-2 .wof2-issue-scroll {
  flex: 1 1 auto;
  min-height: 0;
  overflow: auto;
  max-height: var(--wof2-issue-maxh, none);
}

.view-wof-2 .wof2-issue-table {
  width: 100%;
  font-size: 14px;
  border-collapse: collapse;
}

.view-wof-2 .wof2-issue-table th,
.view-wof-2 .wof2-issue-table td {
  padding: 8px 10px;
  border-top: 1px solid #dee2e6;
  overflow-wrap: break-word;
  word-break: break-word;
}

.view-wof-2 .wof2-issue-table thead th {
  background: #f8f9fa;
  font-weight: 600;
  font-size: 13px;
  color: #666;
}

.view-wof-2 .wof2-issue-instruction {
  flex: 0 0 auto;
  min-height: 0;
}

.view-wof-2 .wof2-issue-instr-text {
  white-space: pre-wrap;
  line-height: 1.5;
  font-size: 14px;
  /* color: #333; */
}

/* =============================================================
   STOORING INFORMATION
   ============================================================= */
.view-wof-2 .wof2-row-stooring {
  margin-top: var(--wof2-area-gap, 12px);
  min-width: 0;
}

.view-wof-2 .wof2-area-stooring {
  height: auto;
  min-height: 0;
  padding: var(--wof2-area-pad, 12px 14px);
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-issue-gap, 12px);
}

.view-wof-2 .wof2-st-top {
  display: flex;
  flex-direction: column;
  gap: 2px;
  min-height: 0;
}
.view-wof-2 .wof2-st-distance {
  text-align: center;
  font-size: 16px;
  font-weight: 700;
  white-space: nowrap;
}

.view-wof-2 .wof2-st-track {
  display: flex;
  flex-direction: row;
  align-items: center;
  width: 100%;
  padding: 0 var(--wof2-st-track-gap, 14px);
  box-sizing: border-box;
  gap: 6px;
}
.view-wof-2 .wof2-st-node {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  box-shadow: 0 0 0 4px rgba(185, 77, 31, 0.15);
  flex: 0 0 auto;
}
.view-wof-2 .wof2-st-bar {
  flex: 1 1 auto;
  min-width: 0;
  height: var(--wof2-st-bar-height, 6px);
  border-radius: 999px;
  background: var(--uki-brand-weak, rgba(185, 77, 31, 0.15));
  overflow: hidden;
}
.view-wof-2 .wof2-st-bar-fill {
  height: 100%;
  width: var(--wof2-st-progress, 55%);
  border-radius: 999px;
  background: linear-gradient(
    90deg,
    var(--uki-brand-hairline, rgba(185, 77, 31, 0.45)) 0%,
    var(--uki-brand, rgba(185, 77, 31, 0.8)) 100%
  );
}
.view-wof-2 .wof2-st-pin {
  font-size: 18px;
  line-height: 1;
  flex: 0 0 auto;
  cursor: pointer;
}
.view-wof-2 .wof2-st-pin.is-empty {
  color: #c0c0c0 !important;
  cursor: not-allowed;
}

.view-wof-2 .wof2-st-labels {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: flex-start;
  gap: 8px;
  font-size: 12px;
  font-weight: 600;
  padding: 0 var(--wof2-st-track-gap, 14px);
  box-sizing: border-box;
}
.view-wof-2 .wof2-st-label-time {
  white-space: nowrap;
  flex: 0 0 auto;
}
.view-wof-2 .wof2-st-label-loc {
  flex: 1 1 auto;
  min-width: 0;
  max-width: 65%;
  text-align: right;
  white-space: normal;
  overflow-wrap: break-word;
  word-break: break-word;
}

.view-wof-2 .wof2-st-bottom {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  min-width: 0;
  margin-top: auto;
}
.view-wof-2 .wof2-st-item {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 8px;
  min-width: 0;
  flex: 0 1 auto;
}
.view-wof-2 .wof2-st-icon {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 26px;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  flex: 0 0 auto;
}
.view-wof-2 .wof2-st-icon img {
  width: 28px;
  height: 28px;
  object-fit: contain;
  display: block;
}
.view-wof-2 .wof2-st-info {
  display: flex;
  flex-direction: column;
  min-width: 0;
}
.view-wof-2 .wof2-st-title {
  margin: 0;
  font-size: 10px;
  font-weight: 400;
}
.view-wof-2 .wof2-st-value {
  margin: 0;
  font-size: 18px;
  font-weight: 700;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.view-wof-2 .wof2-st-cost {
  margin-left: auto;
  flex: 0 0 auto;
}

/* =============================================================
   SERVICE INFORMATION
   ============================================================= */
.view-wof-2 .wof2-row-service {
  margin-top: var(--wof2-area-gap, 12px);
  min-width: 0;
}
.view-wof-2 .wof2-area-service {
  height: auto;
  min-height: 0;
  padding: var(--wof2-area-pad, 12px 14px);
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-issue-gap, 12px);
}
.view-wof-2 .wof2-service-scroll {
  flex: 1 1 auto;
  min-height: 0;
  overflow-y: auto;
  max-height: var(--wof2-service-maxh, 400px);
}
.view-wof-2 .wof2-service-table {
  width: 100%;
  font-size: 14px;
  border-collapse: collapse;
  table-layout: fixed;
}
.view-wof-2 .wof2-service-table th,
.view-wof-2 .wof2-service-table td {
  padding: 6px 8px;
  border-top: 1px solid #dee2e6;
  overflow-wrap: break-word;
  word-break: break-word;
}
.view-wof-2 .wof2-service-table thead th {
  background: #f8f9fa;
  font-weight: 600;
  font-size: 13px;
  color: #666;
}
.view-wof-2 .wof2-service-footer {
  flex: 0 0 auto;
  margin-top: 8px;
  padding-top: 8px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
}
.view-wof-2 .wof2-service-footer-left {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 10px;
  font-weight: 500;
  white-space: nowrap;
}
.view-wof-2 .wof2-est-time-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}
.view-wof-2 .wof2-service-footer-right {
  text-align: right;
}
.view-wof-2 .wof2-service-total {
  font-size: 16px;
  font-weight: 600;
  white-space: nowrap;
}

/* =============================================================
   PARTS INFORMATION
   ============================================================= */
.view-wof-2 .wof2-row-parts {
  margin-top: var(--wof2-area-gap, 12px);
  min-width: 0;
}
.view-wof-2 .wof2-area-parts {
  height: auto;
  min-height: 0;
  padding: var(--wof2-area-pad, 12px 14px);
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-issue-gap, 12px);
}
.view-wof-2 .wof2-parts-scroll {
  flex: 1 1 auto;
  min-height: 0;
  overflow-y: auto;
  max-height: var(--wof2-parts-maxh, 400px);
}
.view-wof-2 .wof2-parts-table {
  width: 100%;
  font-size: 14px;
  border-collapse: collapse;
  table-layout: fixed;
}
.view-wof-2 .wof2-parts-table th,
.view-wof-2 .wof2-parts-table td {
  padding: 6px 8px;
  border-top: 1px solid #dee2e6;
  overflow-wrap: break-word;
  word-break: break-word;
  text-align: right;
}
.view-wof-2 .wof2-parts-table th.text-left,
.view-wof-2 .wof2-parts-table td:first-child {
  text-align: left;
}
.view-wof-2 .wof2-parts-table thead th {
  background: #f8f9fa;
  font-weight: 600;
  font-size: 13px;
  color: #666;
}
.view-wof-2 .wof2-parts-footer {
  flex: 0 0 auto;
  margin-top: 8px;
  padding-top: 8px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
}
.view-wof-2 .wof2-used-part {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 10px;
  font-weight: 500;
  white-space: nowrap;
}
.view-wof-2 .wof2-used-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}
.view-wof-2 .wof2-used-label {
  font-weight: 500;
}
.view-wof-2 .wof2-used-link {
  font-size: 10px;
  font-weight: 700;
  text-decoration: underline;
  white-space: nowrap;
}
.view-wof-2 .wof2-used-empty {
  font-weight: 500;
}
.view-wof-2 .wof2-parts-footer-right {
  text-align: right;
  font-size: 16px;
  font-weight: 600;
  white-space: nowrap;
}
.view-wof-2 .wof2-parts-footer-right strong {
  margin-left: 4px;
}

.view-wof-2 .wof2-part-cell {
  display: flex;
  flex-direction: row;
  align-items: flex-start;
  gap: 8px;
  min-width: 0;
}
.view-wof-2 .wof2-part-info {
  min-width: 0;
  word-break: break-word;
}
.view-wof-2 .wof2-part-thumb {
  width: 50px;
  height: 50px;
  object-fit: contain;
  border-radius: 6px;
  background: rgba(255, 255, 255, 0.6);
  flex: 0 0 auto;
}

/* Advice row (note to customer per service) */
.view-wof-2 .wof2-advice-row td {
  font-size: 13px;
  background: rgba(255, 255, 255, 0.35);
  white-space: pre-line;
}
.view-wof-2 .wof2-advice-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: inline-block;
  vertical-align: -0.2em;
  margin-right: 4px;
}

/* Teks kecil abu-abu */
.view-wof-2 .wof2-muted-small {
  font-size: 11px;
  color: #888;
  line-height: 1.35;
}

/* Discount link di tabel Service & Parts */
.view-wof-2 .wof2-discount-link {
  cursor: pointer;
  color: #e67e22;
  margin-left: 4px;
  display: inline-flex;
  align-items: center;
}
.view-wof-2 .wof2-discount-link i {
  font-size: 12px;
}

/* Pastikan pin maps bisa diklik */
.view-wof-2 .wof2-st-pin {
  cursor: pointer;
  pointer-events: auto;
}

/* =============================================================
   AREA PAYMENT INFORMATION (kolom kanan, baris pertama)
   ============================================================= */
.wof2-area-payment {
  /* height auto, padding dari .wof2-area global */
}

/* Header : judul + chevron */
.wof2-payment-header {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  /* margin-bottom: 8px;
  padding-bottom: 8px;
  border-bottom: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2)); */
  box-sizing: border-box;
}

.wof2-payment-title {
  font-size: 18px;
  font-weight: 700;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  white-space: nowrap;
}

/* Tombol chevron */
.wof2-payment-chevrpn {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  padding: 0;
  margin: 0;
  border: none;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.55);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  color: #666666;
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s, transform 0.2s, color 0.2s;
}
.wof2-payment-chevrpn:hover {
  background: rgba(192, 192, 192, 0.55);
  transform: translateY(-2px);
}
.wof2-payment-chevrpn.is-open {
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
}

/* Icon putar saat terbuka */
.wof2-payment-chevrpn .fa {
  transition: transform 0.3s ease;
  display: inline-block;
}

/* Konten tabel */
.wof2-payment-content {
  min-width: 0;
  margin-top: 8px;
  padding-top: 8px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}

/* Tombol view */
.wof2-view-payment {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  padding: 0;
  margin: 0 auto;
  border: none;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.55);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  color: #666666;
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
}
.wof2-view-payment:hover {
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
}

/* =============================================================
   AREA PAYMENT : CARD LAYOUT (bukan tabel)
   ============================================================= */
.wof2-payment-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
  min-width: 0;
  margin-top: 2px;
}

.wof2-payment-card {
  background: rgba(255, 255, 255, 0.55);
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 12px;
  padding: 10px 12px;
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  display: flex;
  flex-direction: column;
  gap: 8px;
  min-width: 0;
  box-sizing: border-box;
  transition: box-shadow 0.2s;
}
.wof2-payment-card:hover {
  box-shadow: 0 4px 12px 0 rgba(31, 38, 135, 0.15);
}

/* Baris atas : Date | No | Icon+Amount | Foto+Nama | Eye */
.wof2-payment-row {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  min-width: 0;
  flex-wrap: wrap;
}

.wof2-pay-date {
  flex: 0 0 auto;
  min-width: 0;
  font-size: 13px;
  font-weight: 600;
  white-space: nowrap;
}

.wof2-pay-no {
  flex: 0 0 auto;
  min-width: 0;
  font-size: 13px;
  font-weight: 600;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 120px;
}

.wof2-pay-center {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 8px;
  min-width: 0;
}

.wof2-pay-details {
  display: flex;
  flex-direction: column;
  justify-content: center;
  min-width: 0;
}

.wof2-pay-center .wof2-pay-icon {
  width: 20px;
  height: 20px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}

.wof2-pay-center .wof2-pay-amt {
  font-size: 13px;
  font-weight: 700;
  white-space: nowrap;
}

.wof2-pay-center .wof2-pay-method {
  font-size: 11px;
  font-weight: 600;
  color: #666;
  white-space: nowrap;
}

/* Foto kasir + nama (kiri dari eye) */
.wof2-pay-kasir {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 6px;
  min-width: 0;
}

.wof2-kasir-sm {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  object-fit: cover;
  display: block;
  flex: 0 0 auto;
  background: rgba(255, 255, 255, 0.6);
  border: 1.5px solid #ffffff;
  box-shadow: 0 1px 4px 0 rgba(31, 38, 135, 0.10);
}

.wof2-kasir-name-sm {
  font-size: 12px;
  font-weight: 600;
  line-height: 1.2;
  overflow-wrap: break-word;
  word-break: break-word;
  min-width: 0;
}

/* Tombol mata (paling kanan, tidak melar) */
.wof2-view-payment {
  flex: 0 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  padding: 0;
  margin: 0;
  border: none;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.55);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  color: #666666;
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
}
.wof2-view-payment:hover {
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
}

/* Empty state */
.wof2-payment-empty {
  text-align: center;
  font-size: 13px;
  color: #888;
  padding: 12px 0;
}

/* =============================================================
   RINGKASAN TAGIHAN, DISKON, PAJAK, GRAND TOTAL, PEMBAYARAN
   ============================================================= */
.wof2-area-summary,
.wof2-area-discount,
.wof2-area-tax,
.wof2-area-grand-total,
.wof2-area-payment-summary {
  margin-top: var(--wof2-area-gap, 12px);
}

/* Judul area */
.wof2-area-summary .area-title,
.wof2-area-discount .area-title,
.wof2-area-tax .area-title,
.wof2-area-grand-total .area-title,
.wof2-area-payment-summary .area-title {
  margin: 0 0 8px 0;
  font-size: 18px;
  font-weight: 700;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Baris ringkasan */
.wof2-summary-row {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  font-size: 16px;
  padding: 4px 0;
}
.wof2-summary-label {
  font-weight: 600;
  color: var(--uki-text-header, #333);
}
.wof2-summary-value {
  font-weight: 700;
  white-space: nowrap;
}
.wof2-summary-subtotal {
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
  padding-top: 6px;
  margin-top: 4px;
  font-size: 18px;
}
.wof2-summary-subtotal .wof2-summary-label {
  font-weight: 700;
}
.wof2-summary-subtotal .wof2-summary-value {
  font-weight: 700;
  font-size: 18px;
}

/* Baris diskon */
.wof2-disc-row {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  font-size: 16px;
  padding: 6px 0;
}
.wof2-disc-label {
  font-weight: 600;
  color: var(--uki-text-header, #333);
}
.wof2-disc-value {
  font-weight: 700;
  white-space: nowrap;
}
.wof2-disc-mt-2 {
  margin-top: 8px;
}
.wof2-disc-align {
  align-items: center;
}

/* Input diskon */
.wof2-disc-input-wrap {
  display: flex;
  align-items: center;
  gap: 6px;
}
.wof2-disc-input {
  width: 120px;
  text-align: right;
  height: 32px;
}
.wof2-disc-loading-row {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  margin-top: 4px;
  margin-left: 0;
  font-size: 13px;
  color: #666;
}
.wof2-disc-note {
  display: block;
  text-align: right;
  margin-top: 2px;
  margin-bottom: 4px;
  font-size: 13px;
}

/* Grand Total */
.wof2-grand-total-row {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  font-size: 16px;
  font-weight: 600;
  padding: 6px 0;
  color:#ffffff;
  /* border-top: 1px solid var(--uki-brand, rgba(185, 77, 31, 0.8)); */
  /* margin-top: 4px; */
}
.wof2-grand-total-label {
  /* color: #333; */
}
.wof2-grand-total-value {
  /* color: var(--uki-brand, rgba(185, 77, 31, 0.8)); */
  color:#ffffff;
  white-space: nowrap;
  font-size: 20px;
  font-weight: 700;
}

/* Ringkasan Pembayaran */
.wof2-pay-summary-row {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  font-size: 16px;
  padding: 3px 0;
}
.wof2-pay-summary-label {
  font-weight: 600;
  color: var(--uki-text-header, #333);
}
.wof2-pay-summary-value {
  font-weight: 700;
  white-space: nowrap;
}

.wof2-payment-header-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  /* gap: 6px; */
  min-width: 0;
}
.wof2-payment-header-right {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 8px;
  flex: 0 0 auto;
}
.wof2-payment-plus {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  padding: 0;
  margin: 0;
  border: none;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.55);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  color: #28a745;
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s, transform 0.2s, color 0.2s;
}
.wof2-payment-plus:hover {
  background: rgba(40, 167, 69, 0.15);
  transform: translateY(-2px);
}
/* Transisi icon + <-> x pada tombol payment */
.wof2-icon-swap-enter-active,
.wof2-icon-swap-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.wof2-icon-swap-enter {
  opacity: 0;
  transform: rotate(-90deg) scale(0.8);
}
.wof2-icon-swap-enter-to {
  opacity: 1;
  transform: rotate(0) scale(1);
}
.wof2-icon-swap-leave {
  opacity: 1;
  transform: rotate(0) scale(1);
}
.wof2-icon-swap-leave-to {
  opacity: 0;
  transform: rotate(90deg) scale(0.8);
}
.wof2-deposit-alert {
  width: 100%;
  margin: 0;
  font-size: 13px;
}
.wof2-payment-area {
  margin-top: var(--wof2-area-gap, 12px);
}

.wof2-payment-area-header {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin-bottom: 8px;
}
.wof2-payment-area-body {
  min-height: 120px;
}

/* ====== PAYMENT METHOD CARDS (horizontal) ====== */
.wof2-pm-grid {
  display: flex;
  flex-direction: row;
  flex-wrap: wrap;
  gap: 10px;
  min-width: 0;
}
.wof2-pm-card {
  flex: 1 1 0;
  min-width: 90px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 12px 8px;
  border: 1.5px solid rgba(0, 0, 0, 0.12);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.6);
  cursor: pointer;
  box-shadow: 0 2px 6px rgba(31, 38, 135, 0.08);
  transition: border-color 0.2s, background 0.2s, transform 0.2s, box-shadow 0.2s;
  user-select: none;
}
.wof2-pm-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(31, 38, 135, 0.15);
  border-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
}
.wof2-pm-card.is-active {
  border-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  background: rgba(185, 77, 31, 0.12);
  box-shadow: 0 4px 12px rgba(185, 77, 31, 0.25);
}
.wof2-pm-icon {
  width: 36px;
  height: 36px;
  object-fit: contain;
  display: block;
}
.wof2-pm-name {
  font-size: 12px;
  font-weight: 600;
  text-align: center;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
}

/* ====== PAYMENT FORM FIELDS (code 02 / 03 / 04) ====== */
.wof2-pay-fields {
  display: flex;
  flex-direction: column;
  gap: 10px;
  min-width: 0;
}
.wof2-pay-field-row {
  display: flex;
  flex-direction: row;
  align-items: flex-end;
  gap: 10px;
  min-width: 0;
  flex-wrap: wrap;
}
.wof2-pay-field-row-2 .wof2-pay-field {
  flex: 1 1 0;
  min-width: 0;
}
.wof2-pay-field {
  display: flex;
  flex-direction: column;
  gap: 4px;
  min-width: 0;
}
.wof2-pay-label {
  font-size: 13px;
  font-weight: 600;
  margin: 0;
  /* color: var(--uki-text-header, #333); */
}
.wof2-pay-field-acct {
  flex: 1 1 0;
  min-width: 0;
}
.wof2-pay-upload {
  flex: 0 0 auto;
  display: flex;
  align-items: center;
  justify-content: center;
}

.wof2-pay-acct-line {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  min-width: 0;
}

.wof2-pay-acct-line .form-control {
  flex: 1 1 0;
  min-width: 0;
}
.wof2-pay-upload-btn {
  display: inline-flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 2px;
  width: 40px;
  height: 40px;
  border: 1.5px solid rgba(0, 0, 0, 0.12);
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.6);
  cursor: pointer;
  overflow: hidden;
  position: relative;
  transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s;
  margin-bottom: 0;
}
.wof2-pay-upload-btn:hover {
  border-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(31, 38, 135, 0.15);
}
.wof2-pay-upload-input {
  position: absolute;
  inset: 0;
  opacity: 0;
  cursor: pointer;
  width: 100%;
  height: 100%;
}
.wof2-pay-upload-icon {
  width: 22px;
  height: 22px;
  object-fit: contain;
  pointer-events: none;
}
.wof2-pay-upload-view {
  font-size: 10px;
  font-weight: 600;
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  text-decoration: underline;
  cursor: pointer;
}

/* transisi masuk dari kanan ke kiri */
.wof2-fade-slide-enter-active,
.wof2-fade-slide-leave-active {
  transition: transform 0.35s ease, opacity 0.35s ease;
}
.wof2-fade-slide-enter { transform: translateX(70%); opacity: 0; }
.wof2-fade-slide-enter-to { transform: translateX(0); opacity: 0.5; }
.wof2-fade-slide-leave { transform: translateX(0); opacity: 0.5; }
.wof2-fade-slide-leave-to { transform: translateX(70%); opacity: 0; }

/* ====== WALLET RADIO BUTTONS (horizontal) ====== */
.wof2-wallet-radios {
  display: flex;
  flex-direction: row;
  flex-wrap: wrap;
  gap: 10px;
  min-width: 0;
  align-items: center;
}
.wof2-wallet-radio {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 14px;
  border: 1.5px solid rgba(0, 0, 0, 0.12);
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.6);
  cursor: pointer;
  user-select: none;
  transition: border-color 0.2s, background 0.2s, transform 0.2s, box-shadow 0.2s;
  font-size: 13px;
  font-weight: 600;
}
.wof2-wallet-radio:hover {
  border-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  transform: translateY(-1px);
  box-shadow: 0 3px 8px rgba(31, 38, 135, 0.12);
}
.wof2-wallet-radio.is-active {
  border-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  background: rgba(165, 165, 165, 0.12);
  box-shadow: 0 3px 10px rgba(185, 77, 31, 0.2);
}
.wof2-wallet-radio-input {
  margin: 0;
  cursor: pointer;
  accent-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
}
.wof2-wallet-radio-label {
  white-space: nowrap;
}

/* wrapper untuk menempatkan kartu di tengah baris sendiri */
.wof2-atm-wrap {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  margin: 0 0 6px 0;
  box-sizing: border-box;
}
/* ====== ATM CARD VISUAL (payment method code 02) ====== */
.wof2-atm-card {
  /* ---------- KNOB : mudah di-adjust ---------- */
  --wof2-atm-maxw: 308px;          /* lebar maks kartu */
  --wof2-atm-h: 190px;             /* tinggi kartu */
  --wof2-atm-radius: 16px;         /* sudut membulat */
  --wof2-atm-bg: url('/img/background/card_2.jpeg');
  --wof2-atm-text: #2d2d2e;
  --wof2-atm-pad: 16px;
  --wof2-atm-logo-h: 42px;         /* tinggi logo cabang */
  --wof2-atm-spinner-size: 30px;   /* diameter spinner */
  --wof2-atm-spinner-thickness: 4px;
  --wof2-atm-spinner-track: rgba(143, 141, 141, 0.25);
  --wof2-atm-spinner-head: rgba(103, 103, 103, 0.739);
  --wof2-atm-bank-size: 13px;
  --wof2-atm-acct-size: 20px;
  --wof2-atm-name-size: 13px;
  --wof2-atm-chip-h: 32px;
  --wof2-atm-gap: 8px;

  width: 100%;
  max-width: var(--wof2-atm-maxw, 360px);
  height: var(--wof2-atm-h, 190px);
  margin: 0 0 12px 0;
  padding: var(--wof2-atm-pad, 16px);
  border-radius: var(--wof2-atm-radius, 16px);
  background: var(--wof2-atm-bg, linear-gradient(135deg, #1e3c72 0%, #2a5298 100%));
  background-size: cover;
  color: var(--wof2-atm-text, #ffffff);
  box-sizing: border-box;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
  overflow: hidden;
  position: relative;
}

.wof2-atm-top {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  min-width: 0;
}

.wof2-atm-logo {
  height: var(--wof2-atm-logo-h, 34px);
  max-width: 60%;
  object-fit: contain;
  display: block;
}

.wof2-atm-logo-fallback {
  height: var(--wof2-atm-logo-h, 34px);
  width: var(--wof2-atm-logo-h, 34px);
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.2);
  display: block;
}

/* spinner lingkaran (gaya .wo-status-spinner) */
.wof2-atm-spinner {
  width: var(--wof2-atm-spinner-size, 40px);
  height: var(--wof2-atm-spinner-size, 40px);
  flex: 0 0 auto;
  display: block;
  box-sizing: border-box;
  border-radius: 50%;
  border: var(--wof2-atm-spinner-thickness, 4px) solid var(--wof2-atm-spinner-track, rgba(255, 255, 255, 0.25));
  border-top-color: var(--wof2-atm-spinner-head, #ffffff);
  animation: wof2-atm-spin 2s linear infinite;
}

@keyframes wof2-atm-spin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

.wof2-atm-bank {
  font-size: var(--wof2-atm-bank-size, 15px);
  font-weight: 700;
  line-height: 1.2;
  margin-top: var(--wof2-atm-gap, 8px);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.wof2-atm-acctrow {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  min-width: 0;
  margin-top: var(--wof2-atm-gap, 8px);
}

.wof2-atm-acct {
  font-size: var(--wof2-atm-acct-size, 17px);
  font-weight: 700;
  letter-spacing: 1px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  min-width: 0;
}

.wof2-atm-chip {
  height: var(--wof2-atm-chip-h, 32px);
  width: auto;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
  border-radius: 4px;
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.35));
}

.wof2-atm-name {
  font-size: var(--wof2-atm-name-size, 13px);
  font-weight: 600;
  line-height: 1.2;
  margin-top: var(--wof2-atm-gap, 8px);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* ====== ATM CARD BOTTOM : 2 kolom (kiri: bank/acct/name, kanan: chip) ====== */
.wof2-atm-bottom {
  display: flex;
  flex-direction: row;
  align-items: center;          /* kedua kolom berada di tengah vertikal */
  justify-content: space-between;
  gap: 12px;
  min-width: 0;
  margin-top: var(--wof2-atm-gap, 8px);
}

.wof2-atm-bottom-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: center;
  gap: 2px;
  min-width: 0;
  flex: 1 1 auto;
  text-align: left;
  padding-right: 56px;   /* ruang untuk chip di kanan */
}

/* hilangkan margin-top lama agar tidak double spacing di kolom kiri */
.wof2-atm-bottom-left .wof2-atm-bank,
.wof2-atm-bottom-left .wof2-atm-acct,
.wof2-atm-bottom-left .wof2-atm-name {
  margin-top: 0;
  /* text-shadow: 0 1px 1px rgba(255, 255, 255, 0.7),
               0 -1px 1px rgba(0, 0, 0, 0.18); */
}

.wof2-atm-bottom-left .wof2-atm-acct {
  color: #ffffff;
  text-shadow: 0 1px 1px rgba(0, 0, 0, 0.696),
               0 -1px 1px rgba(255, 255, 255, 0.612);
}

.wof2-atm-bottom-right {
  position: absolute;
  right: var(--wof2-atm-pad, 16px);
  top: 50%;
  transform: translateY(-50%);
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex: 0 0 auto;
}

.wof2-pm-card.is-disabled {
  cursor: default;
  opacity: 0.9;
}
</style>
<style>
.app-body.wof2-sticky-host {
  overflow: visible;
}
</style>