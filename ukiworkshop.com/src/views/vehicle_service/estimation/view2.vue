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
                    <button type="button" class="wo-odo-history" @click="openVehicleHistoryModal" title="Vehicle History">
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
                      <span class="type-abbr-info1">{{ typeAbbr }}</span>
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
                    :style="{ backgroundImage: 'url(' + cloudBackground + ')' }"
                  >
                    <!-- ICON CUACA POJOK KANAN ATAS -->
                    <div class="wo-info5-weather">
                      <img :src="weatherIcon" alt="Weather" />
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
                          <td>{{ v.status }}</td>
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
                        <div v-if="hasAnyServiceDiscount">
                          <div
                            v-for="(opt, idx) in serviceDiscountOptions"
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
                  <div v-if="hasAnyServiceDiscount" class="calc-disc">
                    <div
                      v-for="(opt, idx) in grandTotalDiscountOptions"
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
          <b-modal id="sendWoModal" size="md" hide-footer hide-header>
			      <form class="form-horizontal" @submit.prevent="sendWo">
              <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('sendWoModal')"></i>
                <h5 class="mb-4">Send Estimation to Work Order</h5>
                <ResponseAlert ref="response" />
                <b-row>
                  <b-col md="12" class="mb-2">
                    <b-form-group v-bind:class="{ 'is-invalid': errors.has('Date of Receive Car')}" label="Date of Receive Car">
                      <b-form-input
                        type="date" v-model="models.submission_date" v-validate="'required'" data-vv-name="Date of Receive Car">
                      </b-form-input>
                      <div v-if="errors.has('Date of Receive Car')">
                        <p class="text-danger">{{ errors.first('Date of Receive Car') }}</p>
                      </div>
                    </b-form-group>
							      <b-form-group v-bind:class="{ 'is-invalid': errors.has('Current Odometer')}" label="Current Odometer">
                      <b-form-input
                        type="number" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer">
                      </b-form-input>
                      <div v-if="errors.has('Current Odometer')">
                        <p class="text-danger">{{ errors.first('Current Odometer') }}</p>
                      </div>
                    </b-form-group>
							      <b-form-group v-bind:class="{ 'is-invalid': errors.has('Estimation Complete')}" label="Estimation Complete">
                      <vue-timepicker
                        format="HH:mm"
                        v-model="models.estimation_note"
                        v-validate="'required'"
                        data-vv-name="Estimation Complete"
                        :input-class="'form-control w-100 text-left'"
                        style="font-size: 16px; font-weight: bold;"
                      />
                      <div v-if="errors.has('Estimation Complete')">
                        <p class="text-danger">{{ errors.first('Estimation Complete') }}</p>
                      </div>
                    </b-form-group>
							      <div class="d-flex justify-content-end">
								      <b-button type="submit" variant="primary" class="btn-min-width float-right">
									      <i class="fa fa-save mr-2"></i>
									      Save
								      </b-button>
							      </div>
						      </b-col>
					      </b-row>
      				</b-card>
			      </form>
		      </b-modal>
		      <b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
      			<b-card class="position-relative">
            	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
              <h5 class="my-4 form-subtitle">Vehicle History</h5>
              <ReportUnitService
                :vehicleNumber="models.vehicle_detail.vehicle_number"
                :fromViewWo="true"
                @close="closeVehicleHistoryModal"
              />
              <!-- <b-modal-footer>
                <button class="btn-action text-muted" @click="closeVehicleHistoryModal">
					        <i class="fa fa-times mr-2"></i>
          					Close
				        </button>
              </b-modal-footer> -->
			      </b-card>
          </b-modal>
        </div>
        <!-- ============================================================
            FOOTER BUTTONS (sama seperti view.vue)
        ============================================================= -->
        <template #footer>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
                <i class="fa fa-arrow-left mr-2"></i>
                Back
              </button>
            </div>
            <div class="d-flex align-items-center">
              <button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
                <i class="fa fa-trash mr-2"></i>
                Delete
              </button>
              <router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
                <i class="fa fa-pencil mr-2"></i>
                Edit
              </router-link>
              <b-button v-if="$store.state.permission.send" type="button" @click="openSendWoModal" variant="success" class="btn-min-width float-right">
                <i class="fa fa-upload mr-2"></i>
                Set as WO
              </b-button>
              <b-dropdown variant="dark-blue" class="pull-right">
                <template #button-content>
                  <i class="fa fa-print mr-2"></i>
                </template>
                <b-dropdown-item @click="printWorkOrder">Work Order (PDF)</b-dropdown-item>
                <b-dropdown-item @click="printWorkOrderImage">Work Order (Image)</b-dropdown-item>
              </b-dropdown>
            </div>
          </div>
        </template>
      </b-card>
	  </div>
	</div>
</template>
<style scoped>
/* =============================================================
   KHUSUS VIEW2.VUE — mode lihat (bukan form/edit)

   Style layout yang dipakai BERSAMA ada di src/assets/scss/_wo-layout.scss
   ============================================================= */

/* Lebar kolom SERVICE / PARTS khusus view (50% : 50%) */
@media (min-width: 993px) {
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

@media (max-width: 992px) {
  .row-down-calc {
    flex-wrap: wrap;
    row-gap: 6px;
    padding-top: 8px;
    padding-bottom: 8px;
  }
}
</style>

<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import VueTimepicker from 'vue2-timepicker';
	import 'vue2-timepicker/dist/VueTimepicker.css';

	export default {
		name: 'ViewEstimation',
		components: {
			ResponseAlert,
			ReportUnitService,
			VueTimepicker,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					vehicle_detail: {},
					customer_detail: {},
					parts: [],
					services: [],
					complaints: [],
					submission_date: "",
					odometer_in: "",
				},
				customerDeposits: [],
				serviceDiscounts: [],
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
      typeAbbr() {
        switch (this.models.type) {
        case 'General Service': return 'GR';
        case 'Stooring':       return 'STO';
        case 'Warranty Claim': return 'W-CL';
        default:               return this.models.type;
        }
      },
			hasAnyServiceDiscount() {
    			// Cek apakah ada minimal satu jasa yang punya diskon dan diskonnya valid untuk ditampilkan
    			return this.models.services.some(s => {
      				const discounts = this.serviceDiscountMap[s.service_id] || [];
      				// Syarat diskon tampil, misal: diskon ada dan harga memenuhi syarat
      				return discounts.length > 0 && Number(s.service_price) >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0);
    			});
  			},
  			// List diskon per jasa, hasilnya: { [service_id]: [ {discount_type, value, name}, ... ] }
  			serviceDiscountMap() {
    			const map = {};
    			this.serviceDiscounts.forEach(item => {
      				map[item.service_id] = item.discounts;
    			});
    			return map;
  			},
  			// Hitung semua kombinasi diskon (misal: opsi a dan b)
  			serviceDiscountOptions() {
  				// Untuk setiap jasa, buat array kemungkinan harga setelah diskon
  				const perServiceOptions = this.models.services.map(s => {
    				const price = Number(s.service_price);
    				const discounts = this.serviceDiscountMap[s.service_id] || [];
    				// Jika ada diskon, buat array harga setelah diskon
    				if (discounts.length > 0 && price >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0)) {
      					return discounts.map(d => {
        					if (d.discount_type === 'percent') {
          						return price - (price * Number(d.value) / 100);
        					} else if (d.discount_type === 'nominal') {
          						return price - Number(d.value);
        					} else {
          						return price;
				        	}
      					});
    				} else {
      				// Jika tidak ada diskon, hanya harga asli
      					return [price];
    				}
  				});
  				// Hitung semua kombinasi (cartesian product)
  				const combos = this.cartesianProduct(perServiceOptions);
  				// Setiap kombinasi adalah array harga per jasa, jumlahkan
  				return combos.map(combo => combo.reduce((a, b) => a + b, 0));
			  },
  			// Grand total diskon (masing-masing opsi)
  			grandTotalDiscountOptions() {
    			return this.serviceDiscountOptions.map(opt => opt + Number(this.models.total_part || 0));
  			},
        cloudBackground() {
          const hour = new Date().getHours();
          if (hour >= 5 && hour < 10) {
            return '/img/cloud/morning.png';   // jam 5 pagi - jam 10
          } else if (hour >= 10 && hour < 15) {
            return '/img/cloud/noon.png';      // jam 10 - jam 15
          } else if (hour >= 15 && hour < 18) {
            return '/img/cloud/evening.png';   // jam 15 - jam 18
          } else {
            return '/img/cloud/night.png';     // jam 18 - jam 5 pagi
          }
        },
        weatherIcon() {
        const hour = new Date().getHours();
        if (hour >= 5 && hour < 10) {
          return '/img/icon/cloud.png';          // jam 5 pagi - jam 10
        } else if (hour >= 10 && hour < 17) {
          return '/img/icon/day_mode.png';       // jam 10 pagi - jam 5 sore
        } else {
          return '/img/icon/cloudy_night.png';   // jam 5 sore - jam 5 pagi
        }
      },
		},
		methods: {
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.wo}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				_.models = res.data.data;
			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
            			_.models = res.data.data;

            			// --- Tambahan: Fetch diskon untuk setiap service ---
            			const serviceIds = _.models.services.map(s => s.service_id);
            			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
            			if (serviceIds.length && customerTypeId) {
			                try {
            			        const resDiscount = await _.$axios.post('/discount-service/by-services', {
                        			service_ids: serviceIds,
			                        customer_type_id: customerTypeId
            			        });
                    			const discountsArr = resDiscount.data && resDiscount.data.data ? resDiscount.data.data : [];
                    			const discountsMap = {};
                    			discountsArr.forEach(item => {
                        			discountsMap[item.service_id] = item.discounts;
                    			});
                    			_.models.services.forEach(s => {
                        			s.discounts = discountsMap[s.service_id] || [];
                    			});
                			} catch (e) {
                    			_.models.services.forEach(s => {
                        			s.discounts = [];
                    			});
			                }
            			} else {
                			_.models.services.forEach(s => {
            	        		s.discounts = [];
                			});
			            }
            			// --- END Tambahan ---

						await this.fetchServiceDiscounts();

        			} catch (e) {
            			_.$router.push({ name: 'page404' });
			        }
    			}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this estimation ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Estimation',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			printWorkOrder() {
				const _ = this
				window.open(_.models.print_url);
			},
			printWorkOrderImage() {
        		const _ = this;
        		// Ganti '/print/' jadi '/print-image/' pada url
        		let url = _.models.print_url.replace('/print/', '/print-image/');
        		window.open(url);
    		},
			sendWo(){
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post(`${api.wo}/send/${_.models.id}`, {
							submission_date: _.models.submission_date,
							odometer_in: _.models.odometer_in,
							estimation_note: _.models.estimation_note,
						}).then(() => _.$router.push({
							name: _.config.uri
						}))
						.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			async fetchCustomerDeposits(customer_id) {
        		const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
        		const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
        		this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    		},
			openVehicleHistoryModal() {
                this.$bvModal.show('VehicleHistoryModal');
            },
            closeVehicleHistoryModal() {
                this.$bvModal.hide('VehicleHistoryModal');
            },
			openSendWoModal() {
            	// Set tanggal hari ini (format: YYYY-MM-DD)
            	const today = new Date();
            	const yyyy = today.getFullYear();
            	const mm = String(today.getMonth() + 1).padStart(2, '0');
            	const dd = String(today.getDate()).padStart(2, '0');
            	this.models.submission_date = `${yyyy}-${mm}-${dd}`;
				this.models.estimation_note = "";
            	this.$bvModal.show('sendWoModal');
        	},
			async fetchServiceDiscounts() {
  				const serviceIds = this.models.services.map(s => s.service_id);
  				const customerTypeId = this.models.customer_detail && this.models.customer_detail.customer_type_id;
  				if (!serviceIds.length || !customerTypeId) return;

  				const res = await this.$axios.post(
    				`${api.discount_service}/by-services`,
    				{ service_ids: serviceIds, customer_type_id: customerTypeId }
  				);
 				 this.serviceDiscounts = res.data.data || [];
			},
			cartesianProduct(arr) {
  				return arr.reduce((a, b) => a.flatMap(d => b.map(e => d.concat([e]))), [[]]);
			},
		},
		watch: {
    		'models.customer_id': {
        		immediate: true,
        		handler(val) {
            		if (val) this.fetchCustomerDeposits(val);
        		}
    		},
		},
	}
</script>