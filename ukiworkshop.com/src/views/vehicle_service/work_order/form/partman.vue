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
									<p>{{models.date | formatDate}}</p>
								</div>
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Expire Date</p>
									<p>{{models.expired_at | formatDate}}</p>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Vehicle Detail
					</b-col>
					<b-col md="10" class="py-3">
						<input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle">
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
									{{ models.odometer_in | currency }}
								</b-form-group>
								<b-form-group label="Date of Receive Car">
									{{models.submission_date | formatDate}}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail.model_detail" label="Image Model">
									<b-img class="img-transparant" v-if="models.vehicle_detail.model_detail.image" :src="models.vehicle_detail.model_detail.image" thumbnail/>
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Vehicle')">
							<p class="text-danger text-center">{{ errors.first('Vehicle') }}</p>
						</div>
					</b-col>
				</b-row>
				<b-row v-if="models.customer_detail.id" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Customer Information
					</b-col>
					<b-col md="10" class="py-3">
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
									{{ models.pic_name }}
								</b-form-group>
								<b-form-group label="PIC Phone">
									{{ models.pic_phone }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row v-if="models.type === 'Stooring'" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Stooring Detail
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Location">
									<textarea required class="form-control" v-model="models.stooring_detail.location"></textarea>
								</b-form-group>
								<b-form-group label="Distance">
									<input type="text" required class="form-control" v-model="models.stooring_detail.distance"/>
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Hour of Departure ">
									<input type="text" required class="form-control" v-model="models.stooring_detail.hour_of_departure"/>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Issue Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="12">
								<table class="table b-table table-striped">
									<thead>
										<tr>
											<th width="55%">Issue</th>
											<th width="25%">Status</th>
											<th v-if="models.status === 'checking_karu'" width="20%">Action</th>
										</tr>
									</thead>
									<tbody>
										<template v-if="models.complaints.length > 0">
											<tr v-for="(v,k) in models.complaints" :key="k">
												<td>
													{{v.complaint}}
												</td>
												<td>
													{{ v.status }}
												</td>
											</tr>
										</template>
										<tr v-else>
											<td colspan="2" align="center">
												No Data Available
											</td>
										</tr>
									</tbody>
								</table>
							</b-col>
							<b-col md="12">
								<b-form-group label="Instruction">
									{{models.instruction || "-"}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<template v-if="models.vehicle_id">
					<b-row class="row-section mx-0">
						<b-col md="2" class="py-3 title-section">
							Service Information
						</b-col>
						<b-col md="10" class="py-3">
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th width="35%">Service</th>
										<th width="25%">Price</th>
										<th width="25%">Reason</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="models.services.length > 0">
										<template v-for="(v,k) in models.services">
											<tr :key="k">
												<td>
													<template v-if="v.service">
														<p class="m-0 fw-700">{{ v.service.service_name }}</p>
														Time Service: <b>{{ v.service.service_time }} Hours</b><br>
														{{v.service.other_information}}
													</template>
												</td>
												<td>
													{{ v.service_price | currency}}
												</td>
												<td>
													{{ v.note || "-" }}
												</td>
											</tr>
											<tr :key="'note' + k">
												<td colspan="4" class="no-border py-0">
													<b>Note to Customer</b> : {{v.advice || "-"}}
												</td>
											</tr>
										</template>
									</template>
									<tr v-else>
										<td colspan="5" align="center">
											No Data Available
										</td>
									</tr>
								</tbody>
							</table>
						</b-col>
					</b-row>
					<b-row v-if="customerDeposits.length > 0" class="row-section mx-0">
    					<b-col md="2" class="py-3 title-section">
        					Customer Order Part
    					</b-col>
    					<b-col md="10" class="py-3">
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
						<b-col md="2" class="py-3 title-section">
							Part Information
						</b-col>
						<b-col md="10" class="py-3">
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th width="30%">Part</th>
										<th class="text-right" width="15%">Image</th>
										<th class="text-right" width="10%">Qty</th>
										<th class="text-right" width="20%">Price</th>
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
												<td>
													<b-img v-if="v.image" thumbnail :src="v.image" />
												</td>
												<td align="right">
													{{v.qty | currency}}
												</td>
												<td align="right">
													<template v-if="v.part">
														{{v.part.price | currency}}
													</template>
												</td>
												<td align="right">
													<template v-if="v.part">
														{{(v.qty * v.part.price) | currency}}
													</template>
												</td>
												<td align="center">
													<a class="btn btn-default btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
														<i class="fa fa-plus"></i>
													</a>
												</td>
											</template>
											<template v-else>
												<td>
													<div class="form-group-border">
														<div v-if="!v.part.id" class="text-center">
															<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id)">
																<i class="fa fa-search mr-2" />Search Part
															</a>
														</div>
														<div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k, models.vehicle_detail.model_id)">
															<p class="m-0 fw-700">{{v.part.barcode}}</p>
															<p class="m-0">{{v.part.part_name}}</p>
														</div>
													</div>
												</td>
												<td>
													<b-img thumbnail v-if="v.image" :src="v.image" />
												</td>
												<td>
													<input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any" />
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
											</template>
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
					<b-col md="2" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="10" class="py-3">
						<template>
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
								<p class="w-75 fw-700">{{models.estimation_cost | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Total Service:</label>
								<p class="w-75 fw-700">{{masters.total_service | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Total Part:</label>
								<p class="w-75 fw-700">{{masters.total_part | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<h4 class="w-75 fw-700">{{models.grand_total | currency}}</h4>
							</div>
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
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"></i>
								Save
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
			<PartModal ref="part" @selectPart="selectPart"/>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PartModal from '@/components/modals/part';
	import moment from 'moment';

	export default {
		name: 'FormPkb',
		components: {
			ResponseAlert,
			PartModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				FormData: new FormData(),
				models: {
					type: "General Service",
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().add(60, 'days').format('YYYY-MM-DD'),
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
					status: "",
					parts: [],
					services: [],
					complaints: [],
					stooring_detail: {
						location: "",
						distance: "",
						estimation_cost: 0,
						hour_of_departure: "",
					},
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
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.wo}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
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
							
							data.parts.forEach((v) => {
								v.part = v.part_detail;
								delete v.part_detail;
								_.models.parts.push(v);
							});

							data.services.forEach((v) => {
								v.service = v.service_detail;
								v.service.price = v.service_price;
								delete v.service_detail;
								_.models.services.push(v);
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			addParts(){
				this.models.parts.push({
					id: 0,
					part: {},
					price: 0,
					qty: 1,
					image: "",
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
			calculate(){
				const _ = this;
				_.models.stooring_detail.estimation_cost = 0;
				if(_.models.type === 'Stooring'){
					_.models.stooring_detail.estimation_cost = _.models.stooring_detail.distance * 2 * 6000;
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
				_.models.grand_total += _.models.stooring_detail.estimation_cost;
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post(`${api.wo}/partman/${_.$route.params.id}`, _.models)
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
			async fetchCustomerDeposits(customer_id) {
        		const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
        		const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
        		this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    		},
		},
		watch:{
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
