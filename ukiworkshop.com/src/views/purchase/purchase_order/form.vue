<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{ $route.meta.label }}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<ul class="button-group w-100">
								<li class="button-item">
									<a :class="'button-link ' + (models.supplier_type === 'Temporary Supplier' ? 'active' : '')"
										@click="models.supplier_type = 'Temporary Supplier'; models.supplier_id = ''; models.supplier_detail = {};"
										href="javascript:void(0);">Temporary Supplier</a>
								</li>
								<li class="button-item">
									<a :class="'button-link ' + (models.supplier_type === 'Goods Direct Supplier' ? 'active' : '')"
										@click="models.supplier_type = 'Goods Direct Supplier'; models.supplier_id = ''; models.supplier_detail = {};"
										href="javascript:void(0);">Goods Direct Supplier</a>
								</li>
								<li class="button-item">
									<a :class="'button-link ' + (models.supplier_type === 'Goods Supplier' ? 'active' : '')"
										@click="models.supplier_type = 'Goods Supplier'; models.supplier_id = ''; models.supplier_detail = {};"
										href="javascript:void(0);">Goods Supplier</a>
								</li>
							</ul>
							<div class="input-group align-items-center justify-content-end w-75">
								<div class="group-item">
									<p class="input-title">Date</p>
									<input type="date" v-model="models.date" required @change="setExpiredAt"
										data-vv-name="Date" />
								</div>
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Expire Date</p>
									<input type="date" v-model="models.expired_at" required
										data-vv-name="Expired Date" />
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row v-if="masters.wo.id" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Work Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="masters.wo">
							<b-col md="6">
								<b-form-group label="Work Order No">
									{{ masters.wo.no }}
								</b-form-group>
								<b-form-group label="Date">
									{{ masters.wo.date | formatDate }}
								</b-form-group>
								<b-form-group label="Expired Date">
									{{ masters.wo.expired_at | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group v-if="masters.wo.customer_detail" label="Customer">
									{{ masters.wo.customer_detail.name }} <br>
									{{ masters.wo.customer_detail.phone }} <br>
									{{ masters.wo.customer_detail.address }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row v-if="masters.so.id" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Sales Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="masters.so">
							<b-col md="6">
								<b-form-group label="Sales Order No">
									{{ masters.so.sales_number }}
								</b-form-group>
								<b-form-group label="Date">
									{{ masters.so.date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group v-if="masters.so.customer_detail" label="Customer">
									{{ masters.so.customer_detail.name }} <br>
									{{ masters.so.customer_detail.phone }} <br>
									{{ masters.so.customer_detail.address }}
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
						<input type="hidden" v-validate="'required'" v-model="models.supplier_id"
							data-vv-name="Supplier" />
						<div class="text-center">
							<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3"
								@click="$refs.supplier.show('supplier_detail', models.supplier_type)">
								<i class="fa fa-search mr-2" />Search Supplier
							</a>
						</div>
						<b-row v-if="models.supplier_detail.id">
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
						<div v-if="errors.has('Supplier')">
							<p class="text-danger text-center">{{ errors.first('Supplier') }}</p>
						</div>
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
									<th class="text-right" width="20%">Price</th>
									<th class="text-right" width="20%">Total</th>
									<th class="text-center" width="15%"></th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<tr v-for="(v, k) in models.items" :key="k">
										<td>
											<div class="form-group-border">
												<div v-if="!v.part.id" class="text-center">
													<a href="javascript:void(0)"
														class="btn btn-transparent btn-sm text-brown"
														@click="showPartModal(k)">
														<i class="fa fa-search mr-2" />Search
													</a>
												</div>
												<div v-else class="my-1 cursor-pointer"
													@click="showPartModal(k)">
													<p class="m-0 fw-700">{{ v.part.barcode }}</p>
													<p class="m-0">Name : {{ v.part.part_name }}</p>
													<p class="m-0">Stock : {{ v.part.stock }}</p>
													<p v-if="v.waiting_delivery > 0" class="text-muted m-0" style="font-size: 12px;">
    													In Delivery : {{ v.waiting_delivery }}
													</p>
													<p class="text-danger m-0" style="font-size: 10px;">Min Stock : {{ v.part.minimum_stock | decimalCurrency }}</p>
													<p class="text-success m-0" style="font-size: 10px;">Max Stock : {{ v.part.maximum_stock | decimalCurrency }}</p>
													<p class="m-0">Type Order : {{ v.part.type_order }}</p>
													<p class="m-0">Sell Price : {{ v.part.price | currency }}</p>
													<p class="m-0">Cheaper : {{ v.part.cheaper}}</p>
													<p class="m-0">Remark : {{ v.part.remark }}</p>
													<div v-if="isRecommended(v.part)" class="mt-2" style="font-size: 8px;">
        												<i class="fa fa-check-circle text-success"></i>
        												<span class="ml-1 text-danger" style="font-size: 10px;">This part is recommended to be ordered</span><br>
        												<span class="ml-3 text-muted">Moving analysis : {{ v.part.moving_analysis }}</span><br>
        												<span class="ml-3 text-muted">Reorder Point : {{ v.part.reorder_point | decimalCurrency }}</span><br>
														<span class="ml-3 text-muted">Qty : {{ v.part.abc_quantity }} | Revenue : {{ v.part.abc_revenue }}</span>
    												</div>
												</div>
												<input class="form-control" placeholder="Note" v-model="v.note" />
											</div>
										</td>
										<td>
											<input type="number" min="0" step="0.001" class="form-control text-right"
												v-model="v.qty" />
										</td>
										<td align="right">
											<template v-if="v.part">
												<money v-model="v.part.hpp" class="form-control" :disabled="true"></money>
											</template>
										</td>
										<td align="right">
											<template v-if="v.part">
												{{ (v.qty * v.part.hpp) | currency }}
											</template>
										</td>
										<td align="center">
											<a class="btn btn-success btn-sm my-1" v-if="(k + 1) == models.items.length"
												href="javascript:void(0)" @click="addItems">
												<i class="fa fa-plus"></i>
											</a>
											<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)"
												@click="models.items.splice(k, 1)">
												<i class="fa fa-trash"></i>
											</a>
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="6" align="center">
										<a href="javascript:void(0);" @click="addItems" class="btn btn-success btn-sm">
											<i class="fa fa-plus mr-2"></i>
											Part
										</a>
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="models.grand_total">
					<b-col md="2" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="10" class="py-3">
						<template>
							<div v-if="models.supplier_type == 'Temporary Supplier'"
								class="d-flex my-3 align-items-center">
								<label class="w-25 fw-700">Request Amount:</label>
								<money v-model="models.request_amount" class="w-75 form-control"></money>
							</div>
							<div class="d-flex my-3 align-items-center">
								<label class="w-25 fw-700">Note:</label>
								<textarea v-model="models.note" rows="3" class="w-75 form-control"></textarea>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700 m-0">Grand Total:</label>
								<p class="w-75 fw-700 m-0">{{ models.grand_total | currency }}</p>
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
			<PartModal ref="part" @selectPart="selectPart" @openPriceHistory="openPriceHistory" />
			<SupplierModal ref="supplier" @selectSupplier="selectSupplier" />
			<PurchaseOrderFactureItemModal ref="po_facture_item" />
		</div>
	</form>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import PartModal from '@/components/modals/part';
import SupplierModal from '@/components/modals/supplier';
import PurchaseOrderFactureItemModal from '@/components/modals/purchase_order_facture_item';
import moment from 'moment';

export default {
	name: 'FormPurchaseOrder',
	components: {
		ResponseAlert,
		SupplierModal,
		PartModal,
		PurchaseOrderFactureItemModal
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
			},
			models: {
				supplier_type: "Temporary Supplier",
				date: moment().format('YYYY-MM-DD'),
				expired_at: moment().format('YYYY-MM-DD'),
				wo_id: 0,
				so_id: 0,
				supplier_id: "",
				supplier_detail: {},
				grand_total: "",
				submission_amount: "",
				items: [],
				note: ""
			},
			masters: {
				wo: {},
				so: {}
			},
		}
	},
	created() {
		let _ = this
		_.getById();
		_.getWoById();
		_.getSoById();
	},
	methods: {
		getById() {
			const _ = this;
			if (_.$route.params.id) {
				_.$axios.get(`${api.po}/${_.$route.params.id}`)
					.then(res => {
						const { data } = res.data;
						_.models.wo_id = data.wo_id;
						_.models.date = data.date;
						_.models.expired_at = data.expired_at;
						_.models.supplier_type = data.supplier_type;
						_.models.supplier_id = data.supplier_id;
						_.models.supplier_detail = data.supplier_detail;
						_.models.grand_total = data.grand_total;
						_.models.request_amount = data.request_amount;
						_.models.note = data.note;
						_.models.status = data.status;
						data.items.forEach((v) => {
							v.part = v.part_detail;
							delete v.part_detail;
							_.models.items.push(v);
						});
					}).catch(() => _.$router.push({
						name: 'page404'
					}));
			}
		},
		getWoById() {
			const _ = this;
			if (!_.$route.params.id && _.$route.query.wo_id) {
				_.$axios.get(`${api.wo}/${_.$route.query.wo_id}`)
					.then(res => {
						const { data } = res.data;
						_.masters.wo = data;
						_.models.wo_id = data.id;
						_.models.items = [];
						data.parts.forEach((v) => {
							if (v.partman_status === 1 && v.part.stock == 0) {
								v.part_detail.hpp = v.part.hpp;
								v.part = v.part_detail;
								delete v.part_detail;
								_.models.items.push(v);
							}
						});
					});
			}
		},
		getSoById() {
			const _ = this;
			if (!_.$route.params.id && _.$route.query.so_id) {
				_.$axios.get(`${api.sales_order}/${_.$route.query.so_id}`)
					.then(res => {
						const { data } = res.data;
						_.masters.so = data;
						_.models.so_id = data.id;
						_.models.items = [];
						data.items.forEach((v) => {
							//if(v.part.stock == 0){
							v.part_detail.hpp = v.part.hpp;
							v.part = v.part_detail;
							delete v.part_detail;
							_.models.items.push(v);
							//}
						});
					});
			}
		},
		addItems() {
			this.models.items.push({
				part: {},
				part_name: "",
				qty: 1,
				note: '',
				subtotal: ""
			});
		},
		selectSupplier(target, row) {
			const _ = this;
			_.models.supplier_id = row.id;
			_.models.supplier_detail = row;
			_.setExpiredAt();
		},
		// selectPart(target, row) {
		// 	const _ = this;
		// 	_.models.items[target].part = row;
		// },
		async selectPart(target, row) {
        	const _ = this;
        	// Ambil branch_id dari cookie
        	const branchId = this.$cookies.get('branchId');
        	// Request ke backend untuk dapatkan waiting_delivery
        	let waiting_delivery = 0;
        	try {
            	const res = await _.$axios.get(`${api.po}/waiting-delivery`, {
                	params: {
                    	part_id: row.id,
                    	branch_id: branchId
                	}
            	});
            	waiting_delivery = res.data.data.waiting_delivery || 0;
        	} catch (e) {
            	waiting_delivery = 0;
        	}
			// === OPSI A: hpp integer supaya <money> tidak membaca titik desimal sebagai ribuan ===
        	row.hpp = Math.ceil(Number(row.hpp) || 0);
        	row.price = Math.ceil(Number(row.price) || 0);
        	row.price_partshop = Math.ceil(Number(row.price_partshop) || 0);
        	row.price_workshop = Math.ceil(Number(row.price_workshop) || 0);
        	// ==============================================================================
			
        	// Set part dan waiting_delivery ke item
        	_.models.items[target].part = row;
        	_.models.items[target].waiting_delivery = waiting_delivery;
    	},
		calculate() {
			const _ = this;
			_.models.grand_total = 0;
			_.models.items.forEach((v) => {
				if (v.part) {
					_.models.grand_total += Number(v.part.hpp) * Number(v.qty);
				}
			});
		},
		setExpiredAt() {
			const _ = this;
			let top = 0;
			if (_.models.supplier_detail) {
				top = _.models.supplier_detail.top;
			}
			_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
		},
		checkDuplicate() {
			const _ = this;
			let is_duplicate = false;
			let array = [];
			for (let i = 0; i < _.models.items.length; i++) {
				if (array.includes(_.models.items[i].part.id)) {
					is_duplicate = true;
					break;
				}
				array.push(_.models.items[i].part.id);
			}
			return is_duplicate;
		},
		save() {
			const _ = this;
			_.$validator.validate().then(valid => {
				if (valid) {
					if (!_.checkDuplicate()) {
						let request = "";
						if (!_.$route.params.id) {
							_.$axios.post(`${api.po}/check-budget/`, {
								date: this.models.date,
								amount: this.models.grand_total,
								branch_id: this.$cookies.get('branchId')
							}).then((res) => {
								if (res.data.data.result == false) {
									alert("Your budget for this PO has been limited by the budget of the branch")
								}
							});
							request = _.$axios.post(api.po, _.models);
						} else {
							request = _.$axios.post(`${api.po}/${_.$route.params.id}`, _.models);
						}
						request
							.then((resp) => {
								_.$router.push({
									name: "viewPurchaseOrder",
									params: {
										id: resp.data.data.purchase_order.id
									}
								})
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						_.$refs.response.setResponse('Duplicate products items', 'danger')
					}
				} else {
					window.scrollTo(0, 0);
				}
			});
		},
		openPriceHistory(partId) {
			const _ = this;
			_.$refs.po_facture_item.show(partId);
		},
		showPartModal(k) {
			let brand_id = '';
			let model_id = '';
			// Prioritas WO, jika tidak ada cek SO
			if (this.masters.wo && this.masters.wo.vehicle_detail) {
				brand_id = this.masters.wo.vehicle_detail.brand_id || '';
				model_id = this.masters.wo.vehicle_detail.model_id || '';
			} else if (this.masters.so && this.masters.so.vehicle_detail) {
				brand_id = this.masters.so.vehicle_detail.brand_id || '';
				model_id = this.masters.so.vehicle_detail.model_id || '';
			}
			// Jika tidak ada, biarkan kosong
			this.$refs.part.show(k, model_id || '', brand_id || '', true, '', false, [], true);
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
	watch: {
		'models.items': {
			handler() {
				this.calculate()
			},
			deep: true
		},
	}
}
</script>
