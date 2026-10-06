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
						Supplier Information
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
												<th>Facture No</th>
												<th class="text-right">Facture Amount</th>
												<th></th>
											</tr>
										</thead>
										<tbody>
											<template v-if="models.items.length">
												<template v-for="(row, key) in models.items">
													<tr v-if="row.purchase_order_facture" :key="key">
														<td>
															<b class="no-container">
  																<a href="javascript:void(0);" @click="showDocument(row.purchase_order_facture)">
    																{{row.purchase_order_facture.no}}
    																<span
      																	v-if="
        																	row.purchase_order_facture.items &&
        																	row.purchase_order_facture.items.some(item =>
          																		item.part &&
          																		item.part.correction_price != null &&
          																		Number(item.price) > Number(item.part.correction_price)
        																	)"
      																	class="icon-correction-warning"
      																	title="there are items hit the correction price"
    																>
      																	<i class="fa fa-exclamation-circle text-danger"></i>
    																</span>
  																</a>
															</b>
														</td>
														<td>{{row.purchase_order_facture.date | formatDate}}</td>
														<td>{{row.purchase_order_facture.facture_no_grouped}}</td>
														<td align="right">{{row.purchase_order_facture.payment_remaining | currency}}</td>
														<td align="right">
															<b-dropdown variant="default" class="pull-right btn-sm">
																<template #button-content>
                    												<i class="fa fa-th-list mr-2"></i>
                												</template>
																<b-dropdown-item @click="openModalPo(row.purchase_order_facture.purchase_order)">Print Purchase Order</b-dropdown-item>
																<b-dropdown-item @click="openModalPoFacture(row.purchase_order_facture)">Print Facture</b-dropdown-item>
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
												<td colspan="4" align="right" class="fw-700">Total: </td>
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
								<b-button v-if="$store.state.permission.send" type="button" @click="send" variant="success" class="btn-min-width float-right">
									<i class="fa fa-paper-plane mr-2"></i>
									Send
								</b-button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
							</template>
							<button type="button" @click="printRecap" class="btn btn-dark-blue pull-right">
								<i class="fa fa-print"></i>
							</button>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="printPo" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="printPo">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('printPo')"></i>
                    <h5 class="mb-4">Print Purchase Order</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Date">
								<input type="date" v-model="po.date" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Supplier Name">
								<b-form-input type="text" v-model="po.name" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Supplier Phone">
								<b-form-input type="text" v-model="po.phone" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Supplier Address">
								<b-form-input type="text" v-model="po.address" required>
								</b-form-input>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="info" class="btn-min-width float-right">
									<i class="fa fa-print mr-2"></i>
									Purchase Order
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="printPoFacture" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="printPoFacture">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('printPoFacture')"></i>
                    <h5 class="mb-4">Print Purchase Order Facture</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Date">
								<input type="date" v-model="po_facture.date" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Supplier Name">
								<b-form-input type="text" v-model="po_facture.name" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Supplier Phone">
								<b-form-input type="text" v-model="po_facture.phone" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Supplier Address">
								<b-form-input type="text" v-model="po_facture.address" required>
								</b-form-input>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="info" class="btn-min-width float-right">
									<i class="fa fa-print mr-2"></i>
									PO Facture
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
			<iframe v-if="config.reference_link" :src="config.reference_link" width="100%" height="700"
				frameBorder="0"></iframe>
			</b-card>
		</b-modal>
	</div>
</template>
<style scoped>
.no-container {
  position: relative;
  display: inline-block;
}
.icon-correction-warning {
  position: absolute;
  top: -0.3em;
  right: -1em;
  font-size: 13px;
  z-index: 2;
  pointer-events: none;
}</style>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewPurchaseOrderFactureRecap',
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
				po: {
					id: "",
					print_url: "",
					date: "",
					name: "",
					phone: "",
					address: "",
				},
				po_facture: {
					id: "",
					print_url: "",
					date: "",
					odometer_in: "",
					odometer_out: "",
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
					_.$axios.get(`${api.po_facture_recap}/${_.$route.params.id}`)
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>PO Facture Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep PO Facture Recap',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.po_facture_recap}/${_.models.id}`)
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send this PO Facture Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-paper-plane mr-2"></i>Send',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.po_facture_recap}/send/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			openModalPo(po){
				const _ = this;
				_.po.id = po.id;
				_.po.print_url = po.print_url;
				_.po.date = po.date;
				_.po.name = po.supplier_detail.name;
				_.po.address = po.supplier_detail.address;
				_.po.phone = po.supplier_detail.phone;
				_.$bvModal.show('printPo');
			},
			openModalPoFacture(po_facture){
				const _ = this;
				_.po_facture.id = po_facture.id;
				_.po_facture.print_url = po_facture.print_url;
				_.po_facture.date = po_facture.date;
				_.po_facture.name = po_facture.purchase_order.supplier_detail.name;
				_.po_facture.address = po_facture.purchase_order.supplier_detail.address;
				_.po_facture.phone = po_facture.purchase_order.supplier_detail.phone;
				_.$bvModal.show('printPoFacture');
			},
			printPo(){
				const params = new URLSearchParams(this.po).toString();
				window.open(this.po.print_url + '?' + params);
			},
			printPoFacture(){
				const params = new URLSearchParams(this.po_facture).toString();
				window.open(this.po_facture.print_url + '?' + params);
			},
			printRecap() {
				const _ = this
				window.open(_.models.print_url);
			},
			showDocument(row) {
				const _ = this;
				_.config.reference_link = row.detail_link;
				_.$bvModal.show('viewDocModal');
			}
		},
	}
</script>
