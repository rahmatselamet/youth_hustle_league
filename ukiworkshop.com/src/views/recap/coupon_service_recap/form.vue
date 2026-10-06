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
									<p class="input-title">Recap Date</p>
									<input type="date" v-model="models.date" v-validate="'required'" data-vv-name="Recap Date"/>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Claim Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="4">
								<b-form-group label="Claim to">
									<b-form-input v-model="models.name" required class="form-control"></b-form-input>
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="PIC Name">
									<b-form-input v-model="models.pic_name" required class="form-control"></b-form-input>
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Email">
									<b-form-input type="email" v-model="models.email" class="form-control"></b-form-input>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Facture Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="3">
								<b-form-group label="Start Date">
									<input type="date" v-model="models.start_date" class="form-control" required/>
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="End Date">
									<input type="date" v-model="models.end_date" class="form-control" required/>
								</b-form-group>
							</b-col>
						</b-row>
						<b-row>
							<b-col sm="12">
								<div class="table-responsive">
									<table class="table b-table table-striped">
										<thead>
											<tr>
												<th>Customer</th>
												<th>Model</th>
												<th>Vehicle No</th>
												<th>Engine No</th>
												<th>Chassis No</th>
												<th>Date Entered</th>
												<th>Odometer</th>
												<th>Coupon Service</th>
												<th class="text-right">Total Claim</th>
												<th></th>
											</tr>
										</thead>
										<tbody>
											<template v-if="models.items.length">
												<template v-for="(row, key) in models.items">
													<tr v-if="row.work_order_facture" :key="key">
														<td>
															<template v-if="row.work_order_facture.work_order_detail.customer_detail">
																{{row.work_order_facture.work_order_detail.customer_detail.name}}
															</template>
														</td>
														<td>
															<template v-if="row.work_order_facture.work_order_detail.vehicle_detail.model_detail">
																{{row.work_order_facture.work_order_detail.vehicle_detail.model_detail.model}}
															</template>
														</td>
														<td>
															<template v-if="row.work_order_facture.work_order_detail.vehicle_detail">
																{{row.work_order_facture.work_order_detail.vehicle_detail.vehicle_number}}
															</template>
														</td>
														<td>
															<template v-if="row.work_order_facture.work_order_detail.vehicle_detail">
																{{row.work_order_facture.work_order_detail.vehicle_detail.engine_number}}
															</template>
														</td>
														<td>
															<template v-if="row.work_order_facture.work_order_detail.vehicle_detail">
																{{row.work_order_facture.work_order_detail.vehicle_detail.chassis_number}}
															</template>
														</td>
														<td>
															<template v-if="row.work_order_facture.work_order_detail">
																{{row.work_order_facture.work_order_detail.submission_date | formatDate}}
															</template>
														</td>
														<td>
															<template v-if="row.work_order_facture.work_order_detail">
																{{row.work_order_facture.work_order_detail.odometer_in}}
															</template>
														</td>
														<td>
															<template v-if="row.work_order_facture.coupon_detail">
																{{row.work_order_facture.coupon_detail.name}}
															</template>
														</td>
														<td align="right">{{row.work_order_facture.coupon_discount | currency}}</td>
														<td align="center">
															<b-button type="button" variant="danger" class="btn-sm" @click="models.items.splice(key, 1); calculate();">
																<i class="fa fa-trash"></i>
															</b-button>
														</td>
													</tr>
												</template>
											</template>
											<tr v-if="!models.items.length">
												<td colspan="10" align="center" class="text-info-dark no-border"> No available data. </td>
											</tr>
										</tbody>
										<tfoot>
											<tr>
												<td colspan="8" align="right" class="fw-700">Total: </td>
												<td align="right"  class="fw-700">{{models.total | currency}}</td>
											</tr>
										</tfoot>
									</table>
								</div>
								<input type="hidden" v-validate="'required'" v-model="models.items" data-vv-name="Facture">
								<div v-if="errors.has('Facture')">
									<p class="text-danger text-center">{{ errors.first('Facture') }}</p>
								</div>
							</b-col>
						</b-row>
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
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import moment from 'moment';

	export default {
		name: 'FormRecapCouponService',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					date: moment().format('YYYY-MM-DD'),
					name: "",
					email: "",
					pic_name: "",
					total: "",
					items: [],
				},
				masters: {
				},
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getFactures();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.coupon_service_recap}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.date = data.date;
							_.models.name = data.name;
							_.models.email = data.email;
							_.models.pic_name = data.pic_name;
							_.models.total = data.total;
							_.models.items = data.items;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getFactures(){
				const _ = this;
				
					_.$axios
					.get(`${api.wo_facture}`, {
						params: {
							use_coupon_service: true,
							branch_id: _.$store.state.user.branch_id, // tambahan filter cabang
							orderby: 'date',
							sort: 'asc',
							per_page: 'All'
						}
					})
					.then(res => {
						_.models.items = [];
						res.data.data.forEach((v) => {
							_.models.items.push({
								id: 0,
								work_order_facture: v
							});
						});
						_.calculate();
					});
			
			},
			calculate(){
				const _ = this;
				_.models.total = 0;
				_.models.items.forEach((v) => {
					_.models.total += Number(v.work_order_facture.coupon_discount);
				});
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.coupon_service_recap, _.models);
						} else {
							request = _.$axios.post(`${api.coupon_service_recap}/${_.$route.params.id}`, _.models);
						}
						request
							.then((resp) => {
								_.$router.push({
									name: "viewCouponServiceRecap",
									params: {
										id: resp.data.data.coupon_service_recap.id
									}
								})
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			}
		},
	}
</script>
