<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<span class="badge badge-primary">{{models.no}}</span>
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-2">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Recap Date</p>
									<p>{{models.date | formatDate}}</p>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="12" class="py-3">

						<h4 class="title justify-content-start mb-3">Claim Information</h4>
						<b-row>
							<b-col md="4">
								<b-form-group label="Name">
									{{ models.name }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="PIC">
									{{ models.pic_name }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Email">
									{{ models.email }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="12" class="py-3">
						<h4 class="title justify-content-start mb-3">Facture Information</h4>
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
														<td>
															<b-button v-if="$store.state.permission.send && row.work_order_facture.coupon_has_claim == 0" type="button" @click="claim(row.work_order_facture.id)" variant="success" class="btn-sm">
																<i class="fa fa-check"></i>
															</b-button>
														</td>
													</tr>
												</template>
											</template>
											<tr v-if="!models.items.length">
												<td colspan="9" align="center" class="text-info-dark no-border"> No available data. </td>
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
						<div class="d-flex align-items-center">
							<template v-if="models.status === 'waiting_for_send'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.send" type="button" @click="send" variant="success" class="btn-min-width float-right">
									<i class="fa fa-paper-plane mr-2"></i>
									Send
								</b-button>
							</template>
							<b-button v-if="models.status === 'sent'" type="button" @click="paid" variant="success" class="btn-min-width float-right">
								<i class="fa fa-credit-card mr-2"></i>
								Paid
							</b-button>
							<!-- <button type="button" @click="printReceipt" class="btn btn-dark-blue pull-right">
								Print Receipt
							</button>
							<button type="button" @click="printRecap" class="btn btn-dark-blue pull-right">
								Print Recap
							</button> -->
							<b-dropdown variant="dark-blue" class="pull-right ml-2">
    							<template #button-content>
        							<i class="fa fa-print mr-2"></i>
    							</template>
    							<b-dropdown-item @click="printReceipt">
        							Print Receipt
    							</b-dropdown-item>
    							<b-dropdown-item @click="printRecap">
        							Print Recap
    							</b-dropdown-item>
							</b-dropdown>
						</div>
					</div>
				</template>
			</b-card>
		</div>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewCouponServiceRecap',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					date: "",
					name: "",
					pic_name: "",
					total: "",
					items: [],
				},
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
					_.$axios.get(`${api.coupon_service_recap}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>Coupon Service Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Coupon Service Recap',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.coupon_service_recap}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			send() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send this<br>Coupon Service Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-paper-plane mr-2"></i>Send',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.coupon_service_recap}/send/${_.models.id}`)
						.then(() => _.getById())
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			// paid() {
			// 	const _ = this;
			// 	_.$dialog.confirm('Are you sure want to pay this recap?', {
			// 			"okText": "Yes",
			// 			"cancelText": "No"
			// 		})
			// 		.then(() => {
			// 			_.$axios.post(`${api.coupon_service_recap}/paid/${_.models.id}`)
			// 			.then(() => _.getById())
			// 		}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			// },
			paid() {
    			const _ = this;
    			_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to pay this<br>Coupon Service Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-money mr-2"></i>Pay it',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
    			.then(() => {
        			_.$axios.post(`${api.coupon_service_recap}/paid/${_.models.id}`)
        			.then(() => _.getById())
        			.catch((error) => {
            			// Tampilkan pesan error dari backend ke ResponseAlert
            			let msg = error.response && error.response.data && error.response.data.message
                			? error.response.data.message
                			: 'Failed to paid recap';
            			_.$refs.response.setResponse(msg, 'danger');
        			});
    			})
    			.catch(() => {
        			// Tidak perlu aksi jika cancel dialog
    			});
			},
			claim(id) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to finish this<br>Coupon Service Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-check mr-2"></i>Finish',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.coupon_service_recap}/claim/${id}`)
						.then(() => _.getById())
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			printRecap() {
				const _ = this
				window.open(_.models.print_url);
			},
			printReceipt(){
				const _ = this
				window.open(_.models.receipt_url);
			}
		},
	}
</script>
