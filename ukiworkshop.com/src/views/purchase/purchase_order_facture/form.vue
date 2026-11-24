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
					<b-col md="2" class="py-3 title-section">
						Purchase Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<input type="hidden" v-validate="'required'" v-model="models.purchase_order_id" data-vv-name="Purchase Order"/>
						<div v-if="!$route.params.id" class="text-center">
							<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.purchase_order.show('po_facture')">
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
							</b-col>
							<b-col md="6">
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
				<b-row v-if="models.purchase_order_id" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Purchase Order Receive Information
					</b-col>
					<b-col md="10" class="py-3">
						<input type="hidden" v-validate="'required'" v-model="models.purchase_order_receive_id" data-vv-name="Purchase Order Receive"/>
						<div v-if="!$route.params.id" class="text-center">
							<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.purchase_order_receive.show({ 'status' : 'waiting_facture', purchase_order_id: models.purchase_order_id})">
								<i class="fa fa-search mr-2" />Search Purchase Order Receive
							</a>
						</div>
						<b-row v-if="models.purchase_order_receive.id">
							<b-col md="6">
								<b-form-group label="Purchase Order Receive No">
									{{ models.purchase_order_receive.no }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Date">
									{{ models.purchase_order_receive.date | formatDate }}
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Purchase Order Receive')">
							<p class="text-danger text-center">{{ errors.first('Purchase Order Receive') }}</p>
						</div>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="models.supplier_detail.id">
					<b-col md="2" class="py-3 title-section">
						Supplier Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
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
									<th width="25%">Part</th>
									<th class="text-left" width="15%">Facture No</th>
									<th class="text-center" width="5%">Qty</th>
									<th class="text-right" width="13%">Base Price</th>
									<th class="text-left" width="1%"></th>
									<th class="text-right" width="13%">Sell Price</th>
									<th class="text-center" width="13%">Subtotal</th>
									<th class="text-left" width="15%">For Sell Price</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<tr v-for="(v,k) in models.items" :key="k">
										<td>
											<div v-if="v.part" class="my-1">
												<p class="m-0 fw-700">{{v.part.barcode}}</p>
												<p class="m-0">Name : {{v.part.part_name}}</p>
												<p class="m-0">Sell Price : {{v.last_sell_price | currency}}</p>
												<p class="m-0">Correction Price : {{v.part.correction_price | currency}}</p>
												<p class="m-0">Type Order : {{ v.part.type_order || '-' }}</p>
												<p class="m-0">PO : {{ v.purchase_order ? v.purchase_order.no : '-' }}</p>
												<p v-if="models.purchase_order_detail.supplier_type === 'Goods Supplier'" class="m-0">
													Delivery No : {{ v.delivery_no || '-' }}
												</p>
											</div>
										</td>
										<td>
											<input type="text" required v-model="v.facture_no" class="form-control"/>
										</td>
										<td align="center">
											{{v.qty | decimalCurrency}}
										</td>
										<td align="right">
											<money v-model="v.price" @change.native="changePrice(v)" required class="form-control text-right"/>
										</td>
										<td align="left">
											<i v-if="v.part.id" class="fa fa-tags text-success ml-2" style="cursor:pointer"
     											@click="openPriceHistory(v.part.id)" title="History"></i>
										</td>
										<td align="right">
											<money v-model="v.sell_price" required class="form-control text-right"/>
										</td>
										<td align="center">
											{{(v.qty * v.price) | currency}}
										</td>
										<td align="left">
											<div class="d-flex flex-column" style="font-size: 14px; gap: 0px;">
												<div>
													<input type="radio" :id="'database'+k" value="database" v-model="v.category_type" @change="changeCategory(v)">
													<label :for="'database'+k" style="margin-left: 10px;">Database</label>
												</div>
												<div>
													<input type="radio" :id="'markup'+k" value="markup" v-model="v.category_type" @change="changeCategory(v)">
													<label :for="'markup'+k" style="margin-left: 10px;">Mark Up</label>
												</div>
												<div>
													<input type="radio" :id="'battery'+k" value="battery" v-model="v.category_type" @change="changeCategory(v)">
													<label :for="'battery'+k" style="margin-left: 10px;">Battery</label>
												</div>
												<div>
													<input type="radio" :id="'tire'+k" value="tire" v-model="v.category_type" @change="changeCategory(v)">
													<label :for="'tire'+k" style="margin-left: 10px;">Oil & Tire</label>
												</div>
												<!-- Pesan error jika belum dipilih -->
												<div v-if="v.showCategoryTypeError" class="text-danger" style="font-size:12px;">
													please select one category
												</div>
											</div>
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="8" align="center">
										No part available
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
							<div v-if="models.purchase_order_detail.supplier_type === 'Temporary Supplier'" class="d-flex">
								<label class="w-25 fw-70">Request Amount:</label>
								<p class="w-75">{{models.purchase_order_detail.request_amount | currency}}</p>
							</div>
							<div class="d-flex my-3 align-items-center">
								<label class="w-25 fw-700">Upload File:</label>
								<div class="w-75" v-bind:class="{ 'is-invalid': errors.has('File')}">
									<input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" v-on:change="uploadFile($event)"/>
									<!-- <p v-if="models.file" class="help-text">
										<a :href="models.file" target="_blank">View File</a>
									</p> -->
									<p v-if="models.file_url" class="help-text">
    									<a :href="models.file_url" target="_blank">View File</a>
									</p>
									<input type="hidden" v-model="models.file" v-validate="'required'" data-vv-name="File"/>
									<div v-if="errors.has('File')">
										<p class="text-danger text-center">{{ errors.first('File') }}</p>
									</div>
								</div>
							</div>
							<div class="d-flex my-3 align-items-center">
								<label class="w-25 fw-700">Note:</label>
								<textarea v-model="models.note" rows="3" class="w-75 form-control"></textarea>
							</div>
							<div class="d-flex my-3 align-items-center">
    							<label class="w-25 fw-700">Price Reduction:</label>
    							<input type="number" class="form-control w-75" v-model.number="models.price_reduction" min="0" @input="calculate" />
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700 m-0">Grand Total:</label>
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
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"></i>
								Save
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
			<PurchaseOrderModal ref="purchase_order" @selectPurchaseOrder="selectPurchaseOrder"/>
			<PurchaseOrderReceiveModal ref="purchase_order_receive" @selectPurchaseOrderReceive="selectPurchaseOrderReceive"/>
			<PurchaseOrderFactureItemModal ref="po_facture_item" />
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PurchaseOrderModal from '@/components/modals/purchase_order';
	import PurchaseOrderReceiveModal from '@/components/modals/purchase_order_receive';
	import PurchaseOrderFactureItemModal from '@/components/modals/purchase_order_facture_item';
	import moment from 'moment';
	import { sellPriceFormat} from '@/utils/helpers.js';

	export default {
		name: 'FormPurchaseOrderFacture',
		components: {
			ResponseAlert,
			PurchaseOrderModal,
			PurchaseOrderReceiveModal,
			PurchaseOrderFactureItemModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					purchase_order_id: "",
					purchase_order_detail: {},
					purchase_order_receive_id: "",
					purchase_order_receive: {},
					supplier_id: "",
					supplier_detail: {},
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().add(60, 'days').format('YYYY-MM-DD'),
					items: [],
					note: "",
					file: "",
					price_reduction: 0, // untuk samakan facture dengan purchase order
					grant_total: 0,
					sub_total: 0,
				},
				masters: {
					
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
					_.$axios.get(`${api.po_facture}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.purchase_order_id = data.purchase_order_id;
							_.models.purchase_order_receive_id = data.purchase_order_receive_id;
							_.models.purchase_order_detail = data.purchase_order;
							_.models.purchase_order_receive = data.purchase_order_receive;
							_.models.date = data.date;
							_.models.expired_at = data.expired_at;
							_.models.supplier_id = data.supplier_id;
							_.models.supplier_detail = data.supplier_detail;
							_.models.grand_total = data.grand_total;
							_.models.note = data.note;
							_.models.file = data.file;
							_.models.status = data.status;
							_.models.price_reduction = data.price_reduction;
							data.items.forEach((v) => {
    							if (typeof v.part_detail === 'string') {
        							try {
            							v.part = JSON.parse(v.part_detail);
        							} catch {
            							v.part = {};
        							}
    							} else {
        							v.part = v.part_detail;
    							}
    							delete v.part_detail;

								// === OPSI A: HARGA INTEGER RUPIAH ===
    							// Base price mengikuti toInteger() di backend
    							v.price = Math.trunc(Number(v.price) || 0);
    							// Sell price mengikuti ceil() di backend
    							v.sell_price = Math.ceil(Number(v.sell_price) || 0);
    							// ==================================
								
    							v.category_type = 'default';
    							v.purchase_order = _.models.purchase_order_detail || {};

    							// Tambahkan ini:
    							v.last_sell_price = v.sell_price; // atau fallback ke v.part.price jika perlu
								// Ambil delivery_no dari purchase_order_receive.items
    							let deliveryNo = null;
    							if (_.models.purchase_order_receive && _.models.purchase_order_receive.items) {
        							// Cari berdasarkan part_id (atau purchase_order_items_id jika lebih spesifik)
        							const found = _.models.purchase_order_receive.items.find(
            							item => String(item.part_id) === String(v.part.id)
        							);
        							if (found) {
            							deliveryNo = found.delivery_no || null;
        							}
    							}
    							v.delivery_no = deliveryNo;

    							_.models.items.push(v);
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			selectPurchaseOrder(row){
				const _ = this;
				_.models.purchase_order_id = row.id;
				_.models.purchase_order_detail = row;
				_.models.supplier_id = row.supplier_id;
				_.models.supplier_detail = row.supplier_detail;
				_.models.purchase_order_receive_id = "";
				_.models.purchase_order_receive = {};
				_.models.items = [];
				_.setExpiredAt();
			},
			selectPurchaseOrderReceive(row){
				const _ = this;
				_.models.purchase_order_receive_id = row.id;
				_.models.purchase_order_receive = row;
				_.models.items = [];
				row.items.forEach((v) => {
					v.facture_no = "";
					v.part = v.part_detail;
					// v.price = Number(v.price)
					// v.sell_price= v.last_sell_price;
					// v.correction_price = v.part_detail && v.part_detail.correction_price ? v.part_detail.correction_price : 0;
					
					// === OPSI A: HARGA INTEGER RUPIAH ===
					// Base price: truncate, sama dengan toInteger() di backend
					v.price = Math.trunc(Number(v.price) || 0);

					// Sell price: ceil, sama dengan ceil() di backend
					v.sell_price = Math.ceil(Number(v.last_sell_price) || 0);
					v.last_sell_price = v.sell_price;

					v.correction_price = v.part_detail && v.part_detail.correction_price
						? Math.ceil(Number(v.part_detail.correction_price) || 0)
						: 0;
					// ==========================================
					
					delete v.part_detail;
					_.models.items.push(v);
				});
				_.calculate();
			},
			uploadFile(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

				// Tambahkan menu dan branch_id
    			_.FormData.append('menu', 'purchase_order_facture');
    			_.FormData.append('branch_id', this.$cookies.get('branchId'));
	
				if (_.models.file) {
        			// Ambil nama file lama dari URL
        			const oldFileName = _.models.file.replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
    			}
				_.$axios.post(`upload`, _.FormData)
				.then((resp) => {
					_.models.file = resp.data.data.file;
					_.models.file_url = resp.data.data.url;
				});
            },
			calculate() {
				const _ = this;
				_.models.grand_total = 0;
				_.models.items.forEach((v) => {
					if (v.part) {
						const totalWithoutDiscount = Number(v.price) * Number(v.qty);
						const discountAmount = (v.discount ? totalWithoutDiscount * (v.discount.value / 100) : 0);
						const totalWithDiscount = totalWithoutDiscount - discountAmount;

						_.models.grand_total += totalWithDiscount;
					}
				});
				// Kurangi dengan price_reduction
    			_.models.grand_total = _.models.grand_total - Number(_.models.price_reduction || 0);
    			if (_.models.grand_total < 0) _.models.grand_total = 0;
			},
			changeCategory(v) {
    			// Panggil fungsi changePrice untuk menghitung ulang harga jual
    			this.changePrice(v);
  			},
			changePrice(v) {
    			let persen = 0;

    			// Mengecek kategori item dan menentukan markup
    			if (v.category_type === 'battery') {
        			persen = 0.11; // 11% markup untuk battery
    			} else if (v.category_type === 'tire') {
        			persen = 0.15; // 15% markup untuk tire
    			} else if (v.category_type === 'markup') {
        			// Jika kategori default, gunakan fungsi sellPriceFormat untuk markup
        			persen = sellPriceFormat(v.price);
    			} else if (v.category_type === 'database') {
        			// v.sell_price = v.last_sell_price;
					v.sell_price = Math.ceil(Number(v.last_sell_price) || 0);
					return; // langsung keluar, karena tidak butuh perhitungan lebih lanjut
				} else {
					// Jika belum pilih kategori, anggap default (markup)
					persen = sellPriceFormat(v.price);
				}

				// v.sell_price = v.price + (v.price * persen);

				// Base price tetap integer
				v.price = Math.trunc(Number(v.price) || 0);

				// Sell price dibulatkan ke atas supaya tidak ada desimal
				v.sell_price = Math.ceil(
					(Number(v.price) || 0) + ((Number(v.price) || 0) * persen)
				);
			},
			setExpiredAt(){
				const _ = this;
				let top = 0;
				if(_.models.supplier_detail){
					top = _.models.supplier_detail.top;
				}
				_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						
						// === PASTIKAN SEMUA HARGA INTEGER SEBELUM DIKIRIM ===
						_.models.items.forEach((item) => {
							item.price = Math.trunc(Number(item.price) || 0);
							item.sell_price = Math.ceil(Number(item.sell_price) || 0);
						});
						_.calculate();
						// ==================================================

						// CEK radio button wajib pilih
						let categoryError = false;
						_.models.items.forEach((item) => {
							if (!item.category_type) {
								categoryError = true;
								item.showCategoryTypeError = true;
							} else {
								item.showCategoryTypeError = false;
							}
						});
						if (categoryError) {
							_.$refs.response.setResponse('Select one category in each For Sell Price row.', 'danger');
							return;
						}

						// CEK base price tidak boleh 0
            			let hasBasePriceZero = false;
            			let zeroParts = [];
            			_.models.items.forEach((item) => {
                			if (Number(item.price) === 0) {
                    			hasBasePriceZero = true;
                    			const partCode = item.part && item.part.barcode ? item.part.barcode : '(code not found)';
                    			zeroParts.push(partCode);
                			}
            			});
            			if (hasBasePriceZero) {
                			_.$refs.response.setResponse(
                    			`Base price cannot be 0 for parts : ${zeroParts.join(', ')}`,
                    			'danger'
                			);
                			return;
            			}

						// CEK apakah ada sell price < base price
						let hasError = false;
						_.models.items.forEach((item, i) => {
							if (Number(item.sell_price) <= Number(item.price)) {
								hasError = true;
								const partCode = item.part && item.part.barcode ? item.part.barcode : '(code not found)';
								_.$refs.response.setResponse(
									`Sell price ${partCode} cannot be lower than base price.`,
									'danger'
								);
							}
						});
						if (hasError) {
							return; // Hentikan proses simpan
						}

						// CEK jika ada base_price > correction_price
						let hasCorrectionIssue = false;
						let warningParts = [];
						_.models.items.forEach(item => {
							if (Number(item.price) > Number(item.correction_price)) {
								hasCorrectionIssue = true;
								const partCode = item.part && item.part.barcode ? item.part.barcode : '(code not found)';
								warningParts.push(partCode);
							}
						});

						const requestSave = () => {
							let request = "";
							if (!_.$route.params.id) {
								request = _.$axios.post(api.po_facture, _.models);
							} else {
								request = _.$axios.post(`${api.po_facture}/${_.$route.params.id}`, _.models);
							}
							request
								.then((resp) => {
									_.$router.push({
										name: "viewPurchaseOrderFacture",
										params: {
											id: resp.data.data.purchase_order_facture.id
										}
									});
								})
								.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
						};

						if (hasCorrectionIssue) {
							const message = `
								<div style="text-align: center;">
									Please contact the supplier and management !!!
								</div>
								<div style="text-align: left; margin-top: 20px;">
    								${warningParts.map(code => `• ${code} <br>Base price is more expensive than before.`).join('<br><br>')}
  								</div>
								<div style="text-align: center; margin-top: 20px;">
								Are you sure want to save this data?
								</div>
							`;
							_.$dialog.confirm(message, {
								okText: "Yes",
								cancelText: "No",
								html: true
							}).then(() => {
								requestSave(); // lanjut simpan setelah konfirmasi
							});
						} else {
							requestSave(); // langsung simpan jika tidak ada issue
						}
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			openPriceHistory(partId) {
  				this.$refs.po_facture_item.show(partId);
			},
		},
		watch:{
			'models.items': {
				handler(){
					this.calculate()
				},
				deep: true
			},
		}
	}
</script>
