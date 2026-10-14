<template>
  <div class="view-estimation-2 wo-r-wrap est2-form-tablet">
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

      <!-- ============ BARIS 1 : info-1 | info-2 | info-3 ============ -->
      <div class="eft-row1">
        <div class="info-1">
          <div class="area-box area-box-type">
            <div class="type-badge">
              <span class="type-abbr-info1">{{ helpers.typeAbbr }}</span>
              <span class="type-full-info1">{{ models.type }}</span>
            </div>
          </div>
        </div>
        <div class="info-2">
          <div class="area-box area-box-type">
            <div class="type-badge">
              <span class="type-full-info2"><i class="fa fa-user"></i> Estimator</span>
              <span class="type-abbr-info2">{{ (models.created_by && models.created_by.name) ? models.created_by.name : '-' }}</span>
            </div>
          </div>
        </div>
        <div class="info-3">
          <div class="area-box info-3-rows">
            <!-- BARIS ATAS : No (rata kiri) | judul halaman (rata kanan) -->
            <div class="info-3-row">
              <div class="info-3-left">
                <div v-if="models.no" class="badge badge-primary info-3-no">{{ models.no }}</div>
                <div v-else>-</div>
              </div>
              <div class="info-3-right">
                <div class="area-title-info-3">{{ $route.meta.label }}</div>
              </div>
            </div>
            <!-- BARIS BAWAH : Date of Receive Car (rata kiri) | Estimation + Expire date (rata kanan) -->
            <div class="info-3-row">
              <div class="info-3-left">
                <div class="info-3-date">
                  <p class="info-3-date-title">Date of Receive Car</p>
                  <input
                    type="date"
                    class="form-control wo-date-input"
                    v-model="models.submission_date"
                    v-validate="'required'"
                    data-vv-name="Date of Receive Car"
                  />
                  <div v-if="errors.has('Date of Receive Car')" class="wo-date-error">
                    <span class="text-danger">{{ errors.first('Date of Receive Car') }}</span>
                  </div>
                </div>
              </div>
              <div class="info-3-right">
                <div class="input-group align-items-center info-3-dates" style="justify-content: flex-end; text-align: right;">
                  <div class="group-item">
                    <p class="input-title">Estimation Date</p>
                    <input
                      type="date"
                      class="form-control wo-date-input"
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
                    <p class="input-title">Expire Date</p>
                    <input
                      type="date"
                      class="form-control wo-date-input"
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
            </div>
          </div>
        </div>
      </div>

      <!-- ============ BARIS 2 : vehicle pic | engine ============ -->
      <div class="eft-row2">
        <vehicle-pic :models="models" @open-history="actions.openVehicleHistoryModal">
          <template v-slot:odo>
            <div class="wo-odo-block">
              <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
              <div class="wo-odo-info">
                <input
                  type="number"
                  class="form-control wo-odo-input"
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
      </div>

      <!-- ============ BARIS 3 : customer (info-5, full width) ============ -->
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

      <!-- ============ ISSUE INFORMATION ============ -->
      <div class="area-box">
        <div class="issue-header">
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
        <div class="table-responsive">
          <table class="table b-table table-striped issue-table">
            <thead>
              <tr>
                <th width="70%">Issue</th>
                <th class="text-center" width="30%"></th>
              </tr>
            </thead>
            <tbody>
              <template v-if="models.complaints.length > 0">
                <tr v-for="(v, k) in models.complaints" :key="'iss' + k">
                  <td><input type="text" class="form-control" v-model="v.complaint" required /></td>
                  <td align="center">
                    <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.complaints.splice(k, 1)">
                      <i class="fa fa-trash"></i>
                    </a>
                    <a
                      class="btn btn-success btn-sm my-1"
                      v-if="(k + 1) == models.complaints.length"
                      href="javascript:void(0)"
                      @click="actions.addComplaint"
                    >
                      <i class="fa fa-plus"></i>
                    </a>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td colspan="2" align="center">
                  <a href="javascript:void(0);" @click="actions.addComplaint" class="btn btn-success btn-sm">
                    <i class="fa fa-plus mr-2"></i> Issue
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="wo-r-instr">
          <h6 class="area-title">Instruction</h6>
          <textarea rows="4" class="form-control" v-model="models.instruction"></textarea>
        </div>
      </div>

      <!-- ============ SERVICE INFORMATION ============ -->
      <div class="area-box">
        <h6 class="area-title">Service Information</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped service-table">
            <thead>
              <tr>
                <th width="55%">Service</th>
                <th width="35%">Price</th>
                <th class="text-center" width="10%"></th>
              </tr>
            </thead>
            <tbody>
              <template v-if="models.services.length > 0">
                <tr v-for="(v, k) in models.services" :key="'svc' + k">
                  <td>
                    <div class="form-group-border">
                      <div v-if="!v.service.id" class="text-center">
                        <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openServiceModal(k)">
                          <i class="fa fa-search mr-2" />Search Service
                        </a>
                      </div>
                      <div v-else class="my-1 cursor-pointer" @click="actions.openServiceModal(k)">
                        <p class="m-0 fw-700">{{ v.service.code }}</p>
                        <p class="m-0 fw-500">{{ v.service.service_name }}</p>
                        <div class="wo-r-sub">{{ v.service.other_name }}</div>
                        <template v-if="v.service.id">
                          <i class="fa fa-clock-o mr-1"></i> <b>{{ v.service.service_time }} Hours</b><br />
                          {{ v.service.other_information }}
                        </template>
                      </div>
                    </div>
                  </td>
                  <td>
                    <money v-model="v.service.price" class="form-control"></money>
                    <span>
                      <template v-if="v.discounts && v.discounts.length > 0 && (!v.service.original_price || v.service.price >= v.service.original_price)">
                        <div
                          v-for="(d, i) in v.discounts"
                          :key="'sd' + i"
                          class="text-success ml-2 mt-1"
                          style="font-size:12px;"
                        >
                          <template v-if="d.discount_type === 'percent'">
                            {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> |
                            {{ (v.service.price - (v.service.price * d.value / 100)) | currency }}
                          </template>
                          <template v-else-if="d.discount_type === 'nominal'">
                            <i class="fa fa-money mr-1"></i> {{ d.value | currency }} |
                            {{ (v.service.price - d.value) | currency }}
                          </template>
                          <template v-else>{{ d.value }}</template>
                          <template v-if="d.terms_cond">
                            <div class="text-muted" style="font-size:11px;"><b>Terms:</b> {{ d.terms_cond }}</div>
                          </template>
                        </div>
                      </template>
                    </span>
                  </td>
                  <td align="center">
                    <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.services.splice(k, 1)">
                      <i class="fa fa-trash"></i>
                    </a>
                    <a
                      class="btn btn-success btn-sm my-1"
                      v-if="(k + 1) == models.services.length"
                      href="javascript:void(0)"
                      @click="actions.addServices"
                    >
                      <i class="fa fa-plus"></i>
                    </a>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td colspan="3" align="center">
                  <a href="javascript:void(0);" @click="actions.addServices" class="btn btn-success btn-sm">
                    <i class="fa fa-plus mr-2"></i> Service
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="service-footer">
          <!-- <div class="service-footer-left text-muted">
            <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
            <span>Est. Time</span>
            <strong>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</strong>
          </div> -->
          <div class="service-footer-right">
            <div class="service-total">Total Service : <strong>{{ masters.total_service | currency }}</strong></div>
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

      <!-- ============ CUSTOMER ORDER PART ============ -->
      <div class="area-box" v-if="customerDeposits.length > 0">
        <h6 class="area-title">Customer Order Part</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped customer-part-table">
            <thead>
              <tr>
                <th width="40%">Part</th>
                <th width="15%">Qty</th>
                <th width="15%">Price</th>
                <th width="30%">Available Stock</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop' + item.id">
                <td>
                  <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                  <div class="wo-r-sub">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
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
                  >{{ item.available_stock }}</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- ============ PARTS INFORMATION ============ -->
      <div class="area-box">
        <h6 class="area-title">Parts Information</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped parts-table">
            <thead>
              <tr>
                <th width="43%">Part</th>
                <th class="text-right" width="12%">Qty</th>
                <th class="text-right" width="15%">Price</th>
                <th class="text-right" width="15%">Total</th>
                <th class="text-center" width="10%"></th>
              </tr>
            </thead>
            <tbody>
              <template v-if="models.parts.length > 0">
                <tr v-for="(v, k) in models.parts" :key="'prt' + k">
                  <td>
                    <div class="form-group-border">
                      <div v-if="!v.part.id" class="text-center">
                        <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openPartModal(k)">
                          <i class="fa fa-search mr-2" />Search Part
                        </a>
                      </div>
                      <div v-else class="my-1 cursor-pointer" @click="actions.openPartModal(k, true)">
                        <p class="m-0 fw-700">{{ v.part.barcode }}</p>
                        <p class="m-0">{{ v.part.part_name }}</p>
                      </div>
                    </div>
                  </td>
                  <td><input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any" /></td>
                  <td align="right"><money v-model="v.price" class="form-control"></money></td>
                  <td align="right">{{ (v.qty * v.price) | currency }}</td>
                  <td align="center">
                    <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.parts.splice(k, 1)">
                      <i class="fa fa-trash"></i>
                    </a>
                    <a
                      class="btn btn-success btn-sm my-1"
                      v-if="(k + 1) == models.parts.length"
                      href="javascript:void(0)"
                      @click="actions.addParts"
                    >
                      <i class="fa fa-plus"></i>
                    </a>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td colspan="5" align="center">
                  <a href="javascript:void(0);" @click="actions.addParts" class="btn btn-success btn-sm">
                    <i class="fa fa-plus mr-2"></i> Part
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="parts-footer">
          <div class="parts-footer-right">Total Parts : <strong>{{ masters.total_part | currency }}</strong></div>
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
          <money v-model="models.estimation_cost" class="form-control wo-calc-cost-input"></money>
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
  name: 'FormEstimationTablet',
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
   TABLET (541–1032px) — form estimation
   Layout mengikuti pola estimation view2-tablet.vue.
   Search Vehicle screen = Tampilan SAMA dengan desktop.
============================================================= */

/* --- VARIABEL halaman --- */
.est2-form-tablet {
  --eft-row1-info1: 15%;
  --eft-row1-info2: 15%;
  --eft-row1-info3: 70%;
  --eft-row2-pic: 55%;
  --eft-row2-engine: 45%;
  --eft-row2-height: 280px;
  --eft-engine-grid-left: 48%;
  --eft-cust-height: 240px;

  --wo-r-gap: 12px;
  --wo-r-pad: 12px 14px;
  --wo-r-sub-size: 11px;
  --wo-r-grand-size: 18px;
  --wo-r-grand-border: 3px;
  --wo-r-disc-size: 12px;
}

/* --- SEARCH VEHICLE : SAMA dengan desktop --- */
.wo-vehicle-picker {
  width: 100%;
  min-height: 460px;
  box-sizing: border-box;
  display: flex;
  justify-content: center;
  align-items: center;
}
.area-box-search-vehicle {
  width: 100%;
  min-height: 460px;
  border-radius: 16px;
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-sizing: border-box;
  padding: 40px;
}
.search-vehicle-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 18px;
  text-align: center;
}
.search-vehicle-content .search-vehicle-icon {
  width: 52px;
  height: 52px;
  object-fit: contain;
  vertical-align: middle;
  display: inline-block;
}
.search-vehicle-content h4 { font-size: 26px; font-weight: 700; margin: 0; }
.search-vehicle-content p  { font-size: 14px; color: #777; margin: 0; }
.search-vehicle-content .btn-lg { font-size: 14px; padding: 10px 22px; }

/* --- BARIS 1 : info-1 | info-2 | info-3 --- */
.eft-row1 {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  gap: 2px;
  width: 100%;
  height: auto;
  box-sizing: border-box;
}
.est2-form-tablet .eft-row1 .info-1 { width: var(--eft-row1-info1, 15%); padding: 0 6px 0 0; }
.est2-form-tablet .eft-row1 .info-2 { width: var(--eft-row1-info2, 15%); padding: 0 6px; }
.est2-form-tablet .eft-row1 .info-3 { width: var(--eft-row1-info3, 70%); padding: 0 0 0 6px; }

.eft-row1 .info-3 .area-box { padding: 8px 12px; overflow: hidden; }
.eft-row1 .info-3 .info-3-rows { gap: 4px; }
.eft-row1 .info-3 .info-3-left { gap: 4px; width: 40%; }
.eft-row1 .info-3 .info-3-no { font-size: 20px; }
.eft-row1 .info-3 .info-3-date-title { font-size: 9px; margin: 0; }
.eft-row1 .info-3 .info-3-date-val { font-size: 13px; }
.eft-row1 .info-3 .info-3-right { padding: 0; gap: 18px; }
.eft-row1 .info-3 .area-title-info-3 { font-size: 20px; line-height: 1.2; }
.eft-row1 .info-3 .group-item .input-title { font-size: 10px; line-height: 1.1; margin: 0; }
.eft-row1 .info-3 .group-item > p:not(.input-title) { font-size: 13px; line-height: 1.2; margin: 0; }
.eft-row1 .info-3 .separator { padding: 0 8px; }

/* --- BARIS 2 : vehicle pic | engine --- */
.eft-row2 {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  gap: 12px;
  width: 100%;
  min-height: var(--eft-row2-height, 280px);
  box-sizing: border-box;
}
.est2-form-tablet .eft-row2 .wo-vehicle-pic { width: var(--eft-row2-pic, 55%); min-width: 0; padding: 0; }
.est2-form-tablet .eft-row2 .info-4 { width: var(--eft-row2-engine, 45%); min-width: 0; padding: 0; }

.eft-row2 .area-box.area-box-info-4 {
  background-size: contain;
  background-position: left center;
  background-repeat: no-repeat;
}
.eft-row2 .wo-info4-grid {
  left: var(--eft-engine-grid-left, 48%);
  gap: 5px;
  padding: 8px 14px;
  grid-template-columns: minmax(0, 1fr);
}
.eft-row2 .info4-item { gap: 8px; min-width: 0; }
.eft-row2 .info4-icon { font-size: 24px; }
.eft-row2 .info4-icon img { width: 22px; height: 22px; }
.eft-row2 .info4-info { min-width: 0; }
.eft-row2 .info4-title { font-size: 9px; }
.eft-row2 .info4-value {
  font-size: 14px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* <= 767px : pic & engine di-stack */
@media (max-width: 767px) {
  .eft-row2 { flex-direction: column; min-height: 0; }
  .est2-form-tablet .eft-row2 .wo-vehicle-pic,
  .est2-form-tablet .eft-row2 .info-4 { width: 100%; }
  .eft-row2 .wo-vehicle-pic { min-height: 260px; }
  .eft-row2 .info-4 { min-height: 230px; }
}

/* --- BARIS 3 : customer --- */
.est2-form-tablet .info-5 {
  width: 100%;
  padding: 0;
  height: var(--eft-cust-height, 240px);
}

/* --- BUTTON OPEN ESTIMATION --- */
.issue-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
}
.issue-header .area-title { margin: 0; padding-bottom: 0; }
.wo-issue-open { flex: 0 0 auto; }

/* --- Instruction textarea --- */
.wo-r-instr textarea {
  width: 100%;
  font-size: 13px;
  min-height: 300px;
}

/* --- Input sizing --- */
.form-mode .form-control { font-size: 13px; }
.service-table .form-control,
.parts-table .form-control,
.issue-table .form-control {
  font-size: 13px;
  padding: 2px 6px;
  height: 24px;
}

/* --- Odometer input --- */
.wo-odo-input {
  font-size: 12px;
  padding: 1px 4px;
  height: 22px;
  width: 108px;
}
.wo-odo-error { font-size: 9px; line-height: 1.1; }

/* --- Date input --- */
.wo-date-input {
  font-size: 11px;
  padding: 1px 4px;
  height: 22px;
  width: 110px;
}
.wo-date-error { font-size: 9px; line-height: 1.1; }

/* --- PIC Name / Phone --- */
.wo-info5-pic {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  min-width: 0;
}
.wo-info5-pic-item { display: flex; flex-direction: column; min-width: 0; }
.wo-info5-pic-label { font-size: 12px; font-weight: 500; color: #555; margin: 0; }
.wo-info5-pic .form-control { font-size: 11px; padding: 1px 6px; height: 22px; width: 108px; }

/* --- Est. Cost input --- */
.wo-calc-cost-input { width: 110px; height: 24px; padding: 1px 6px; font-size: 12px; }

/* --- Footer service --- */
.service-footer-left .wo-est-time-icon {
  width: 16px; height: 16px; object-fit: contain; display: block; flex: 0 0 auto;
}
.est2-form-tablet .service-footer,
.est2-form-tablet .parts-footer { justify-content: flex-end; }
.parts-footer-right { margin-left: auto; }

/* --- Change vehicle button --- */
.wo-pic-change { position: static; flex: 0 0 auto; }

/* --- VehiclePic override (nilai tablet, sama estimation view2-tablet) --- */
.est2-form-tablet .vehicle-pic {
  --veh-img-h: 160px;
  --veh-img-out: 0.6;
  --veh-img-maxw: 88%;
  --veh-noicon-size: 22px;
  --veh-noicon-font: 12px;
  --veh-flow-gap: 5px;
  --veh-flow-pad-under: 0px;
  --veh-flow-pad-x: 15px;
  --veh-flow-pad-bottom: 12px;
  --veh-card-h: 280px;
  --veh-plate-min-w: 45%;
  --veh-plate-pad: 4px 14px;
  --veh-plate-mt: 2px;
  --veh-nopol-size: 14px;
  --veh-stnk-size: 9px;
  --veh-odo-icon: 22px;
  --veh-odo-size: 16px;
  --veh-brand-size: 17px;
  --veh-color-size: 13px;
  --veh-color-icon: 13px;
  --veh-vin-icon: 22px;
  --veh-vin-val-size: 14px;
  --veh-hist-icon: 20px;
}
</style>