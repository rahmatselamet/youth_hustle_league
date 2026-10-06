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
									<p class="input-title">Date</p>
									<input type="date" v-model="models.date" required data-vv-name="Date"/>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Purchase Order<br>Information
					</b-col>
					<b-col md="10" class="py-3">
						<input type="hidden" v-validate="'required'" v-model="models.purchase_order_id" data-vv-name="Purchase Order"/>
						<div class="text-center">
							<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.purchase_order.show('po_receive')">
								<i class="fa fa-search mr-2" />Search Purchase Order
							</a>
						</div>
						<b-row v-if="models.purchase_order_detail.id">
							<b-col md="6">
								<b-form-group label="Purchase Order No">
									{{ models.purchase_order_detail.no }}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.purchase_order_detail.date | formatDate }}
								</b-form-group>
								<b-form-group label="Expired At">
									{{ models.purchase_order_detail.expired_at | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Grand Total">
									{{ models.purchase_order_detail.grand_total |  currency}}
								</b-form-group>
								<b-form-group label="Note">
									{{ models.purchase_order_detail.note}}
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Purchase Order')">
							<p class="text-danger text-center">{{ errors.first('Purchase Order') }}</p>
						</div>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Part Information
					</b-col>
					<b-col md="10" class="py-3">
						<table class="table">
							<thead>
								<tr>
									<th width="20%">Part</th>
									<th v-if="models.purchase_order_detail.supplier_type === 'Goods Supplier'" width="15%">Delivery No</th>
									<th class="text-right" width="15%">Qty Order</th>
									<th class="text-right" width="15%">Qty Received</th>
									<th class="text-right" width="15%">Qty In</th>
									<th class="text-right" width="15%">Price</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<template v-for="(v,k) in models.items">
										<tr v-if="Number(v.qty_receive) < Number(v.qty)" :key="k">
											<td>
												<div v-if="v.part" class="my-1">
													<p class="m-0 fw-700">{{v.part.barcode}}</p>
													<p class="m-0">Name : {{v.part.part_name}}</p>
													<p class="m-0">Stock : {{v.part.stock | decimalCurrency}}</p>
													<p class="m-0">Type Order : {{v.part.type_order}}</p>
													<p class="m-0">PO : {{v.purchase_order_no}}</p>
													<div v-if="partDepositInfo[v.part.id] && partDepositInfo[v.part.id].length">
  														<span
    														v-for="info in partDepositInfo[v.part.id]"
    														:key="info.customer_deposit_id"
    														class="text-gray-500"
  														>
    														This part is an order from {{ info.no }}
															<template v-if="info.cust_name">
																({{ info.cust_name }})
															</template>
  														</span>
													</div>
												</div>
											</td>
											<td v-if="models.purchase_order_detail.supplier_type === 'Goods Supplier'">
                    							<input type="text" class="form-control" v-model="v.delivery_no" placeholder="Delivery No" />
                							</td>
											<td align="right">
												{{v.qty | decimalCurrency}}
											</td>
											<td align="right">
												{{v.qty_receive | decimalCurrency}}
											</td>
											<td>
												<input type="number" min="0" step="0.001" :max="v.qty - v.qty_receive" required class="form-control text-right" v-model="v.qty_in" />
											</td>
											<td align="right">
												{{v.part.hpp | currency}}
											</td>
										</tr>
									</template>
								</template>
								<tr v-else>
									<td colspan="5" align="center">
										No part available
									</td>
								</tr>
							</tbody>
						</table>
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
			<b-modal v-model="showSaModal" title="Assign Task to Service Advisor" hide-footer hide-header no-close-on-esc no-close-on-backdrop>
  				<div>
					<h5>Assign Task to Service Advisor.</h5><br>
    				<p>Parts received for customer deposit:</p>
    				<ul>
      					<li v-for="(item, idx) in depositPartsSummary" :key="idx">
							<b>Deposit No : {{item.deposit_no}}</b><br></br>
        					<b>Part :<br>{{item.part_code}}</b><br>{{item.part_name}} (Qty: {{item.qty}})
        					<br><br>
        					<b>Customer :<br>{{item.customer_name}}</b><br>{{item.customer_phone}}
      					</li>
    				</ul>
    				<b-form-group label="Select Service Advisor">
      					<b-form-select v-model="selectedSa">
        					<option value="">-- Select Service Advisor --</option>
        					<option v-for="u in saList" :key="u.id" :value="u.id">
          						{{ u.nik ? u.nik + ' - ' : '' }}{{ u.name }}
        					</option>
      					</b-form-select>
    				</b-form-group>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button variant="light" class="btn-action text-danger" @click="cancelSaModal">
								<i class="fa fa-ban mr-2"></i>
								Don't Send Tasks
							</button>
						</div>
						<div>
							<b-button variant="success" @click="sendTaskToSa">
								<i class="fa fa-paper-plane mr-2"></i>
								Send Task
							</b-button>
						</div>
					</div>
  				</div>
			</b-modal>
			<PurchaseOrderModal ref="purchase_order" @selectPurchaseOrder="selectPurchaseOrder"/>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PurchaseOrderModal from '@/components/modals/purchase_order';
	import moment from 'moment';

	export default {
		name: 'FormPurchaseOrderReceive',
		components: {
			ResponseAlert,
			PurchaseOrderModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					purchase_order_id: "",
					purchase_order_detail: {},
					date: moment().format('YYYY-MM-DD'),
					items: [],
				},
				masters: {
					
				},
				partDepositInfo: {},
				showSaModal: false,
				saList: [],
				selectedSa: null,
				depositPartsSummary: [],
				lastPoReceiveId: null,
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
					_.$axios.get(`${api.po_receive}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							const receive_items = data.items;
							_.models.purchase_order_id = data.purchase_order_id;
							_.models.purchase_order_detail = data.purchase_order;
							_.models.date = data.date;
							_.models.items = [];
							data.purchase_order.items.forEach((v) => {
								const qty_in = _.getQtyReceives(receive_items, v.id);
								v.part = v.part_detail;
								v.qty_receive = v.qty_receive - qty_in;
								v.qty_in = qty_in;
								v.purchase_order_no = data.purchase_order.no; // tambahan no po
								delete v.part_detail;
								_.models.items.push(v);
							});
							// Setelah this.models.items diisi
							_.models.items.forEach(v => {
  								_.fetchPartDepositInfo(v.part.id);
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			selectPurchaseOrder(row){
				const _ = this;

				// Validasi PO tidak boleh duplikat
				if (_.models.purchase_order_id === row.id || _.models.items.find(item => item.purchase_order_id === row.id)) {
					_.$bvToast.toast('This Purchase Order has already been selected.', {
						title: 'Duplicate PO !!!',
						variant: 'warning',
						solid: true
					});
					return;
				}

				// validasi supplier harus sama
				if (_.models.items.length > 0) {
					const current_supplier_id = _.models.purchase_order_detail.supplier_id;
					const new_supplier_id = row.supplier_id;

					if (current_supplier_id !== new_supplier_id) {
						_.$bvToast.toast('You can only select PO from the same supplier.', {
							title: 'Attention !!!',
							variant: 'warning',
							solid: true
						});
						return;
					}
				}

				_.models.purchase_order_id = row.id;
				_.models.purchase_order_detail = row;
				row.items.forEach((v) => {
					v.part = v.part_detail;
					delete v.part_detail;
					// Tambahan purchase_order_id untuk tracking
					v.purchase_order_id = row.id;
					v.purchase_order_no = row.no; // tambahan no po
					_.models.items.push(v);
					if (v.part && v.part.id) {
            			_.fetchPartDepositInfo(v.part.id);
        			}
				});
			},
			getQtyReceives(items, po_item_id){
				let qty = 0;
				items.forEach((v) => {
					if(v.purchase_order_items_id == po_item_id){
						qty = v.qty;
					}
				});
				return qty;
			},
			save() {
				const _ = this;
				// Cek jika supplier_type Goods Supplier, delivery_no wajib diisi
    			if (_.models.purchase_order_detail.supplier_type === 'Goods Supplier') {
        			let emptyDeliveryNo = _.models.items.some(v => (v.qty_in > 0) && (!v.delivery_no || v.delivery_no.trim() === ''));
        			if (emptyDeliveryNo) {
            			_.$bvToast.toast('Delivery No. is required for all parts !', {
                			title: 'Validasi',
                			variant: 'danger',
                			solid: true
            			});
            			return;
        			}
    			}
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.po_receive, _.models);
						} else {
							request = _.$axios.post(`${api.po_receive}/${_.$route.params.id}`, _.models);
						}
						request
							// .then((resp) => {
							.then(async (resp) => {
								const depositParts = [];
          						_.models.items.forEach(v => {
            						if (v.qty_in > 0 && _.partDepositInfo[v.part.id] && _.partDepositInfo[v.part.id].length) {
              							_.partDepositInfo[v.part.id].forEach(info => {
                							depositParts.push({
                  								part_code: v.part.barcode,
                  								part_name: v.part.part_name,
                  								qty: v.qty_in,
                  								customer_name: info.customer_name || (info.customer && info.customer.name) || '-',
                  								customer_phone: (info.customer && info.customer.phone) || '-',
                  								deposit_no: info.no || '-',
                							});
           		   						});
            						}
          						});
          						if (depositParts.length) {
            						// Gabungkan per customer (jika ada lebih dari satu, tetap satu task)
            						_.depositPartsSummary = depositParts;
            						await _.getSaList();
            						_.showSaModal = true;
									_.lastPoReceiveId = resp.data.data.purchase_order_receive.id;
          						} else {
									_.$router.push({
										name: "viewPurchaseOrderReceive",
										params: { id: resp.data.data.purchase_order_receive.id }
									});
		  						}
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			async fetchPartDepositInfo(part_id) {
  				if (!this.partDepositInfo[part_id]) {
    				const res = await this.$axios.get(`/customer-deposit/part-info?part_id=${part_id}`);
    				this.$set(this.partDepositInfo, part_id, res.data.data);
  				}
			},
			async getSaList() {
  				const branch_id = this.models.purchase_order_detail.branch_id || this.$cookies.get('branchId');
  				const res = await this.$axios.get(`${api.user}`, {
    				params: {
      					branch_id: branch_id,
      					role_id: 9,
      					status: 'active',
      					per_page: 'All'
				    }
  				});
  				this.saList = res.data.data || [];
			},
			async sendTaskToSa() {
  				const _ = this;
  				if (!_.selectedSa) {
    				_.$refs.response.setResponse('Please select Service Advisor!', 'danger');
    				return;
				}
  				// Compose note
  				let note = `Please follow up this customer,\n\n`;
  				_.depositPartsSummary.forEach(item => {
    				note += `${item.deposit_no}\n\n${item.customer_name}\n${item.customer_phone}\n\nPart: ${item.part_code}\n\n`;
  				});
  				// Deadline +2 hari dari sekarang
  				let deadline = new Date();
  				deadline.setDate(deadline.getDate() + 2);
  				await _.$axios.post(`${api.personal_task}`, {
    				user_id: _.selectedSa,
    				branch_id: _.models.purchase_order_detail.branch_id,
    				title: 'Customer Deposit Parts Received',
    				note: note,
    				deadline: deadline.toISOString().slice(0, 10),
    				priority: 'very'
  				}).then(() => {
    				_.showSaModal = false;
    				_.$router.push({
      					name: "viewPurchaseOrderReceive",
      					params: { id: _.lastPoReceiveId }
    				});
  				}).catch((error) => {
    				_.$refs.response.setResponse(error.response.data.message, 'danger');
  				});
			},
			cancelSaModal() {
  				this.showSaModal = false;
  				this.$router.push({ name: "purchase-order-receive" });
			},
		},
	}
</script>
