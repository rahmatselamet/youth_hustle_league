<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<ResponseAlert ref="response" />
				<div class="view-estimation-2 form-mode">
					<!-- ============================================================
						STEP 1 : SEARCH VEHICLE (ADD MODE - vehicle belum di pilih)
					============================================================ -->
					<div v-if="!isEdit && !vehicleSelected" class="wo-vehicle-picker">
						<div class="area-box area-box-search-vehicle">
							<div class="search-vehicle-content">
								<!-- <i class="fa fa-search"></i>
								<h4>Search Vehicle</h4> -->
								<p>Search to start {{$route.meta.label}}</p>
								<button type="button" class="btn btn-light btn-lg" @click="$refs.vehicle.show('vehicle_detail')">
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
						<input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle">
						<div v-if="errors.has('Vehicle')">
							<p class="text-danger text-center">{{ errors.first('Vehicle') }}</p>
						</div>

						<!-- ============================================================
							WO ROW UP (baris atas utama) — width: 100%
						============================================================ -->
						<div class="wo-row-up">
							<!-- ============ Kolom 1 : WO VEHICLE PIC (component bersama VehiclePic) ============ -->
							<vehicle-pic :models="models" @open-history="openVehicleHistoryModal">
								<!-- ODOMETER versi FORM : input + validasi (menggantikan tampilan bawaan) -->
								<template v-slot:odo>
									<div class="wo-odo-block">
										<img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
										<div class="wo-odo-info">
											<!-- <span class="wo-odo-label">Odometer</span> -->
											<input type="number" class="form-control wo-odo-input" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer" />
											<div v-if="errors.has('Current Odometer')" class="wo-odo-error">
												<span class="text-danger">{{ errors.first('Current Odometer') }}</span>
											</div>
										</div>
									</div>
								</template>
								<!-- TOMBOL GANTI VEHICLE : di baris VIN, sebelah KIRI tombol History -->
								<template v-slot:actions>
									<button type="button" class="wo-odo-history wo-pic-change" @click="$refs.vehicle.show('vehicle_detail')" title="Change Vehicle">
										<img class="wo-odo-img" src="/img/icon/change.png" alt="Change Vehicle" />
									</button>
								</template>
							</vehicle-pic>
							<!-- ============ Kolom 2 : WO INFO ============ -->
							<div class="wo-info">
								<!-- Baris ATAS : 3 kolom -->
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
												<span class="type-abbr-info2">{{ (models.created_by && models.created_by.name) ? models.created_by.name : '-' }}</span>
											</div>
										</div>
									</div>
									<div class="info-3">
										<div class="area-box">
											<!-- KIRI : No badge + Date of Receive Car -->
											<div class="info-3-left">
												<div v-if="models.no" class="badge badge-primary info-3-no">{{models.no}}</div>
												<div v-else>-</div>
												<div class="info-3-date">
													<p class="info-3-date-title">Date of Receive Car</p>
													<input type="date" class="form-control wo-date-input" v-model="models.submission_date" v-validate="'required'" data-vv-name="Date of Receive Car"/>
													<div v-if="errors.has('Date of Receive Car')" class="wo-date-error">
														<span class="text-danger">{{ errors.first('Date of Receive Car') }}</span>
													</div>
												</div>
											</div>
											<!-- KANAN : label + estimation date / expire date -->
											<div class="info-3-right">
												<div class="area-title-info-3">{{$route.meta.label}}</div>
												<div class="input-group align-items-center info-3-dates" style="justify-content: flex-end; text-align: right;">
													<div class="group-item">
														<p class="input-title">Estimation Date</p>
														<input type="date" class="form-control wo-date-input" v-model="models.date" @change="setExpiredAt" v-validate="'required'" data-vv-name="Estimation Date"/>
														<div v-if="errors.has('Estimation Date')" class="wo-date-error">
															<span class="text-danger">{{ errors.first('Estimation Date') }}</span>
														</div>
													</div>
													<div class="separator text-muted">
														/
													</div>
													<div class="group-item">
														<p class="input-title">Expire Date</p>
														<input type="date" class="form-control wo-date-input" v-model="models.expired_at" v-validate="'required'" data-vv-name="Expired Date"/>
														<div v-if="errors.has('Expired Date')" class="wo-date-error">
															<span class="text-danger">{{ errors.first('Expired Date') }}</span>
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
													<div class="info4-icon">
														<img src="/img/icon/engine.png" alt="Engine" />
													</div>
													<div class="info4-info">
														<p class="info4-title">Engine Name</p>
														<p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p>
													</div>
												</div>
												<div class="info4-item">
													<div class="info4-icon">
														<img src="/img/icon/eight.png" alt="Engine Number" />
													</div>
													<div class="info4-info">
														<p class="info4-title">Engine Number</p>
														<p class="info4-value">{{ models.vehicle_detail.engine_number }}</p>
													</div>
												</div>
												<div class="info4-item">
													<div class="info4-icon">
														<img src="/img/icon/cc.png" alt="Volume" />
													</div>
													<div class="info4-info">
														<p class="info4-title">Volume</p>
														<p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p>
													</div>
												</div>
												<div class="info4-item">
													<div class="info4-icon">
														<img src="/img/icon/piston.png" alt="Cylinder" />
													</div>
													<div class="info4-info">
														<p class="info4-title">Cylinder</p>
														<p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p>
													</div>
												</div>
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
											<div class="wo-info5-weather">
												<img :src="weatherIcon" alt="Weather" />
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
                                                        <!-- PIC NAME + PIC PHONE : INPUT, tepat di bawah phone (gaya view2.vue) -->
                                                        <div class="wo-info5-pic">
                                                            <div class="wo-info5-pic-item">
                                                                <span class="wo-info5-pic-label">PIC Name</span>
                                                                <input type="text" class="form-control" v-model="models.pic_name" placeholder="PIC Name"/>
                                                            </div>
                                                            <div class="wo-info5-pic-item">
                                                                <span class="wo-info5-pic-label">PIC Phone</span>
                                                                <input type="text" class="form-control" v-model="models.pic_phone" placeholder="PIC Phone"/>
                                                            </div>
                                                        </div>
													</div>
												</div>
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
							WO ROW DOWN : ISSUE (20%) | SERVICE + PARTS + CALC (80%)
						============================================================ -->
						<div class="wo-row-down">
							<!-- KOLOM 1 : ISSUE INFORMATION (20%) -->
							<div class="row-down-col row-down-issue">
								<div class="area-box">
									<!-- HEADER : tittle Issue Information di kiri, button open estimation di ujung kanan -->
                                    <div class="issue-header">
                                        <h6 class="area-title">Issue Information</h6>
                                        <button type="button" v-if="models.vehicle_detail.model_id" class="wo-odo-history wo-issue-open" @click="$refs.estimation.show(models.vehicle_detail.model_id)" title="Open Estimation">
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
													<tr v-for="(v,k) in models.complaints" :key="k">
														<td>
															<input type="text" class="form-control" v-model="v.complaint" required/>
														</td>
														<td align="center">
                                                            <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.complaints.splice(k, 1)">
                                                                <i class="fa fa-trash"></i>
                                                            </a>
															<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.complaints.length" href="javascript:void(0)"
																@click="addComplaint">
																<i class="fa fa-plus"></i>
															</a>
														</td>
													</tr>
												</template>
												<tr v-else>
													<td colspan="2" align="center">
														<a href="javascript:void(0);" @click="addComplaint" class="btn btn-success btn-sm">
															<i class="fa fa-plus mr-2"></i>
															Issue
														</a>
													</td>
												</tr>
											</tbody>
										</table>
									</div>
									<div class="issue-instruction">
										<h6 class="area-title">Instruction</h6>
										<textarea rows="4" class="form-control" style="font-size: 16px;"v-model="models.instruction"></textarea>
									</div>
								</div>
							</div>
							<!-- SISI KANAN (80%) -->
							<div class="row-down-right">
								<div class="row-down-right-top">
									<!-- KOLOM 2 : SERVICE INFORMATION -->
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
															<tr v-for="(v,k) in models.services" :key="k">
																<td>
																	<div class="form-group-border">
																		<div v-if="!v.service.id" class="text-center">
																			<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown"
																				@click="$refs.service.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id)">
																				<i class="fa fa-search mr-2" />Search Service
																			</a>
																		</div>
																		<div v-else class="my-1 cursor-pointer" @click="$refs.service.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id)">
																			<p class="m-0 fw-700">{{ v.service.code }}</p>
																			<p class="m-0 fw-500">{{ v.service.service_name }}</p>
																			<div style="font-size:10px;color:#888;">
																				{{v.service.other_name}}
																			</div>
																			<template v-if="v.service.id">
																				<i class="fa fa-clock-o mr-1"></i> <b>{{ v.service.service_time }} Hours</b><br>
																				{{v.service.other_information}}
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
																				:key="i"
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
																<td align="center">
                                                                    <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.services.splice(k, 1)">
                                                                        <i class="fa fa-trash"></i>
																	</a>
                                                                    <a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.services.length" href="javascript:void(0)"
                                                                        @click="addServices">
                                                                        <i class="fa fa-plus"></i>
                                                                    </a>
																</td>
															</tr>
														</template>
														<tr v-else>
															<td colspan="3" align="center">
																<a href="javascript:void(0);" @click="addServices" class="btn btn-success btn-sm">
																	<i class="fa fa-plus mr-2"></i>
																	Service
																</a>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
											<!-- FOOTER : kiri (Est.Time) | kanan (Total Service) -->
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
														Total Service : <strong>{{ masters.total_service | currency }}</strong>
													</div>
													<div v-if="hasAnyServiceDiscountInfo">
														<div
															v-for="(total, idx) in totalServiceWithDiscounts"
															:key="'total-disc-'+idx"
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
									<!-- KOLOM 3 : PARTS INFORMATION -->
									<div class="row-down-col row-down-parts">
										<!-- CUSTOMER ORDER PART -->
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
															<tr v-for="(v,k) in models.parts" :key="k">
																<td>
																	<div class="form-group-border">
																		<div v-if="!v.part.id" class="text-center">
																			<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown"
																				@click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false, '', false, models.parts.filter(p => p.part && p.part.id).map(p => p.part.id))">
																				<i class="fa fa-search mr-2" />Search Part
																			</a>
																		</div>
																		<div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false)">
																			<p class="m-0 fw-700">{{v.part.barcode}}</p>
																			<p class="m-0">{{v.part.part_name}}</p>
																		</div>
																	</div>
																</td>
																<td>
																	<input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any"/>
																</td>
																<td align="right">
																	<money v-model="v.price" class="form-control"></money>
																</td>
																<td align="right">
																	{{(v.qty * v.price) | currency}}
																</td>
																<td align="center">
                                                                    <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.parts.splice(k, 1)">
                                                                        <i class="fa fa-trash"></i>
                                                                    </a>
																	<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
																		<i class="fa fa-plus"></i>
																	</a>
																</td>
															</tr>
														</template>
														<tr v-else>
															<td colspan="5" align="center">
																<a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm">
																	<i class="fa fa-plus mr-2"></i>
																	Part
																</a>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
											<!-- FOOTER : kiri (Est. Cost INPUT) | kanan (Total Parts) -->
											<div class="parts-footer">
												<div class="parts-footer-right">
													Total Parts : <strong>{{ masters.total_part | currency }}</strong>
												</div>
											</div>
										</div>
									</div>
								</div>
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
      										<money
        										v-model="models.estimation_cost"
        										class="form-control wo-calc-cost-input"
      										></money>
    									</div>
  									</div>
									<div class="calc-inner">
										<div class="calc-block">
											<span class="calc-row-label">Grand Total</span>
											<span class="calc-row-value">{{ models.grand_total | currency }}</span>
										</div>
										<div v-if="hasAnyServiceDiscountInfo" class="calc-disc">
											<div
												v-for="(total, idx) in totalGrandWithDiscounts"
												:key="'grand-disc-'+idx"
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
					</template>
				</div>
				<!-- ============================================================
					FOOTER BUTTONS
				============================================================ -->
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div v-if="isEdit || vehicleSelected">
							<b-button type="submit" @click="models.status='draft'" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"></i>
								Save
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
			<VehicleModal ref="vehicle" @selectVehicle="selectVehicle"/>
			<PartModal ref="part" @selectPart="selectPart"/>
			<ServiceModal ref="service" @selectService="selectService"/>
			<EstimationModal ref="estimation" @selectEstimation="selectEstimation"/>
			<b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
				<b-card class="position-relative">
					<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
					<h5 class="my-4 form-subtitle">Vehicle History</h5>
					<ReportUnitService
						:vehicleNumber="models.vehicle_detail.vehicle_number"
						:fromViewWo="true"
						@close="closeVehicleHistoryModal"
					/>
				</b-card>
			</b-modal>
		</div>
	</form>
</template>
<style scoped>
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

.calc-left-label {
  font-weight: 600;
}

.wo-calc-cost-input {
  width: 110px;
  height: 24px;
  padding: 1px 6px;
  font-size: 12px;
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
/* =============================================================
   KHUSUS FORM2.VUE — mode form / edit

   Style layout yang dipakai BERSAMA ada di src/assets/scss/_wo-layout.scss
   ============================================================= */

/* Lebar kolom SERVICE / PARTS khusus form (45% : 55%) */
@media (min-width: 993px) {
  .row-down-service { width: 45%; }
  .row-down-parts   { width: 55%; }
}

/* Instruction textarea (form) : isi sisa ruang instruction */
.issue-instruction textarea {
  height: 92%;
  min-height: 120px;
  font-size: 13px;
}

/* --- BUTTON OPEN ESTIMATION : di header Issue Information, ujung kanan --- */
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
.wo-issue-open {
  flex: 0 0 auto;
}

/* --- STEP 1 : SEARCH VEHICLE SCREEN (ADD mode) --- */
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
.search-vehicle-content p { font-size: 14px; color: #777; margin: 0; }
.search-vehicle-content .btn-lg { font-size: 14px; padding: 10px 22px; }

/* --- BUTTON GANTI VEHICLE : kini mengalir di dalam wo-pic-plate-row
       (component vehicle_pic), jadi TIDAK absolute lagi --- */
.wo-pic-change {
  position: static;
  flex: 0 0 auto;
}

/* --- FORM INPUT SIZING --- */
.form-mode .form-control { font-size: 13px; }
.form-mode .info-3-left { width: 42%; }
.form-mode .info-3-right { width: 58%; }
.form-mode .wo-info5-overlay { height: 85%; }
.form-mode .wo-info5-content { gap: 8px; bottom: 10px; }
.form-mode .wo-info5-avatar img { width: 56px; height: 56px; }
.form-mode .wo-info5-name { font-size: 15px; }
.form-mode .wo-info5-line { font-size: 12px; }

/* Tinggi baris atas/bawah khusus form — hanya saat desktop (mobile di-stack) */
@media (min-width: 993px) {
  .form-mode .wo-info-row-up { height: 30%; }
  .form-mode .wo-info-row-down { height: 70%; }
}

.service-table .form-control,
.parts-table .form-control,
.issue-table .form-control {
  font-size: 14px;
  padding: 2px 6px;
  height: 24px;
}

/* --- ODOMETER INPUT di vehicle pic --- */
.wo-odo-input {
  font-size: 12px;
  padding: 1px 4px;
  height: 22px;
  width: 108px;
}
.wo-odo-error {
  font-size: 9px;
  line-height: 1.1;
}

/* --- DATE INPUT di info-3 --- */
.wo-date-input {
  font-size: 11px;
  padding: 1px 4px;
  height: 22px;
  width: 110px;
}
.wo-date-error {
  font-size: 9px;
  line-height: 1.1;
}

/* --- PIC Name / PIC Phone input di customer box --- */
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
  font-size: 9px;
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

/* --- ESTIMATION COST INPUT di parts footer --- */
.parts-cost-input {
  width: 110px;
  font-size: 12px;
  height: 22px;
  padding: 1px 4px;
}

/* =============================================================
   ADJUST VehiclePic — KHUSUS form estimation (desktop)
   Nilai = SALINAN IDENTIK dari view2-desktop.vue -> form SELARAS view.
   Selector .form-mode .vehicle-pic (scoped) menang atas default
   component, tidak bocor ke halaman lain.
   ============================================================= */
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
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import VehicleModal from '@/components/modals/vehicle';
	import PartModal from '@/components/modals/part';
	import ServiceModal from '@/components/modals/service';
	import EstimationModal from '@/components/modals/estimation';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import VehiclePic from '@/components/vehicle_pic.vue';
	import moment from 'moment';

	export default {
		name: 'FormPkb',
		components: {
			ResponseAlert,
			VehicleModal,
			PartModal,
			ServiceModal,
			EstimationModal,
			ReportUnitService,
			VehiclePic
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					type: "General Service",
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().format('YYYY-MM-DD'),
					submission_date: "",
					vehicle_id: "",
					vehicle_detail: {
						model_id: '',
					},
					customer_id: "",
					customer_detail: {},
					pic_name: "",
					pic_phone: "",
					grand_total: "",
					estimation_time: "",
					estimation_cost: "",
					status: "draft",
					complaints: [],
					parts: [],
					services: [],
					stooring_detail: {},
					odometer_in: '',
					instruction: ""
				},
				masters: {
					total_service: 0,
					total_part: 0,
				},
				customerDeposits: [],
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
            // 🔴 TAMBACAN #1 : isEdit (ADD mode or EDIT mode)
			isEdit() {
				return !!this.$route.params.id;
			},
			// 🔴 TAMBACAN #2 : vehicleSelected (vehicle sudah di pilih atau baru load dari edit)
			vehicleSelected() {
				return this.models.vehicle_detail && this.models.vehicle_detail.id ? true : false;
			},
			// 🔴 TAMBACAN #3 : typeAbbr (from view2.vue)
			typeAbbr() {
				switch (this.models.type) {
				case 'General Service': return 'GR';
				case 'Stooring':       return 'STO';
				case 'Warranty Claim': return 'W-CL';
				default:               return this.models.type;
				}
			},
			// 🔴 TAMBACAN #4 : cloudBackground (from view2.vue)
			cloudBackground() {
				const hour = new Date().getHours();
				if (hour >= 5 && hour < 10) {
					return '/img/cloud/morning.png';
				} else if (hour >= 10 && hour < 15) {
					return '/img/cloud/noon.png';
				} else if (hour >= 15 && hour < 18) {
					return '/img/cloud/evening.png';
				} else {
					return '/img/cloud/night.png';
				}
			},
			// 🔴 TAMBACAN #5 : weatherIcon (from view2.vue)
			weatherIcon() {
				const hour = new Date().getHours();
				if (hour >= 5 && hour < 10) {
					return '/img/icon/cloud.png';
				} else if (hour >= 10 && hour < 17) {
					return '/img/icon/day_mode.png';
				} else {
					return '/img/icon/cloudy_night.png';
				}
			},
			hasAnyServiceDiscountInfo() {
  				return (this.models.services || []).some(s =>
    				s.discounts &&
    				s.discounts.length > 0 &&
    				(!s.service.original_price || s.service.price >= s.service.original_price)
  				);
			},
  			totalServiceWithDiscounts() {
    			const services = this.models.services || [];
    			// Kumpulkan array diskon per jasa, hanya jika diskon-nya tampil di tabel
    			let discountOptions = services.map(s => {
      			let price = s.service.price || 0;
      			// Syarat diskon tampil di tabel
      			const showDiscount = s.discounts && s.discounts.length > 0 && (!s.service.original_price || s.service.price >= s.service.original_price);
      			if (showDiscount) {
        			// Untuk setiap diskon, hitung harga setelah diskon
        			return s.discounts.map(d => {
          				if (d.discount_type === 'percent') {
            				return Math.round(price - (price * parseFloat(d.value) / 100));
          				} else if (d.discount_type === 'nominal') {
            				return Math.round(price - parseFloat(d.value));
          				} else {
            				return price;
			          	}
        			});
      			} else {
        			// Tidak ada diskon (atau tidak tampil di tabel), selalu harga asli
        			return [Math.round(price)];
      			}
    			});

    			// Fungsi untuk dapatkan semua kombinasi (cartesian product)
    			function combine(arr) {
      			return arr.reduce((a, b) => {
        			let result = [];
        				a.forEach(x => {
          					b.forEach(y => {
            					result.push([].concat(x, y));
          					});
        				});
        				return result;
      				});
    			}

    			// Dapatkan semua kombinasi harga jasa setelah diskon
    			let allCombinations = [];
    			if (discountOptions.length === 0) return [];
    			if (discountOptions.length === 1) {
      				allCombinations = discountOptions[0].map(x => [x]);
    			} else {
      				allCombinations = combine(discountOptions);
    			}

    			// Hitung total untuk setiap kombinasi
    			let totals = allCombinations.map(arr => arr.reduce((a, b) => a + b, 0));
    			// Hilangkan duplikat & urutkan
    			totals = [...new Set(totals)].sort((a, b) => a - b);

    			return totals;
  			},
  			totalGrandWithDiscounts() {
  				const totalPart = this.masters.total_part || 0;
  				return this.totalServiceWithDiscounts.map(totalService => totalService + totalPart);
			},
		},
		methods: {
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.wo}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				const { data } = res.data;
			// 				_.models.type = data.type;
			// 				_.models.date = data.date;
			// 				_.models.vehicle_id = data.vehicle_id;
			// 				_.models.vehicle_detail = data.vehicle_detail;
			// 				_.models.customer_id = data.customer_id;
			// 				_.models.customer_detail = data.customer_detail;
			// 				_.models.pic_name = data.pic_name;
			// 				_.models.pic_phone = data.pic_phone;
			// 				_.models.complaints = data.complaints;
			// 				_.models.instruction = data.instruction;
			// 				_.models.odometer_in = data.odometer_in;
			// 				_.models.submission_date = data.submission_date;
			// 				_.models.estimation_cost = data.estimation_cost;
			// 				_.models.status = data.status;
			// 				data.services.forEach((v) => {
			// 					v.service = v.service_detail;
			// 					delete v.service_detail;
			// 					// Set harga dari service_price (hasil edit), bukan dari master service
            //                    	if (v.service) {
            //                     	v.service.price = v.service_price;
            //                    	}
			// 					_.models.services.push(v);
			// 				});
			// 				data.parts.forEach((v) => {
			// 					v.part = v.part_detail;
			// 					delete v.part_detail;
			// 					_.models.parts.push(v);
			// 				});
			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			_.models.services = [];
        			_.models.parts = [];
        			try {
            			const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
            			const { data } = res.data;
            			_.models.type = data.type;
            			_.models.date = data.date;
						_.models.expired_at = data.expired_at;
            			_.models.no = data.no;
            			_.models.created_by = data.created_by;
            			_.models.vehicle_id = data.vehicle_id;
            			_.models.vehicle_detail = data.vehicle_detail;
            			_.models.customer_id = data.customer_id;
            			_.models.customer_detail = data.customer_detail;
            			_.models.pic_name = data.pic_name;
            			_.models.pic_phone = data.pic_phone;
            			_.models.complaints = data.complaints;
            			_.models.instruction = data.instruction;
            			_.models.odometer_in = data.odometer_in;
            			_.models.submission_date = data.submission_date;
            			_.models.estimation_cost = data.estimation_cost;
            			_.models.status = data.status;
            			data.services.forEach((v) => {
                			v.service = v.service_detail;
                			delete v.service_detail;
                			if (v.service) {
    							v.service.original_price = v.service.price; // simpan harga master
    							v.service.price = v.service_price; // harga transaksi
							}
							// PASTIKAN discounts selalu ada
							v.discounts = [];
                			_.models.services.push(v);
            			});
            			data.parts.forEach((v) => {
                			v.part = v.part_detail;
                			delete v.part_detail;
                			_.models.parts.push(v);
            			});

            			// === Ambil diskon untuk semua service ===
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
            			// === END Tambahan ===
        			} catch (e) {
            			_.$router.push({ name: 'page404' });
			        }
    			}
			},
			selectVehicle(target, row){
				const _ = this;
				_.models.vehicle_detail = row;
				_.models.vehicle_id = row.id;
				_.models.customer_detail = row.customer_detail;
				_.models.customer_id = row.customer_detail.id;
				_.setExpiredAt();
			},
			addParts(){
				this.models.parts.push({
					id: 0,
					part: {},
					price: 0,
					qty: 1,
					sa_status: 2
				});
			},
			selectPart(target, row){
				const _ = this;
				let price = row.price;
				if(_.models.customer_detail.customer_type.code === 'PS'){
					price = row.price_partshop;
				}
				if(_.models.customer_detail.customer_type.code === 'WS'){
					price = row.price_workshop;
				}
				_.models.parts[target].part = row;
				_.models.parts[target].price = price;
			},
			addServices(){
				this.models.services.push({
					id: 0,
					service: {},
					note: "",
					status: 2,
					mechanics: [],
					discounts: [] // tambahkan ini
				});
			},
			// selectService(target, row){
			// 	const _ = this;
			// 	_.models.services[target].service = row;
			// },
			async selectService(target, row) {
    			const _ = this;
    			// _.models.services[target].service = row;
				this.models.services[target].service = {
        			...row,
        			original_price: row.price // row.price = harga asli dari DB
    			};

    			// Ambil customer_type_id dari models/customer_detail
    			const customerTypeId = _.models.customer_detail.customer_type_id;
    			if (!customerTypeId) {
        			_.models.services[target].discounts = [];
        			return;
			    }

    			// Ambil diskon untuk service yang dipilih
    			try {
        			const res = await _.$axios.get(`${api.discount_service}/by-services`, {
            			params: {
                			service_ids: [row.id], // atau row.service_id sesuai struktur
                			customer_type_id: customerTypeId
			            }
        			});
        			const data = res.data.data || [];
        			const found = data.find(d => d.service_id == row.id);
        			_.models.services[target].discounts = found ? found.discounts : [];
    			} catch (e) {
        			_.models.services[target].discounts = [];
			    }
			},
			addComplaint(){
				this.models.complaints.push({
					id: 0,
					complaint: "",
					status: "open"
				});
			},
			// selectEstimation(row){
			// 	const _ = this;
			// 	_.models.parts = _.models.parts.concat(row.parts);
			// 	_.models.services = _.models.services.concat(row.services);
			// },
			async selectEstimation(row) {
    			const _ = this;
    			const beforeCount = _.models.services.length;

    			// Pastikan setiap service ada field discounts
    			row.services.forEach(s => {
        			if (!s.discounts) s.discounts = [];
    			});

    			_.models.parts = _.models.parts.concat(row.parts);
    			_.models.services = _.models.services.concat(row.services);

    			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
    			if (!customerTypeId) {
        			for (let i = beforeCount; i < _.models.services.length; i++) {
            			_.models.services[i].discounts = [];
        			}
        			this.calculate();
        			return;
    			}

    			for (let i = beforeCount; i < _.models.services.length; i++) {
        			const serviceObj = _.models.services[i];
        			if (serviceObj.service && serviceObj.service.id) {
            			serviceObj.service.original_price = serviceObj.service.price;
            			try {
                			const res = await this.$axios.get(`${api.discount_service}/by-services`, {
                    			params: {
                        			service_ids: [serviceObj.service.id],
                        			customer_type_id: customerTypeId
                    			}
                			});
                			const data = res.data.data || [];
                			const found = data.find(d => d.service_id == serviceObj.service.id);
                			// Gunakan Vue.set untuk memastikan reactivity
                			this.$set(serviceObj, 'discounts', found ? found.discounts : []);
            			} catch (e) {
                			this.$set(serviceObj, 'discounts', []);
            			}
        			} else {
            			this.$set(serviceObj, 'discounts', []);
        			}
			    }
    			// Panggil calculate agar total dan tampilan diskon langsung update
    			this.calculate();
			},
			calculate(){
				const _ = this;
				_.models.estimation_time = 0;
				_.models.grand_total = 0;
				_.masters.total_service = 0;
				_.masters.total_part = 0;
				_.models.services.forEach((v) => {
					if(v.service){
						_.masters.total_service += Number(v.service.price);
						_.models.estimation_time += Number(v.service.service_time);
						_.models.grand_total += Number(v.service.price);
					}
				});

				_.models.estimation_time = Number(_.models.estimation_time.toFixed(3));

				_.models.parts.forEach((v) => {
					if(v.part){
						_.masters.total_part += Number(v.price) * Number(v.qty);
						_.models.grand_total += Number(v.price) * Number(v.qty);
					}
				});
			},
			setExpiredAt(){
				const _ = this;
				let top = 0;
				if(_.models.customer_detail){
					top = _.models.customer_detail.customer_type ?  _.models.customer_detail.customer_type.top : 0;
				}
				_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
			},
			save() {
				const _ = this;

				// ✅ Validasi harga part vs HPP
    			const invalidPart = _.models.parts.find(v =>
        			v.part && Number(v.price) < Number(v.part.hpp)
    			);
    			if (invalidPart) {
        			_.$bvToast.toast(
            			`${invalidPart.part.code} cannot be less than "Base Price".`,
            			{
                			title: 'Warning',
                			variant: 'danger',
                			solid: true,
            			}
        			);
        			return;
    			}

    			// ✅ Validasi harga setelah diskon maksimal vs HPP
    			const invalidDiscountPart = _.models.parts.find(v =>
        			v.part &&
					v.part.price && // tambah di sini
        			v.part.maximum_discount &&
        			// (Number(v.price) - (Number(v.part.maximum_discount) / 100) * Number(v.price)) < Number(v.part.hpp)
					// Number(v.price) <= (Number(v.part.price) - (Number(v.part.price) * Number(v.part.maximum_discount) / 100))
					Number(v.price) <= (Number(v.part.price) - (Number(v.part.price) * Number(v.part.maximum_discount) / 100)) &&
    				// Tambahkan pengecualian jika price sama dengan price_partshop atau price_workshop
    				Number(v.price) !== Number(v.part.price_partshop) &&
    				Number(v.price) !== Number(v.part.price_workshop)
    			);
    			if (invalidDiscountPart) {
        			_.$bvToast.toast(
            			`${invalidDiscountPart.part.code} cannot be less than "Minimum Price".`,
            			{
                			title: 'Warning',
                			variant: 'danger',
                			solid: true,
            			}
        			);
        			return;
    			}

				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.wo, _.models);
						} else {
							request = _.$axios.post(`${api.wo}/${_.$route.params.id}`, _.models);
						}
						request
							.then((resp) => {
								_.$router.push({
									name: "viewEstimation",
									params: {
										id: resp.data.data.work_order.id
									}
								})
							})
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
		},
		watch:{
			'models.services': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.parts': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.customer_id': {
        		immediate: true,
        		handler(val) {
            		if (val) this.fetchCustomerDeposits(val);
        		}
    		},
		}
	}
</script>
