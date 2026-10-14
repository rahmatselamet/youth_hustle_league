<template>
  <div class="view-estimation-2 form-mode">
    <!-- ============================================================
         STEP 1 : SEARCH VEHICLE (ADD mode - vehicle belum dipilih)
         Tampilan SAMA untuk semua device (desktop / tablet / mobile)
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

    <!-- ============================================================
         STEP 2 : FULL FORM (edit mode ATAU add mode setelah vehicle dipilih)
    ============================================================ -->
    <template v-else>
      <input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle" />
      <div v-if="errors.has('Vehicle')">
        <p class="text-danger text-center">{{ errors.first('Vehicle') }}</p>
      </div>

      <!-- ============ WO ROW UP ============ -->
      <div class="wo-row-up">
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

        <div class="wo-info">
          <!-- Baris ATAS : 3 kolom -->
          <div class="wo-info-row-up">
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

          <!-- Baris BAWAH : 2 kolom -->
          <div class="wo-info-row-down">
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
                      <p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p>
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
          </div>
        </div>
      </div>
      <!-- /wo-row-up -->

      <!-- ============ WO ROW DOWN ============ -->
      <div class="wo-row-down">
        <!-- KOLOM 1 : ISSUE INFORMATION -->
        <div class="row-down-col row-down-issue">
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
            <div class="issue-scroll">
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
            <div class="issue-instruction">
              <h6 class="area-title">Instruction</h6>
              <textarea rows="4" class="form-control" style="font-size: 16px;" v-model="models.instruction"></textarea>
            </div>
          </div>
        </div>

        <!-- SISI KANAN -->
        <div class="row-down-right">
          <div class="row-down-right-top">
            <!-- SERVICE INFORMATION -->
            <div class="row-down-col row-down-service">
              <div class="area-box">
                <h6 class="area-title">Service Information</h6>
                <div class="service-scroll">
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
                                <a
                                  href="javascript:void(0)"
                                  class="btn btn-transparent btn-sm text-brown"
                                  @click="actions.openServiceModal(k)"
                                >
                                  <i class="fa fa-search mr-2" />Search Service
                                </a>
                              </div>
                              <div
                                v-else
                                class="my-1 cursor-pointer"
                                @click="actions.openServiceModal(k)"
                              >
                                <p class="m-0 fw-700">{{ v.service.code }}</p>
                                <p class="m-0 fw-500">{{ v.service.service_name }}</p>
                                <div style="font-size:10px;color:#888;">{{ v.service.other_name }}</div>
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
                  <div class="service-footer-left text-muted">
                    <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
                    <span>Est. Time</span>
                    <strong>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</strong>
                  </div>
                  <div class="service-footer-right">
                    <div class="service-total">Total Service : <strong>{{ masters.total_service | currency }}</strong></div>
                    <div v-if="helpers.hasAnyServiceDiscountInfo">
                      <div
                        v-for="(total, idx) in helpers.totalServiceWithDiscounts"
                        :key="'total-disc-' + idx"
                        class="text-success"
                        style="font-size:12px;"
                      >
                        - w/ disc : {{ total | currency }}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- PARTS INFORMATION -->
            <div class="row-down-col row-down-parts">
              <div class="area-box customer-order-part-box" v-if="customerDeposits.length > 0">
                <h6 class="area-title">Customer Order Part</h6>
                <div class="customer-part-scroll">
                  <table class="table b-table table-striped customer-part-table">
                    <thead>
                      <tr>
                        <th width="40%">Part</th>
                        <th width="15%">Qty</th>
                        <th width="15%">Price</th>
                        <th width="20%">Available Stock</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop' + item.id">
                        <td>
                          <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                          <div class="size12 text-gray-500">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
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
              <div class="area-box parts-info-box">
                <h6 class="area-title">Parts Information</h6>
                <div class="parts-scroll">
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
                                <a
                                  href="javascript:void(0)"
                                  class="btn btn-transparent btn-sm text-brown"
                                  @click="actions.openPartModal(k)"
                                >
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
            </div>
          </div>
          <!-- /row-down-right-top -->

          <!-- CALCULATION -->
          <div class="row-down-calc glass">
            <div class="calc-left">
              <div class="calc-left-item">
                <img class="calc-left-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
                <span class="calc-left-label text-muted">Est. Cost</span>
                <money v-model="models.estimation_cost" class="form-control wo-calc-cost-input"></money>
              </div>
            </div>
            <div class="calc-inner">
              <div class="calc-block">
                <span class="calc-row-label">Grand Total</span>
                <span class="calc-row-value">{{ models.grand_total | currency }}</span>
              </div>
              <div v-if="helpers.hasAnyServiceDiscountInfo" class="calc-disc">
                <div
                  v-for="(total, idx) in helpers.totalGrandWithDiscounts"
                  :key="'grand-disc-' + idx"
                  class="text-success"
                  style="font-size:12px;"
                >
                  - w/ disc : {{ total | currency }}
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /row-down-right -->
      </div>
      <!-- /wo-row-down -->
    </template>
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';

export default {
  name: 'FormEstimationDesktop',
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
   DESKTOP (>= 1033px) — form estimation
   Style = SALINAN dari form2.vue lama (tidak ada yang dihilangkan)
============================================================= */

/* Lebar kolom SERVICE / PARTS khusus form (45% : 55%) */
@media (min-width: 993px) {
  .row-down-service { width: 45%; }
  .row-down-parts   { width: 55%; }
}

/* Instruction textarea (form) */
.issue-instruction textarea {
  height: 92%;
  min-height: 120px;
  font-size: 13px;
}

/* Button OPEN ESTIMATION di header Issue */
.issue-header {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
}
.issue-header .area-title {
  margin: 0;
  padding-bottom: 0;
}
.wo-issue-open { flex: 0 0 auto; }

/* STEP 1 : SEARCH VEHICLE SCREEN (ADD mode) */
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
  box-sizing: border-box;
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

/* Button ganti vehicle */
.wo-pic-change {
  position: static;
  flex: 0 0 auto;
}

/* FORM INPUT SIZING */
.form-mode .form-control { font-size: 13px; }
.form-mode .info-3-left  { width: 42%; }
.form-mode .info-3-right { width: 58%; }
.form-mode .wo-info5-overlay  { height: 85%; }
.form-mode .wo-info5-content  { gap: 8px; bottom: 10px; }
.form-mode .wo-info5-avatar img { width: 75px; height: 75px; }
.form-mode .wo-info5-name  { font-size: 18px; }
.form-mode .wo-info5-line  { font-size: 14px; }
.form-mode .wo-info5-line .fa { font-size: 16px; }

@media (min-width: 993px) {
  .form-mode .wo-info-row-up   { height: 30%; }
  .form-mode .wo-info-row-down { height: 70%; }
}

.service-table .form-control,
.parts-table .form-control,
.issue-table .form-control {
  font-size: 14px;
  padding: 2px 6px;
  height: 24px;
}

/* ODOMETER INPUT di vehicle pic */
.wo-odo-input {
  font-size: 12px;
  padding: 1px 4px;
  height: 22px;
  width: 108px;
}
.wo-odo-error { font-size: 9px; line-height: 1.1; }

/* DATE INPUT di info-3 */
.wo-date-input {
  font-size: 11px;
  padding: 1px 4px;
  height: 22px;
  width: 110px;
}
.wo-date-error { font-size: 9px; line-height: 1.1; }

/* PIC Name / PIC Phone input */
.wo-info5-pic {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  min-width: 0;
}
.wo-info5-pic-item {
  display: flex;
  flex-direction: column;
  min-width: 0;
}
.wo-info5-pic-label {
  font-size: 12px;
  font-weight: 500;
  color: #555;
  margin: 0;
}
.wo-info5-pic .form-control {
  font-size: 11px;
  padding: 1px 6px;
  height: 22px;
  width: 108px;
}

/* Est. Cost INPUT */
.wo-calc-cost-input {
  width: 110px;
  height: 24px;
  padding: 1px 6px;
  font-size: 12px;
}

.parts-footer-right { margin-left: auto; }

@media (max-width: 992px) {
  .row-down-calc {
    flex-wrap: wrap;
    row-gap: 6px;
    padding-top: 8px;
    padding-bottom: 8px;
  }
}

/* Est. Time icon */
.service-footer-left .wo-est-time-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}

/* Calc layout */
.row-down-calc {
  justify-content: space-between;
  gap: 12px;
}
.calc-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 4px;
  min-width: 0;
}
.calc-left-item {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 6px;
  min-width: 0;
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
}
.calc-left-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}
.calc-left-label { font-weight: 600; }

/* ADJUST VehiclePic — nilai IDENTIK dengan form2.vue lama */
.form-mode .vehicle-pic {
  --veh-img-h: 200px;
  --veh-img-out: 0.54;
  --veh-img-maxw: 88%;
  --veh-noicon-size: 18px;
  --veh-noicon-font: 12px;
  --veh-flow-gap: 5px;
  --veh-flow-pad-under: 0px;
  --veh-flow-pad-x: 20px;
  --veh-flow-pad-bottom: 12px;
  --veh-card-h: 300px;
  --veh-plate-min-w: 35%;
  --veh-plate-pad: 4px 14px;
  --veh-plate-mt: 2px;
  --veh-plate-bg: rgb(85, 85, 85);
  --veh-plate-radius: 6px;
  --veh-plate-shadow: 0 2px 10px 0 rgba(0, 0, 0, 0.35);
  --veh-plate-color: #ffffff;
  --veh-nopol-size: 22px;
  --veh-nopol-space: 3px;
  --veh-plate-line-h: 2px;
  --veh-plate-line-bg: #ffffff;
  --veh-plate-line-margin: 3px 0;
  --veh-stnk-size: 11px;
  --veh-stnk-space: 2px;
  --veh-odo-gap: 6px;
  --veh-odo-icon: 20px;
  --veh-odo-size: 18px;
  --veh-road-speed: 1.5s;
  --veh-road-thick: 10px;
  --veh-road-tilt: -40deg;
  --veh-road-radius: 4px;
  --veh-road-gap: 6px;
  --veh-road-pad: 4px;
  --veh-road-end-gap: 8px;
  --veh-road-dot-size: 10px;
  --veh-road-dot-border: 2px;
  --veh-road-dot-color: var(--uki-focus, rgba(185, 77, 31, 0.55));
  --veh-road-dot-bg: #ffffff;
  --veh-road-idle: rgba(185, 77, 31, 0.14);
  --veh-road-lit: linear-gradient(90deg, var(--uki-brand-deep, #b94d1f) 0%, var(--uki-brand-solid, #bb3e08) 100%);
  --veh-spec-gap: 2px;
  --veh-line1-gap: 8px;
  --veh-name-gap: 6px;
  --veh-brand-size: 18px;
  --veh-type-size: 14px;
  --veh-color-size: 12px;
  --veh-color-icon: 14px;
  --veh-color-gap: 4px;
  --veh-model-size: 12px;
  --veh-model-color: #666666;
  --veh-vin-icon: 28px;
  --veh-vin-gap: 8px;
  --veh-vin-info-gap: 2px;
  --veh-vin-label-size: 12px;
  --veh-vin-label-color: #888888;
  --veh-vin-val-size: 18px;
  --veh-hist-pad: 5px 8px;
  --veh-hist-icon: 28px;
  --veh-hist-bg: rgba(255, 255, 255, 0.55);
  --veh-hist-radius: 8px;
  --veh-hist-hover-bg: rgba(192, 192, 192, 0.55);
}
</style>