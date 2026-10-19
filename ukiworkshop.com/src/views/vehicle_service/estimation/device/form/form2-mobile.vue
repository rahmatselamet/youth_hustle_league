<template>
  <div class="view-estimation-2 wo-r-wrap est2-form-mobile">
    <!-- ============================================================
         STEP 1 : SEARCH VEHICLE (tampilan SAMA semua device)
    ============================================================ -->
    <div v-if="!isEdit && !vehicleSelected" class="wo-vehicle-picker">
      <div class="area-box area-box-search-vehicle">
        <div class="search-vehicle-content">
          <p>Search to start {{ $route.meta.label }}</p>
          <button type="button" class="btn btn-light btn-lg" @click="actions.searchVehicle">
            <img class="search-vehicle-icon mr-2" src="/img/icon/search.png" alt="Search Vehicle" />
            Search Vehicle
          </button>
        </div>
      </div>
    </div>

    <template v-else>
      <input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle" />
      <div v-if="errors.has('Vehicle')">
        <p class="text-danger text-center">{{ errors.first('Vehicle') }}</p>
      </div>

      <!-- ============ ROW 1 : No + label + dates ============ -->
      <div class="efm-row1">
        <div class="efm-topbar">
          <div class="efm-dates-top input-group align-items-center" style="justify-content: flex-end; text-align: right;">
            <div class="group-item">
              <p class="input-title">Est. Date</p>
              <input
                type="date"
                class="form-control efm-date-input"
                v-model="models.date"
                @change="actions.setExpiredAt"
                v-validate="'required'"
                data-vv-name="Estimation Date"
              />
              <div v-if="errors.has('Estimation Date')" class="wo-date-error">
                <span class="text-danger">{{ errors.first('Estimation Date') }}</span>
              </div>
            </div>
            <div class="separator text-muted">/</div>
            <div class="group-item">
              <p class="input-title">Exp. Date</p>
              <input
                type="date"
                class="form-control efm-date-input"
                v-model="models.expired_at"
                v-validate="'required'"
                data-vv-name="Expired Date"
              />
              <div v-if="errors.has('Expired Date')" class="wo-date-error">
                <span class="text-danger">{{ errors.first('Expired Date') }}</span>
              </div>
            </div>
          </div>
        </div>
        <div class="area-box">
          <span class="badge badge-primary efm-no-badge">{{ models.no || '-' }}</span>
          <div class="efm-row1-foot">
            <div class="efm-row1-label">{{ $route.meta.label }}</div>
            <div class="efm-row1-recv">
              <p class="efm-row1-recv-title">Date of Receive Car</p>
              <input
                type="date"
                class="form-control efm-date-input"
                v-model="models.submission_date"
                v-validate="'required'"
                data-vv-name="Date of Receive Car"
              />
              <div v-if="errors.has('Date of Receive Car')" class="wo-date-error">
                <span class="text-danger">{{ errors.first('Date of Receive Car') }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ============ ROW 2 : type | estimator ============ -->
      <div class="efm-row2">
        <div class="info-1">
          <span class="efm-type-val">
            {{ helpers.typeAbbr }}<br />
            <template v-if="helpers.typeAbbr !== models.type">{{ models.type }}</template>
          </span>
        </div>
        <div class="info-2">
          <div class="efm-est">
            <span class="efm-est-title">Estimator</span>
            <span class="efm-est-name">{{ (models.created_by && models.created_by.name) ? models.created_by.name : '-' }}</span>
          </div>
        </div>
      </div>

      <!-- ============ VEHICLE PIC (component bersama) ============ -->
      <vehicle-pic :models="models" @open-history="actions.openVehicleHistoryModal">
        <template v-slot:odo>
          <div class="wo-odo-block">
            <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
            <div class="wo-odo-info">
              <input
                type="number"
                class="form-control efm-odo-input"
                v-model="models.odometer_in"
                v-validate="'required'"
                data-vv-name="Current Odometer"
              />
              <div v-if="errors.has('Current Odometer')" class="wo-odo-error">
                <span class="text-danger">{{ errors.first('Current Odometer') }}</span>
              </div>
            </div>
          </div>
        </template>
        <template v-slot:actions>
          <button type="button" class="wo-odo-history wo-pic-change" @click="actions.searchVehicle" title="Change Vehicle">
            <img class="wo-odo-img" src="/img/icon/change.png" alt="Change Vehicle" />
          </button>
        </template>
      </vehicle-pic>

      <!-- ============ ENGINE (info-4) ============ -->
      <div class="info-4">
        <div class="area-box area-box-info-4">
          <div class="wo-info4-grid" v-if="models.vehicle_detail.model_detail">
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/engine.png" alt="Engine" /></div>
              <div class="info4-info">
                <p class="info4-title">Engine Name</p>
                <p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/eight.png" alt="Engine Number" /></div>
              <div class="info4-info">
                <p class="info4-title">Engine Number</p>
                <p class="info4-value">{{ models.vehicle_detail.engine_number }}</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/cc.png" alt="Volume" /></div>
              <div class="info4-info">
                <p class="info4-title">Volume</p>
                <p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/piston.png" alt="Cylinder" /></div>
              <div class="info4-info">
                <p class="info4-title">Cylinder</p>
                <p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }}</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon">
                <img v-if="(models.vehicle_detail.transmission || '').toUpperCase() === 'MT'" src="/img/icon/mt.png" alt="MT" />
                <img v-else src="/img/icon/at.png" alt="AT" />
              </div>
              <div class="info4-info">
                <p class="info4-title">Transmission</p>
                <p class="info4-value">{{ models.vehicle_detail.transmission }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ============ CUSTOMER (info-5) ============ -->
      <div class="info-5">
        <div class="area-box area-box-info-5" :style="{ backgroundImage: 'url(' + helpers.cloudBackground + ')' }">
          <div class="wo-info5-weather">
            <img :src="helpers.weatherIcon" alt="Weather" />
          </div>
          <div class="wo-info5-overlay"></div>
          <div class="wo-info5-content" v-if="models.customer_detail && models.customer_detail.id">
            <div class="wo-info5-customer">
              <div class="wo-info5-avatar">
                <img src="/img/user.png" alt="Customer" />
              </div>
              <div class="wo-info5-nama">
                <p class="wo-info5-name">{{ models.customer_detail.name }}</p>
                <p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ models.customer_detail.phone }}</p>
                <div class="wo-info5-pic">
                  <div class="wo-info5-pic-item">
                    <span class="wo-info5-pic-label">PIC Name</span>
                    <input type="text" class="form-control" v-model="models.pic_name" placeholder="PIC Name" />
                  </div>
                  <div class="wo-info5-pic-item">
                    <span class="wo-info5-pic-label">PIC Phone</span>
                    <input type="text" class="form-control" v-model="models.pic_phone" placeholder="PIC Phone" />
                  </div>
                </div>
              </div>
            </div>
            <div class="wo-info5-address">
              <i class="fa fa-map-marker text-danger"></i>
              <span>
                {{ models.customer_detail.address }}<br />
                <template v-if="models.customer_detail.city && models.customer_detail.province">
                  {{ models.customer_detail.city.name }} - {{ models.customer_detail.province.name }}
                </template>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- ============ ISSUE INFORMATION (card list) ============ -->
      <div class="area-box">
        <div class="wo-mid-head">
          <h6 class="area-title">Issue Information</h6>
          <button
            type="button"
            v-if="models.vehicle_detail.model_id"
            class="wo-odo-history wo-issue-open"
            @click="actions.openEstimationModal"
            title="Open Estimation"
          >
            <img class="wo-odo-img" src="/img/icon/open_folder.png" alt="Open Estimation" />
          </button>
        </div>
        <template v-if="models.complaints.length > 0">
          <div class="wo-r-card" v-for="(v, k) in models.complaints" :key="'iss' + k">
            <div class="wo-r-card-head">
              <input type="text" class="form-control" v-model="v.complaint" required />
              <button class="btn btn-danger btn-sm" @click="models.complaints.splice(k, 1)">
                <i class="fa fa-trash"></i>
              </button>
            </div>
            <div class="wo-r-card-foot" style="justify-content: flex-end;" v-if="(k + 1) == models.complaints.length">
              <a href="javascript:void(0)" class="btn btn-success btn-sm" @click="actions.addComplaint">
                <i class="fa fa-plus"></i>
              </a>
            </div>
          </div>
        </template>
        <div v-else class="wo-r-empty">
          <a href="javascript:void(0);" @click="actions.addComplaint" class="btn btn-success btn-sm">
            <i class="fa fa-plus mr-2"></i> Issue
          </a>
        </div>
        <div class="wo-r-instr">
          <h6 class="area-title">Instruction</h6>
          <textarea rows="4" class="form-control" v-model="models.instruction"></textarea>
        </div>
      </div>

      <!-- ============ SERVICE INFORMATION (card list) ============ -->
      <div class="area-box">
        <h6 class="area-title">Service Information</h6>
        <template v-if="models.services.length > 0">
          <div class="wo-r-card" v-for="(v, k) in models.services" :key="'svc' + k">
            <div class="wo-r-card-head">
              <div class="wo-r-card-title">
                <div v-if="!v.service.id" class="text-center">
                  <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openServiceModal(k)">
                    <i class="fa fa-search mr-2" />Search Service
                  </a>
                </div>
                <div v-else class="cursor-pointer" @click="actions.openServiceModal(k)">
                  <b>{{ v.service.code }}</b>
                  <div>{{ v.service.service_name }}</div>
                  <div class="wo-r-sub">{{ v.service.other_name }}</div>
                  <div><i class="fa fa-clock-o mr-1"></i><b>{{ v.service.service_time }} Hours</b></div>
                  <div class="wo-r-sub" v-if="v.service.other_information">{{ v.service.other_information }}</div>
                </div>
              </div>
              <button class="btn btn-danger btn-sm" @click="models.services.splice(k, 1)">
                <i class="fa fa-trash"></i>
              </button>
            </div>
            <div class="wo-r-card-foot">
              <money v-model="v.service.price" class="form-control efm-money-input"></money>
              <a
                v-if="(k + 1) == models.services.length"
                href="javascript:void(0)"
                class="btn btn-success btn-sm"
                @click="actions.addServices"
              >
                <i class="fa fa-plus"></i>
              </a>
            </div>
            <!-- DISCOUNT -->
            <div
              class="wo-r-disc-col"
              v-if="v.discounts && v.discounts.length > 0 && (!v.service.original_price || v.service.price >= v.service.original_price)"
            >
              <div v-for="(d, i) in v.discounts" :key="'sd' + i" class="text-success wo-r-disc">
                <template v-if="d.discount_type === 'percent'">
                  {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i>
                  : {{ (v.service.price - (v.service.price * d.value / 100)) | currency }}
                </template>
                <template v-else-if="d.discount_type === 'nominal'">
                  {{ d.value | currency }} : {{ (v.service.price - d.value) | currency }}
                </template>
                <template v-else>- w/ disc : {{ d.value }}</template>
                <template v-if="d.terms_cond">
                  <div class="text-muted" style="font-size:8px;">{{ d.terms_cond }}</div>
                </template>
              </div>
            </div>
          </div>
        </template>
        <div v-else class="wo-r-empty">
          <a href="javascript:void(0);" @click="actions.addServices" class="btn btn-success btn-sm">
            <i class="fa fa-plus mr-2"></i> Service
          </a>
        </div>
        <div class="service-footer">
          <!-- <div class="service-footer-left text-muted">
            <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
            <span>Time</span>
            <strong>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</strong>
          </div> -->
          <div class="service-footer-right">
            <div class="service-total">Total : <strong>{{ masters.total_service | currency }}</strong></div>
            <div v-if="helpers.hasAnyServiceDiscountInfo">
              <div
                v-for="(total, idx) in helpers.totalServiceWithDiscounts"
                :key="'tsdo' + idx"
                class="text-success"
                style="font-size:12px;"
              >
                - w/ disc : {{ total | currency }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ============ CUSTOMER ORDER PART (card list) ============ -->
      <div class="area-box" v-if="customerDeposits.length > 0">
        <h6 class="area-title">Customer Order Part</h6>
        <div class="wo-r-card" v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop' + item.id">
          <div class="wo-r-card-head">
            <div class="wo-r-card-title">
              <b>{{ item.part_detail ? item.part_detail.part_name : '-' }}</b>
              <div class="wo-r-sub">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
            </div>
            <span
              class="wo-r-stock"
              :class="{
                'badge badge-success': item.available_stock === 'ready stock',
                'badge badge-warning': item.available_stock === 'limited stock',
                'badge badge-danger': item.available_stock === 'out of stock'
              }"
            >{{ item.available_stock }}</span>
          </div>
          <div class="wo-r-card-foot">
            <span>Qty : <b>{{ item.qty }}</b></span>
            <div class="wo-r-price wo-r-price-under">{{ item.price | currency }}</div>
          </div>
        </div>
      </div>

      <!-- ============ PARTS INFORMATION (card list) ============ -->
      <div class="area-box">
        <h6 class="area-title">Parts Information</h6>
        <template v-if="models.parts.length > 0">
          <div class="wo-r-card" v-for="(v, k) in models.parts" :key="'prt' + k">
            <div class="wo-r-card-head">
              <div class="wo-r-card-title">
                <div v-if="!v.part.id" class="text-center">
                  <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openPartModal(k)">
                    <i class="fa fa-search mr-2" />Search Part
                  </a>
                </div>
                <div v-else class="cursor-pointer" @click="actions.openPartModal(k, true)">
                  <b>{{ v.part.barcode }}</b>
                  <div>{{ v.part.part_name }}</div>
                </div>
              </div>
              <button class="btn btn-danger btn-sm" @click="models.parts.splice(k, 1)">
                <i class="fa fa-trash"></i>
              </button>
            </div>
            <div class="wo-r-card-foot">
              <span>Qty</span>
              <input type="number" min="0" step="any" class="form-control efm-qty-input" v-model="v.qty" />
            </div>
            <div class="wo-r-card-foot">
              <span>Price</span>
              <money v-model="v.price" class="form-control efm-money-input"></money>
            </div>
            <div class="wo-r-card-foot">
              <span>Total</span>
              <b>{{ (v.qty * v.price) | currency }}</b>
            </div>
            <div class="wo-r-card-foot" style="justify-content: flex-end;" v-if="(k + 1) == models.parts.length">
              <a href="javascript:void(0)" class="btn btn-success btn-sm" @click="actions.addParts">
                <i class="fa fa-plus"></i>
              </a>
            </div>
          </div>
        </template>
        <div v-else class="wo-r-empty">
          <a href="javascript:void(0);" @click="actions.addParts" class="btn btn-success btn-sm">
            <i class="fa fa-plus mr-2"></i> Part
          </a>
        </div>
        <div class="parts-footer">
          <div class="parts-footer-right">Total : <strong>{{ masters.total_part | currency }}</strong></div>
        </div>
      </div>

      <!-- ============ ESTIMATION ============ -->
      <div class="area-box">
        <h6 class="area-title">Estimation</h6>
        <div class="wo-r-est-row">
          <span class="wo-r-est-label">
            <img class="wo-r-est-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
            Est. Time
          </span>
          <b>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</b>
        </div>
        <div class="wo-r-est-row">
          <span class="wo-r-est-label">
            <img class="wo-r-est-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
            Est. Cost
          </span>
          <money v-model="models.estimation_cost" class="form-control efm-money-input"></money>
        </div>
      </div>

      <!-- ============ CALCULATION ============ -->
      <div class="area-box">
        <h6 class="area-title">Calculation</h6>
        <div class="wo-r-calc-row">
          <span>Total Service</span>
          <div class="wo-r-calc-val">
            <b>{{ masters.total_service | currency }}</b>
            <div v-if="helpers.hasAnyServiceDiscountInfo" class="wo-r-calc-disc">
              <div v-for="(total, idx) in helpers.totalServiceWithDiscounts" :key="'tsdo' + idx" class="text-success">
                - w/ disc : {{ total | currency }}
              </div>
            </div>
          </div>
        </div>
        <div class="wo-r-calc-row">
          <span>Total Parts</span>
          <b>{{ masters.total_part | currency }}</b>
        </div>
        <div class="wo-r-grand">
          <span>Grand Total</span>
          <b>{{ models.grand_total | currency }}</b>
        </div>
        <div v-if="helpers.hasAnyServiceDiscountInfo" class="wo-r-disc">
          <div v-for="(total, idx) in helpers.totalGrandWithDiscounts" :key="'gd' + idx" class="text-success">
            - w/ disc : {{ total | currency }}
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';

export default {
  name: 'FormEstimationMobile',
  components: { VehiclePic },
  props: {
    models: { type: Object, required: true },
    masters: { type: Object, required: true },
    customerDeposits: { type: Array, default: () => [] },
    helpers: { type: Object, required: true },
    actions: { type: Object, required: true },
    errors: { type: Object, required: true },
    isEdit: { type: Boolean, default: false },
    vehicleSelected: { type: Boolean, default: false },
  },
};
</script>

<style scoped>
/* =============================================================
   MOBILE (<= 540px) — form estimation
   Card list mengikuti pola estimation view2-mobile.vue.
   Search Vehicle screen = Tampilan SAMA dengan desktop.
   Save/Back ada di FAB (container form2.vue).
============================================================= */

/* --- VARIABEL halaman --- */
.est2-form-mobile {
  --wo-r-gap: 10px;
  --wo-r-pad: 12px;
  --wo-r-sub-size: 9px;
  --wo-r-grand-size: 16px;
  --wo-r-grand-border: 2px;
  --wo-r-disc-size: 10px;

  --efm-engine-height: 220px;
  --efm-engine-left: 50%;
  --efm-cust-height: 200px;
}

.est2-form-mobile .wo-r-card {
  box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));
}

/* --- SEARCH VEHICLE : SAMA dengan desktop --- */
.wo-vehicle-picker {
  width: 100%;
  min-height: 380px;
  box-sizing: border-box;
  display: flex;
  justify-content: center;
  align-items: center;
}
.area-box-search-vehicle {
  width: 100%;
  min-height: 380px;
  border-radius: 16px;
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-sizing: border-box;
  padding: 30px 20px;
}
.search-vehicle-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 16px;
  text-align: center;
}
.search-vehicle-content .search-vehicle-icon {
  width: 44px;
  height: 44px;
  object-fit: contain;
  vertical-align: middle;
  display: inline-block;
}
.search-vehicle-content h4 { font-size: 22px; font-weight: 700; margin: 0; }
.search-vehicle-content p  { font-size: 13px; color: #777; margin: 0; }
.search-vehicle-content .btn-lg { font-size: 13px; padding: 10px 20px; }

/* --- ROW 1 : No + label + dates --- */
.efm-row1 {
  display: flex;
  flex-direction: column;
  gap: 6px;
  width: 100%;
  box-sizing: border-box;
}
.efm-topbar {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 8px;
  width: 100%;
  box-sizing: border-box;
}
.efm-dates-top {
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
  row-gap: 2px;
}
.efm-dates-top .group-item { flex: 0 0 auto; min-width: 0; }
.efm-dates-top .group-item .input-title { margin: 0; font-size: 9px; font-weight: 600; line-height: 1.1; }
.efm-dates-top .separator { padding: 0 6px; font-size: 11px; }

.efm-row1 .area-box {
  flex-direction: column;
  justify-content: flex-start;
  align-items: stretch;
  gap: 10px;
  padding: 12px;
  overflow: hidden;
}
.efm-no-badge {
  align-self: center;
  width: 90%;
  box-sizing: border-box;
  padding: 6px 12px;
  text-align: center;
  font-size: 16px;
  font-weight: 700;
  letter-spacing: 1px;
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  border-radius: 8px;
}
.efm-row1-foot {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  gap: 10px;
  min-width: 0;
}
.efm-row1-label {
  flex: 1 1 auto;
  min-width: 0;
  font-size: 15px;
  font-weight: 600;
  line-height: 1.3;
  overflow-wrap: break-word;
}
.efm-row1-recv {
  flex: 0 1 auto;
  min-width: 0;
  text-align: right;
}
.efm-row1-recv-title { margin: 0; font-size: 9px; font-weight: 500; line-height: 1.2; }

/* --- ROW 2 : type | estimator --- */
.efm-row2 {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  width: 100%;
  padding: 2px 0;
  box-sizing: border-box;
}
.est2-form-mobile .efm-row2 .info-1 { width: 45%; min-width: 0; padding: 0; }
.est2-form-mobile .efm-row2 .info-2 {
  width: 55%; min-width: 0; padding: 0;
  display: flex; flex-direction: row; align-items: center; justify-content: flex-end; gap: 8px;
}
.efm-type-val { font-size: 13px; font-weight: 600; line-height: 1.3; overflow-wrap: break-word; }
.efm-est { display: flex; flex-direction: column; min-width: 0; }
.efm-est-title { font-size: 9px; font-weight: 500; color: #888; line-height: 1.2; }
.efm-est-name { font-size: 11px; font-weight: 700; line-height: 1.3; overflow-wrap: break-word; }

/* --- VEHICLE PIC : width full --- */
.est2-form-mobile .wo-vehicle-pic { width: 100%; min-width: 0; padding: 0; height: auto; }

/* --- ENGINE (info-4) --- */
.est2-form-mobile .info-4 {
  width: 100%;
  min-width: 0;
  padding: 0;
  height: var(--efm-engine-height, 220px);
}
.est2-form-mobile .area-box.area-box-info-4 { background-position: left center; }
.est2-form-mobile .wo-info4-grid {
  left: var(--efm-engine-left, 50%);
  gap: 5px;
  padding: 8px 12px;
  grid-template-columns: minmax(0, 1fr);
}
.est2-form-mobile .info4-item { gap: 8px; min-width: 0; }
.est2-form-mobile .info4-icon { font-size: 24px; }
.est2-form-mobile .info4-icon img { width: 22px; height: 22px; }
.est2-form-mobile .info4-info { min-width: 0; }
.est2-form-mobile .info4-title { font-size: 9px; }
.est2-form-mobile .info4-value {
  font-size: 12px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* --- CUSTOMER (info-5) --- */
.est2-form-mobile .info-5 { width: 100%; min-width: 0; padding: 0; height: var(--efm-cust-height, 200px); }
.est2-form-mobile .wo-info5-weather { top: 8px; right: 8px; }
.est2-form-mobile .wo-info5-weather img { width: 34px; height: 34px; }
.est2-form-mobile .wo-info5-content { left: 12px; right: 12px; bottom: 12px; gap: 8px; }
.est2-form-mobile .wo-info5-customer { gap: 8px; }
.est2-form-mobile .wo-info5-avatar img { width: 50px; height: 50px; }
.est2-form-mobile .wo-info5-name { font-size: 13px; margin: 0 0 2px 0; }
.est2-form-mobile .wo-info5-line { font-size: 11px; margin: 1px 0; }
.est2-form-mobile .wo-info5-line .fa { width: 14px; margin-right: 4px; }
.est2-form-mobile .wo-info5-address { font-size: 10px; gap: 6px; margin-left: 0; margin-bottom: 2px; }

/* --- PIC Name / Phone --- */
.wo-info5-pic { display: flex; flex-direction: row; align-items: center; gap: 8px; min-width: 0; }
.wo-info5-pic-item { display: flex; flex-direction: column; min-width: 0; }
.wo-info5-pic-label { font-size: 8px; font-weight: 500; color: #555; margin: 0; }
.wo-info5-pic .form-control { font-size: 10px; padding: 1px 5px; height: 22px; width: 90px; }

/* --- Odometer input --- */
.efm-odo-input {
  font-size: 11px;
  padding: 1px 4px;
  height: 22px;
  width: 95px;
}
.wo-odo-error { font-size: 8px; line-height: 1.1; }

/* --- Date input --- */
.efm-date-input {
  font-size: 10px;
  padding: 1px 4px;
  height: 22px;
  width: 110px;
}
.wo-date-error { font-size: 8px; line-height: 1.1; }

/* --- Money & qty input di card --- */
.efm-money-input { font-size: 12px; padding: 2px 6px; height: 24px; width: 120px; }
.efm-qty-input   { font-size: 12px; padding: 2px 6px; height: 24px; width: 80px; }

/* --- Header Issue (title + tombol open estimation) --- */
.wo-mid-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
  margin-bottom: 8px;
}
.wo-mid-head .area-title { margin: 0; padding-bottom: 0; }
.wo-issue-open { flex: 0 0 auto; }

/* --- Instruction textarea --- */
.wo-r-instr textarea { width: 100%; font-size: 13px; height: 300px;}

/* --- Card input adjustments --- */
.wo-r-card .form-control { font-size: 12px; }

/* --- Footer --- */
.service-footer-left .wo-est-time-icon {
  width: 16px; height: 16px; object-fit: contain; display: block; flex: 0 0 auto;
}
.est2-form-mobile .service-footer {
  justify-content: space-between;
  flex-wrap: wrap;
  row-gap: 4px;
}
.est2-form-mobile .service-footer-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  min-width: 0;
  margin-left: auto;
}
.est2-form-mobile .service-footer-right .service-total,
.est2-form-mobile .service-footer-right .text-success {
  margin-left: auto;
  text-align: right;
}
.est2-form-mobile .parts-footer { justify-content: flex-end; }
.parts-footer-right { margin-left: auto; }

/* --- Change vehicle button --- */
.wo-pic-change { position: static; flex: 0 0 auto; }

/* --- VehiclePic override (nilai HP) --- */
.est2-form-mobile .vehicle-pic {
  --veh-img-h: 150px;
  --veh-img-out: 0.6;
  --veh-img-maxw: 88%;
  --veh-noicon-size: 22px;
  --veh-noicon-font: 12px;
  --veh-flow-gap: 5px;
  --veh-flow-pad-under: 0px;
  --veh-flow-pad-x: 12px;
  --veh-flow-pad-bottom: 12px;
  --veh-card-h: auto;
  --veh-plate-min-w: 65%;
  --veh-plate-pad: 4px 14px;
  --veh-plate-mt: 2px;
  --veh-nopol-size: 16px;
  --veh-stnk-size: 11px;
  --veh-odo-icon: 22px;
  --veh-odo-size: 16px;
  --veh-brand-size: 17px;
  --veh-color-size: 11px;
  --veh-color-icon: 13px;
  --veh-vin-icon: 22px;
  --veh-vin-val-size: 12px;
  --veh-hist-icon: 20px;
}
</style>