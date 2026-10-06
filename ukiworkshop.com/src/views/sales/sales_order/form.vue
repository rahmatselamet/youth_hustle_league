<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">
						{{$route.meta.label}}
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Date</p>
									<input type="date" v-model="models.date" required/>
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
							<b-col md="12">
								<b-form-group label="Customer">
									<div class="form-group-border p-2">
										<div class="text-center">
											<input type="hidden" v-validate="'required'" v-model="models.customer_id" data-vv-name="Customer">
											<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.customer_modal.show('customer_id')">
												<i class="fa fa-search mr-2" /> Search Customer
											</a>
										</div>
										<b-form-group class="mt-2" v-if="models.customer_detail.id">
											<b>Name</b> : {{ models.customer_detail.name }} <br>
											<p class="m-0" v-if="models.customer_detail">
												<b>Address</b> : 
												{{ models.customer_detail.address }}
												<template v-if="models.customer_detail.city && models.customer_detail.province">
													{{ models.customer_detail.city.name }} {{ models.customer_detail.province.name }}
												</template>
											</p>
											<p class="m-0" v-if="models.customer_detail"><b>Phone</b> : {{ models.customer_detail.phone }}</p>
										</b-form-group>
									</div>
								</b-form-group>
								<b-form-checkbox
									v-if="showConsignmentToggle"
      								v-model="models.consignment"
      								switch
      								size="sm"
      								:true-value="true"
                					:false-value="false"
									:disabled="isEdit"
		    					>
      								Consignment
    							</b-form-checkbox>
								<b-form-checkbox
                                    v-model="models.delivery"
                                    switch
                                    size="sm"
                                    :true-value="true"
                                    :false-value="false"
                                >
                                      List To Delivery Schedule
                                </b-form-checkbox>
								<div v-if="errors.has('customer_id')">
									<p class="text-danger text-center">{{ errors.first('customer_id') }}</p>
								</div>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row v-if="customerDeposits.length > 0" class="row-section mx-0">
    				<b-col md="2" class="py-3 title-section">
        				Customer Order Part
    				</b-col>
    				<b-col md="10" class="py-3">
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
					<b-col md="2" class="py-3 title-section">
						Part Information
					</b-col>
					<b-col md="10" class="py-3">
						<table class="table b-table table-striped">
							<thead>
								<tr>
									<th width="25%">Part</th>
									<th class="text-right" width="10%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-left" width="1%"></th>
									<th class="text-right" width="15%">Total</th>
									<th class="text-center" width="15%"></th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<tr v-for="(v,k) in models.items" :key="k">
										<td>
											<div class="form-group-border">
												<div v-if="!v.part.id" class="text-center">
													<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="$refs.part.show(k)">
														<i class="fa fa-search mr-2" />Search Part
													</a>
												</div>
												<div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k)">
													<p class="m-0 fw-700">{{ v.part.barcode }}</p>
													<p class="m-0">{{ v.part.part_name }}</p>
													<p class="m-0">Stock : {{ v.part.stock }}</p>
												</div>
											</div>
										</td>
										<td>
											<input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any" />
										</td>
										<td align="right">
											{{v.price | currency}}
										</td>
										<td align="left">
											<i v-if="v.part.id" class="fa fa-tags text-success ml-2" style="cursor:pointer"
     											@click="openPriceHistory(v.part.id)" title="History"></i>
										</td>
										<td align="right">
											{{((v.price * v.qty) - v.discount) | currency}}
										</td>
										<td align="center">
											<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.items.length" href="javascript:void(0)" @click="addParts">
												<i class="fa fa-plus"></i>
											</a>
											<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.items.splice(k, 1)">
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
						<b-button
    						v-if="models.items.length > 0 && models.consignment"
    						variant="secondary"
    						class="mb-2"
    						@click="duplicatePartsToNotes"
						>
    						<i class="fa fa-copy mr-1"></i> Copy All Parts to Notes
						</b-button>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Other Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-form-group label="Note">
							<textarea rows="7" class="form-control" v-model="models.note"></textarea>
						</b-form-group>
						<b-form-group label="Sales Man">
							<input type="text" required class="form-control" v-model="models.pickup_by">
						</b-form-group>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="models.grand_total">
					<b-col md="2" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="10" class="py-3">
						<template>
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
						<div>
							<b-button
    							v-if="models.consignment"
    							variant="info"
    							class="ml-2"
							    @click="showPartNotesModal"
							>
    							<i class="fa fa-sticky-note mr-1"></i> Notes Part
							</b-button>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<!-- {{$route.query.reopen_wo ? "Send to Foreman" : "Save"}} -->
								 <template v-if="!$route.query.reopen_wo">
        							<i class="fa fa-save mr-2"></i>
        							Save
    							</template>
    							<template v-else>
        							Send to Foreman
    							</template>
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
			<PartModal ref="part" @selectPart="selectPart" @openPriceHistory="openPriceHistory"/>
			<CustomerModal ref="customer_modal" @selectCustomer="selectCustomer"/>
			<SalesOrderFactureItemModal ref="so_facture_item"/>
			<b-modal id="partNotesModal" size="lg" hide-footer hide-header>
    			<b-card>
			        <h5 class="mb-3">Part Notes</h5>
        			<table class="table b-table table-striped">
            			<thead>
			                <tr>
                    			<th width="25%">Part</th>
                    			<th class="text-right" width="10%">Qty</th>
                    			<th class="text-center" width="15%">Status</th>
                    			<th class="text-center" width="15%"></th>
                			</tr>
            			</thead>
            			<tbody>
                			<template v-if="partNotes.length > 0">
                    			<tr v-for="(v, k) in partNotes" :key="v.id || k">
                        			<td>
                            			<div class="form-group-border">
                                			<div v-if="!v.part" class="text-center">
                                    			<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="openPartModal(k)">
                                        			<i class="fa fa-search mr-2" />Search Part
                                    			</a>
                                			</div>
                                			<div v-else class="my-1 cursor-pointer" @click="openPartModal(k)">
                                    			<p class="m-0 fw-700">{{ v.part.barcode }}</p>
                                    			<p class="m-0">{{ v.part.part_name }}</p>
                                			</div>
                            			</div>
                        			</td>
                        			<td>
                            			<input type="number" min="1" class="form-control text-right" v-model.number="v.qty" />
                        			</td>
                        			<td class="text-center">
                            			<span :class="{
                                			'badge badge-success': v.status === 'completed',
                                			'badge badge-warning': v.status === 'pending'
                            			}">
                                			{{ v.status }}
                            			</span>
                        			</td>
                        			<td align="center">
                            			<a class="btn btn-success btn-sm my-1" v-if="(k+1) == partNotes.length" href="javascript:void(0)" @click="addPartNoteRow">
                                			<i class="fa fa-plus"></i>
                            			</a>
                            			<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="removePartNote(k)">
                                			<i class="fa fa-trash"></i>
                            			</a>
                        			</td>
                    			</tr>
                			</template>
                			<tr v-else>
                    			<td colspan="4" align="center">
                        			<a href="javascript:void(0);" @click="addPartNoteRow" class="btn btn-success btn-sm">
                            			<i class="fa fa-plus mr-2"></i>
                            			Part
                        			</a>
                    			</td>
                			</tr>
            			</tbody>
        			</table>
        			<div class="d-flex justify-content-end">
            			<b-button variant="primary" @click="savePartNotes">
                			<i class="fa fa-save mr-2"></i>Save
            			</b-button>
        			</div>
    			</b-card>
    			<PartModal ref="partNoteModal" @selectPart="selectPartNote"/>
			</b-modal>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PartModal from '@/components/modals/part';
	import CustomerModal from '@/components/modals/customer';
    import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';
	import moment from 'moment';

	export default {
		name: 'FormSalesOrder',
		components: {
			ResponseAlert,
			PartModal,
			CustomerModal,
			SalesOrderFactureItemModal
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					date: moment().format('YYYY-MM-DD'),
					customer_id: "",
					customer_detail: {},
					customer_type_id: "",
					consignment: false,
					delivery: false,
					note: "",
					pickup_by: "",
					discount: 0,
					grand_total: "",
					status: "waiting_facture",
					items: [],
				},
				masters: {
					customer_type: [],
				},
				customerDeposits: [],
				partNotes: [],
        		editingNoteIdx: null,
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
    		isEdit() {
        		return !!this.$route.params.id;
		    },
			// showConsignmentToggle() {
        	// 	const id = this.models.customer_type_id;
        	// 	return id === 5 || id === 6;
    		// },
			currentBranchId() {
        		return Number(this.$cookies.get('branchId'));
    		},
    		showConsignmentToggle() {
        		const customerTypeId = Number(this.models.customer_type_id);

        		if (!customerTypeId) {
            		return false;
		        }

        		if (this.currentBranchId === 4) {
            		return true;
		        }

        		return customerTypeId === 5 || customerTypeId === 6;
    		},
		},
		methods: {
			// selectCustomer(target, row){
			// 	const _ = this;
			// 	_.models.customer_id = row.id;	
			// 	_.models.customer_detail = row;
			// 	_.models.customer_type_id = row.customer_type_id;
			// },
			async selectCustomer(target, row){
    			const _ = this;
    			_.models.customer_id = row.id;
    			_.models.customer_detail = row;
    			_.models.customer_type_id = row.customer_type_id;

    			// Auto-fill hanya saat create, supaya data edit tidak ketimpa
    			if (!_.isEdit) {
        			await _.fillPickupByFromHistory(row.id);
    			}
			},
			async fillPickupByFromHistory(customerId) {
    			if (!customerId) {
        			this.models.pickup_by = "";
        			return;
    			}

    			try {
        			const res = await this.$axios.get(`${api.sales_order}`, {
            			params: {
                			customer_id: customerId,
                			branch_id: this.$cookies.get('branchId'),
                			orderby: 'id',
                			sort: 'desc',
                			per_page: 1,
            			}
        			});

        			const rows = res.data &&
            			res.data.data &&
            			res.data.data.data
            			? res.data.data.data
            			: [];

        			const lastSalesOrder = rows.find(row => row.pickup_by);

        			this.models.pickup_by = lastSalesOrder
            			? lastSalesOrder.pickup_by
            			: "";
    			} catch (error) {
        			this.models.pickup_by = "";
    			}
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.sales_order}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.date = data.date;
							_.models.customer_id = data.customer_id;
							_.models.customer_detail = data.customer_detail
							_.models.customer_type_id = data.customer_type_id;
							_.models.consignment = data.consignment;
							_.models.delivery = data.delivery;
							_.models.note = data.note;
							_.models.subtotal = data.subtotal;
							_.models.grand_total = data.grand_total;
							_.models.status = data.status;
							_.models.pickup_by = data.pickup_by;
							_.models.discount = data.discount;
							_.models.items = [];
							data.items.forEach((v) => {
								v.part = v.part_detail;
								_.models.items.push(v)
							});

							if (data.active_delivery_schedule && data.active_delivery_schedule.status === 'on_delivery') {
    							this.$router.push({
        							name: 'viewSalesOrder',
        							params: { id: data.id }
    							});
    							return;
							}
							
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			addParts(){
				this.models.items.push({
					part_id: 0,
					part: {},
					price: 0,
					qty: 1,
					status: 'ready',
					note: '/',
					discount: 0,
					discount_detail: {}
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
				_.models.items[target].part = row;
				_.models.items[target].part_id = row.id;
				_.models.items[target].price = price;
			},
			calculate() {
				const _ = this;
				_.models.subtotal = 0;
				_.models.discount = 0;
				_.models.grand_total = 0;
				_.models.items.forEach((v) => {
					_.models.discount += v.discount;
					_.models.subtotal += (v.price * v.qty) - v.discount;
				});
				_.models.grand_total += _.models.subtotal - _.models.discount;
			},
			// save() {
			// 	const _ = this;
			// 	_.$validator.validate().then(valid => {
			// 		if (valid) {
			// 			let request = "";
			// 			if (!_.$route.params.id) {
			// 				request = _.$axios.post(api.sales_order, _.models);
			// 			} else {
			// 				request = _.$axios.post(`${api.sales_order}/${_.$route.params.id}`, _.models);
			// 			}
			// 			request
			// 				.then((resp) => {
			// 					_.$router.push({
			// 						name: "viewSalesOrder",
			// 						params: {
			// 							id: resp.data.data.sales_order.id
			// 						}
			// 					})
			// 				})
			// 				.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			// 		} else {
			// 			window.scrollTo(0, 0);
			// 		}
			// 	});
			// },
			save() {
    			const _ = this;
    			_.$validator.validate().then(valid => {
        			if (valid) {
            			let request = "";
            			const isCreate = !_.$route.params.id;
            			if (isCreate) {
                			request = _.$axios.post(api.sales_order, _.models);
            			} else {
                			request = _.$axios.post(`${api.sales_order}/${_.$route.params.id}`, _.models);
			            }
            			request
                			.then(async (resp) => {
                    			const salesOrderId = isCreate
                        			? resp.data.data.sales_order.id
                        			: _.$route.params.id;
                    			// Simpan partNotes jika ada
                    			if (_.partNotes.length > 0) {
                        			for (const note of _.partNotes) {
                            			if (!note.part_id || !note.qty) continue;
                            			if (note.id) {
                                			// Update jika sudah ada id
                                			await _.$axios.put(`/sales-order-part-notes/update/${note.id}`, {
                                    			qty: note.qty,
                                    			note: note.note,
                                    			status: note.status
                                			});
                            			} else {
                                			// Create jika belum ada id
                                			await _.$axios.post(`/sales-order-part-notes/${salesOrderId}`, {
                                    			part_id: note.part_id,
                                    			qty: note.qty,
                                    			note: note.note
                                			});
			                            }
                        			}
			                    }
                    			await _.$axios.post(`/sales-order-part-notes/sync-status/${salesOrderId}`);
                    			_.$router.push({
                        			name: "viewSalesOrder",
                        			params: { id: salesOrderId }
                    			});
                			})
                			.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
        			} else {
            			window.scrollTo(0, 0);
        			}
    			});
			},
			// openPriceHistory(partId){
			// 	const _ = this;
			// 	_.$refs.so_facture_item.show(partId);
			// },
			openPriceHistory(partId) {
    			const customerName = this.models.customer_detail && this.models.customer_detail.name
        			? this.models.customer_detail.name
        			: '';

    			this.$refs.so_facture_item.show(partId, customerName);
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
			showPartNotesModal() {
        		this.fetchPartNotes();
        		this.$bvModal.show('partNotesModal');
    		},
    		async fetchPartNotes() {
        		if (!this.$route.params.id) {
            		this.partNotes = [];
            		return;
		        }
        		const res = await this.$axios.get(`/sales-order-part-notes/${this.$route.params.id}`);
        		this.partNotes = res.data.data || [];
    		},
    		addPartNoteRow() {
        		this.partNotes.push({
            		part: null,
            		part_id: null,
            		qty: 1,
            		note: '',
            		status: 'pending'
        		});
    		},
    		openPartModal(idx) {
        		this.editingNoteIdx = idx;
        		this.$refs.partNoteModal.show('partNote', '', '', true, '', false, this.partNotes.map(n => n.part_id).filter(Boolean));
    		},
    		selectPartNote(target, part) {
        		if (this.editingNoteIdx !== null) {
            		this.partNotes[this.editingNoteIdx].part = part;
            		this.partNotes[this.editingNoteIdx].part_id = part.id;
		        }
    		},
    		removePartNote(idx) {
        		if (this.partNotes[idx].id) {
            		// Sudah tersimpan di backend, hapus via API
            		this.$axios.delete(`/sales-order-part-notes/${this.partNotes[idx].id}`).then(() => {
                		this.partNotes.splice(idx, 1);
            		});
        		} else {
            		this.partNotes.splice(idx, 1);
		        }
    		},
    		async savePartNotes() {
    			if (!this.$route.params.id) {
        			// SO belum tersimpan, cukup tutup modal
        			this.$bvModal.hide('partNotesModal');
        			return;
			    }
    			// Simpan notes baru dan update notes yang sudah ada
    			for (const note of this.partNotes) {
        			if (!note.part_id || !note.qty) continue;
        			if (note.id) {
            			await this.$axios.put(`/sales-order-part-notes/update/${note.id}`, {
                			qty: note.qty,
                			note: note.note,
                			status: note.status
            			});
        			} else {
            			await this.$axios.post(`/sales-order-part-notes/${this.$route.params.id}`, {
                			part_id: note.part_id,
                			qty: note.qty,
                			note: note.note
            			});
			        }
			    }
    			this.$bvModal.hide('partNotesModal');
    			this.fetchPartNotes();
			},
			duplicatePartsToNotes() {
    			// Tambah ke partNotes hanya jika belum ada (berdasarkan part_id dan qty, dan belum ada id)
    			this.models.items.forEach(item => {
        			const exists = this.partNotes.some(
            			note => note.part_id === item.part_id && note.qty === item.qty
        			);
        			if (!exists) {
            			this.partNotes.push({
                			part: item.part,
                			part_id: item.part_id,
                			qty: item.qty,
                			note: '',
                			status: 'pending'
            			});
			        }
    			});
    			this.$bvModal.show('partNotesModal');
			},
			async syncPartNotesStatus() {
        		if (!this.$route.params.id) return;
        		await this.$axios.post(`/sales-order-part-notes/sync-status/${this.$route.params.id}`);
        		this.fetchPartNotes();
    		},
		},
		watch:{
			'models.items': {
				handler(){
					this.calculate();
					this.syncPartNotesStatus();
				},
				deep: true
			},
			'models.customer_id': {
        		immediate: true,
        		handler(val) {
            		this.fetchCustomerDeposits(val);
        		}
    		},
		},
	}
</script>