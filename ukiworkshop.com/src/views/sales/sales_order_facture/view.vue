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
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Facture Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.no">
							<b-col md="6">
								<b-form-group label="Sales Order Facture No">
									{{ models.no }}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.date | formatDate }}
								</b-form-group>
								<b-form-group label="Expired At">
									{{ models.expired_at | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Note">
									{{ models.note}}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.status_display}} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Sales Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.sales_order">
							<b-col md="6">
								<b-form-group label="Sales Order No">
									{{ models.sales_order.sales_number }}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.sales_order.date | formatDate }}
								</b-form-group>
								<b-form-group>
                    				<span v-if="models.sales_order.consignment" class="badge badge-success">Consignment</span>
                				</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Note">
									{{ models.sales_order.note}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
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
									{{ models.customer_detail.address }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.customer_detail.phone }}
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
									<th width="30%">Part</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-left" width="1%"></th>
									<th v-if="models.items.some(i => i.discount && i.discount != 0)" class="text-right" width="15%">Discount</th>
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
											</template>
										</td>
										<td align="right">
											{{ v.qty }}
										</td>
										<td align="right">
											{{ v.price | currency }}
										</td>
										<td align="left">
											<i v-if="v.part_id" class="fa fa-tags text-success ml-2" style="cursor:pointer"
	 											@click="openPriceHistory(v.part_id)" title="History"></i>
										</td>
										<td v-if="models.items.some(i => i.discount && i.discount != 0)" align="right">
											{{ v.discount | currency }}
											<span v-if="v.discount_id" style="cursor:pointer;color:#e67e22;margin-left:4px;"
        										@click="showDiscountDetail(v.discount_id)">
    											<i class="fa fa-exclamation-circle"></i>
  											</span>
										</td>
										<td align="right">
											{{ v.subtotal | currency }}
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
				<b-row v-if="$store.state.permission.payment || $store.state.permission.void" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Payment Information
					</b-col>
					<b-col md="10" class="py-3">
						<template v-if="showDepositInfo">
            				<div class="alert alert-info py-2 mb-2">
                				This customer has a deposits<span v-if="depositCustName"> ({{ depositCustName }})</span>
            				</div>
        				</template>
						<Payment 
							:sales_order_id="models.sales_order_id" 
							:sales_order_facture_id="Number(models.id)"
							:status_facture="models.status"
							:payment_remaining="models.payment_remaining"
							:customer="models.customer"
							@getById="getById" />
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="10" class="py-3">
						<template v-if="models.grand_total">
							<div class="d-flex">
								<label class="w-25">Subtotal:</label>
								<p class="w-75">{{models.subtotal | currency}}</p>
							</div>
							<div class="d-flex" v-if="models.discount && models.discount != 0">
								<label class="w-25">Discount:</label>
								<p class="w-75">{{models.discount | currency}}</p>
							</div>
							<div class="d-flex" v-if="models.voucher_discount && models.voucher_discount != 0">
    							<label class="w-25">Voucher:</label>
    							<p class="w-75">{{models.voucher_discount | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<p class="w-75 fw-700">{{models.grand_total | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Total Payment:</label>
								<p class="w-75 fw-700">{{models.total_payment | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Payment Remaining:</label>
								<p class="w-75 fw-700">{{models.payment_remaining  | currency}}</p>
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
							<template v-if="models.status === 'waiting_payment'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="warning" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.create && $store.state.permission.update" type="button" @click="checkCancelFacture" variant="danger" class="btn-action text-danger" data-toggle="modal" data-target="#cancelModal">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<!-- <router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary"> -->
								<router-link
    								v-if="$store.state.permission.update && !isSalesOrderDeliveryLocked"
    								:to='`/${config.uri}/edit/${models.id}`'
    								title="Edit"
    								class="btn float-right btn-primary"
								>
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
							</template>
							<button v-if="models.status !== 'cancel'" type="button" @click="printSO" class="btn btn-dark-blue pull-right">
								<i class="fa fa-print"></i>
							</button>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<SalesOrderFactureItemModal ref="so_facture_item" />
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this sales order facture?</h5>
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
		<b-modal v-model="showDiscountInfo" hide-footer hide-header>
			<b-card class="position-relative">
				<i class="fa fa-close btn-close-modal" @click="showDiscountInfo = false"></i>
				<h5 class="mb-4">Discount Info</h5>
  				<div v-if="selectedDiscount">
  					<div><b>Name :</b> <span class="text-muted ml-2">{{ selectedDiscount.name }}</span></div>
  					<div><b>Discount Type :</b> <span class="text-muted ml-2">{{ selectedDiscount.discount_type }}</span></div>
  					<div><b>Value :</b> <span class="text-muted ml-2">{{ selectedDiscount.value }}</span></div>
				</div>
  				<div v-else>
    				<i>No Data Available</i>
  				</div>
  			</b-card>
		</b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import Payment from './payment';
	import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';

	export default {
		name: 'ViewSalesOrderFacture',
		components: {
			ResponseAlert,
			Payment,
			SalesOrderFactureItemModal
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					items: []
				},
				customerDeposits: [],
            	depositCustName: '',
            	showDepositInfo: false,
				discountDetailsMap: {}, // {id: {name, discount_type, value, ...}}
    			showDiscountInfo: false,
    			selectedDiscount: null,
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
    		isSalesOrderDeliveryLocked() {
        		const delivery = this.models.sales_order && this.models.sales_order.active_delivery_schedule;
        		return !!(
            		this.models.sales_order &&
            		this.models.sales_order.delivery &&
            		delivery &&
            		['on_delivery', 'delivered'].includes(delivery.status)
        		);
    		},
		},
		watch: {
        	'models.customer': {
            	handler(val) {
                	if (val && val.id) {
                    	this.fetchCustomerDeposits(val.id);
                	}
            	},
            	immediate: true
        	},
        	'models.status': {
            	handler() {
                	// update info jika status berubah
                	if (this.models.customer && this.models.customer.id) {
                    	this.fetchCustomerDeposits(this.models.customer.id);
                	}
            	}
        	}
    	},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.sales_order_facture}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							// fetch deposit info setelah data didapat
                        	if (_.models.customer && _.models.customer.id) {
                            	_.fetchCustomerDeposits(_.models.customer.id);
                        	}
							_.fetchAllDiscountDetails(); // fetch detail diskon untuk semua item
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			async fetchCustomerDeposits(customerId) {
            	const _ = this;
            	// hanya tampilkan jika status bukan cancel/paid
            	if (_.models.status === 'cancel' || _.models.status === 'paid') {
                	_.showDepositInfo = false;
                	return;
            	}
            	try {
                	const res = await _.$axios.get('/customer-deposit/available', {
                    	params: { customer_id: customerId }
                	});
                	const deposits = res.data.data || [];
                	// cari deposit yang approve dan remaining_amount > 0
                	const available = deposits.find(d => d.status === 'approve' && d.remaining_amount > 0);
                	if (available) {
                    	_.showDepositInfo = true;
                    	_.depositCustName = available.cust_name || '';
                	} else {
                    	_.showDepositInfo = false;
                    	_.depositCustName = '';
                	}
            	} catch {
                	_.showDepositInfo = false;
                	_.depositCustName = '';
            	}
        	},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this sales order facture ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep SO Facture',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.sales_order_facture}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.sales_order_facture}/cancel/${_.models.id}`,{
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			printSO() {
				const _ = this
				window.open(_.models.print_url);
			},
			checkCancelFacture() {
    			const _ = this;
    			_.$axios.get(`${api.sales_order_facture}/check-cancel/${_.models.id}`)
    			.then(() => {
        			_.$bvModal.show('cancelModal');
    			})
    			.catch(err => {
        			let msg = err.response && err.response.data && err.response.data.message
            			? err.response.data.message
            			: 'Cannot cancel this facture.';
        			_.$refs.response.setResponse(msg, 'danger');
    			});
			},
			// openPriceHistory(partId) {
  			// 	this.$refs.so_facture_item.show(partId);
			// },
			openPriceHistory(partId) {
    			const customerName =
        			(this.models.customer_detail && this.models.customer_detail.name) ||
        			(this.models.customer && this.models.customer.name) ||
        			'';

    			this.$refs.so_facture_item.show(partId, customerName);
			},
			async fetchAllDiscountDetails() {
    			const ids = new Set();
    			(this.models.items || []).forEach(item => { if (item.discount_id) ids.add(item.discount_id); });

    			if (ids.size === 0) {
      				this.discountDetailsMap = {};
      				return;
    			}

    			const map = {};
    			await Promise.all(Array.from(ids).map(async id => {
      				try {
        				const res = await this.$axios.get(`${api.discount}/${id}`);
        				if (res.data && res.data.data) {
          					map[id] = res.data.data;
        				}
      				} catch (e) {}
    			}));
    			this.discountDetailsMap = { ...map };
  			},
  			showDiscountDetail(id) {
    			this.selectedDiscount = this.discountDetailsMap[id] || null;
    			this.showDiscountInfo = true;
  			},
		},
	}
</script>
