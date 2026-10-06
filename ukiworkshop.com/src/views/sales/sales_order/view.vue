<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<span class="badge badge-primary">{{models.sales_number}}</span>
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-2">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Date</p>
									<p>{{models.date | formatDate}}</p>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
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
							</b-col>
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.customer_detail.phone }}
								</b-form-group>
								<b-form-group label="Customer Type">
									{{ models.customer_type.name|| '-'}}
								</b-form-group>
							</b-col>
						</b-row>
						<b-form-group>
                    		<span v-if="models.consignment" class="badge badge-success">Consignment</span>							
							<span
    							v-if="models.active_delivery_schedule"
								class="ml-2"
    							:class="getDeliveryStatusClass(models.active_delivery_schedule.status)"
							>
    							{{ getDeliveryStatusLabel(models.active_delivery_schedule.status) }}
							</span>
                		</b-form-group>
					</b-col>
				</b-row>
				<b-row v-if="customerDeposits.length > 0" class="row-section mx-0">
   					<b-col md="3" class="py-3 title-section">
        				Customer Order Part
    				</b-col>
    				<b-col md="9" class="py-3">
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
									<th class="text-right" width="15%">Price</th>
									<th class="text-left" width="1%"></th>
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
											<i v-if="v.part.id" class="fa fa-tags text-success ml-2" style="cursor:pointer"
     											@click="openPriceHistory(v.part.id)" title="History"></i>
										</td>
										<td align="right">
											{{ v.subtotal | currency}}
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="6" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="partNotes.length > 0">
    				<b-col md="3" class="py-3 title-section">
        				Part Notes
    				</b-col>
    				<b-col md="9" class="py-3">
        				<table class="table b-table table-striped">
            				<thead>
                				<tr>
                    				<th width="40%">Part</th>
                    				<th width="15%">Qty</th>
                    				<th width="25%">Note</th>
                    				<th width="15%">Status</th>
                				</tr>
            				</thead>
            				<tbody>
    							<tr v-for="item in partNotes.filter(n => n.status === 'pending')" :key="item.id">
        							<td>
            							<div class="fw-700">{{ item.part ? item.part.barcode : '-' }}</div>
            							<div class="size12 text-gray-500">{{ item.part ? item.part.part_name : '-' }}</div>
        							</td>
        							<td>{{ item.qty }}</td>
        							<td>{{ item.note || '-' }}</td>
							        <td>
            							<span :class="{
                							'badge badge-success': item.status === 'completed',
                							'badge badge-warning': item.status === 'pending'
            							}">
                							{{ item.status }}
            							</span>
        							</td>
    							</tr>
    							<tr v-if="partNotes.filter(n => n.status === 'pending').length === 0">
        							<td colspan="4" class="text-center">No pending part notes</td>
    							</tr>
							</tbody>
        				</table>
    				</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="returnConsignments.length > 0">
    				<b-col md="3" class="py-3 title-section">
        				Return Consignment
    				</b-col>
    				<b-col md="9" class="py-3">
        				<table class="table b-table table-striped">
            				<thead>
                				<tr>
				                    <th width="60%">Part</th>
                				    <th width="20%">Qty Return</th>
                				</tr>
            				</thead>
            				<tbody>
                				<tr v-for="item in returnConsignments" :key="item.id">
                    				<td>
                        				<div class="fw-700">{{ item.part ? item.part.barcode : '-' }}</div>
                        				<div class="size12 text-gray-500">{{ item.part ? item.part.part_name : '-' }}</div>
                    				</td>
                    				<td>{{ item.qty_return }}</td>
                				</tr>
                				<tr v-if="returnConsignments.length === 0">
                    				<td colspan="2" class="text-center">No return consignment data</td>
                				</tr>
            				</tbody>
        				</table>
    				</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Other Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="4">
								<b-form-group label="Status">
									{{ models.status_display }} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Note">
									{{models.note}}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Sales Man">
									{{models.pickup_by || '-'}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="9" class="py-3">
						<template v-if="models.grand_total">
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<p class="w-75 fw-700 m-0">{{models.grand_total | currency}}</p>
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
							<template v-if="models.status === 'waiting_facture'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="warning" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<!-- <button v-if="$store.state.permission.create && $store.state.permission.update && !hasFacture" type="button" @click="$bvModal.show('cancelModal')" variant="danger" class="btn-action text-danger"> -->
								<button v-if="canCancelSalesOrder" type="button" @click="$bvModal.show('cancelModal')" variant="danger" class="btn-action text-danger">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<button
                					v-if="showReturnConsignmentButton"
                					type="button"
                					class="btn-action text-warning"
                					@click="showReturnConsignmentModal"
					            >
                					<i class="fa fa-undo mr-1"></i>
                					Return Consignment
            					</button>
								<router-link :to='`/purchase-order/add?so_id=${models.id}`' title="Purchase Parts" class="btn-action text-success">
									<i class="fa fa-truck mr-1"></i>
									Purchase Parts
								</router-link>
								<!-- <router-link v-if="$store.state.permission.update && !hasFacture" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary"> -->
								<router-link v-if="canEditSalesOrder" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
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
		<SalesOrderFactureItemModal ref="so_facture_item"/>
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this sales order?</h5>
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
		<b-modal id="returnConsignmentModal" size="lg" hide-footer hide-header>
  			<form class="form-horizontal" @submit.prevent="submitReturnConsignment">
    			<b-card class="position-relative">
      				<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('returnConsignmentModal')"></i>
      				<h5 class="mb-4">Return Consignment</h5>
      				<b-row>
        				<b-col md="12">
          					<table class="table b-table table-striped">
            					<thead>
              						<tr>
                						<th width="40%">Part</th>
                						<th width="20%">Qty Available</th>
                						<th width="20%">Qty Return</th>
              						</tr>
            					</thead>
            					<tbody>
              						<tr v-for="(item, idx) in returnConsignmentItems" :key="item.part_id">
                						<td>
                  							<div class="fw-700">{{ item.part ? item.part.barcode : '-' }}</div>
                  							<div class="size12 text-gray-500">{{ item.part ? item.part.part_name : '-' }}</div>
                						</td>
                						<td>{{ item.max_qty }}</td>
                						<td>
                  							<input type="number" min="0" :max="item.max_qty" class="form-control" v-model.number="item.qty_return" />
                						</td>
              						</tr>
              						<tr v-if="returnConsignmentItems.length === 0">
                						<td colspan="3" class="text-center">No available part to return</td>
              						</tr>
            					</tbody>
          					</table>
        				</b-col>
      				</b-row>
      				<b-row>
        				<b-col md="12" class="d-flex justify-content-between align-items-center">
        					<button type="button" @click="$bvModal.hide('returnConsignmentModal')" class="btn-action text-muted">
        						<i class="fa fa-arrow-left mr-2"></i>Back
      						</button>
          					<b-button type="submit" variant="primary">
            					<i class="fa fa-save mr-2"></i>Save
          					</b-button>
        				</b-col>
    				</b-row>
    			</b-card>
  			</form>
		</b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';

	export default {
		name: 'ViewSalesOrder',
		components: {
			ResponseAlert,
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
				hasFacture: false,
				returnConsignmentItems: [],
				hasAvailableItems: false,
				returnConsignments: [],
				partNotes: [],
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
    		showReturnConsignmentButton() {
        		return (
            		this.models.consignment &&
            		this.models.status === 'waiting_facture' &&
            		this.hasFacture &&
            		this.hasAvailableItems
        		);
		    },
			isDeliveryLocked() {
    			return this.models.active_delivery_schedule
        			&& ['on_delivery', 'delivered'].includes(this.models.active_delivery_schedule.status);
			},
			canEditSalesOrder() {
    			return this.$store.state.permission.update && !this.hasFacture && !this.isDeliveryLocked;
			},
			canCancelSalesOrder() {
    			if (!this.$store.state.permission.create || !this.$store.state.permission.update) {
        			return false;
			    }

    			if (this.hasFacture) {
        			return false;
			    }

    			if (!this.models.delivery) {
        			return true;
    			}

    			return this.models.latest_delivery_schedule
        			&& this.models.latest_delivery_schedule.status === 'cancel';
			},
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.sales_order}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							_.fetchCustomerDeposits(_.models.customer_id);
							_.checkFacture(_.models.id);
							_.fetchReturnConsignments(_.models.id);
							_.fetchPartNotes(_.models.id);
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			async fetchPartNotes(salesOrderId) {
        		const res = await this.$axios.get(`/sales-order-part-notes/${salesOrderId}`);
        		this.partNotes = res.data.data || [];
    		},
			async checkFacture(salesOrderId) {
    			const res = await this.$axios.get(`${api.sales_order}/${salesOrderId}/has-facture`);
    			this.hasFacture = res.data.data.has_facture;
				this.checkAvailableItems(salesOrderId);
			},
			async fetchReturnConsignments(salesOrderId) {
    			const res = await this.$axios.get(`/sales-order/${salesOrderId}/return-consignments`);
    			this.returnConsignments = res.data.data || [];
			},
			async checkAvailableItems(salesOrderId) {
        		const res = await this.$axios.get(`/sales-order/${salesOrderId}/available-items`);
        		this.hasAvailableItems = (res.data.data || []).length > 0;
    		},
			async fetchCustomerDeposits(customer_id) {
        		if (!customer_id) {
            		this.customerDeposits = [];
            		return;
        		}
        		const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
        		const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
        		this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    		},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this sales order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Sales Order',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.sales_order}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.sales_order}/cancel/${_.models.id}`,{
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
			async showReturnConsignmentModal() {
    			// Ambil sisa part dari availableItems endpoint
			    const _ = this;
    			try {
      				const res = await _.$axios.get(`/sales-order/${_.models.id}/available-items`);
      				// Isi qty_return default = max_qty
      				_.returnConsignmentItems = (res.data.data || []).map(item => ({
        				...item,
        				qty_return: item.max_qty
      				}));
      				_.$bvModal.show('returnConsignmentModal');
    			} catch (e) {
      				_.$refs.response.setResponse('Failed to load available items', 'danger');
    			}
	  		},
  			async submitReturnConsignment() {
    			const _ = this;
    			// Validasi minimal satu part ada qty_return > 0
    			const itemsToReturn = _.returnConsignmentItems.filter(i => i.qty_return > 0);
    			if (itemsToReturn.length === 0) {
      				_.$refs.response.setResponse('Please input at least one part to return.', 'danger');
      				return;
			    }
    			// Kirim ke backend (endpoint return consignment)
    			try {
      				await _.$axios.post(`/sales-order/return-consignment/${_.models.id}`, {
        				items: itemsToReturn.map(i => ({
          					part_id: i.part_id,
          					qty: i.qty_return
        				}))
      				});
      				_.$bvModal.hide('returnConsignmentModal');
      				_.getById();
      				_.$refs.response.setResponse('Consignment returned successfully', 'success');
    			} catch (e) {
      				_.$refs.response.setResponse('Failed to return consignment', 'danger');
			    }
  			},
			// openPriceHistory(partId) {
  			// 	this.$refs.so_facture_item.show(partId);
			// },
			openPriceHistory(partId) {
    			const customerName = this.models.customer_detail && this.models.customer_detail.name
        			? this.models.customer_detail.name
        			: '';

    			this.$refs.so_facture_item.show(partId, customerName);
			},
			getDeliveryStatusClass(status) {
    			switch ((status || '').toLowerCase()) {
        			case 'waiting_delivery':
            			return 'badge badge-muted';
        			case 'on_delivery':
            			return 'badge badge-primary';
        			case 'delivered':
            			return 'badge badge-success';
        			case 'cancel':
            			return 'badge badge-danger';
        			default:
            			return 'badge badge-info';
    			}
			},
			getDeliveryStatusLabel(status) {
    			switch ((status || '').toLowerCase()) {
        			case 'waiting_delivery':
            			return 'Waiting Delivery';
        			case 'on_delivery':
            			return 'On Delivery';
        			case 'delivered':
            			return 'Delivered';
        			case 'cancel':
            			return 'Cancel';
        			default:
            			return 'Delivery';
    			}
			},
		},
	}
</script>