<template>
  <div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
        <div class="view-estimation-2">
          <!-- ============================================================
          WO ROW UP (baris atas utama) — width: 100%
          ============================================================= -->
          <div class="wo-row-up">
            <!-- ============ Kolom 1 : WO VEHICLE PIC ============ -->
            <div class="wo-vehicle-pic">
              <div class="area-box area-vehicle-pic">
                <!-- ============================================================
                    WO VEHICLE PIC : pola dashboard-profile
                    LAYER 1 = gambar (seperti .img-profile di dashboard)
                    LAYER 2 = caption nilai2 (seperti .img-profile-caption) DI ATAS gambar
                ============================================================ -->
                <div class="wo-pic-wrapper">
                  <!-- LAYER 1 : GAMBAR kendaraan (80% box, max 300x185) -->
                  <img
                    v-if="models.vehicle_detail.model_detail && models.vehicle_detail.model_detail.image"
                    :src="models.vehicle_detail.model_detail.image"
                    class="wo-pic-img"
                    alt="Vehicle Picture"
                  />
                  <div v-else class="wo-pic-noimage">
                    <i class="fa fa-car"></i>
                    <p>Vehicle Picture</p>
                  </div>
                  <!-- LAYER 2 : CAPTION panel KIRI (gaya area-box-info-4) -->
                  <div class="wo-pic-caption">
                    <!-- BAGIAN 1 : Brand / Type / Model | Tahun -->
                    <div class="wo-pc-top">
                      <p class="wo-pc-brand" v-if="models.vehicle_detail.brand_detail">{{ models.vehicle_detail.brand_detail.name }}</p>
                      <p class="wo-pc-type" v-if="models.vehicle_detail.type_detail">{{ models.vehicle_detail.type_detail.name }}</p>
                      <p class="wo-pc-model" v-if="models.vehicle_detail.model_detail">
                        {{ models.vehicle_detail.model_detail.model }} | {{ models.vehicle_detail.year_production }}<br>
                        <img class="wo-pc-ic-img-small" src="/img/icon/color_wheel.png"/> {{ models.vehicle_detail.color_detail ? models.vehicle_detail.color_detail.name : 'N/A' }}
                      </p>
                    </div>
                    <!-- BAGIAN 3 : VIN -->
                    <div class="wo-pc-row">
                      <img class="wo-pc-ic-img" src="/img/icon/chassis.png" alt="VIN" />
                      <div class="wo-pc-info">
                        <span class="wo-pc-label">VIN</span>
                        <span class="wo-pc-val">{{ models.vehicle_detail.chassis_number }}</span>
                      </div>
                    </div>
                  </div>
                  <!-- PLAT NOMOR : pojok kanan atas (background hitam, teks putih) -->
                  <div class="wo-pic-plate">
                    <p class="wo-plate-nopol">{{ models.vehicle_detail.vehicle_number }}</p>
                    <span class="wo-plate-line"></span>
                    <p class="wo-plate-stnk">{{ models.vehicle_detail.stnk_date | formatDate }}</p>
                  </div>
                  <!-- ODOMETER + HISTORY : pojok kanan bawah -->
                  <div class="wo-pic-odo">
                    <div class="wo-odo-block">
                      <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
                      <div class="wo-odo-info">
                        <span class="wo-odo-label">Odometer</span>
                        <span class="wo-odo-val">{{ models.odometer_in | currency }}</span>
                      </div>
                    </div>
                    <!-- ICON HISTORY : klik -> buka VehicleHistoryModal -->
                    <button type="button" class="wo-odo-history" @click="actions.openVehicleHistoryModal()" title="Vehicle History">
                      <img class="wo-odo-img" src="/img/icon/history.png" alt="History" />
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <!-- ============ Kolom 2 : WO INFO ============ -->
            <div class="wo-info">
              <!-- Baris ATAS dari wo-info (3 kolom) -->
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
                      <span class="type-full-info2">
                        <i class="fa fa-user"></i> Estimator</span>
                      <span class="type-abbr-info2">{{models.created_by.name}}</span>
                    </div>
                  </div>
                </div>
                <div class="info-3">
                  <div class="area-box">
                    <!-- KOLOM KIRI : {{models.no}} + Date of Receive Car -->
                    <div class="info-3-left">
                      <div class="badge badge-primary info-3-no">{{models.no}}</div>
                      <div class="info-3-date">
                        <p class="info-3-date-title">Date of Receive Car</p>
                        <p class="info-3-date-val">{{models.submission_date | formatDate}}</p>
                      </div>
                    </div>
                    <!-- KOLOM KANAN : 2 baris -->
                    <div class="info-3-right">
                      <!-- Baris ATAS : {{$route.meta.label}} -->
                      <div class="area-title-info-3">{{$route.meta.label}}</div>
                      <!-- Baris BAWAH : estimation date / expire date -->
                      <div class="input-group align-items-center info-3-dates" style="justify-content: flex-end; text-align: right;">
                        <div class="group-item">
                          <p class="input-title">Estimation Date</p>
                          <p>{{models.date | formatDate}}</p>
                        </div>
                        <div class="separator text-muted">
                          /
                        </div>
                        <div class="group-item">
                          <p class="input-title">Expire Date</p>
                          <p>{{models.expired_at | formatDate}}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Baris BAWAH dari wo-info (2 kolom) -->
              <div class="wo-info-row-down">
                <div class="info-4">
                  <div class="area-box area-box-info-4">
                    <!-- CAPTION DI ATAS BACKGROUND : 1 kolom — icon kiri, teks kanan -->
                    <div class="wo-info4-grid" v-if="models.vehicle_detail.model_detail">
                      <!-- 1. ENGINE NAME -->
                      <div class="info4-item">
                        <div class="info4-icon">
                          <img src="/img/icon/engine.png" alt="Engine" />
                        </div>
                        <div class="info4-info">
                          <p class="info4-title">Engine Name</p>
                          <p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p>
                        </div>
                      </div>
                      <!-- 2. ENGINE NUMBER -->
                      <div class="info4-item">
                        <div class="info4-icon">
                          <img src="/img/icon/eight.png" alt="Engine Number" />
                        </div>
                        <div class="info4-info">
                          <p class="info4-title">Engine Number</p>
                          <p class="info4-value">{{ models.vehicle_detail.engine_number }}</p>
                        </div>
                      </div>
                      <!-- 3. VOLUME (cc) -->
                      <div class="info4-item">
                        <div class="info4-icon">
                          <img src="/img/icon/cc.png" alt="Volume" />
                        </div>
                        <div class="info4-info">
                          <p class="info4-title">Volume</p>
                          <p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p>
                        </div>
                      </div>
                      <!-- 4. CYLINDER -->
                      <div class="info4-item">
                        <div class="info4-icon">
                          <img src="/img/icon/piston.png" alt="Cylinder" />
                        </div>
                        <div class="info4-info">
                          <p class="info4-title">Cylinder</p>
                          <p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p>
                        </div>
                      </div>
                      <!-- 5. TRANSMISSION (MT / AT) -->
                      <div class="info4-item">
                        <div class="info4-icon">
                          <img
                            v-if="(models.vehicle_detail.transmission || '').toUpperCase() === 'MT'"
                            src="/img/icon/mt.png"
                            alt="MT"
                          />
                          <img
                            v-else
                            src="/img/icon/at.png"
                            alt="AT"
                          />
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
                  <div
                    class="area-box area-box-info-5"
                    :style="{ backgroundImage: 'url(' + helpers.cloudBackground + ')' }"
                  >
                    <!-- ICON CUACA POJOK KANAN ATAS -->
                    <div class="wo-info5-weather">
                      <img :src="helpers.weatherIcon" alt="Weather" />
                    </div>
                    <!-- OVERLAY PUTIH TRANSPARAN dari bawah ke atas (60% box) -->
                    <div class="wo-info5-overlay"></div>
                    <!-- KONTEN INFO 5 : data pelanggan -->
                    <div class="wo-info5-content" v-if="models.customer_detail">
                      <!-- FOTO + NAMA + PIC + PHONE (sejajar kiri-kanan) -->
                      <div class="wo-info5-customer">
                        <div class="wo-info5-avatar">
                          <img src="/img/user.png" alt="Customer" />
                        </div>
                        <div class="wo-info5-nama">
                          <p class="wo-info5-name">{{ models.customer_detail.name }}</p>
                          <p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ models.customer_detail.phone }}</p>
                          <p class="wo-info5-line"><i class="fa fa-user text-muted"></i> PIC : {{ models.pic_name }} | {{ models.pic_phone }}</p>
                        </div>
                      </div>
                      <!-- ALAMAT -->
                      <div class="wo-info5-address">
                        <i class="fa fa-map-marker text-danger"></i>
                        <span>
                          {{ models.customer_detail.address }}<br>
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
          <!-- ============================================================
            WO ROW DOWN : ISSUE (20% full height) | RIGHT 80%
            (kanan = service + parts di atas, calculation di bawah)
          ============================================================ -->
          <div class="wo-row-down">
            <!-- KOLOM 1 : ISSUE INFORMATION (20% — FULL HEIGHT) -->
            <div class="row-down-col row-down-issue">
              <div class="area-box">
                <h6 class="area-title">Issue Information</h6>
                <!-- TABEL ISSUE + STATUS -->
                <div class="issue-scroll">
                  <table class="table b-table table-striped issue-table">
                    <thead>
                      <tr>
                        <th width="70%">Issue</th>
                        <th width="30%">Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="models.complaints.length > 0">
                        <tr v-for="(v,k) in models.complaints" :key="k">
                          <td>{{ v.complaint }}</td>
                          <td>
                            <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">{{ v.status }}</span>
                          </td>
                        </tr>
                      </template>
                      <tr v-else>
                        <td colspan="2" align="center">No Data Available</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- INSTRUCTION (newline dari Enter dipertahankan) -->
                <div class="issue-instruction">
                  <h6 class="area-title">Instruction</h6>
                  <div class="issue-instr-text">{{ models.instruction || "-" }}</div>
                </div>
              </div>
            </div>
            <!-- ============ SISI KANAN (80%) ============ -->
            <div class="row-down-right">
              <!-- TOP : SERVICE (50%) + PARTS (50%) -->
              <div class="row-down-right-top">
                <!-- KOLOM 2 : SERVICE INFORMATION -->
                <div class="row-down-col row-down-service">
                  <div class="area-box">
                    <h6 class="area-title">Service Information</h6>
                    <!-- SCROLL AREA : baris kebanyangan -> scroll tahan di dalam kotak -->
                    <div class="service-scroll">
                      <table class="table b-table table-striped service-table">
                        <thead>
                          <tr>
                            <th width="60%">Service</th>
                            <th width="40%">Price</th>
                            <!-- <th width="15%">Reason</th> -->
                          </tr>
                        </thead>
                        <tbody>
                          <template v-if="models.services.length > 0">
                            <tr v-for="(v,k) in models.services" :key="k">
                              <td>
                                <template v-if="v.service_detail">
                                  <p class="m-0 fw-700">{{ v.service_detail.code }}</p>
                                  <p class="m-0 fw-500">{{ v.service_detail.service_name }}</p>
                                  <div style="font-size:10px;color:#888;">
                                    {{v.service_detail.other_name}}
                                  </div>
                                  <i class="fa fa-clock-o mr-1"></i> <b>{{ v.service_detail.service_time }} Hours</b><br>
                                  {{v.service_detail.other_information}}
                                </template>
                              </td>
                              <td>
                                {{ v.service_price | currency}}
                                <span>
                                  <template v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= v.service_detail.price)">
                                    <div
                                      v-for="(d, i) in v.discounts"
                                      :key="i"
                                      class="text-success"
                                      style="font-size:12px;"
                                    >
                                      <template v-if="d.discount_type === 'percent'">
                                        {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> |
                                        {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
                                      </template>
                                      <template v-else-if="d.discount_type === 'nominal'">
                                        <i class="fa fa-money mr-1"></i> {{ d.value | currency }} |
                                        {{ (v.service_price - d.value) | currency }}
                                      </template>
                                      <template v-else>
                                        {{ d.value }}
                                      </template>
                                      <template v-if="d.terms_cond">
                                        <div class="text-muted" style="font-size:11px;">
                                          <b>Terms:</b> {{ d.terms_cond }}
                                        </div>
                                      </template>
                                    </div>
                                  </template>
                                </span>
                              </td>
                              <!-- <td>
                                {{ v.note || "-" }}
                              </td> -->
                            </tr>
                          </template>
                          <tr v-else>
                            <td colspan="2" align="center">No Data Available</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <!-- FOOTER TIDAK KENA SCROLL : kiri (Est.Time) | kanan (Total Service) -->
                    <div class="service-footer">
                      <div class="service-footer-left text-muted">
                        <img
                          class="wo-est-time-icon"
                          src="/img/icon/hourglass.png"
                          alt="Est. Time"
                          title="Est. Time"
                        />
                        <span>Est. Time</span>
                        <strong>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</strong>
                      </div>
                      <div class="service-footer-right">
                        <div class="service-total">
                          Total Service : <strong>{{ models.total_service | currency }}</strong>
                        </div>
                        <div v-if="helpers.hasAnyServiceDiscount">
                          <div
                            v-for="(opt, idx) in helpers.serviceDiscountOptions"
                            :key="idx"
                            class="text-success"
                            style="font-size:12px;"
                          >
                            - w/ disc : {{ opt | currency }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- KOLOM 3 : PARTS INFORMATION -->
                <div class="row-down-col row-down-parts">
                  <!-- CUSTOMER ORDER PART : 20% tinggi kolom, bisa scroll -->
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
                          <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="item.id">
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
                              >
                                {{ item.available_stock }}
                              </span>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="area-box parts-info-box">
                    <h6 class="area-title">Parts Information</h6>
                    <!-- SCROLL AREA : baris kebanyangan -> scroll tahan di dalam kotak -->
                    <div class="parts-scroll">
                      <table class="table b-table table-striped parts-table">
                        <thead>
                          <tr>
                            <th width="35%">Part</th>
                            <th class="text-right" width="15%">Qty</th>
                            <th class="text-right" width="15%">Price</th>
                            <th class="text-right" width="15%">Total</th>
                          </tr>
                        </thead>
                        <tbody>
                          <template v-if="models.parts.length > 0">
                            <tr v-for="(v,k) in models.parts" :key="k">
                              <td>
                                <template v-if="v.part_detail">
                                  <p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
                                  <p class="m-0">{{ v.part_detail.part_name }}</p>
                                </template>
                              </td>
                              <td align="right">{{ v.qty }}</td>
                              <td align="right">
                                <template v-if="v.part_detail">{{ v.price | currency }}</template>
                              </td>
                              <td align="right">{{ (v.qty * v.price) | currency }}</td>
                            </tr>
                          </template>
                          <tr v-else>
                            <td colspan="4" align="center">No Data Available</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <!-- FOOTER TIDAK KENA SCROLL : kiri (Est. Cost) | kanan (Total Parts) -->
                    <div class="parts-footer">
                      <div class="parts-footer-right">
                        Total Parts : <strong>{{ models.total_part | currency }}</strong>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /row-down-right-top -->
              <!-- CALCULATION : bawah, pojok kanan -->
              <div class="row-down-calc glass">
                <div class="calc-left">
                  <div class="calc-left-item">
                    <img
                      class="calc-left-icon"
                      src="/img/icon/money.png"
                      alt="Est. Cost"
                      title="Est. Cost"
                    />
                    <span class="calc-left-label text-muted">Est. Cost</span>
                    <strong class="calc-left-value text-muted">{{ models.estimation_cost | currency }}</strong>
                  </div>
                </div>
                <div class="calc-inner">
                  <div class="calc-block">
                    <span class="calc-row-label">Grand Total</span>
                    <span class="calc-row-value">{{ models.grand_total | currency }}</span>
                  </div>
                  <!-- Bonus diskon grand total (sama seperti view.vue) -->
                  <div v-if="helpers.hasAnyServiceDiscount" class="calc-disc">
                    <div
                      v-for="(opt, idx) in helpers.grandTotalDiscountOptions"
                      :key="idx"
                      class="text-success"
                      style="font-size:12px;"
                    >
                      - w/ disc : {{ opt | currency }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /row-down-right -->
          </div>
          <!-- /wo-row-down -->
        </div>
      </b-card>
	  </div>
	</div>
</template>
<style scoped>
/* =============================================================
   KHUSUS VIEW2.VUE — mode lihat (bukan form/edit)

   Style layout yang dipakai BERSAMA ada di src/assets/scss/_wo-layout.scss
   ============================================================= */

/* Lebar kolom SERVICE / PARTS khusus view (45% : 55%)
   Patokan : desktop >= 1025px (cermin dari patokan tablet 1024px) */
@media (min-width: 1025px) {
  .row-down-service { width: 45%; }
  .row-down-parts   { width: 55%; }
}

/* Instruction (view) : biar teks isi sisa ruang + bisa scroll sendiri */
.issue-instruction {
  display: flex;
  flex-direction: column;
}

.issue-instr-text {
  flex: 1 1 0;
  min-height: 120px;
  white-space: pre-wrap;      /* newline dari Enter DIPERTAHANKAN */
  word-break: break-word;
  overflow-wrap: break-word;
  font-size: 16px;
  line-height: 1.5;
  min-width: 0;
  overflow-y: auto;           /* kalau instruction panjang, baru scroll */
}

/* Class legacy (tidak dipakai template saat ini, dipertahankan) */
.wo-pic-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  width: 100%;
  box-sizing: border-box;
  padding: 0 0 6px 0;
}
.wo-pic-top-left {
  flex: 1;
  min-width: 0;
  text-align: left;
  font-size: 28px;
  font-weight: 600;
  line-height: 1.1;
}
.wo-pic-top-right {
  flex: 1;
  min-width: 0;
  text-align: right;
  font-size: 28px;
  font-weight: 600;
  line-height: 1.1;
}
.wo-pic-bottom {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  width: 100%;
  box-sizing: border-box;
  padding-top: 16px;
}
.wo-pic-bottom-left {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: center;
  box-sizing: border-box;
  text-align: left;
}
.wo-pic-bottom-icon {
  width: 24px;
  height: 24px;
  object-fit: contain;
  display: block;
}

.service-footer-left .wo-est-time-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}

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
  --wo-calc-left-icon-size: 16px;
  --wo-calc-left-font: 12px;
}

.calc-left-item {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 6px;
  min-width: 0;
  font-size: var(--wo-calc-left-font, 12px);
  font-weight: 600;
  white-space: nowrap;
}

.calc-left-icon {
  width: var(--wo-calc-left-icon-size, 16px);
  height: var(--wo-calc-left-icon-size, 16px);
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}

.calc-left-label {
  font-weight: 600;
}

.calc-left-value {
  font-weight: 700;
}

.parts-footer-right {
  margin-left: auto;
}

</style>
<script>
export default {
    name: 'ViewEstimationDesktop',
    props: {
        models: { type: Object, required: true },
        customerDeposits: { type: Array, default: () => [] },
        helpers: { type: Object, required: true },
        actions: { type: Object, required: true },
    },
}
</script>