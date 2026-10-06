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
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Expire Date</p>
									<p>{{models.expired_date | formatDate}}</p>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Customer Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.address }}
								</b-form-group>
								<b-form-group label="Phone">
									{{ models.phone }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="PIC Name">
									{{ models.pic_name }}
								</b-form-group>
								<b-form-group label="PIC Phone">
									{{models.pic_phone}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Payment Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Payment Method">
									{{ models.payment_method_detail.name }}
								</b-form-group>
								<!-- Bank Transfer -->
								<template v-if="models.payment_method_detail.code === '02'">
									<b-form-group label="Bank Name">
										{{models.payment_detail.bank_name}}
									</b-form-group>
								</template>
							</b-col>
							<b-col md="6">
								<!-- Bank Transfer -->
								<template v-if="models.payment_method_detail.code === '02'">
									<b-form-group label="Account Number">
										{{models.payment_detail.account_number}}
									</b-form-group>
									<b-form-group label="Account Name">
										{{models.payment_detail.account_name}}
									</b-form-group>
								</template>
								<template v-if="models.payment_method_detail.code === '03' || models.payment_method_detail.code === '04'">
									<b-form-group label="Card Number">
										{{models.payment_detail.card_number}}
									</b-form-group>
								</template>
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
							<b-col sm="12">
								<div class="table-responsive">
									<table class="table b-table table-striped">
										<thead>
											<tr>
												<th>No</th>
												<th>Date</th>
												<th class="text-right">Facture Amount</th>
												<th></th>
											</tr>
										</thead>
										<tbody>
											<template v-if="models.items.length">
												<template v-for="(row, key) in models.items">
													<tr v-if="row.sales_order_facture" :key="key">
														<td><b>
																<a href="javascript:void(0);" @click="showDocument(row.sales_order_facture)">
																	{{row.sales_order_facture.no}}
																</a>
															</b>
														</td>
														<td>{{row.sales_order_facture.date | formatDate}}</td>
														<td align="right">{{row.sales_order_facture.payment_remaining | currency}}</td>
														<td align="right">
															<b-dropdown variant="default" class="pull-right btn-sm">
																<template #button-content>
                    												<i class="fa fa-th-list mr-2"></i>
                												</template>
																<b-dropdown-item @click="openModalSo(row.sales_order_facture.sales_order)">Print Sales Order</b-dropdown-item>
																<b-dropdown-item @click="openModalSoFacture(row.sales_order_facture)">Print Facture</b-dropdown-item>
															</b-dropdown>
														</td>
													</tr>
												</template>
											</template>
											<tr v-if="!models.items.length">
												<td colspan="4" align="center" class="text-info-dark no-border"> No available data. </td>
											</tr>
										</tbody>
										<tfoot>
											<tr>
												<td colspan="3" align="right" class="fw-700">Total: </td>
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
		<b-modal id="printSo" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="printSo">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('printSo')"></i>
                    <h5 class="mb-4">Print Sales Order</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Sales Order Date">
								<input type="date" v-model="so.date" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Customer Name">
								<b-form-input type="text" v-model="so.name" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Phone">
								<b-form-input type="text" v-model="so.phone" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Address">
								<b-form-input type="text" v-model="so.address" required>
								</b-form-input>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="info" class="btn-min-width float-right">
									<i class="fa fa-print mr-2"></i>
									Sales Order
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="printSoFacture" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="printSoFacture">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('printSoFacture')"></i>
                    <h5 class="mb-4">Print Sales Order Facture</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Date">
								<input type="date" v-model="so_facture.date" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Expired Date">
								<input type="date" v-model="so_facture.expired_at" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Customer Name">
								<b-form-input type="text" v-model="so_facture.name" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Phone">
								<b-form-input type="text" v-model="so_facture.phone" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Address">
								<b-form-input type="text" v-model="so_facture.address" required>
								</b-form-input>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="info" class="btn-min-width float-right">
									<i class="fa fa-print mr-2"></i>
									SO Facture
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="viewDocModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('viewDocModal')"></i>
			<iframe v-if="config.reference_link" :src="config.reference_link" width="100%" height="800"
				frameBorder="0"></iframe>
			</b-card>
		</b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewSalesOrderFactureRecap',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					reference_link: ""
				},
				models: {
					date: "",
					expired_date: "",
					customer_id: "",
					name: "",
					address: "",
					phone: "",
					pic_name: "",
					pic_phone: "",
					payment_method_id: "",
					payment_method: {},
					payment_detail: {},
					total: "",
					items: [],
				},
				so: {
					id: "",
					print_url: "",
					date: "",
					name: "",
					phone: "",
					address: "",
				},
				so_facture: {
					id: "",
					print_url: "",
					date: "",
					expired_at: "",
					name: "",
					phone: "",
					address: "",
				},
				FormData: '',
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
					_.$axios.get(`${api.so_facture_recap}/${_.$route.params.id}`)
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>SO Facture Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep SO Facture Recap',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.so_facture_recap}/${_.models.id}`)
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send this SO Facture Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-paper-plane mr-2"></i>Send',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.so_facture_recap}/send/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			openModalSo(so){
				const _ = this;
				_.so.id = so.id;
				_.so.print_url = so.print_url;
				_.so.date = so.date;
				_.so.odometer_in = so.odometer_in;
				_.so.odometer_out = so.odometer_out;
				_.so.name = so.customer_detail.name;
				_.so.address = so.customer_detail.address;
				_.so.phone = so.customer_detail.phone;
				_.so.pic_name = so.pic_name;
				_.so.pic_phone = so.pic_phone;
				_.$bvModal.show('printSo');
			},
			openModalSoFacture(so_facture){
				const _ = this;
				_.so_facture.id = so_facture.id;
				_.so_facture.print_url = so_facture.print_url;
				_.so_facture.date = so_facture.date;
				_.so_facture.expired_at = so_facture.expired_at;
				_.so_facture.name = so_facture.sales_order.customer_detail.name;
				_.so_facture.address = so_facture.sales_order.customer_detail.address;
				_.so_facture.phone = so_facture.sales_order.customer_detail.phone;
				_.$bvModal.show('printSoFacture');
			},
			printSo(){
				const params = new URLSearchParams(this.so).toString();
				window.open(this.so.print_url + '?' + params);
			},
			printSoFacture(){
				const params = new URLSearchParams(this.so_facture).toString();
				window.open(this.so_facture.print_url + '?' + params);
			},
			printRecap() {
				const _ = this
				window.open(_.models.print_url);
			},
			printReceipt(){
				const _ = this
				window.open(_.models.receipt_url);
			},
			showDocument(row) {
				const _ = this;
				_.config.reference_link = row.detail_link;
				_.$bvModal.show('viewDocModal');
			}
		},
	}
</script>
