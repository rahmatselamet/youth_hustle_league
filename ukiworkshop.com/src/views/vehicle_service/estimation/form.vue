<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Estimation Date</p>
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
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Vehicle Detail
					</b-col>
					<b-col md="9" class="py-3">
						<input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle">
						<div class="text-center">
							<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.vehicle.show('vehicle_detail')">
								<i class="fa fa-search mr-2" />Search Vehicle
							</a>
						</div>
						<b-row v-if="models.vehicle_detail.id">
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
									<b-form-input type="number" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer">
									</b-form-input>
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
								History
                            </b-button>
                        </footer>
					</b-col>
				</b-row>
				<b-row v-if="models.customer_detail.id" class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Customer Information
					</b-col>
					<b-col md="9" class="py-3">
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
					</b-col>
				</b-row>
				<b-row class="my-2" v-if="models.vehicle_detail.model_id">
					<b-col md="12">
						<b-button type="button" class="badge badge-info fr mr-3" variant="info" @click="$refs.estimation.show(models.vehicle_detail.model_id)">
							<i class="fa fa-folder-open mr-2"></i>
							Estimation
						</b-button>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Issue Information
					</b-col>
					<b-col md="9" class="py-3">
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
											<input type="text" class="form-control" v-model="v.complaint" required/>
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
					</b-col>
				</b-row>
				<template v-if="models.vehicle_id">
					<b-row class="row-section mx-0">
						<b-col md="3" class="py-3 title-section">
							Service Information
						</b-col>
						<b-col md="9" class="py-3">
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th width="40%">Service</th>
										<th width="30%">Price</th>
										<th class="text-center" width="15%"></th>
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
															Time Service: <b>{{ v.service.service_time }} Hours</b><br>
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
      														<!-- Hitung hasil diskon -->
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
						</b-col>
					</b-row>
					<b-row v-if="customerDeposits.length > 0" class="row-section mx-0">
    					<b-col md="3" class="py-3 title-section">
        					Customer Order Part
    					</b-col>
    					<b-col md="9" class="py-3">
        					<b-card>
            					<table class="table b-table table-striped">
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
        					</b-card>
    					</b-col>
					</b-row>
					<b-row class="row-section mx-0">
						<b-col md="3" class="py-3 title-section">
							Part Information
						</b-col>
						<b-col md="9" class="py-3">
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
											<td>
												<div class="form-group-border">
													<div v-if="!v.part.id" class="text-center">
														<!-- <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-dark" @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false)"> -->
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
												<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
													<i class="fa fa-plus"></i>
												</a>
												<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.parts.splice(k, 1)">
													<i class="fa fa-trash"></i>
												</a>
											</td>
										</tr>
									</template>
									<tr v-else>
										<td colspan="6" align="center">
											<a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm">
												<i class="fa fa-plus mr-2"></i>
												Part
											</a>
										</td>
									</tr>
								</tbody>
							</table>
						</b-col>
					</b-row>
				</template>
				<b-row class="row-section mx-0" v-if="models.grand_total || models.estimation_time">
					<b-col md="3" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="9" class="py-3">
						<template>
							<div class="d-flex">
								<label class="w-25 fw-700">Estimation Time:</label>
								<p class="w-75">{{models.estimation_time}} Hour</p>
							</div>
							<div class="d-flex my-3">
								<label class="w-25 fw-700">Estimation Cost:</label>
								<money v-model="models.estimation_cost" class="w-75 form-control"></money>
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
						</template>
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
                <!-- <b-modal-footer>
                    <b-button variant="secondary" @click="closeVehicleHistoryModal">Close</b-button>
                </b-modal-footer> -->
				</b-card>
            </b-modal>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import VehicleModal from '@/components/modals/vehicle';
	import PartModal from '@/components/modals/part';
	import ServiceModal from '@/components/modals/service';
	import EstimationModal from '@/components/modals/estimation';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import moment from 'moment';

	export default {
		name: 'FormPkb',
		components: {
			ResponseAlert,
			VehicleModal,
			PartModal,
			ServiceModal,
			EstimationModal,
			ReportUnitService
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
