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
									<p class="input-title">Purchase Order Date</p>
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
						Purchase Order Detail
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="5">
								<b-form-group label="Supplier Type">
									{{models.supplier_type}}
								</b-form-group>
								<b-form-group label="Status">
									{{models.status_display}} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
								</b-form-group>
								<b-form-group label="Partman" v-if="models.partman_detail">
									{{models.partman_detail.nik}} - {{models.partman_detail.name}}
								</b-form-group>
							</b-col>
							<b-col md="5">
								<b-form-group label="Workshop Head" v-if="models.kabeng_detail">
									{{models.kabeng_detail.nik}} - {{models.kabeng_detail.name}}
								</b-form-group>
								<b-form-group label="Cashier" v-if="models.kasir_detail">
									{{models.kasir_detail.nik}} - {{models.kasir_detail.name}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row v-if="models.wo" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Work Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.wo">
							<b-col md="6">
								<b-form-group label="Work Order No">
									<a :href="'#/work-order/view/' + models.wo_id" target="_blank">
										<b>{{models.wo.no}}</b>
									</a>
								</b-form-group>
								<b-form-group label="Date">
									{{ models.wo.date | formatDate }}
								</b-form-group>
								<b-form-group label="Expired Date">
									{{ models.wo.expired_at | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group v-if="models.wo.customer_detail" label="Customer">
									{{ models.wo.customer_detail.name}} <br>
									{{ models.wo.customer_detail.phone}} <br>
									{{ models.wo.customer_detail.address}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row v-if="models.so" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Sales Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.so">
							<b-col md="6">
								<b-form-group label="Sales Order No">
									<a :href="'#/sales-order/view/' + models.so_id" target="_blank">
										<b>{{models.so.sales_number}}</b>
									</a>
								</b-form-group>
								<b-form-group label="Date">
									{{ models.so.date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group v-if="models.so.customer_detail" label="Customer">
									{{ models.so.customer_detail.name}} <br>
									{{ models.so.customer_detail.phone}} <br>
									{{ models.so.customer_detail.address}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Supplier Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.supplier_detail">
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.supplier_detail.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.supplier_detail.address }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.supplier_detail.phone }}
								</b-form-group>
							</b-col>
						</b-row>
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
									<th width="35%">Part</th>
									<th class="text-right" width="15%">Stock</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-right" width="15%">Total</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<tr v-for="(v,k) in models.items" :key="k">
										<td>
											<template v-if="v.part_detail">
												<p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
												<p class="m-0">{{ v.part_detail.part_name }}</p>
												<!-- <p class="m-0">Stock : {{ v.part_detail.stock }}</p>
												<p class="m-0">Min Stock : {{ v.part_detail.minimum_stock | decimalCurrency }}</p> -->
												<p class="m-0">Type Order : {{ v.part.type_order }}</p>
												<p class="m-0">Sell Price : {{ v.part_detail.price | currency }}</p>
												<p class="m-0">Cheaper : {{ v.part.cheaper}}</p>
												<p class="m-0">Remark : {{ v.part.remark }}</p>
												<p v-if="v.note" class="m-0">{{ v.note }}</p>
												<div v-if="isRecommended(v.part_detail)" class="mt-2" style="font-size: 10px;">
            										<i class="fa fa-check-circle text-success"></i>
            										<span class="ml-1 text-danger" style="font-size: 12px;">This part is recommended to be ordered</span><br>
            										<span class="ml-3 text-muted">Moving analysis : {{ v.part_detail.moving_analysis }}</span><br>
            										<span class="ml-3 text-muted">Reorder Point : {{ v.part_detail.reorder_point }}</span><br>
													<span class="ml-3 text-muted">Qty : {{ v.part_detail.abc_quantity }} | Revenue : {{ v.part_detail.abc_revenue }}</span>
        										</div>
											</template>
										</td>
										<td align="right">
											<template v-if="v.part_detail">
												<small class="text-danger">Min stock : {{ v.part_detail.minimum_stock | decimalCurrency }}</small><br>
												Stock : {{ v.part_detail.stock | currency }}<br>
												<small class="text-muted" v-if="v.waiting_delivery > 0">
            										In Delivery : {{ v.waiting_delivery }}
        										</small>
        										<br v-if="v.waiting_delivery > 0">
												<small class="text-success">Max stock : {{ v.part_detail.maximum_stock | decimalCurrency }}</small>
											</template>
										</td>
										<td align="right">
											{{ v.qty }}
										</td>
										<td align="right">
											<template v-if="v.part_detail">
												{{ v.part_detail.hpp | currency }}
											</template>
										</td>
										<td align="right">
											<template v-if="v.part_detail">
												{{ (v.qty * v.part_detail.hpp) | currency }}
											</template>
										</td>
									</tr>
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
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="10" class="py-3">
						<template v-if="models.grand_total">
							<div v-if="models.supplier_type === 'Temporary Supplier'" class="d-flex">
								<label class="w-25 fw-70">Request Amount:</label>
								<p class="w-75">{{models.request_amount | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-70">Note:</label>
								<p class="w-75">{{models.note}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<p class="w-75 fw-700">{{models.grand_total | currency}}</p>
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
						<div class="d-flex align-items-center">
							<button v-if="$store.state.permission.create && models.status !== 'cancel' && models.status !== 'received'" type="button" @click="$bvModal.show('cancelModal')" class="btn-action text-danger">
								<i class="fa fa-ban mr-1"></i>
								Cancel
							</button>
							<button v-if="$store.state.permission.create && models.status === 'waiting_delivery' && canShowDoneDelivery" type="button" @click="doneDelivery" variant="success" class="btn-action text-success mr-2">
								<i class="fa fa-forward mr-1"></i>
								Force To End Purchase
							</button>
							<template v-if="models.status === 'waiting_approval_kasir'">
								<button v-if="$store.state.permission.second_approval" type="button" @click="rejectPoCashier" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-hand-paper-o mr-1"></i>
									Reject
								</button>
								<b-button v-if="$store.state.permission.second_approval" type="button" @click="approvePoCashier" variant="success" class="btn-min-width float-right">
									<i class="fa fa-check mr-2"></i>
									Approve
								</b-button>
							</template>
							<template v-if="models.status === 'waiting_approval_kabeng'">
								<button v-if="$store.state.permission.first_approval" type="button" @click="rejectPoWH" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-hand-paper-o mr-1"></i>
									Reject
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.first_approval" type="button" @click="approvePoWH" variant="success" class="btn-min-width float-right">
									<i class="fa fa-paper-plane mr-2"></i>
									Cashier
								</b-button>
							</template>
							<template v-if="models.status === 'pending'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-trash mr-1"></i>
									Delete
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.create" type="button" @click="sendPo" variant="success" class="btn-min-width float-right">
									<i class="fa fa-paper-plane mr-2"></i>
									Workshop Head
								</b-button>
							</template>
							<button v-if="models.status === 'waiting_delivery'" type="button" @click="printPo" class="btn btn-dark-blue pull-right">
								<i class="fa fa-print" :class="{'mr-2': models.supplier_type == 'Goods Direct Supplier'}"></i>
    							{{models.supplier_type == "Goods Direct Supplier" ? 'Memo' : ''}}
							</button>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this purchase order?</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Reason">
								<textarea required="required" class="form-control" rows="4" v-model="models.cancel_reason"></textarea>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('cancelModal')" variant="default" class="btn-action text-muted">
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
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="verifyLimitModal" size="md" hide-footer hide-header no-close-on-backdrop no-close-on-esc>
    		<b-card>
        		<i class="fa fa-close btn-close-modal" @click="closeVerifyLimitModal"></i>
        		<h5 class="mb-4">Verification Required</h5>
        		<div class="text-danger mb-2">
            		Not enough credit limit for this supplier.<br>
            		Please contact your manager to skip this restriction.
        		</div>
        		<b-form-group label="Verify Password">
            		<b-input-group>
                		<b-form-input
                    		v-model="verifyLimit.password"
                    		type="password"
                    		placeholder="Enter Verification Password"
                    		@keyup.enter="verifyLimitPassword"
							@keydown.enter.prevent
                		/>
                		<b-input-group-append>
                    		<b-button
                        		variant="primary"
                        		:disabled="verifyLimit.verifying"
                        		@click="verifyLimitPassword"
                    		>Verify</b-button>
                		</b-input-group-append>
            		</b-input-group>
            		<div v-if="verifyLimit.verifyError" class="text-danger mt-1">{{ verifyLimit.verifyError }}</div>
            		<div v-if="verifyLimit.isVerified" class="text-success mt-2">
                		Password is correct, you can continue.
            		</div>
        		</b-form-group>
        		<div class="d-flex justify-content-between align-items-center">
					<div>
						<button variant="light" class="btn-action text-muted" @click="closeVerifyLimitModal">
							<i class="fa fa-arrow-left mr-2"></i>
							Back
						</button>
					</div>
					<div>
            			<b-button
                			variant="success"
                			:disabled="!verifyLimit.isVerified"
                			@click="continueApprovePoWH"
            			>
							<i class="fa fa-play mr-2"></i>
							Continue
						</b-button>
					</div>
        		</div>
    		</b-card>
		</b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewPurchaseOrder',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					supplier_detail: {},
					items: [],
				},
				verifyLimit: {
            		show: false,
            		password: '',
            		verifying: false,
            		isVerified: false,
            		verifyError: '',
            		pendingAction: null,
        		},
			}
		},
		computed: {
        	canShowDoneDelivery() {
        		const today = new Date();
        		if (this.models.supplier_type === 'Goods Supplier') {
            		if (!this.models.expired_at) return false;
            		const expireDate = new Date(this.models.expired_at);
            		expireDate.setDate(expireDate.getDate() + 1);
            		return today >= expireDate;
        		} else {
            		if (!this.models.date) return false;
            		const poDate = new Date(this.models.date);
            		poDate.setDate(poDate.getDate() + 1);
            		return today >= poDate;
        		}
    		}
    	},
		created() {
			let _ = this
			_.getById();
		},
		methods: {
			printPo() {
				const _ = this
				window.open(_.models.print_url);
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.po}/${_.$route.params.id}`)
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this purchase order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Purchase Order',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.po}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			sendPo(){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send this purchase order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-paper-plane mr-1"></i>Workshop Head',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
				.then(() => {
					_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
						status: 'waiting_approval_kabeng'
					})
					.then(() => _.$router.push({
						name: _.config.uri
					}))
					.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				});
			},
			doneDelivery(){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to "Received" this purchase order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-forward mr-1"></i>Yes, Received',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
				.then(() => {
					_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
						status: 'received'
					})
					.then(() => _.$router.push({
						name: _.config.uri
					}))
					.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				});
			},
			async approvePoWH(){
        		const _ = this;
        		_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send this purchase order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-paper-plane mr-1"></i>Cashier',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
        		.then(() => {
            		_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
                		status: 'waiting_approval_kasir'
            		})
            		.then(() => _.$router.push({
                		name: _.config.uri
            		}))
            		.catch(error => {
                		// Cek jika error karena limit
                		if (error.response && error.response.data && error.response.data.message && error.response.data.message.includes('Not enough credit limit')) {
                    		// Tampilkan modal verifikasi
                    		_.verifyLimit.show = true;
                    		_.verifyLimit.verifyError = '';
                    		_.verifyLimit.isVerified = false;
                    		_.verifyLimit.password = '';
                    		_.verifyLimit.pendingAction = () => {
                        		// Kirim request dengan bypass_limit
                        		_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
                            		status: 'waiting_approval_kasir',
                            		bypass_limit: true
                        		})
                        		.then(() => _.$router.push({
                            		name: _.config.uri
                        		}))
                        		.catch(err => {
                            		_.closeVerifyLimitModal();
                            		_.$refs.response.setResponse(err.response.data.message, 'danger');
                        		});
                    		};
                    		_.$bvModal.show('verifyLimitModal');
                		} else {
                    		_.$refs.response.setResponse(error.response.data.message, 'danger');
                		}
            		});
        		});
    		},
    		closeVerifyLimitModal() {
        		this.verifyLimit.show = false;
        		this.verifyLimit.password = '';
        		this.verifyLimit.isVerified = false;
        		this.verifyLimit.verifyError = '';
        		this.$bvModal.hide('verifyLimitModal');
    		},
    		async verifyLimitPassword() {
        		this.verifyLimit.verifying = true;
        		this.verifyLimit.verifyError = '';
        		try {
            		const branchId = this.models.branch_id || (this.models.supplier_detail && this.models.supplier_detail.branch_id);
            		const res = await this.$axios.post('branch/verify-password', {
                		branch_id: branchId,
                		password: this.verifyLimit.password,
            		});
            		if (res.data && res.data.success) {
                		this.verifyLimit.isVerified = true;
                		this.verifyLimit.verifyError = '';
            		} else {
                		this.verifyLimit.isVerified = false;
                		this.verifyLimit.verifyError = res.data.message || 'Please contact management';
            		}
        		} catch (e) {
            		this.verifyLimit.isVerified = false;
            		this.verifyLimit.verifyError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
        		}
        		this.verifyLimit.verifying = false;
    		},
    		continueApprovePoWH() {
        		this.closeVerifyLimitModal();
        		if (typeof this.verifyLimit.pendingAction === 'function') {
            		this.verifyLimit.pendingAction();
        		}
    		},
			rejectPoWH(){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to reject this purchase order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-hand-paper-o mr-1"></i>Yes, Reject',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
				.then(() => {
					_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
						status: 'reject_kabeng'
					})
					.then(() => _.$router.push({
						name: _.config.uri
					}))
					.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				});
			},
			approvePoCashier() {
        		const _ = this;
        		_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this purchase order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-check mr-1"></i>Yes, Approve',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
        		.then(() => {
            		_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
                		status: 'waiting_delivery'
            		})
            		.then(() => _.$router.push({
                		name: _.config.uri
            		}))
            		.catch(error => {
                		// Cek jika error karena limit
                		if (
                    		error.response &&
                    		error.response.data &&
                    		error.response.data.message &&
                    		error.response.data.message.includes('Not enough credit limit')
                		) {
                    		// Tampilkan modal verifikasi
                    		_.verifyLimit.show = true;
                    		_.verifyLimit.verifyError = '';
                    		_.verifyLimit.isVerified = false;
                    		_.verifyLimit.password = '';
                    		_.verifyLimit.pendingAction = () => {
                        		// Kirim request dengan bypass_limit
                        		_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
                            		status: 'waiting_delivery',
                            		bypass_limit: true
                        		})
                        		.then(() => _.$router.push({
                            		name: _.config.uri
                        		}))
                        		.catch(err => {
                            		_.closeVerifyLimitModal();
                            		_.$refs.response.setResponse(err.response.data.message, 'danger');
                        		});
                    		};
                    		_.$bvModal.show('verifyLimitModal');
                		} else {
                    		_.$refs.response.setResponse(error.response.data.message, 'danger');
                		}
            		});
        		});
    		},
			rejectPoCashier(){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to reject this purchase order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-hand-paper-o mr-1"></i>Yes, Reject',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
				.then(() => {
					_.$axios.post(`${api.po}/change-status/${_.models.id}`, {
						status: 'reject_kasir'
					})
					.then(() => _.$router.push({
						name: _.config.uri
					}))
					.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				});
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.po}/change-status/${_.models.id}`,{
					status: 'cancel',
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			isRecommended(row) {
        		const moving = (row.moving_analysis || '').toLowerCase();
        		const minStock = Number(row.minimum_stock);
        		const stock = Number(row.stock);
        		if (moving === 'death stock') {
            		return minStock > 1 && minStock >= stock;
        		} else {
            		return minStock > 0 && minStock >= stock;
        		}
    		},
		},
	}
</script>
