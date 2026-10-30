<template>
  <div class="view-wof-2 form-mode form-mobile">
    <div v-if="!isEdit && !models.work_order_id" class="wo-vehicle-picker">
      <div class="area-box area-box-search-vehicle">
        <div class="search-vehicle-content">
          <p>Search to start {{ $route.meta.label }}</p>
          <button type="button" class="btn btn-light btn-lg" @click="$parent.$refs.work_order.show({status: 'close', status_payment: 'waiting_facture'})">
            <img class="search-vehicle-icon mr-2" src="/img/icon/search.png" alt="Search Work Order" />
            Search Work Order
          </button>
        </div>
      </div>
    </div>
    <template v-else>
      <input type="hidden" v-validate="'required'" v-model="models.work_order_id" data-vv-name="Work Order" />
      <div v-if="errors && errors.has('Work Order')" class="text-danger text-center mb-2">
        {{ errors.first('Work Order') }}
      </div>
      <div class="wof2-form-rows">
      <div class="wof2-subcols">
        <div class="wof2-subcol wof2-subcol-l">
          <div class="area-box wof2-area">
            <div class="wof2-row">
              <div class="wof2-cell-l">
                <span class="badge badge-primary wof2-no">{{ models.no || '-' }}</span>
              </div>
              <div class="wof2-cell-r">
                <p class="wof2-wo-no">{{ (models.work_order_detail && models.work_order_detail.no) || '-' }}</p>
                <p v-if="models.work_order_detail && models.work_order_detail.wo_return_number" class="text-danger mb-0" style="font-size: 8px;">
                  Return : {{ models.work_order_detail.wo_return_number }}
                </p>
                <p class="wof2-wo-type">{{ (models.work_order_detail && models.work_order_detail.type) || '-' }}</p>
              </div>
            </div>
            <div class="wof2-row">
              <div class="wof2-cell-l wof2-date wof2-date-col">
                <span class="wof2-date-label">Date :</span>
                <input type="date" class="form-control wo-date-input" v-model="models.date" @change="$parent.setExpiredAt()" required />
              </div>
              <div class="wof2-cell-r wof2-date wof2-date-col wof2-date-col-r">
                <span class="wof2-date-label">Expired Date :</span>
                <input type="date" class="form-control wo-date-input" v-model="models.expired_at" required />
              </div>
            </div>
          </div>
        </div>
        <div class="wof2-subcol wof2-subcol-r">
          <div class="area-box wof2-area wof2-area-progress">
            <div class="wof2-row wof2-row3">
              <div class="wof2-cell-l wof2-cell-arc">
                <div class="wof2-arc-block">
                  <div class="wof2-arc">
                    <svg class="wof2-arc-svg" viewBox="0 0 200 110">
                      <defs>
                        <linearGradient id="wofArcGradFormMobile" x1="0%" y1="0%" x2="100%" y2="0%">
                          <stop offset="0%" stop-color="#006400" />
                          <stop offset="50%" stop-color="#32cd32" />
                          <stop offset="100%" stop-color="#a8ff78" />
                        </linearGradient>
                      </defs>
                      <path class="wof2-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />
                      <path class="wof2-arc-fill" d="M 10 100 A 90 90 0 0 1 190 100" :style="{ strokeDasharray: arcLength, strokeDashoffset: arcLength * (100 - paymentPercent) / 100 }" />
                    </svg>
                    <div class="wof2-arc-pct">{{ paymentPercent }}%</div>
                    <div class="wof2-arc-status">{{ models.status_display || '-' }}</div>
                  </div>
                  <div v-if="models.status === 'cancel' && models.cancel_reason" class="wof2-arc-cancel">{{ models.cancel_reason }}</div>
                </div>
              </div>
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
      </div>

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
      <div class="wof2-row-veh-mobile">
        <vehicle-pic :models="vehiclePicModels" @open-history="openVehicleHistoryModal" />
      </div>
      <div class="wo-info wof2-wo-info wof2-wo-info-mobile">
        <div class="info-5 wof2-info5">
          <div class="area-box area-box-info-5" :style="{ backgroundImage: 'url(' + cloudBackground + ')' }">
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
                    <!-- <template v-if="factureCustomer.city && factureCustomer.province">
                        {{ factureCustomer.city.name }} - {{ factureCustomer.province.name }}
                    </template> -->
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
            <textarea v-model="models.note" rows="1" class="form-control wof2-note-value-input" placeholder="Note"></textarea>
          </div>
          <div class="wof2-note-row">
            <label class="wof2-note-label" title="Insurance Item">
              <img src="/img/icon/box.png" alt="Insurance Item" class="wof2-note-icon" />
            </label>
            <input type="text" v-model="models.insurance_item" class="form-control wof2-note-value-input" placeholder="Insurance Item" />
          </div>
        </div>
      </div>

      <div class="wof2-row-issue">
        <div class="area-box wof2-area-issue">
          <h6 class="area-title">Issue Information</h6>
          <template v-if="models.work_order_detail && models.work_order_detail.complaints && models.work_order_detail.complaints.length > 0">
            <div class="wo-r-card" v-for="(v, k) in models.work_order_detail.complaints" :key="'iss' + k">
              <div class="wo-r-card-head">
                <b class="wo-r-card-title">{{ v.complaint }}</b>
                <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">{{ v.status }}</span>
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
      <div class="wof2-row-stooring" v-if="models.work_order_detail && models.work_order_detail.type === 'Stooring' && models.work_order_detail.stooring_detail">
        <div class="area-box wof2-area-stooring">
          <h6 class="area-title">Stooring Information</h6>
          <div class="wof2-st-top">
            <div class="wof2-st-distance">{{ models.work_order_detail.stooring_detail.distance }} Km</div>
            <div class="wof2-st-track">
              <span class="wof2-st-node"></span>
              <div class="wof2-st-bar"><div class="wof2-st-bar-fill"></div></div>
              <span class="fa fa-map-marker text-danger wof2-st-pin" :class="{ 'is-empty': !(models.work_order_detail.stooring_detail.maps) }" @click="openStooringMaps"></span>
            </div>
            <div class="wof2-st-labels">
              <span class="wof2-st-label-time" title="Hour of Departure"><i class="fa fa-clock-o"></i> start : {{ models.work_order_detail.stooring_detail.hour_of_departure }}</span>
              <span class="wof2-st-label-loc" title="Location">{{ models.work_order_detail.stooring_detail.location }}</span>
            </div>
          </div>
          <div class="wof2-st-bottom">
            <div class="wof2-st-item">
              <div class="wof2-st-icon">
                <img v-if="stooringVisitIcon" :src="stooringVisitIcon" alt="Visit By" />
                <i v-else class="fa fa-truck"></i>
              </div>
              <div class="wof2-st-info">
                <p class="wof2-st-title">Visit By</p>
                <p class="wof2-st-value">{{ models.work_order_detail.stooring_detail.visit_by }}</p>
              </div>
            </div>
            <div class="wof2-st-cost">
              <i class="fa fa-money mr-1"></i>
              <span>Stooring Est.</span>
              <strong>{{ models.work_order_detail.stooring_detail.estimation_cost | currency }}</strong>
            </div>
          </div>
        </div>
      </div>

      <div class="wof2-row-service">
        <div class="area-box wof2-area-service">
          <h6 class="area-title">Service Information</h6>
          <template v-if="(models.services || []).length > 0">
            <div class="wo-r-card" v-for="(v, k) in models.services" :key="'svc' + k">
              <div class="wo-r-card-head">
                <div class="wo-r-card-title wof2-svc-head-title">
                  <template v-if="v.service_detail">
                    <b>{{ v.service_detail.code }}</b>
                    <div>{{ v.service_detail.service_name }}</div>
                    <div class="wo-r-sub" v-if="v.service_detail.other_name">{{ v.service_detail.other_name }}</div>
                    <div v-if="v.service_detail.other_information">{{ v.service_detail.other_information }}</div>
                    <div class="wo-r-sub" v-if="v.outcome_number">Outcome No: <b>{{ v.outcome_number }}</b></div>
                    <span class="text-muted" v-if="v.reason && v.reason.trim() !== ''"><b>Reason :</b> {{ v.reason }}</span>
                    <p v-if="v.service_detail.price !== undefined && Number(v.service_price) <= Number(v.service_detail.price)" class="m-0 text-muted" style="font-size:11px;">
                      Database Price : {{ v.service_detail.price | currency }}
                    </p>
                    <p v-if="v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price)" class="m-0 text-danger" style="font-size:11px;">
                      Service Advisor set the price below the database price.
                    </p>
                  </template>
                </div>
                <div class="wo-r-price wof2-svc-head-price" style="font-size:12px;font-weight:600;">{{ v.service_price | currency }}</div>
              </div>
              <div class="wo-r-card-foot">
                <span>Discount</span>
                <div class="wo-r-price wo-r-price-under text-muted" style="font-size:12px;font-weight:300;">
                  <div class="input-group mb-2" style="width:150px;">
                    <money readonly class="form-control text-right" v-model="v.discount" />
                    <div class="input-group-prepend">
                      <span v-if="v.discount === 0" class="input-group-text" :class="{ 'disabled': v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price) }" :style="v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price) ? 'pointer-events: none; opacity: 0.5;' : ''" @click="!(v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price)) && $parent.$refs.discount_modal.show({models: 'services', key: k}, {type: 'Service', customer_type_id: models.work_order_detail.customer_detail.customer_type_id, selectedServiceId: v.service_id, key: v.service_detail && v.service_detail.code ? v.service_detail.code : ''})">
                        <i class="fa fa-search"></i>
                        <span v-if="$parent.discountMap.services.includes(v.service_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
                      </span>
                      <span v-else class="input-group-text" @click="$parent.removeDiscount('services', k)">
                        <i class="fa fa-close"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="mt-2" style="border-top: dashed 1px;"></div>
              <div class="wo-r-card-foot">
                <span>Subtotal</span>
                <div class="wo-r-price wo-r-price-under" style="font-size:16px;">{{ v.subtotal | currency }}</div>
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

      <div class="wof2-row-parts">
        <div class="area-box wof2-area-parts">
          <h6 class="area-title">Parts Information</h6>
          <template v-if="(models.parts || []).length > 0">
            <div class="wo-r-card" v-for="(v, k) in models.parts" :key="'prt' + k">
              <div class="wo-r-card-head">
                <div class="wof2-part-cell">
                  <img v-if="v.part_detail && v.part_detail.photo" class="wof2-part-thumb" :src="v.part_detail.photo" alt="Part" />
                  <div class="wof2-part-info">
                    <b>{{ v.part_detail ? v.part_detail.barcode : '-' }}</b>
                    <div style="font-size:12px;">{{ v.part_detail ? v.part_detail.part_name : '-' }}</div>
                  </div>
                </div>
              </div>
              <div class="wo-r-card-foot">
                <span>Qty : <b>{{ v.qty }}</b></span>
                <div class="wo-r-price wo-r-price-under" style="font-size:12px;font-weight:600;">{{ v.price | currency }}</div>
              </div>
              <div class="wo-r-card-foot">
                <span>Discount</span>
                <div class="wo-r-price wo-r-price-under text-muted" style="font-size:12px;font-weight:300;">
                    <div class="input-group mb-2" style="width:150px;">
                        <money readonly class="form-control text-right" v-model="v.discount" />
                        <div class="input-group-prepend">
                            <span v-if="v.discount === 0" class="input-group-text" :class="{ 'disabled': v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price) }" :style="v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price) ? 'pointer-events: none; opacity: 0.5;' : ''" @click="!(v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price)) && $parent.$refs.discount_modal.show({models: 'parts', key: k}, {type: 'Part', customer_type_id: models.work_order_detail.customer_detail.customer_type_id, selectedPartId: v.part_id, key: v.part_detail && (v.part_detail.code || v.part_detail.barcode) ? (v.part_detail.code || v.part_detail.barcode) : ''})">
                                <i class="fa fa-search"></i>
                                <span v-if="$parent.discountMap.parts.includes(v.part_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
                            </span>
                            <span v-else class="input-group-text" @click="$parent.removeDiscount('parts', k)">
                                <i class="fa fa-close"></i>
                            </span>
                        </div>
                    </div>
                </div>
              </div>
              <div class="mt-2" style="border-top: dashed 1px;"></div>
              <div class="wo-r-card-foot">
                <span>Subtotal</span>
                <div class="wo-r-price wo-r-price-under" style="font-size:16px;">{{ v.subtotal | currency }}</div>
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

      <div class="wof2-col-right">
        <div class="area-box wof2-area wof2-area-payment">
          <span class="wof2-payment-title">Calculation</span>
          <div class="d-flex align-items-center" v-if="$parent.showForceLimitToggle">
            <p class="w-75 fw-700 m-0 d-flex align-items-center">
              <b-form-checkbox v-model="models.force_limit" switch size="sm">Force Credit Limit</b-form-checkbox>
            </p>
          </div>
          <div class="d-flex mt-2" v-if="$parent.branchLimits.length > 0">
            <div class="w-100">
              <div class="alert alert-danger p-2 mb-2 text-left">
                <b>This customer has reached the credit limit at another branch.</b>
                <ul class="mb-0 pl-3">
                  <li v-for="b in $parent.branchLimits" :key="b.branch_id">{{ b.branch_name }} : {{ b.debit | currency }}</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="area-box wof2-area wof2-area-summary">
          <h6 class="area-title">Subtotal</h6>
          <div class="wof2-summary-row" v-if="models.work_order_detail && models.work_order_detail.type === 'Stooring' && models.work_order_detail.stooring_detail">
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
        <div class="area-box wof2-area wof2-area-discount">
          <h6 class="area-title">Discount</h6>
          <div class="wof2-disc-row">
            <span class="wof2-disc-label">Coupon Service</span>
            <div class="wof2-disc-input-wrap">
              <money disabled v-model="models.coupon_discount" class="form-control text-right wof2-disc-input" />
              <div class="ml-1 d-flex align-items-center">
                <span v-if="models.coupon_discount === 0" class="input-group-text" @click="$parent.$refs.discount_modal.show({models: 'coupon_discount'}, {type: 'Coupon', selectedServiceIds: models.services.map(s => s.service_id), key: $parent.couponSearchName})">
                  <i class="fa fa-search"></i>
                  <span v-if="models.services.some(s => $parent.discountMap.coupons.includes(s.service_id))" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
                </span>
                <span v-else class="input-group-text" @click="$parent.removeDiscount('coupon_discount')">
                  <i class="fa fa-close"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="wof2-disc-row">
            <span class="wof2-disc-label">Voucher</span>
            <div class="wof2-disc-input-wrap">
              <money disabled v-model="models.voucher_discount" class="form-control text-right wof2-disc-input" />
              <div class="ml-1 d-flex align-items-center">
                <span v-if="models.voucher_discount === 0" class="input-group-text" @click="$parent.$refs.discount_modal.show({models: 'voucher_discount'}, {type: 'Voucher'})">
                  <i class="fa fa-search"></i>
                </span>
                <span v-else class="input-group-text" @click="$parent.removeDiscount('voucher_discount')">
                  <i class="fa fa-close"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
        <div class="area-box wof2-area wof2-area-tax">
          <h6 class="area-title">Tax</h6>
          <div class="wof2-disc-row">
            <span class="wof2-disc-label">Tax ({{ models.tax_percent }}%)</span>
            <div class="wof2-disc-input-wrap">
              <input type="checkbox" class="mr-1" :true-value="true" :false-value="false" v-model="models.is_tax" />
              <span class="wof2-disc-value">{{ models.tax | currency }}</span>
            </div>
          </div>
          <div class="wof2-disc-row">
            <span class="wof2-disc-label">Materai</span>
            <money v-model="models.materai" class="form-control text-right wof2-disc-input" />
          </div>
        </div>
        <div class="area-box wof2-area wof2-area-grand-total" style="background: var(--uki-brand);">
          <div class="wof2-grand-total-row">
            <span class="wof2-grand-total-label">Grand Total</span>
            <span class="wof2-grand-total-value text-right">{{ models.grand_total | currency }}</span>
          </div>
        </div>
      </div>
    </template>
    <b-modal id="WofVehicleHistoryModal" size="xl" hide-footer hide-header>
      <b-card class="position-relative">
        <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('WofVehicleHistoryModal')"></i>
        <h5 class="my-4 form-subtitle">Vehicle History</h5>
        <ReportUnitService v-if="vehicleNumber" :vehicleNumber="vehicleNumber" :fromViewWo="true" @close="$bvModal.hide('WofVehicleHistoryModal')" />
      </b-card>
    </b-modal>
  </div>
</template>
<script>
import wofForm2 from './form2-mixin.js';
export default {
  name: 'FormWofMobile',
  mixins: [wofForm2],
};
</script>
<style scoped>
.view-wof-2.form-mode.form-mobile .wof2-form-rows {
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 10px);
}

/* ============================================================
   KNOB BLOCK (MOBILE) — wof2-subcol-l & wof2-subcol-r
   (disalin dari view2-mobile.vue, disesuaikan ke .form-mobile)
   ============================================================ */
.view-wof-2.form-mode.form-mobile {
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
  --wof2-subcol-r-cell-gap: 10px;
  --wof2-subcol-r-row-gap: 4px;
  --wof2-kasir-gap: 4px;
  --wof2-kasir-align: center;

  /* --- subcol kanan : posisi cell (arc <-> kasir) adjustable --- */
  --wof2-subcol-r-cell-l-grow: 1;
  --wof2-subcol-r-cell-l-pad: 0px;
  --wof2-subcol-r-cell-r-pad: 0px;
  --wof2-subcol-r-cell-l-justify: center;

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
}

/* ============================================================
   SUBCOLS (mobile: ditumpuk vertikal)
   ============================================================ */
.view-wof-2.form-mode.form-mobile .wof2-subcols {
  flex-direction: column;
  gap: var(--wof2-subcol-gap, 10px);
}

.view-wof-2.form-mode.form-mobile .wof2-subcol-l,
.view-wof-2.form-mode.form-mobile .wof2-subcol-r {
  flex: 1 1 auto;
  width: 100%;
}

/* ============================================================
   SUBCOL KIRI : isi & font adjustable
   ============================================================ */
.view-wof-2.form-mode.form-mobile .wof2-subcol-l {
  font-size: var(--wof2-subcol-l-font, inherit);
  gap: var(--wof2-subcol-l-gap, 10px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-area {
  padding: var(--wof2-subcol-l-area-pad, 10px 12px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-row {
  row-gap: var(--wof2-subcol-l-row-gap, 4px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-cell-l {
  font-size: var(--wof2-subcol-l-cell-l-font, inherit);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-cell-r {
  font-size: var(--wof2-subcol-l-cell-r-font, inherit);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-no {
  font-size: var(--wof2-no-size, 14px);
  padding: var(--wof2-no-pad, 6px 12px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-wo-no {
  font-size: var(--wof2-wo-no-size, 14px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-wo-type {
  font-size: var(--wof2-wo-type-size, 11px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-l .wof2-date {
  font-size: var(--wof2-date-size, 12px);
}
/* Date / Expired Date: label di atas input (samakan dengan tablet) */
.view-wof-2.form-mode.form-mobile .wof2-date-col {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
}

.view-wof-2.form-mode.form-mobile .wof2-date-col-r {
    align-items: flex-end;
}

.view-wof-2.form-mode.form-mobile .wof2-date-label {
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
}

/* ============================================================
   SUBCOL KANAN : isi & font adjustable
   ============================================================ */
.view-wof-2.form-mode.form-mobile .wof2-subcol-r {
  font-size: var(--wof2-subcol-r-font, inherit);
  gap: var(--wof2-subcol-r-gap, 10px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-area {
  padding: var(--wof2-subcol-r-area-pad, 10px 12px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-row {
  gap: var(--wof2-subcol-r-cell-gap, 10px);
  row-gap: var(--wof2-subcol-r-row-gap, 4px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-cell-l {
  font-size: var(--wof2-subcol-r-cell-l-font, inherit);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-cell-r {
  font-size: var(--wof2-subcol-r-cell-r-font, inherit);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-arc-pct {
  font-size: var(--wof2-arc-pct-size, 22px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-arc-status {
  font-size: var(--wof2-arc-status-size, 11px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-arc-cancel {
  font-size: var(--wof2-arc-cancel-size, 10px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-kasir-avatar img {
  width: var(--wof2-kasir-avatar, 44px);
  height: var(--wof2-kasir-avatar, 44px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-kasir-role {
  font-size: var(--wof2-kasir-role-size, 10px);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-kasir-name {
  font-size: var(--wof2-kasir-name-size, 13px);
}

/* ============================================================
   SUBCOL KANAN : posisi cell (arc <-> kasir)
   ============================================================ */
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-row3 .wof2-cell-l {
  order: 1;
  flex: var(--wof2-subcol-r-cell-l-grow, 1) 1 0;
  padding: var(--wof2-subcol-r-cell-l-pad, 0px);
  justify-content: var(--wof2-subcol-r-cell-l-justify, center);
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-row3 .wof2-cell-r {
  order: 2;
  padding: var(--wof2-subcol-r-cell-r-pad, 0px);
  align-items: var(--wof2-kasir-align, center);
}

/* ============================================================
   KASIR : vertikal (Avatar / role / nama)
   ============================================================ */
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-kasir {
  flex-direction: column;
  gap: var(--wof2-kasir-gap, 4px);
  align-items: var(--wof2-kasir-align, center);
  text-align: center;
}
.view-wof-2.form-mode.form-mobile .wof2-subcol-r .wof2-kasir-info {
  align-items: var(--wof2-kasir-align, center);
  text-align: center;
}

/* ============================================================
   LAYOUT MOBILE LAINNYA
   ============================================================ */
.view-wof-2.form-mode.form-mobile .wof2-col-right {
  position: static;
  top: auto;
  width: 100%;
  max-width: 100%;
  margin-top: 10px;
}

.view-wof-2.form-mode.form-mobile .wof2-row-veh-mobile { width: 100%; min-width: 0; margin-top: var(--wof2-area-gap, 10px);}
.view-wof-2.form-mode.form-mobile .wof2-row-veh-mobile .wo-vehicle-pic { width: 100%; padding: 0; height: auto; }
.view-wof-2.form-mode.form-mobile .wof2-wo-info-mobile { width: 100%; max-width: 100%; padding: 0; min-width: 0; justify-content: flex-start; gap: 10px; }
.view-wof-2.form-mode.form-mobile .wof2-wo-info-mobile .info-5,
.view-wof-2.form-mode.form-mobile .wof2-wo-info-mobile .wof2-info5 { width: 100%; max-width: 100%; flex: 0 0 auto; min-width: 0; min-height: 180px; height: 180px; margin-top: var(--wof2-area-gap, 10px)}
.view-wof-2.form-mode.form-mobile .vehicle-pic { --veh-img-h: 160px; --veh-card-h: 320px; }
.view-wof-2.form-mode.form-mobile .wof2-row-issue .area-box.wof2-area-issue,
.view-wof-2.form-mode.form-mobile .wof2-row-stooring .area-box.wof2-area-stooring,
.view-wof-2.form-mode.form-mobile .wof2-row-service .area-box.wof2-area-service,
.view-wof-2.form-mode.form-mobile .wof2-row-parts .area-box.wof2-area-parts { padding: 12px; min-height: 0; }
.view-wof-2.form-mode.form-mobile .wof2-row-issue .area-title,
.view-wof-2.form-mode.form-mobile .wof2-row-stooring .area-title,
.view-wof-2.form-mode.form-mobile .wof2-row-service .area-title,
.view-wof-2.form-mode.form-mobile .wof2-row-parts .area-title { font-size: 15px; margin: 0 0 6px 0; padding-bottom: 4px; }
.view-wof-2.form-mode.form-mobile .wo-r-card { box-shadow: 0 3px 10px var(--uki-focus, rgba(31, 38, 135, 0.06)); }
.view-wof-2.form-mode.form-mobile .wof2-row-service .wo-r-card-head { align-items: flex-start; gap: 8px; }
.view-wof-2.form-mode.form-mobile .wof2-row-users { display: flex; flex-direction: row; justify-content: space-between; gap: 10px; margin-top: var(--wof2-area-gap, 10px)}
.view-wof-2.form-mode.form-mobile .wof2-user-block { display: flex; flex-direction: row; align-items: center; justify-content: center; gap: 8px; flex: 1 1 0; min-width: 0; }
.view-wof-2.form-mode.form-mobile .wof2-user-avatar img { width: 28px; height: 28px; border-radius: 50%; object-fit: cover; background: rgba(255,255,255,0.6); border: 2px solid #ffffff; box-shadow: 0 2px 8px 0 rgba(31,38,135,0.15); }
.view-wof-2.form-mode.form-mobile .wof2-user-info { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; text-align: left; }
.view-wof-2.form-mode.form-mobile .wof2-user-role { font-size: 8px; font-weight: 500; color: #888; line-height: 1.2; }
.view-wof-2.form-mode.form-mobile .wof2-user-name { font-size: 10px; font-weight: 700; line-height: 1.3; overflow-wrap: break-word; word-break: break-word; }
.form-mode .wo-date-input { font-size: 11px; padding: 1px 4px; height: 22px; width: 110px; }
.circle.green { background: #05ae3a; border-radius: 50%; }

/* area-box-info-5 : samakan dengan view2-mobile.vue */
.view-wof-2.form-mode.form-mobile .wo-info5-content {
  left: 14px;
  right: 14px;
  bottom: 6px;
  gap: 4px;
}

.view-wof-2.form-mode.form-mobile .wo-info5-customer {
  gap: 8px;
}

.view-wof-2.form-mode.form-mobile .wo-info5-avatar img {
  width: 58px;
  height: 58px;
}

.view-wof-2.form-mode.form-mobile .wo-info5-name {
  font-size: 13px;
  margin: 0 0 2px 0;
}

.view-wof-2.form-mode.form-mobile .wo-info5-line {
  font-size: 11px;
  margin: 1px 0;
}

.view-wof-2.form-mode.form-mobile .wo-info5-line .fa {
  width: 14px;
  margin-right: 4px;
}

.view-wof-2.form-mode.form-mobile .wo-info5-address {
  font-size: 10px;
  gap: 6px;
  margin-left: 0;
  margin-bottom: 2px;
}

/* Issue area : samakan dengan view2-mobile.vue */
.view-wof-2.form-mode.form-mobile .wof2-row-issue {
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 10px);
  margin-top: var(--wof2-area-gap, 10px);
  min-height: 0;
  min-width: 0;
}

.view-wof-2.form-mode.form-mobile .wof2-area-issue {
  height: auto;
  min-height: var(--wof2-issue-min, 160px);
  padding: var(--wof2-area-pad, 12px 14px);
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-issue-gap, 12px);
}

.view-wof-2.form-mode.form-mobile .wo-r-instr {
  flex: 0 0 auto;
  min-height: 0;
}

.view-wof-2.form-mode.form-mobile .wo-r-instr-text {
  white-space: pre-wrap;
  line-height: 1.5;
  font-size: 14px;
}

/* input-group di card (service & parts) : tinggi lebih kecil untuk mobile */
.view-wof-2.form-mode.form-mobile .wo-r-card .input-group {
  height: 28px;
  align-items: stretch;
}

.view-wof-2.form-mode.form-mobile .wo-r-card .input-group .form-control {
  height: 28px;
  font-size: 14px;
  padding: 2px 6px;
  line-height: 1.2;
}

.view-wof-2.form-mode.form-mobile .wo-r-card .input-group-prepend .input-group-text {
  height: 28px;
  font-size: 14px;
  padding: 2px 8px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.view-wof-2.form-mode.form-mobile .wo-r-card .input-group .circle.green {
  width: 6px;
  height: 6px;
}
</style>