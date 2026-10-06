<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">
						{{$route.query.reopen_wo ? ("Reopen Work Order - " + $route.query.reopen_wo) : $route.meta.label}}
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<ul v-if="!$route.params.id" class="button-group">
								<li class="button-item">
									<a :class="'button-link ' + (models.type === 'General Service' ? 'active' : '')" @click="models.type='General Service'" href="javascript:void(0);">General Service</a>
								</li>
								<li class="button-item">
									<a :class="'button-link ' + (models.type === 'Stooring' ? 'active' : '')" @click="models.type='Stooring'" href="javascript:void(0);">Stooring</a>
								</li>
								<li class="button-item">
									<a :class="'button-link ' + (models.type === 'Warranty' ? 'active' : '')" @click="models.type='Warranty'" href="javascript:void(0);">Warranty</a>
								</li>
							</ul>
							<ul v-else class="button-group">
								<li class="button-item">
									<a class="button-link active" href="javascript:void(0);">{{models.type}}</a>
								</li>
							</ul>
							<div class="input-group align-items-center justify-content-end">
								<div class="group-item">
									<p class="input-title">Work Order Date</p>
									<input type="date" v-model="models.date" @change="setExpiredAt" v-validate="'required'" data-vv-name="Estimation Date"/>
								</div>
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Expire Date</p>
									<input type="date" v-model="models.expired_at" v-validate="'required'" data-vv-name="Expired Date"/>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>

				<b-row>
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.vehicle_detail class="btn-collapse-form w-100 d-inline-block text-center">Vehicle Detail</a>
						<b-collapse visible id="vehicle_detail" class="row-section border-top-0">
							<b-card>
								<input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle">
								<div class="text-start">
									<a href="javascript:void(0)" class="btn btn-default w-100" @click="$refs.vehicle.show('vehicle_detail')">
										<i class="fa fa-search mr-2" />Search Vehicle
									</a>
								</div>
								<b-row class="mt-3" v-if="models.vehicle_detail.id">
									<b-col md="4">
										<b-form-group label="Vehicle Number">
											{{ models.vehicle_detail.vehicle_number }}
										</b-form-group>
										<b-form-group v-if="models.vehicle_detail.brand_detail" label="Manufacturer">
											{{ models.vehicle_detail.brand_detail.name }}
										</b-form-group>
										<b-form-group v-if="models.vehicle_detail.type_detail" label="Type">
											{{ models.vehicle_detail.type_detail.name }}
										</b-form-group>
										<b-form-group v-if="models.vehicle_detail.model_detail" label="Model">
											{{ models.vehicle_detail.model_detail.model }}
										</b-form-group>
										<b-form-group v-if="models.vehicle_detail.model_detail" label="CC">
											{{ models.vehicle_detail.model_detail.cc }}
										</b-form-group>
									</b-col>
									<b-col md="4">
										<b-form-group v-if="models.vehicle_detail.model_detail" label="Cylinder">
											{{ models.vehicle_detail.model_detail.cylinder }}
										</b-form-group>
										<b-form-group v-if="models.vehicle_detail" label="Year">
											{{ models.vehicle_detail.year_production }}
										</b-form-group>
										<b-form-group v-if="models.vehicle_detail.color_detail" label="Color">
											{{ models.vehicle_detail.color_detail.name }}
										</b-form-group>
										<b-form-group label="Chassis Number">
											{{ models.vehicle_detail.chassis_number }}
										</b-form-group>
										<b-form-group label="Engine Number">
											{{ models.vehicle_detail.engine_number }}
										</b-form-group>
										<b-form-group label="Date Vehicle Registration">
											{{ models.vehicle_detail.stnk_date | formatDate }}
										</b-form-group>
									</b-col>
									<b-col md="4">
										<b-form-group label="Transmission">
											{{ models.vehicle_detail.transmission }}
										</b-form-group>
										<b-form-group label="Current Odometer">
											<money class="form-control" v-model="models.odometer_in">
											</money>
											<input type="hidden" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer"/>
											<div v-if="errors.has('Current Odometer')">
												<p class="text-danger">{{ errors.first('Current Odometer') }}</p>
											</div>
										</b-form-group>
										<b-form-group label="Date of Receive Car">
											<b-form-input type="date" v-model="models.submission_date" v-validate="'required'" data-vv-name="Date of Receive Car">
											</b-form-input>
											<div v-if="errors.has('Date of Receive Car')">
												<p class="text-danger">{{ errors.first('Date of Receive Car') }}</p>
											</div>
										</b-form-group>
										<b-form-group v-if="models.vehicle_detail.model_detail" label="Image Model">
											<b-img class="img-transparant" v-if="models.vehicle_detail.model_detail.image" :src="models.vehicle_detail.model_detail.image" thumbnail/>
										</b-form-group>
									</b-col>
								</b-row>
								<div v-if="errors.has('Vehicle')">
									<p class="text-danger text-center">{{ errors.first('Vehicle') }}</p>
								</div>
								<footer class="d-flex justify-content-end" v-if="models.vehicle_detail.id">
                            		<b-button class="badge badge-success" size="sm" variant="success" @click="openVehicleHistoryModal">
                                		<i class="fa fa-history mr-2"></i>
										Vehicle History
                            		</b-button>
                        		</footer>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<b-row v-if="models.customer_detail.id">
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.customer_detail class="btn-collapse-form w-100 d-inline-block text-center">Customer Information</a>
						<b-collapse visible id="customer_detail" class="row-section border-top-0">
							<b-card>
								<b-row v-if="models.customer_detail">
									<b-col md="6">
										<b-form-group label="Name">
											{{ models.customer_detail.name }}
										</b-form-group>
										<b-form-group label="Address">
											{{ models.customer_detail.address }}<br>
											<template v-if="models.customer_detail.city && models.customer_detail.province">
												{{ models.customer_detail.city.name }} {{ models.customer_detail.province.name }}
											</template>
										</b-form-group>
										<b-form-group label="Phone">
											{{ models.customer_detail.phone }}
										</b-form-group>
									</b-col>
									<b-col md="6">
										<b-form-group label="PIC Name">
											<b-form-input v-model="models.pic_name" class="form-control"></b-form-input>
										</b-form-group>
										<b-form-group label="PIC Phone">
											<b-form-input v-model="models.pic_phone" class="form-control"></b-form-input>
										</b-form-group>
									</b-col>
								</b-row>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<b-row v-if="models.vehicle_detail.model_id">
					<b-col md="12" class="mb-2">
						<b-button type="button" class="badge badge-info fr mr-3" variant="info" @click="$refs.estimation.show(models.vehicle_detail.model_id)">
							<i class="fa fa-folder-open mr-2"></i>
							Estimation
						</b-button>
					</b-col>
				</b-row>
				<b-row v-if="models.type === 'Stooring'">
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.stooring class="btn-collapse-form w-100 d-inline-block text-center">Stooring Information</a>
						<b-collapse visible id="stooring" class="row-section border-top-0">
							<b-card>
								<b-row>
									<b-col md="6">
										<b-form-group
											label="Visit By"
											:state="models.type !== 'Stooring' || !!models.stooring_detail.visit_by"
											invalid-feedback="Visit By is required for Stooring"
											>
  											<div>
    											<label class="radio-inline no-padding mr-3">
      												<input type="radio" v-model="models.stooring_detail.visit_by" value="motorcycle">
      												<span>Motorcycle</span>
    											</label>
    											<label class="radio-inline no-padding mr-3">
      												<input type="radio" v-model="models.stooring_detail.visit_by" value="car">
      												<span>Car</span>
    											</label>
    											<label class="radio-inline no-padding">
      												<input type="radio" v-model="models.stooring_detail.visit_by" value="towing">
      												<span>Towing</span>
    											</label>
  											</div>
										</b-form-group>
										<b-form-group label="Distance" style="margin-top: 50px;">
											<b-input-group>
												<template #append>
													<b-input-group-text><strong>Km</strong></b-input-group-text>
												</template>
												<input type="number" step="any" class="form-control" v-model="models.stooring_detail.distance"/>
											</b-input-group>
										</b-form-group>
									</b-col>
									<b-col md="6">
										<b-form-group label="Location">
											<textarea required class="form-control" v-model="models.stooring_detail.location"></textarea>
										</b-form-group>
										<b-form-group label="Hour of Departure">
  											<vue-timepicker
    											format="HH:mm"
    											:input-class="'form-control w-100 text-center'"
    											v-model="models.stooring_detail.hour_of_departure"
												style="font-size: 22px; font-weight: bold;"
  											/>
										</b-form-group>
									</b-col>
								</b-row>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<b-row v-if="models.type === 'Warranty'">
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.warranty class="btn-collapse-form w-100 d-inline-block text-center">Warranty Information</a>
						<b-collapse visible id="warranty" class="row-section border-top-0">
							<b-card>
								<b-row>
									<b-col md="6">
										<b-form-group label="Main Operation" v-bind:class="{ 'is-invalid': errors.has('Main Operation')}">
											<input type="text" v-validate="'required'" data-vv-name="Main Operation" class="form-control" v-model="models.main_operation"/>
											<div v-if="errors.has('Main Operation')">
												<p class="text-danger">{{ errors.first('Main Operation') }}</p>
											</div>
										</b-form-group>
										<b-form-group label="OFP" v-bind:class="{ 'is-invalid': errors.has('OFP')}">
											<input type="text" v-validate="'required'" data-vv-name="OFP" class="form-control" v-model="models.ofp"/>
											<div v-if="errors.has('OFP')">
												<p class="text-danger">{{ errors.first('OFP') }}</p>
											</div>
										</b-form-group>
										<b-form-group label="Service History">
											<input type="file" class="form-control" v-on:change="storeImage($event, 'service_history')"/>
											<a v-if="models.service_history" :href="models.service_history" target="_blank">Open File</a>
										</b-form-group>
									</b-col>
									<b-col md="6">
										<b-form-group label="Form Delta">
											<input type="file" class="form-control" v-on:change="storeImage($event, 'form_delta')"/>
											<a v-if="models.form_delta" :href="models.form_delta" target="_blank">Open File</a>
										</b-form-group>
										<b-form-group label="PWC">
											<input type="file" class="form-control" v-on:change="storeImage($event, 'pwc')"/>
											<a v-if="models.pwc" :href="models.pwc" target="_blank">Open File</a>
										</b-form-group>
										<b-form-group label="File Attachment">
											<input type="file" class="form-control" v-on:change="storeImage($event, 'file_attacment')"/>
											<a v-if="models.file_attacment" :href="models.file_attacment" target="_blank">Open File</a>
										</b-form-group>
									</b-col>
								</b-row>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<b-row>
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.complaint class="btn-collapse-form w-100 d-inline-block text-center">Issue Information</a>
						<b-collapse visible id="complaint" class="row-section border-top-0">
							<b-card class="mb-0">
								<b-row>
									<table class="table b-table table-striped">
										<thead>
											<tr>
												<th width="75%">Issue</th>
												<th class="text-center" width="15%"></th>
											</tr>
										</thead>
										<tbody>
											<template v-if="models.complaints.length > 0">
												<tr v-for="(v,k) in models.complaints" :key="k">
													<td>
														<input type="text" class="form-control" required v-model="v.complaint"/>
													</td>
													<td align="center">
														<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.complaints.length" href="javascript:void(0)"
															@click="addComplaint">
															<i class="fa fa-plus"></i>
														</a>
														<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.complaints.splice(k, 1)">
															<i class="fa fa-trash"></i>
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

									<b-col md="12">
											<b-form-group label="Instruction">
												<textarea rows="4" class="form-control" v-model="models.instruction"></textarea>
											</b-form-group>
									</b-col>
								</b-row>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<b-row v-if="models.vehicle_id && models.requests.length > 0">
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.foreman_request class="btn-collapse-form w-100 d-inline-block text-center">Foreman's Request</a>
						<b-collapse visible id="foreman_request" class="row-section border-top-0">
							<b-card>
								<b-row>
									<b-col md="12">
										<table class="table b-table table-striped">
											<thead>
												<tr>
													<th width="20%">Type</th>
													<th width="30%">Request</th>
													<th width="20%">Status</th>
												</tr>
											</thead>
											<tbody>
												<template v-if="models.requests.length > 0">
													<tr v-for="(v,k) in models.requests" :key="k">
														<td>{{v.type}}</td>
														<td>{{v.request}}</td>
														<td><span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-danger')">{{ v.status }}</span></td>
													</tr>
												</template>
												<tr v-else>
													<td colspan="3" align="center">
														No Data Available
													</td>
												</tr>
											</tbody>
										</table>
									</b-col>
								</b-row>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>

				<b-row v-if="models.vehicle_id">
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.service class="btn-collapse-form w-100 d-inline-block text-center">Service Information</a>
						<b-collapse visible id="service" class="row-section border-top-0">
							<b-card>
								<table class="table b-table table-striped">
									<thead>
										<tr>
											<th width="65%">Service</th>
											<th width="20%">Price</th>
											<th v-if="models.type === 'Stooring'" class="text-center" width="5%">On Loc</th>
  											<th class="text-center" :width="models.type === 'Stooring' ? '15%' : '15%'"></th>
										</tr>
									</thead>
									<tbody>
										<template v-if="models.services.length > 0">
											<tr v-for="(v,k) in models.services" :key="k">
  												<td>
    												<div class="form-group-border">
      													<div v-if="!v.service.id" class="text-center">
        													<a href="javascript:void(0)"
          														@click="$refs.service.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id)">
          														<i class="fa fa-search mr-2" />Search Service
        													</a>
      													</div>
      													<div v-else class="my-1">
        													<p class="m-0 fw-700 cursor-pointer" @click="$refs.service.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id)">{{ v.service.code }}</p>
        													<p class="m-0 fw-500 cursor-pointer" @click="$refs.service.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id)">{{ v.service.service_name }}</p>
															<div style="font-size:10px;color:#888;">
		  														{{v.service.other_name}}
															</div>
        													<template v-if="v.service.id">
          														Time Service: <b class="cursor-pointer" @click="$refs.service.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id)">{{ v.service.service_time }} Hours</b><br>
          														<!-- <b>{{ v.service.service_time }} Hours</b><br> -->
          														{{v.service.other_information}}
																<!-- cek harga input dan default -->
																<!-- <div style="font-size:12px;color:#d9534f;">
    																<b>Harga Input:</b> {{ v.service.price }} ({{ typeof v.service.price }}) |
    																<b>Harga Default:</b> {{ v.service.default_price }} ({{ typeof v.service.default_price }})
																</div> -->
          														<!-- Dropdown Outcome selalu muncul jika OPL -->
          														<template v-if="v.service.division_id == 201"><br>
            														<b-form-group label="Outcome" label-for="outcome-select" class="mb-1 mt-2">
              															<b-form-select
                															:id="'outcome-select-'+k"
                															:options="getAvailableOutcomeOptions(k)"
                															v-model="v.selectedOutcome"
                															@change="onOutcomeSelected(k, v.selectedOutcome)"
                															:placeholder="'Select Outcome'"
																			
              															/>
            														</b-form-group>
          														</template>
																<template v-if="v.service.division_id != 201 && (Number(v.service.price) < Number(v.service.default_price) || (v.reason && v.reason.trim() !== ''))"><br>
    																<b-form-group
        																label="Reasons under database price :"
        																class="mb-1 mt-2"
        																label-for="reason-input"
        																:state="(Number(v.service.price) < Number(v.service.default_price) || (v.reason && v.reason.trim() !== '')) ? (v.reason && v.reason.trim().length >= 15 ? true : null) : true"
        																invalid-feedback="must be at least 15 characters when price is under database price"
    																>
        																<input
            															type="text"
            															v-model="v.reason"
            															class="form-control"
            															:required="Number(v.service.price) < Number(v.service.default_price)"
            															:minlength="15"
																		:placeholder="`Default price: ${v.service.default_price}`"
																		@click.stop
        															/>
																	<small v-if="v.reason && v.reason.trim().length > 0 && v.reason.trim().length < 15" class="text-danger">
            															Reason must be at least 15 characters.
        															</small>
    																</b-form-group>
																</template>
        													</template>
      													</div>
    												</div>
  												</td>
  												<td>
    												<money v-model="v.service.price" class="form-control"></money>
													<span>
    													<template v-if="v.discounts && v.discounts.length > 0 && (!v.service.default_price || v.service.price >= v.service.default_price)">
      														<div
        														v-for="(d, i) in v.discounts"
        														:key="i"
        														class="text-success ml-2 mt-1"
        														style="font-size:12px;"
      														>
        														<template v-if="d.discount_type === 'percent'">
          															{{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> |
          															Final Price : {{ (v.service.price - (v.service.price * d.value / 100)) | currency }}
        														</template>
        														<template v-else-if="d.discount_type === 'nominal'">
          															<i class="fa fa-money mr-1"></i> {{ d.value | currency }} |
          															Final Price : {{ (v.service.price - d.value) | currency }}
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
												<td v-if="models.type === 'Stooring'" align="center">
    												<b-form-checkbox
      													v-model="v.on_loc"
      													switch
      													@change="handleOnLocToggle(v)"
    												></b-form-checkbox>
  												</td>
  												<td align="center">
    												<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.services.length" href="javascript:void(0)"
      													@click="addServices">
      													<i class="fa fa-plus"></i>
    												</a>
    												<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.services.splice(k, 1)">
      													<i class="fa fa-trash"></i>
    												</a>
  												</td>
											</tr>
										</template>
										<tr v-else>
											<td colspan="5" align="center">
												<a href="javascript:void(0);" @click="addServices" class="btn btn-success btn-sm">
													<i class="fa fa-plus mr-2"></i>
													Service
												</a>
											</td>
										</tr>
									</tbody>
								</table>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<b-row v-if="customerDeposits.length > 0">
    			<b-col md="12" class="mb-2">
        			<a href="javascript:void(0);" v-b-toggle.CustomerOrderPart class="btn-collapse-form w-100 d-inline-block text-center">Customer Order Part</a>
        				<b-collapse visible id="CustomerOrderPart" class="row-section border-top-0">
            				<b-card>
                				<table class="table b-table table-striped">
                    				<thead>
                        				<tr>
                            				<th width="50%">Part</th>
                            				<th width="20%">Qty</th>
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
            				</b-card>
        				</b-collapse>
    				</b-col>
				</b-row>
				<b-row v-if="models.vehicle_id">
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.parts class="btn-collapse-form w-100 d-inline-block text-center">Part Information</a>
						<b-collapse visible id="parts" class="row-section border-top-0">
							<b-card>
								<table class="table b-table table-striped">
									<thead>
										<tr>
											<th width="25%">Part</th>
											<th class="text-right" width="15%">Qty</th>
											<th class="text-right" width="25%">Price</th>
											<th class="text-right" width="15%">Total</th>
											<th class="text-center" width="15%"></th>
										</tr>
									</thead>
									<tbody>
										<template v-if="models.parts.length > 0">
											<tr v-for="(v,k) in models.parts" :key="k">
												<template v-if="v.partman_status === 2">
													<td>
														<div v-if="v.part" class="form-group-border">
															<div class="my-1">
																<p class="m-0 fw-700">{{v.part.barcode}}</p>
																<p class="m-0">{{v.part.part_name}}</p>
															</div>
														</div>
													</td>
													<td align="right">
														{{v.qty | currency}}
													</td>
													<td align="right">
														{{v.price | currency}}
													</td>
													<td align="right">
														{{(v.qty * v.price) | currency}}
													</td>
													<td align="right">
														<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
															<i class="fa fa-plus"></i>
														</a>
													</td>
												</template>
												<template v-else>
													<td>
														<div class="form-group-border">
															<div v-if="!v.part.id" class="text-center">
																<!-- <a href="javascript:void(0)" @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false)"> -->
																<a href="javascript:void(0)" @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false, '', false, models.parts.filter(p => p.part && p.part.id).map(p => p.part.id))">
																	<i class="fa fa-search mr-2" />Search Part
																</a>
															</div>
															<div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false)">
																<p class="m-0 fw-700">{{v.part.barcode}}</p>
																<p class="m-0">{{v.part.part_name}}</p>
															</div>
														</div>
													</td>
													<td align="right">
														<input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any"/>
													</td>
													<td align="right">
														<money v-model="v.price" class="form-control"></money>
													</td>
													<td align="right">
														{{(v.qty * v.price) | currency}}
													</td>
													<td align="right">
														<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
															<i class="fa fa-plus"></i>
														</a>
														<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.parts.splice(k, 1)">
															<i class="fa fa-trash"></i>
														</a>
													</td>
												</template>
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
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<b-row v-if="models.vehicle_id">
					<b-col md="12" class="mb-2">
						<a href="javascript:void(0);" v-b-toggle.calculation class="btn-collapse-form w-100 d-inline-block text-center">Calculation</a>
						<b-collapse visible id="calculation" class="row-section border-top-0">
							<b-card>
								<div class="d-flex">
									<label class="w-25 fw-700">Estimation Time:</label>
									<p class="w-75">{{models.estimation_time}} Hour</p>
								</div>
								<div v-if="models.type === 'Stooring'" class="d-flex">
									<label class="w-25 fw-700">Stooring Estimation:</label>
									<p class="w-75 fw-700">{{models.stooring_detail.estimation_cost | currency}}</p>
								</div>
								<div class="d-flex my-3">
									<label class="w-25 fw-700">Estimation Cost:</label>
									<money v-model="models.estimation_cost" class="w-75 form-control"></money>
								</div>
								<div class="d-flex my-3 align-items-center">
  									<label class="w-25 fw-700 mb-0">Estimation Complete:</label>
  									<vue-timepicker
    									format="HH:mm"
    									v-model="models.estimation_note"
    									:input-class="'form-control w-100 text-left'"
    									style="font-size: 16px; font-weight: bold; width: 75%;"
  									/>
								</div>
								<div class="d-flex">
									<label class="w-25 fw-700">Total Service:</label>
									<p class="w-75 fw-700">{{masters.total_service | currency}}</p>
								</div>
								<template v-if="hasAnyServiceDiscountInfo">
  									<div
    									v-for="(total, idx) in totalServiceWithDiscounts"
    									:key="'total-disc-'+idx"
    									class="d-flex"
    									style="font-size:12px;"
  									>
    									<label class="w-25"></label>
    									<p class="w-75 text-success">- w/ disc : {{ total | currency }}</p>
  									</div>
								</template>
								<div class="d-flex">
									<label class="w-25 fw-700">Total Part:</label>
									<p class="w-75 fw-700">{{masters.total_part | currency}}</p>
								</div>
								<div class="d-flex">
									<label class="w-25 fw-700">Grand Total:</label>
									<h4 class="w-75 fw-700">{{models.grand_total | currency}}</h4>
								</div>
								<template v-if="hasAnyServiceDiscountInfo">
  									<div
    									v-for="(total, idx) in totalGrandWithDiscounts"
    									:key="'grand-disc-'+idx"
    									class="d-flex"
    									style="font-size:12px;"
  									>
    									<label class="w-25"></label>
    									<p class="w-75 text-success">- w/ disc : {{ total | currency }}</p>
  									</div>
								</template>
							</b-card>
						</b-collapse>
					</b-col>
				</b-row>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i :class="$route.query.reopen_wo ? 'fa fa-paper-plane mr-2' : 'fa fa-save mr-2'"></i>
								{{$route.query.reopen_wo ? "Send to Foreman" : "Save"}}
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
			<VehicleModal ref="vehicle" @selectVehicle="selectVehicle"/>
			<PartModal ref="part" @selectPart="selectPart"/>
			<ServiceModal ref="service" @selectService="selectService"/>
			<EstimationModal ref="estimation" @selectEstimation="selectEstimation"/>
			<!-- <b-modal
  				id="confirm-part-modal"
  				v-model="showConfirmPartModal"
  				title="Are you sure to input this additives part?"
  				@ok="confirmSave"
  				@cancel="cancelSave"
  				ok-title="Yes"
  				cancel-title="No"
			>
  				<div v-for="part in issueParts" :key="part.id">
    				- {{ part.part_barcode }} | {{ part.part_name }}
  				</div>
			</b-modal> -->
			<b-modal
    			id="confirm-part-modal"
    			v-model="showConfirmPartModal"
    			title="Are you sure to input this additives part?"
				@ok="confirmSave"
  				@cancel="cancelSave"
			>
				<div class="text-center">
					<i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
				</div>
    			<div v-for="part in issueParts" :key="part.id">
        			- {{ part.part_barcode }} | {{ part.part_name }}
    			</div>
    			<template #modal-footer="{ ok, cancel }">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button class="btn-action text-danger" @click="cancel()">
								<i class="fa fa-ban mr-2"></i>
								Cancel
							</button>
						</div>
						<div>
							<b-button variant="danger" @click="ok()">
								<i class="fa fa-tint mr-2"></i>
								Use Additives
							</b-button>
						</div>
					</div>
    			</template>
			</b-modal>
			<b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
				<b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                <h5 class="my-4 form-subtitle">Vehicle History</h5>
                <ReportUnitService
                    :vehicleNumber="models.vehicle_detail.vehicle_number"
                    :fromViewWo="true"
                    @close="closeVehicleHistoryModal"
                />
                <!-- <b-modal-footer>
                    <b-button variant="secondary" @click="closeVehicleHistoryModal">Close</b-button>
                </b-modal-footer> -->
				</b-card>
            </b-modal>
			<!-- <b-modal
  				id="confirm-credit-limit-modal"
  				v-model="showCreditLimitModal"
  				title="Credit Limit Warning"
  				@ok="confirmCreditLimit"
  				@cancel="cancelCreditLimit"
  				ok-title="Yes"
  				cancel-title="No"
			> -->
			<b-modal
    			id="confirm-credit-limit-modal"
    			v-model="showCreditLimitModal"
    			title="Credit Limit Warning"
				@ok="confirmCreditLimit"
  				@cancel="cancelCreditLimit"
			>
				<div class="text-center">
					<i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
				</div>
  				<div class="text-center" v-if="creditLimitModalType === 'self'">
    				This customer has reached the credit limit.<br>
    				Please contact the management.<br><br>
    				<b>Credit Limit :</b> {{ creditLimit | currency }}<br>
    				<b>Not Paid Yet :</b> {{ totalDebit | currency }}<br><br>
    				Are you sure to create work order?
  				</div>
				<div class="text-center" v-else>
        			This customer has reached the credit limit at another branch.<br><br>
        			<table class="table" style="margin: 0 auto; width: 90%;">
            			<thead>
                			<tr>
                    			<th>Branch Name</th>
                    			<th>Credit</th>
								<!-- <th>Credit Limit</th> -->
                			</tr>
            			</thead>
            			<tbody>
                			<tr v-for="b in branchLimits" :key="b.branch_id">
                    			<td>{{ b.branch_name }}</td>
                    			<td>{{ b.debit | currency }}</td>
								<!-- <td>{{ creditLimit | currency }}</td> -->
                			</tr>
            			</tbody>
        			</table>
        			<br>
        			Are you sure to create work order?
    			</div>
				<template #modal-footer="{ ok, cancel }">
					<button class="btn-action text-danger" @click="cancel()">
						<i class="fa fa-ban mr-2"></i>
						Cancel
					</button>
        			<b-button variant="danger" @click="ok()">
            			<i class="fa fa-check mr-2"></i>
						Yes, Force Limit
        			</b-button>
    			</template>
			</b-modal>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import { calculateBaseFare, calculateOplPrice } from "@/utils/helpers"
	import ResponseAlert from '@/components/response_alert';
	import VehicleModal from '@/components/modals/vehicle';
	import PartModal from '@/components/modals/part';
	import ServiceModal from '@/components/modals/service';
	import EstimationModal from '@/components/modals/estimation';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import moment from 'moment';
	import VueTimepicker from 'vue2-timepicker';
	import 'vue2-timepicker/dist/VueTimepicker.css';

	export default {
		name: 'FormPkb',
		components: {
			ResponseAlert,
			VehicleModal,
			PartModal,
			ServiceModal,
			EstimationModal,
			VueTimepicker,
			ReportUnitService
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					no: "",
					type: "General Service",
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().format('YYYY-MM-DD'),
					submission_date: "",
					vehicle_id: "",
					vehicle_detail: {
						model_id: ''
					},
					customer_id: "",
					customer_detail: {},
					pic_name: "",
					pic_phone: "",
					grand_total: "",
					estimation_time: "",
					estimation_cost: "",
					status: "pending",
					complaints: [],
					parts: [],
					services: [],
					stooring_detail: {
						location: "",
						distance: "",
						visit_by: "",
						estimation_cost: 0,
						hour_of_departure: "",
					},

					main_operation: "",
					ofp: "",
					service_history: "",
					form_delta: "",
					pwc: "",
					file_attacment: "",
					dpc: "",	

					requests: [],
					odometer_in: '',
					instruction: "",
					estimation_note: ""
				},
				masters: {
					total_service: 0,
					total_part: 0,
				},
				outcomeOptions: {}, // { [serviceIndex]: [outcomeList] }
				showConfirmPartModal: false,
				issueParts: [],
				pendingSave: false,
				customerDeposits: [],
				showCreditLimitModal: false,
				creditLimit: 0,
				totalDebit: 0,
				pendingVehicleRow: null,
				branchLimits: [],
				creditLimitModalType: 'self', // atau 'other'
				onLocToggles: [],
			}
		},
		created() {
			let _ = this
			_.getById().then(() => {
				_.models.services.forEach((v, k) => {
					if (v.service.division_id == 201 && _.models.no) {
						_.fetchOutcomeOptions(k, _.models.no).then(() => {
							// Mapping selectedOutcome agar value-nya benar-benar object dari options
							if (v.outcome_number) {
								v.selectedOutcome = (_.outcomeOptions[k] || []).find(o => o.no === v.outcome_number) || null;
							}
						});
					}
				});
			});
		},
		computed: {
	    	hasInvalidReason() {
        		return this.models.services.some(v =>
            		v.service.division_id != 201 &&
            		Number(v.service.price) < Number(v.service.default_price) &&
            		(!v.reason || v.reason.trim().length < 15)
        		);
    		},
			hasAnyServiceDiscountInfo() {
    			return (this.models.services || []).some(s =>
      				s.discounts &&
      				s.discounts.length > 0 &&
      				(!s.service.default_price || s.service.price >= s.service.default_price)
    			);
  			},
  			totalServiceWithDiscounts() {
    			const services = this.models.services || [];
    			let discountOptions = services.map(s => {
      				let price = s.service.price || 0;
      				const showDiscount = s.discounts && s.discounts.length > 0 && (!s.service.default_price || s.service.price >= s.service.default_price);
      				if (showDiscount) {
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
        				return [Math.round(price)];
      				}
    			});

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

    			let allCombinations = [];
    			if (discountOptions.length === 0) return [];
    			if (discountOptions.length === 1) {
      				allCombinations = discountOptions[0].map(x => [x]);
    			} else {
      				allCombinations = combine(discountOptions);
    			}

    			let totals = allCombinations.map(arr => arr.reduce((a, b) => a + b, 0));
    			totals = [...new Set(totals)].sort((a, b) => a - b);

    			return totals;
  			},
  			// totalGrandWithDiscounts() {
    		// 	const totalPart = this.masters.total_part || 0;
    		// 	return this.totalServiceWithDiscounts.map(totalService => totalService + totalPart);
  			// },
			totalGrandWithDiscounts() {
    			// Pastikan totalServiceWithDiscounts dan total_part sudah ada
    			const serviceDiscounts = this.totalServiceWithDiscounts || [];
    			const totalPart = Number(this.masters.total_part) || 0;
    			const isStooring = this.models.type === 'Stooring';
    			const stooringEstimation = isStooring && this.models.stooring_detail && this.models.stooring_detail.estimation_cost
      				? Number(this.models.stooring_detail.estimation_cost)
      				: 0;

    			// Hitung grand total per diskon
    			return serviceDiscounts.map(totalService => {
      				let grand = Number(totalService) + totalPart;
      				if (isStooring) {
        				grand += stooringEstimation;
      				}
      				return grand;
    			});
  			},
		},
		methods: {
			// async getById() {
    		// 	const _ = this;
    		// 	if (_.$route.params.id) {
        	// 		try {
            // 			const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
            // 			const { data } = res.data;
            // 			_.models.no = data.no;
            // 			_.models.wo_return_number = data.wo_return_number;
            // 			_.models.type = data.type;
            // 			_.models.date = data.date;
            // 			_.models.vehicle_id = data.vehicle_id;
            // 			_.models.vehicle_detail = data.vehicle_detail;
            // 			_.models.customer_id = data.customer_id;
            // 			_.models.customer_detail = data.customer_detail;
            // 			_.models.stooring_detail = data.stooring_detail;
            // 			_.models.pic_name = data.pic_name;
            // 			_.models.pic_phone = data.pic_phone;
            // 			_.models.complaints = data.complaints;
            // 			_.models.requests = data.requests;
            // 			_.models.instruction = data.instruction;
            // 			_.models.odometer_in = data.odometer_in;
            // 			_.models.submission_date = data.submission_date;
            // 			_.models.estimation_cost = data.estimation_cost;
            // 			_.models.estimation_note = data.estimation_note;
            // 			_.models.status = data.status;

            // 			// Warranty
            // 			_.models.main_operation = data.main_operation;
            // 			_.models.ofp = data.ofp;
            // 			_.models.service_history = data.service_history;
            // 			_.models.form_delta = data.form_delta;
            // 			_.models.pwc = data.pwc;
            // 			_.models.file_attacment = data.file_attacment;
			// 			_.models.dpc = data.dpc || "";

            // 			data.services.forEach(async (v) => {
            //     			v.service = v.service_detail;
            //     			v.service.price = v.service_price;
			// 				// Ambil harga default dari tabel services (API)
    		// 				try {
        	// 					const resService = await this.$axios.get(`/service/${v.service.id}`);
        	// 					v.service.default_price = Number(resService.data.data.price);
    		// 				} catch (e) {
        	// 					v.service.default_price = Number(v.service.price); // fallback
    		// 				}
            //     			// mapping outcome_number ke selectedOutcome
            //     			if (v.outcome_number) {
            //         			v.selectedOutcome = { no: v.outcome_number };
            //     			 }
            //     			 delete v.service_detail;
            //     			 _.models.services.push(v);
            // 			});
            // 			data.parts.forEach((v) => {
            //     			v.part = v.part_detail;
            //     			delete v.part_detail;
            //     			_.models.parts.push(v);
            // 			});
            // 			if(_.$route.query.reopen_wo){
            //     			_.models.type = 'Return'
            // 			}
            // 			if(_.models.wo_return_number){
            //     			window.location = '/#/work-order';
            // 			}
        	// 		} catch (e) {
            // 			_.$router.push({ name: 'page404' });
        	// 		}
    		// 	}
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
            			const { data } = res.data;
            			_.models.no = data.no;
            			_.models.wo_return_number = data.wo_return_number;
            			_.models.type = data.type;
            			_.models.date = data.date;
            			_.models.vehicle_id = data.vehicle_id;
            			_.models.vehicle_detail = data.vehicle_detail;
            			_.models.customer_id = data.customer_id;
            			_.models.customer_detail = data.customer_detail;
            			_.models.stooring_detail = data.stooring_detail;
            			_.models.pic_name = data.pic_name;
            			_.models.pic_phone = data.pic_phone;
            			_.models.complaints = data.complaints;
            			_.models.requests = data.requests;
            			_.models.instruction = data.instruction;
            			_.models.odometer_in = data.odometer_in;
            			_.models.submission_date = data.submission_date;
            			_.models.estimation_cost = data.estimation_cost;
            			_.models.estimation_note = data.estimation_note;
            			_.models.status = data.status;

            			// Warranty
            			_.models.main_operation = data.main_operation;
            			_.models.ofp = data.ofp;
            			_.models.service_history = data.service_history;
            			_.models.form_delta = data.form_delta;
            			_.models.pwc = data.pwc;
            			_.models.file_attacment = data.file_attacment;
            			_.models.dpc = data.dpc || "";

            			// Kosongkan dulu services dan parts
            			_.models.services = [];
            			_.models.parts = [];

            			// Load services dari API
            			for (const [k, v] of data.services.entries()) {
                			v.service = v.service_detail;
                			v.service.price = v.service_price;
                			// Ambil harga default dari tabel services (API)
                			try {
                    			const resService = await this.$axios.get(`/service/${v.service.id}`);
                    			v.service.default_price = Number(resService.data.data.price);
                			} catch (e) {
                    			v.service.default_price = Number(v.service.price); // fallback
                			}
                			// mapping outcome_number ke selectedOutcome
                			if (v.outcome_number) {
                    			v.selectedOutcome = { no: v.outcome_number };
                			}
                			delete v.service_detail;
							// if (v.service) {
    						// 	v.service.original_price = v.service.price; // simpan harga master
    						// 	v.service.price = v.service_price; // harga transaksi
							// }
							// PASTIKAN discounts selalu ada
							v.discounts = [];
                			_.models.services.push(v);
            			}

            			// Setelah semua services di-load, fetch outcome options untuk setiap OPL
            			await Promise.all(
                			_.models.services.map(async (v, k) => {
                    			if (v.service.division_id == 201 && _.models.no) {
                        			await _.fetchOutcomeOptions(k, _.models.no);
                        			// Mapping selectedOutcome agar value-nya benar-benar object dari options
                        			if (v.outcome_number) {
                            			v.selectedOutcome = (_.outcomeOptions[k] || []).find(o => o.no === v.outcome_number) || null;
                        			}
                    			}
                			})
            			);

            			// Load parts dari API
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

            			if(_.$route.query.reopen_wo){
                			_.models.type = 'Return'
            			}
            			if(_.models.wo_return_number){
                			window.location = '/#/work-order';
            			}
        			} catch (e) {
            			_.$router.push({ name: 'page404' });
        			}
    			}
			},
			async selectVehicle(target, row) {
				const _ = this;
				const branchId = this.$cookies.get('branchId');
				try {
					// 1. Cek estimasi draft di cabang sendiri
					const resSelf = await _.$axios.get('/work-order', {
						params: {
							vehicle_id: row.id,
							status: 'draft',
							branch_id: branchId
						}
					});
					if (resSelf.data.data && resSelf.data.data.data && resSelf.data.data.data.length > 0) {
						_.$bvToast.toast(
							'Vehicle number is in the estimate. Please process via the estimate menu.',
							{
								title: 'Warning',
								variant: 'danger',
								solid: true
							}
						);
						return;
					}

					// 2. Cek estimasi draft di cabang lain
					const resOther = await _.$axios.get('/work-order', {
						params: {
							vehicle_id: row.id,
							status: 'draft'
							// tanpa branch_id, supaya cek semua cabang
						}
					});
					// Filter hasil, exclude cabang sendiri
					const otherBranchEst = (resOther.data.data && resOther.data.data.data)
						? resOther.data.data.data.filter(e => e.branch_id !== branchId)
						: [];
					if (otherBranchEst.length > 0) {
						// Ambil nama cabang-cabang lain
    					const branchNames = otherBranchEst
        					.map(e => e.branch ? e.branch.name : (e.branch_detail ? e.branch_detail.name : 'Unknown Branch'))
        					.filter((v, i, a) => v && a.indexOf(v) === i) // unik
        					.join(', ');
    					_.$bvToast.toast(
        					`Warning: This vehicle is in estimation at another branch (${branchNames}).`,
        					{
            					title: 'Info',
            					variant: 'warning',
            					solid: true
        					}
    					);
					}

					// Setelah cek estimasi, lakukan pengecekan limit kredit
    				const customerId = row.customer_detail.id;
    				const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
    				const { limit, total_debit, other_branch_debit, branch_limits } = resCredit.data.data;
    				
      				// Simpan data untuk proses selanjutnya
      				_.creditLimit = limit;
      				_.totalDebit = total_debit;
					_.otherBranchDebit = other_branch_debit;
					_.branchLimits = branch_limits || [];
					if (limit > 0 && total_debit > limit) {
      					_.pendingVehicleRow = row;
      					_.showCreditLimitModal = true;
						_.creditLimitModalType = 'self';
      					return;
    				}

					// Jika cabang lain sudah limit, munculkan modal info
        			if (_.branchLimits.length > 0) {
            			_.pendingVehicleRow = row;
            			_.showCreditLimitModal = true;
            			_.creditLimitModalType = 'other';
            			return;
        			}

				} catch (e) {
					// Optional: handle error
				}
				// Lanjutkan proses seperti biasa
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
					service: {
						code: "",
						service_time: 0,
						other_information: "",
					},
					note: "",
					status: 2,
					mechanics: [],
					selectedOutcome: null,
					discounts: [] // tambahkan ini
				});
			},
			async fetchOutcomeOptions(serviceIndex, woNumber) {
				const _ = this;
				if (!woNumber) return;
				try {
					const res = await _.$axios.get('/outcome', {
						params: {
							wo_number: woNumber
						}
					});
					// Simpan hasil ke outcomeOptions per index service
					_.outcomeOptions = {
						..._.outcomeOptions,
						[serviceIndex]: res.data.data.data || res.data.data || []
					};
				} catch (e) {
					_.outcomeOptions = { ..._.outcomeOptions, [serviceIndex]: [] };
				}
			},
			async onOutcomeSelected(serviceIndex, outcome) {
    			const service = this.models.services[serviceIndex];
    			if (!outcome) {
        			// Ambil harga asli dari tabel services via API
        			try {
            			const res = await this.$axios.get(`/service/${service.service.id}`);
            			const originalPrice = res.data.data.price;
            			service.service.price = originalPrice;
        			} catch (e) {
            			// Jika gagal, fallback ke 0 atau default_price
            			service.service.price = service.service.default_price || 0;
        			}
        			return;
    			}
    			const requestAmount = Number(outcome.request_amount || 0);
    			const price = calculateOplPrice(requestAmount);
    			service.service.price = price;
			},
			// selectService(target, row){
			// 	const _ = this;
			// 	_.models.services[target].service = row;
			// 	_.models.services[target].service.default_price = row.price; // <-- simpan harga default
			// 	_.models.services[target].reason = "";
			// 	if (row.division_id == 201 && _.models.no) {
			// 		_.fetchOutcomeOptions(target, _.models.no);
			// 	}
			// },
			async selectService(target, row) {
    			const _ = this;
    			// Set data service seperti biasa
    			_.models.services[target].service = row;
    			_.models.services[target].service.default_price = row.price; // simpan harga default
    			_.models.services[target].reason = "";

    			// Ambil customer_type_id
    			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
    			if (!customerTypeId) {
        			_.models.services[target].discounts = [];
        			return;
    			}

    			// Ambil diskon dari API
    			try {
        			const res = await _.$axios.get(`${api.discount_service}/by-services`, {
            			params: {
                			service_ids: [row.id], // pastikan row.id adalah id service
                			customer_type_id: customerTypeId
            			}
        			});
        			const data = res.data.data || [];
        			const found = data.find(d => d.service_id == row.id);
        			_.models.services[target].discounts = found ? found.discounts : [];
    			} catch (e) {
        			_.models.services[target].discounts = [];
			    }

    			// Logika OPL tetap jalan
    			if (row.division_id == 201 && _.models.no) {
        			_.fetchOutcomeOptions(target, _.models.no);
    			}
			},
			addComplaint(){
				this.models.complaints.push({
					id: 0,
					complaint: "",
					status: "open"
				});
			},
			calculate(){
				const _ = this;
				_.models.stooring_detail.estimation_cost = 0;
				if(_.models.type === 'Stooring'){
					const visitBy = _.models.stooring_detail.visit_by; // default jika belum dipilih
					const distance = parseFloat(_.models.stooring_detail.distance || 0);
					const branch = _.$store.state.user.branch;

					if (!visitBy || !branch) return;

					let fee = 0;
					if (visitBy === 'motorcycle') {
						fee = branch.fee_per_distance;
					} else if (visitBy === 'car') {
						fee = branch.fee_by_car;
					} else if (visitBy === 'towing') {
						fee = branch.fee_by_towing;
					}

					const flatRate = branch.flat_rate;
					const baseFare = calculateBaseFare(flatRate, visitBy);

					let estimation = 0;
					if (distance <= 2.5) //2.5 limit basefare
						estimation = baseFare;
					 else
						estimation = baseFare + (((distance * 2) - 5) * fee); //5 diambil dari limit basefare *2 pulang pergi

					_.models.stooring_detail.estimation_cost = Math.ceil(estimation);
				}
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

				_.models.parts.forEach((v) => {
					if(v.part){
						_.masters.total_part += Number(v.price) * Number(v.qty);
						_.models.grand_total += Number(v.price) * Number(v.qty);
					}
				});
				_.models.estimation_time = Number(_.models.estimation_time).toFixed(2);
				_.models.grand_total += _.models.stooring_detail.estimation_cost;
			},
			setExpiredAt(){
				const _ = this;
				let top = 0;
				if(_.models.customer_detail){
					top = _.models.customer_detail.customer_type ?  _.models.customer_detail.customer_type.top : 0;
				}
				_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
			},
			// async selectEstimation(row) {
			// 	const _ = this;
			// 	_.models.parts = _.models.parts.concat(row.parts);

			// 	// Untuk services, mapping dulu agar setiap service punya default_price dari database
    		// 	for (const serviceObj of row.services) {
        	// 		// Pastikan ada id service
        	// 		if (serviceObj.service && serviceObj.service.id) {
            // 			try {
            //     			// Ambil harga default dari API
            //     			const res = await this.$axios.get(`/service/${serviceObj.service.id}`);
            //     			serviceObj.service.default_price = Number(res.data.data.price);
            // 			} catch (e) {
            //     			// fallback ke harga estimation jika gagal
            //     			serviceObj.service.default_price = Number(serviceObj.service.price);
            // 			}
        	// 		} else {
            // 			// fallback jika tidak ada id
            // 			serviceObj.service.default_price = Number(serviceObj.service.price || 0);
        	// 		}
        	// 		// Pastikan kolom reason ada
        	// 		if (typeof serviceObj.reason === 'undefined') {
            // 			serviceObj.reason = "";
        	// 		}
    		// 	}

			// 	_.models.services = _.models.services.concat(row.services);
			// },
			async selectEstimation(row) {
    			const _ = this;
    			_.models.parts = _.models.parts.concat(row.parts);

    			// Untuk services, mapping dulu agar setiap service punya default_price dari database
    			for (const serviceObj of row.services) {
			        // Pastikan ada id service
        			if (serviceObj.service && serviceObj.service.id) {
            			try {
                			// Ambil harga default dari API
                			const res = await this.$axios.get(`/service/${serviceObj.service.id}`);
                			serviceObj.service.default_price = Number(res.data.data.price);
            			} catch (e) {
                			// fallback ke harga estimation jika gagal
			                serviceObj.service.default_price = Number(serviceObj.service.price);
            			}
        			} else {
            			// fallback jika tidak ada id
            			serviceObj.service.default_price = Number(serviceObj.service.price || 0);
        			}
        			// Pastikan kolom reason ada
        			if (typeof serviceObj.reason === 'undefined') {
            			serviceObj.reason = "";
        			}
    			}

    			// Tambahkan ke models.services
    			const beforeCount = _.models.services.length;
    			_.models.services = _.models.services.concat(row.services);

    			// === PROSES DISKON ===
    			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
    			if (!customerTypeId) {
        			for (let i = beforeCount; i < _.models.services.length; i++) {
            			this.$set(_.models.services[i], 'discounts', []);
        			}
        			this.calculate && this.calculate();
        			return;
    			}

    			for (let i = beforeCount; i < _.models.services.length; i++) {
        			const serviceObj = _.models.services[i];
        			if (serviceObj.service && serviceObj.service.id) {
            			// Simpan harga asli (untuk kebutuhan diskon)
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
                			this.$set(serviceObj, 'discounts', found ? found.discounts : []);
            			} catch (e) {
                			this.$set(serviceObj, 'discounts', []);
            			}
        			} else {
            			this.$set(serviceObj, 'discounts', []);
			        }
    			}
    			this.calculate && this.calculate();
			},
			storeImage(event, models) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);
				
				// Tentukan menu sesuai field
    			let menu = models;
    			// Untuk field yang tidak langsung sama, bisa mapping manual jika perlu
    			// Contoh: if (models === 'file_attacment') menu = 'wo_file_attachment';

    			_.FormData.append('menu', menu);

    			// Ambil branch_id dari user login
    			const branch_id = this.$cookies.get('branchId');
    			_.FormData.append('branch_id', branch_id);

				if (_.models[models]) {
        			// Ambil nama file lama dari URL
        			const oldFileName = _.models[models].replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
    			}
				_.$axios.post(`/upload`, _.FormData)
				.then((resp) => {
					_.models[models] = resp.data.data.file;
					//console.log(_.models[models]);

					// Tambahkan update ke backend jika sudah ada work order id
        			if (this.$route.params.id) {
            			// Update field ke backend
            			_.$axios.post(`${api.wo}/${this.$route.params.id}`, {
                			..._.models,
                			[models]: resp.data.data.file // pastikan path relatif
            			}).then(() => {
                			// Optional: reload data dari backend
                			_.getById();
            			});
			        }
				});
			},
			save() {
				const _ = this;
				// Validasi OPL: harga tidak boleh < request_amount outcome
				const oplInvalid = _.models.services.find(v =>
        			v.service.division_id == 201 &&
        			v.selectedOutcome &&
        			Number(v.service.price) < Number(v.selectedOutcome.request_amount)
    			);
    			if (oplInvalid) {
        			_.$bvToast.toast('Please check the outcome. It must not be under submission.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
    			}
				// Validasi wajib isi outcome untuk OPL
				//const oplServiceWithoutOutcome = _.models.services.find(
				//	v => v.service.division_id == 201 && !v.selectedOutcome
				//);
				//if (oplServiceWithoutOutcome) {
				//	_.$bvToast.toast('Please fill in the outcome for OPL.', {
				//		title: 'Warning',
				//		variant: 'danger',
				//		solid: true
				//	});
				//	return;
				//}
				// ✅ Validasi manual: visit_by harus diisi jika type adalah 'Stooring'
				if (_.models.type === 'Stooring' && !_.models.stooring_detail.visit_by) {
					_.$bvToast.toast('Visit By is required when the type is Stooring.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return; // stop proses simpan
				}
				if (_.models.type === 'Stooring' && !_.models.stooring_detail.distance) {
  					_.$bvToast.toast('Distance is required when the type is Stooring.', {
    					title: 'Warning',
    					variant: 'danger',
    					solid: true
  					});
  					return;
				}
				// ✅ Validasi tambahan: hour_of_departure wajib diisi jika Stooring
    			if (_.models.type === 'Stooring' && !_.models.stooring_detail.hour_of_departure) {
        			_.$bvToast.toast('Hour of Departure is required when the type is Stooring.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
			    }
				// ✅ Validasi tambahan: estimation
				if (!_.models.estimation_cost || _.models.estimation_cost <= 0) {
					_.$bvToast.toast('Estimation Cost must be filled in.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				if (!_.models.estimation_note) {
					_.$bvToast.toast('Estimation Complete must be filled in.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				// Validasi part: sub_division_id 305 dan customer_type_id 2,3,4,9
    			var customerTypeId = _.models.customer_detail.customer_type && _.models.customer_detail.customer_type.id ? _.models.customer_detail.customer_type.id : null;
				var issueParts = _.models.parts
        			.filter(function (v) {
        				return v.part &&
            				v.part.sub_division_id == 305 &&
            				[2, 3, 4, 9].includes(customerTypeId);
    				})
    				.map(function (v) {
        				return {
            				id: v.part.id,
							part_barcode: v.part.barcode,
            				part_name: v.part.part_name
        				};
    				});

				if (issueParts.length > 0) {
    				_.issueParts = issueParts;
    				_.showConfirmPartModal = true;
    				_.pendingSave = true;
    				return;
				}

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
                			solid: true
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
                			solid: true
            			}
        			);
        			return;
    			}

				// Validasi Reason wajib diisi jika harga turun (selain OPL)
    			const invalidReason = _.models.services.find(v =>
        			v.service.division_id != 201 &&
        			Number(v.service.price) < Number(v.service.default_price) &&
        			(!v.reason || v.reason.trim().length < 15)
    			);
    			if (invalidReason) {
        			_.$bvToast.toast('Please fill in the Reason for price reduction (min 15 characters).', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
    			}

				// List field file yang harus path relatif
    			const fileFields = [
        			'service_history',
        			'form_delta',
        			'pwc',
        			'file_attacment',
        			'dpc'
    			];
    			fileFields.forEach(field => {
        			if (_.models[field] && _.models[field].startsWith('http')) {
            			_.models[field] = _.models[field].replace(/^.*\/storage\//, '');
			        }
    			});

				// --- Tambahan validasi baris kosong ---
    			const emptyService = _.models.services.find(v => !v.service || !v.service.id);
    			if (emptyService) {
        			_.$bvToast.toast('Please select a service for all rows before saving.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
			    }
    			const emptyPart = _.models.parts.find(v => !v.part || !v.part.id);
    			if (emptyPart) {
        			_.$bvToast.toast('Please select a part for all rows before saving.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
			    }

				_.doSave();
			},
			doSave() {
				const _ = this;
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
									name: "viewWorkOrder",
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
			confirmSave() {
    			this.showConfirmPartModal = false;
    			if (this.pendingSave) {
        			this.pendingSave = false;
        			this.doSave(); // panggil save lagi, tapi modal sudah tidak muncul
    			}
			},
			cancelSave() {
    			this.showConfirmPartModal = false;
    			this.pendingSave = false;
    			// Tidak melakukan apa-apa, tetap di halaman
			},
			getAvailableOutcomeOptions(serviceIndex) {
    			const allowedStatus = [
        			'waiting_approve', 'waiting_facture', 'waiting_payment', 'partial_payment', 'paid'
    			];
    			const usedOutcomeNos = this.models.services
        			.filter((v, idx) => idx !== serviceIndex && v.selectedOutcome && v.selectedOutcome.no)
        			.map(v => v.selectedOutcome.no);

    			const options = (this.outcomeOptions[serviceIndex] || [])
        			.filter(o => allowedStatus.includes(o.status) && !usedOutcomeNos.includes(o.no))
        			.map(o => ({
            			value: o,
            			text: `${o.no} - ${o.note} [${o.status}]`,
            			disabled: o.status === 'waiting_approve' // <-- disable jika status waiting_approve
        			}));

    			// Tambahkan pilihan kosong di paling atas
    			return [{ value: null, text: '-- Please Select Outcome --' }, ...options];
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
			confirmCreditLimit() {
  				// User klik Yes, lanjut proses
  				if (this.pendingVehicleRow) {
    				const row = this.pendingVehicleRow;
    				this.models.vehicle_detail = row;
    				this.models.vehicle_id = row.id;
    				this.models.customer_detail = row.customer_detail;
    				this.models.customer_id = row.customer_detail.id;
    				this.setExpiredAt();
    				this.pendingVehicleRow = null;
  				}
  				this.showCreditLimitModal = false;
			},
			cancelCreditLimit() {
  				// User klik No, buka lagi VehicleModal
  				this.showCreditLimitModal = false;
  				this.pendingVehicleRow = null;
  				this.$refs.vehicle.show('vehicle_detail');
			},
			getOnLocPrice(price) {
  				let percent = 0;
  				if (price <= 50000) percent = 0.5;
  				else if (price <= 299999) percent = 0.4;
  				else if (price <= 399999) percent = 0.3;
  				else percent = 0.2;
  				return Math.round(price + (price * percent));
			},
			async handleOnLocToggle(serviceObj) {
    			if (serviceObj.on_loc) {
      				if (!serviceObj.original_price) serviceObj.original_price = serviceObj.service.price;
      				serviceObj.service.price = this.getOnLocPrice(Number(serviceObj.original_price));
    			} else {
      				try {
        				const res = await this.$axios.get(`/service/${serviceObj.service.id}`);
        				serviceObj.service.price = Number(res.data.data.price);
        				serviceObj.original_price = Number(res.data.data.price);
      				} catch (e) {
        				serviceObj.service.price = serviceObj.service.default_price || 0;
        				serviceObj.original_price = serviceObj.service.default_price || 0;
      				}
    			}
  			},
		},
		watch:{
			'models.type': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.services': {
        		handler(services) {
            		services.forEach((v) => {
                		if (
                    		v.service &&
                    		v.service.division_id != 201 &&
                    		Number(v.service.price) >= Number(v.service.default_price)
                		) {
                    		// Pastikan reason dihapus
                    		this.$set(v, 'reason', "");
                		}
            		});
            		this.calculate();
        		},
        		deep: true
    		},
			'models.parts': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.stooring_detail.visit_by': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.stooring_detail.distance': {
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
