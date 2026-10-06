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
									<input type="date" v-model="models.date" @change="setExpiredAt" required data-vv-name="Date"/>
								</div>
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Due Date</p>
									<input type="date" v-model="models.expired_at" required data-vv-name="Due Date"/>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Sales Order Information
					</b-col>
					<b-col md="9" class="py-3">
						<input type="hidden" v-validate="'required'" v-model="models.sales_order_id" data-vv-name="Sales Order"/>
						<div v-if="!$route.params.id" class="text-center">
							<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.sales_order.show()">
								<i class="fa fa-search mr-2" />Search Sales Order
							</a>
						</div>
						<b-row v-if="models.sales_order_detail.id">
							<b-col md="6">
								<b-form-group label="Sales Order No">
									{{ models.sales_order_detail.sales_number }}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.sales_order_detail.date | formatDate }}
								</b-form-group>
								<b-form-group>
            						<span v-if="models.sales_order_detail.consignment" class="badge badge-success">Consignment</span>
        						</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Note">
									{{ models.sales_order_detail.note}}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.sales_order_detail.status_display}}
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Sales Order')">
							<p class="text-danger text-center">{{ errors.first('Sales Order') }}</p>
						</div>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="models.customer_detail.id">
					<b-col md="3" class="py-3 title-section">
						Customer Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="12">
								<b-form-group label="Customer">
									<div class="form-group-border p-2">
										<div class="text-center">
											<input type="hidden" v-validate="'required'" v-model="models.sales_order_detail.customer_id" data-vv-name="Customer">
											<a href="javascript:void(0)" v-if="!models.sales_order_detail.customer_id" class="btn btn-default btn-sm w-100" @click="$refs.customer_modal.show('customer_id')">
												<i class="fa fa-search mr-2" /> Search Customer
											</a>
										</div>
										<b-form-group class="mt-2" v-if="models.customer_detail.id">
											<b>Name</b> : {{ models.customer_detail.name }} <br>
											<p class="m-0" v-if="models.customer_detail">
												<b>Address</b> : 
												{{ models.customer_detail.address }}<br>
												<template v-if="models.customer_detail.city && models.customer_detail.province">
													{{ models.customer_detail.city.name }} {{ models.customer_detail.province.name }}
												</template>
											</p>
											<p class="m-0" v-if="models.customer_detail"><b>Phone</b> : {{ models.customer_detail.phone }}</p>
										</b-form-group>
									</div>
								</b-form-group>
								<div v-if="errors.has('customer_id')">
									<p class="text-danger text-center">{{ errors.first('customer_id') }}</p>
								</div>
							</b-col>
						</b-row>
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
									<th width="30%">Part</th>
									<th class="text-right" width="8%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-left" width="1%"></th>
									<th class="text-right" width="20%">Discount</th>
									<th class="text-right" width="15%">Subtotal</th>
									<th width="5%"></th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<tr v-for="(v,k) in models.items" :key="k">
										<td>
											<div v-if="v.part" class="my-1">
												<p class="m-0 fw-700">{{v.part.barcode}}</p>
												<p class="m-0">Name : {{v.part.part_name}}</p>
											</div>
										</td>
										<!-- <td align="right">
											{{v.qty | decimalCurrency}}
										</td> -->
										<td align="right">
        									<input
          										type="number"
          										min="0.01"
  												step="any"
          										:max="v.max_qty"
          										class="form-control text-right"
          										v-model.number="v.qty"
          										@change="validateQty(k)"
        									/>
      									</td>
										<td align="right">
											<money v-model="v.price" required class="form-control text-right"/>
										</td>
										<td align="left">
											<i v-if="v.part.id" class="fa fa-tags text-success ml-2" style="cursor:pointer"
     											@click="openPriceHistory(v.part.id)" title="History"></i>
										</td>
										<td align="right">
											<div class="input-group">
												<money
            										readonly
            										class="form-control text-right"
            										v-model="v.discount"
        										/>
												<div class="input-group-prepend">
													<!-- <span
                										v-if="v.discount === 0"
                										class="input-group-text"
                										:style="models.customer_detail.customer_type && [5,6].includes(models.customer_detail.customer_type.id) ? 'pointer-events:none;opacity:0.5;' : ''"
                										@click="!([5,6].includes(models.customer_detail.customer_type.id)) && $refs.discount_modal.show({models: 'parts', key: k}, {type: 'Part', customer_type_id: models.customer_type_id})"
            										>
                										<i class="fa fa-search"></i>
            										</span>
            										<span
                										v-else
                										class="input-group-text"
                										:style="models.customer_detail.customer_type && [5,6].includes(models.customer_detail.customer_type.id) ? 'pointer-events:none;opacity:0.5;' : ''"
                										@click="!([5,6].includes(models.customer_detail.customer_type.id)) && removeDiscount(k)"
            										>
                										<i class="fa fa-close"></i>
            										</span> -->
													<!-- <span v-if="v.discount === 0" class="input-group-text" @click="$refs.discount_modal.show({models: 'parts', key: k}, {type: 'Part', customer_type_id: models.customer_type_id, selectedPartId: v.part_id})">
														<i class="fa fa-search"></i>
													</span> -->
													<span v-if="v.discount === 0" class="input-group-text" @click="openDiscountModal(k)">
        												<i class="fa fa-search"></i>
        												<span
          													v-if="discountMap.parts.includes(v.part_id)"
          													class="circle green"
          													style="width:8px;height:8px;display:inline-block;"
        												></span>
      												</span>
													<span v-else class="input-group-text" @click="removeDiscount(k)">
														<i class="fa fa-close"></i>
													</span>
												</div>
											</div>
										</td>
										<td align="right">
											{{ ((v.qty * v.price) - v.discount) | currency }}
										</td>
										<td align="center">
        									<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="removeItem(k)">
          										<i class="fa fa-trash"></i>
        									</a>
      									</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="7" align="center">
										No part available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="models.grand_total">
					<b-col md="3" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="9" class="py-3">
						<template>
							<!-- <div class="d-flex my-3 align-items-center">
								<label class="w-25 fw-700">Check Limit:</label>
								<p class="w-75 fw-700 m-0 d-flex align-items-center">
									<input type="checkbox" class="mr-1" :true-value="true" :false-value="false" v-model="models.check_limit"/>
								</p>
							</div> -->
							<div class="d-flex my-3 align-items-center" v-if="showForceLimitToggle">
    							<p class="w-75 fw-700 m-0 d-flex align-items-center">
        							<b-form-checkbox v-model="models.force_limit" switch size="sm">
            							Force Credit Limit
        							</b-form-checkbox>
    							</p>
							</div>
							<div class="d-flex my-3" v-if="branchLimits.length > 0">
    							<div class="w-100">
        							<div class="alert alert-danger p-2 mb-2 text-left">
            							<b>This customer has reached the credit limit at another branch.</b>
            							<ul class="mb-0 pl-3">
                							<li v-for="b in branchLimits" :key="b.branch_id">
                    							{{ b.branch_name }} : {{ b.debit | currency }}
                							</li>
            							</ul>
        							</div>
    							</div>
							</div>
							<div class="d-flex my-3 align-items-center">
								<label class="w-25 fw-700">Note:</label>
								<textarea v-model="models.note" rows="3" class="w-75 form-control"></textarea>
							</div>
							<div class="d-flex">
								<label class="w-25 ">Subtotal:</label>
								<p class="w-75 ">{{models.subtotal | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 ">Discount:</label>
								<p class="w-75 ">{{models.discount | currency}}</p>
							</div>
							<div class="d-flex my-3">
    							<label class="w-25 fw-700 m-0">Voucher:</label>
    							<div class="w-75 fw-700 m-0">
        							<div class="input-group mb-3">
            							<money readonly v-model="models.voucher_discount" class="form-control"/>
            							<div class="input-group-prepend">
                							<span v-if="models.voucher_discount === 0" class="input-group-text" @click="$refs.discount_modal.show({models: 'voucher_discount'}, {type: 'Voucher'})">
                    							<i class="fa fa-search"></i>
                							</span>
                							<span v-else class="input-group-text" @click="removeDiscount('voucher_discount')">
                    							<i class="fa fa-close"></i>
                							</span>
            							</div>
        							</div>
    							</div>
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
						<div>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"></i>
								Save
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
			<SalesOrderModal ref="sales_order" @selectSalesOrder="selectSalesOrder"/>
			<DiscountModal ref="discount_modal" @selectDiscount="selectDiscount"/>
			<SalesOrderFactureItemModal ref="so_facture_item"/>
		</div>
	</form>
</template>
<style scoped>
.circle.green {
    background: #05ae3a;
    border-radius: 50%;
}
</style>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import SalesOrderModal from '@/components/modals/sales_order';
	import DiscountModal from '@/components/modals/discount';
	import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';
	import moment from 'moment';

	export default {
		name: 'FormSalesOrderFacture',
		components: {
			ResponseAlert,
			SalesOrderModal,
			DiscountModal,
			SalesOrderFactureItemModal
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					sales_order_id: "",
					sales_order_detail: {},
					customer_id: "",
					customer_detail: {},
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().format('YYYY-MM-DD'),
					items: [],
					note:"",
					check_limit: true,
					force_limit: false,
					status:"waiting_payment",
					discount: 0,
					voucher_discount: 0,
					subtotal: 0,
					grand_total: 0,
				},
				masters: {

				},
				discountMap: {
      				parts: [],
    			},
				showForceLimitToggle: false,
				branchLimits: [],
			}
		},
		created() {
			let _ = this
			_.getById();
			_.fetchDiscountMap();
		},
		methods: {
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.sales_order_facture}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				const { data } = res.data;
			// 				_.models.sales_order_id = data.sales_order_id;
			// 				_.models.sales_order_detail = data.sales_order;
			// 				_.models.date = data.date;
			// 				_.models.expired_at = data.expired_at;
			// 				_.models.customer_id = data.customer_id;
			// 				_.models.customer_detail = data.customer_detail;
			// 				_.models.subtotal = data.subtotal;
			// 				_.models.discount = data.discount;
			// 				_.models.grand_total = data.grand_total;
			// 				_.models.note = data.note;
			// 				_.models.status = data.status;
			// 				data.items.forEach((v) => {
			// 					v.part = v.part_detail;
			// 					delete v.part_detail;
			// 					_.models.items.push(v);
			// 				});
			// 				_.fetchDiscountMap();

			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.sales_order_facture}/${_.$route.params.id}`);
            			const { data } = res.data;
            			_.models.sales_order_id = data.sales_order_id;
            			_.models.sales_order_detail = data.sales_order;
            			_.models.date = data.date;
            			_.models.expired_at = data.expired_at;
            			_.models.customer_id = data.customer_id;
            			_.models.customer_detail = data.customer_detail;
            			_.models.subtotal = data.subtotal;
            			_.models.discount = data.discount;
						_.models.voucher_discount = data.voucher_discount || 0;
            			_.models.grand_total = data.grand_total;
            			_.models.note = data.note;
            			_.models.status = data.status;
            			_.models.items = [];
            			data.items.forEach((v) => {
                			v.part = v.part_detail;
                			delete v.part_detail;
                			_.models.items.push(v);
            			});

            			// Ambil info hutang cabang lain
            			if (_.models.customer_detail && _.models.sales_order_detail && _.models.sales_order_detail.branch_id) {
                			const customerId = _.models.customer_detail.id;
                			const branchId = _.models.sales_order_detail.branch_id;
                			try {
                    			const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
                    			_.branchLimits = resCredit.data.data.branch_limits || [];
                			} catch (e) {
                    			_.branchLimits = [];
                			}
            			}

            			_.fetchDiscountMap();
        			} catch (e) {
            			_.$router.push({ name: 'page404' });
        			}
    			}
			},
			async selectSalesOrder(row){
    			const _ = this;
    			_.models.sales_order_id = row.id;
    			_.models.sales_order_detail = row;
    			_.models.customer_detail = row.customer_detail;
    			_.models.customer_id = row.customer_detail.id;
    			_.models.subtotal = row.subtotal;
    			_.models.discount = row.discount;
				_.models.voucher_discount = 0;
    			_.models.grand_total = row.grand_total;
    			// _.models.items = [];
    			// row.items.forEach((v) => {
        		// 	v.part = v.part_detail;
        		// 	v.qty = Number(v.qty);
        		// 	v.price = Number(v.price);
        		// 	v.discount = Number(v.discount);
        		// 	delete v.part_detail;
        		// 	_.models.items.push(v);
    			// });

				// Ambil data sisa qty dari backend
				_.models.items = [];
  				const res = await this.$axios.get(`/sales-order/${row.id}/available-items`);
  				const availableItems = res.data.data; // [{ part_id, part_detail, price, qty, max_qty, ... }]

  				availableItems.forEach((v) => {
    				_.models.items.push({
      					...v,
      					qty: v.max_qty, // default: isi dengan sisa qty
      					discount: 0,
      					discount_detail: {},
    				});
  				});

    			// Ambil info hutang cabang lain
    			const customerId = row.customer_detail.id;
    			const branchId = row.branch_id;
    			try {
        			const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
        			_.branchLimits = resCredit.data.data.branch_limits || [];
    			} catch (e) {
        			_.branchLimits = [];
    			}

    			_.setExpiredAt();
    			_.fetchDiscountMap();
			},
			// selectDiscount(target, row){
			// 	const _ = this;
			// 	const max_discount_percent = Number(_.models.items[target.key].part.maximum_discount);
			// 	const price = _.models.items[target.key].part.price;
			// 	const discount = row.discount_type === 'percent' ? Number(row.value) / 100 * (_.models.items[target.key].price * _.models.items[target.key].qty) : row.value;
			// 	const max_discount = row.discount_type === 'percent' ? max_discount_percent : max_discount_percent / 100 * price;
			// 	if(max_discount >= Number(row.value) || max_discount == 0){
			// 		_.models.items[target.key].discount = discount;
			// 		_.models.items[target.key].discount_detail = row;
			// 		_.models.items[target.key].discount_id = row.id; // <-- TAMBAHKAN INI
			// 	} else {
			// 		alert("Discount is more than maximal discount of sparepart");
			// 	}
			// },
			selectDiscount(target, row){
    			const _ = this;

    			if (target.models === 'parts') {
        			const max_discount_percent = Number(_.models.items[target.key].part.maximum_discount);
			        const price = _.models.items[target.key].part.price;
        			const baseAmount = Number(_.models.items[target.key].price) * Number(_.models.items[target.key].qty);

        			const discount = row.discount_type === 'percent'
            			? Math.round(Number(row.value) / 100 * baseAmount)
            			: Number(row.value);

        			const max_discount = row.discount_type === 'percent'
            			? max_discount_percent
            			: max_discount_percent / 100 * price;

        			if(max_discount >= Number(row.value) || max_discount == 0){
            			_.models.items[target.key].discount = discount;
            			_.models.items[target.key].discount_detail = row;
            			_.models.items[target.key].discount_id = row.id;
            			_.calculate();
        			} else {
            			alert("Discount is more than maximal discount of sparepart");
        			}
        			return;
    			}

    			if (target.models === 'voucher_discount') {
        			_.models.voucher_discount = row.discount_type === 'percent'
            			? Math.round(Number(row.value) / 100 * Number(_.models.subtotal))
            			: Number(row.value);
        			_.calculate();
    			}
			},
			removeDiscount(key){
				const _ = this;

				if (key === 'voucher_discount') {
        			_.models.voucher_discount = 0;
        			_.calculate();
        			return;
    			}

				_.models.items[key].discount = 0;
				_.models.items[key].discount_detail = {};
				_.models.items[key].discount_id = null; // <-- TAMBAHKAN INI
				_.calculate();
			},
			// calculate(){
			// 	const _ = this;
			// 	_.models.subtotal = 0;
			// 	_.models.discount = 0;
			// 	_.models.grand_total = 0;
			// 	_.models.items.forEach((v) => {
			// 		_.models.subtotal += (Number(v.price) * Number(v.qty));
			// 		_.models.discount += v.discount;
			// 	});
			// 	_.models.grand_total = _.models.subtotal - _.models.discount;
			// },
			calculate(){
    			const _ = this;
    			_.models.subtotal = 0;
    			_.models.discount = 0;
    			_.models.grand_total = 0;

    			_.models.items.forEach((v) => {
        			_.models.subtotal += (Number(v.price) * Number(v.qty));
        			_.models.discount += Number(v.discount || 0);
    			});

    			_.models.grand_total = _.models.subtotal - _.models.discount - Number(_.models.voucher_discount || 0);
			},
			setExpiredAt(){
				const _ = this;
				let top = 0;
				if(_.models.customer_detail){
					top = _.models.customer_detail.customer_type ?  _.models.customer_detail.customer_type.top : 0;
				}
				_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {

						// --- VALIDASI HARGA PART ---
            			let priceError = "";
            			_.models.items.forEach((v, idx) => {
                			if (v.part && v.price !== undefined && v.discount !== undefined && v.qty > 0) {
                    			const sellPrice = Number(v.part.price);
                    			const maxDiscount = Number(v.part.maximum_discount);
                    			const minPrice = sellPrice - (sellPrice * maxDiscount / 100);
                    			const userPrice = Number(v.price) - (Number(v.discount) / Number(v.qty));
                    			if (userPrice < minPrice) {
                        			priceError = `${v.part.code} hit the minimum price.`;
                    			}
                			}
            			});
            			if (priceError) {
                			_.$refs.response.setResponse(priceError, 'danger');
                			window.scrollTo(0, 0);
                			return;
            			}
						
						_.models.check_limit = !_.models.force_limit;

						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.sales_order_facture, _.models);
						} else {
							request = _.$axios.post(`${api.sales_order_facture}/${_.$route.params.id}`, _.models);
						}
						request
							.then((resp) => {
								_.showForceLimitToggle = false;
								_.$router.push({
									name: "viewSalesOrderFacture",
									params: {
										id: resp.data.data.id
									}
								})
							})
							.catch(error => {
    							// cek error dari backend
    							var msg = (error.response && error.response.data && error.response.data.message) ? error.response.data.message : "";
    							_.$refs.response.setResponse(msg, 'danger');
    							// tampilkan toggle hanya jika error limit
    							if (msg.toLowerCase().includes('credit limit')) {
        							_.showForceLimitToggle = true;
    							}
    							window.scrollTo(0, 0);
							});
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			openDiscountModal(key) {
    			const part = this.models.items[key];
    			this.$refs.discount_modal.show(
      				{ models: 'parts', key },
      				{
        				type: 'Part',
        				customer_type_id: this.models.customer_detail.customer_type_id,
        				selectedPartId: part.part_id,
        				key: part.part.barcode || part.part.part_name // auto isi search
      				}
    			);
 	 		},
  			async fetchDiscountMap() {
    			const partIds = this.models.items.map(p => p.part_id);
    			const customerTypeId = this.models.customer_detail.customer_type_id;
    			let partDiscounts = [];
    			if (partIds.length) {
      				const res = await this.$axios.get(`${api.discount}?type=Part&part_ids=${partIds.join(',')}&active_period=true`);
      				partDiscounts = res.data.data.data || [];
    			}
    			// Filter diskon sesuai customer_type_id
    			const filterByCustomerType = d =>
      				d.customer_type_id == customerTypeId || d.customer_type_id === 'all';
    			this.discountMap.parts = [];
    			partDiscounts.filter(filterByCustomerType).forEach(d => {
      				d.parts.forEach(p => {
        				if (!this.discountMap.parts.includes(p.part_id)) {
          					this.discountMap.parts.push(p.part_id);
        				}
      				});
    			});
  			},
			removeItem(idx) {
    			this.models.items.splice(idx, 1);
  			},
  			validateQty(idx) {
    			const item = this.models.items[idx];
    			if (item.qty > item.max_qty) {
      				item.qty = item.max_qty;
      				this.$refs.response.setResponse(
    					`Quantity must not exceed the remaining amount of SO (${item.max_qty})`,
    					'danger'
      				);
				}
    			if (item.qty < 1) {
      				item.qty = 1;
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
		},
		watch:{
    		'models.items': {
        		handler(){
            		// Update diskon jika type percent
            		this.models.items.forEach((v, k) => {
                		if (v.discount_detail && v.discount_detail.discount_type === 'percent') {
    						const percent = Number(v.discount_detail.value) / 100;
    						v.discount = Math.round(percent * Number(v.price) * Number(v.qty));
						}
            		});
            		this.calculate();
        		},
        		deep: true
    		},
			'models.voucher_discount': {
        		handler(){
            		this.calculate();
        		}
    		}
		},
	}
</script>
