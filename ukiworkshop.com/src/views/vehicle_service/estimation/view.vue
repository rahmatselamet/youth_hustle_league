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
									<p class="input-title">Estimation Date</p>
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
					<b-col md="3" class="py-3 title-section">
						Estimation Detail
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Type">
									{{models.type}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Estimator" v-if="models.created_by">
									{{models.created_by.name}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Vehicle Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row v-if="models.vehicle_detail">
							<b-col md="4">
								<b-form-group label="Vehicle Number">
									{{ models.vehicle_detail.vehicle_number }}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail.brand_detail" label="Manufacturer">
									{{ models.vehicle_detail.brand_detail.name }}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail.type_detail" label="Type">
									{{ models.vehicle_detail.type_detail.name }}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail.model_detail" label="Model">
									{{ models.vehicle_detail.model_detail.model }}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail.model_detail" label="CC">
									{{ models.vehicle_detail.model_detail.cc }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group v-if="models.vehicle_detail.model_detail" label="Cylinder">
									{{ models.vehicle_detail.model_detail.cylinder }}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail" label="Year">
									{{ models.vehicle_detail.year_production }}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail.color_detail" label="Color">
									{{ models.vehicle_detail.color_detail.name }}
								</b-form-group>
								<b-form-group label="Chassis Number">
									{{ models.vehicle_detail.chassis_number }}
								</b-form-group>
								<b-form-group label="Engine Number">
									{{ models.vehicle_detail.engine_number }}
								</b-form-group>
								<b-form-group label="Date Vehicle Registration">
									{{ models.vehicle_detail.stnk_date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Transmission">
									{{ models.vehicle_detail.transmission }}
								</b-form-group>
								<b-form-group label="Current Odometer">
									{{models.odometer_in | currency}}
								</b-form-group>
								<b-form-group label="Date of Receive Car">
									{{models.submission_date | formatDate}}
								</b-form-group>
								<b-form-group v-if="models.vehicle_detail.model_detail" label="Image Model">
									<b-img class="img-transparant" v-if="models.vehicle_detail.model_detail.image" :src="models.vehicle_detail.model_detail.image" thumbnail/>
								</b-form-group>
							</b-col>
						</b-row>
						<footer class="d-flex justify-content-end">
                            <b-button class="badge badge-success" size="sm" variant="success" @click="openVehicleHistoryModal">
                                <i class="fa fa-history mr-2"></i>
								History
                            </b-button>
                        </footer>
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
								<b-form-group label="Phone">
									{{ models.customer_detail.phone }}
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
					<b-col md="3" class="py-3 title-section">
						Issue Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="12">
								<table class="table b-table table-striped">
									<thead>
										<tr>
											<th width="75%">Issue</th>
											<th width="25%">Status</th>
										</tr>
									</thead>
									<tbody>
										<template v-if="models.complaints.length > 0">
											<tr v-for="(v,k) in models.complaints" :key="k">
												<td>
													{{v.complaint}}
												</td>
												<td>
													{{ v.status }}
												</td>
											</tr>
										</template>
										<tr v-else>
											<td colspan="2" align="center">
												No Data Available
											</td>
										</tr>
									</tbody>
								</table>
							</b-col>
							<b-col md="12">
								<b-form-group label="Instruction">
									{{models.instruction || "-"}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Service Information
					</b-col>
					<b-col md="9" class="py-3">
						<table class="table b-table table-striped">
							<thead>
								<tr>
									<th width="50%">Service</th>
									<th width="30%">Price</th>
									<th width="20%">Reason</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.services.length > 0">
									<tr v-for="(v,k) in models.services" :key="k">
										<td>
											<template v-if="v.service_detail">
												<p class="m-0 fw-700">{{ v.service_detail.code }}</p>
												<p class="m-0 fw-500">{{ v.service_detail.service_name }}</p>
												<div style="font-size:10px;color:#888;">
													{{v.service_detail.other_name}}
												</div>
												Time Service: <b>{{ v.service_detail.service_time }} Hours</b><br>
												{{v.service_detail.other_information}}
											</template>
										</td>
										<td>
											{{ v.service_price | currency}}
											<span>
    											<template v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= v.service_detail.price)">
      												<div
        												v-for="(d, i) in v.discounts"
        												:key="i"
        												class="text-success"
        												style="font-size:12px;"
      												>
        												<template v-if="d.discount_type === 'percent'">
          													{{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> |
          													Final Price : {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
        												</template>
        												<template v-else-if="d.discount_type === 'nominal'">
          													<i class="fa fa-money mr-1"></i> {{ d.value | currency }} |
          													Final Price : {{ (v.service_price - d.value) | currency }}
        												</template>
        												<template v-else>
          													{{ d.value }}
        												</template>
														<template v-if="d.terms_cond">
  															<div class="text-muted" style="font-size:11px;">
    															<b>Terms:</b> {{ d.terms_cond }}
  															</div>
														</template>
      												</div>
    											</template>
  											</span>
										</td>
										<td>
											{{ v.note || "-" }}
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="3" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row v-if="customerDeposits.length > 0" class="row-section mx-0">
    				<b-col md="3" class="py-3 title-section">
        				Customer Order Part
    				</b-col>
    				<b-col md="9" class="py-3">
        				<b-card>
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
        				</b-card>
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
									<th width="35%">Part</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-right" width="15%">Total</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.parts.length > 0">
									<tr v-for="(v,k) in models.parts" :key="k">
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
											<template v-if="v.part_detail">
												{{ v.price | currency }}
											</template>
										</td>
										<td align="right">
											{{ (v.qty * v.price) | currency }}
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="4" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="9" class="py-3">
						<template v-if="models.grand_total || models.estimation_time">
							<div class="d-flex">
								<label class="w-25 fw-700">Estimation Time:</label>
								<p class="w-75">{{models.estimation_time}} Hour</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Estimation Cost:</label>
								<p class="w-75">{{models.estimation_cost | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Total Service:</label>
								<p class="w-75 fw-700">{{models.total_service | currency}}</p>
							</div>
							<template>
								<div v-if="hasAnyServiceDiscount">
  									<div
    									v-for="(opt, idx) in serviceDiscountOptions"
										:key="idx"
    									class="d-flex"
										style="font-size:12px;"
  									>
    									<label class="w-25"></label>
    									<p class="w-75 text-success">- w/ disc : {{ opt | currency }}</p>
  									</div>
								</div>
							</template>
							<div class="d-flex">
								<label class="w-25 fw-700">Total Part:</label>
								<p class="w-75 fw-700">{{models.total_part | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<h4 class="w-75 fw-700">{{models.grand_total | currency}}</h4>
							</div>
							<template>
								<div v-if="hasAnyServiceDiscount">
  									<div
    									v-for="(opt, idx) in grandTotalDiscountOptions"
    									:key="idx"
    									class="d-flex"
										style="font-size:12px;"
  									>
    									<label class="w-25"></label>
    									<p class="w-75 text-success">- w/ disc : {{ opt | currency }}</p>
  									</div>
								</div>
							</template>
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
                    		<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
								<i class="fa fa-trash mr-2"></i>
								Delete
							</button>
							<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
                        		<i class="fa fa-pencil mr-2"></i>
								Edit
							</router-link>
							<!-- <b-button v-if="$store.state.permission.send" type="button" @click="$bvModal.show('sendWoModal')" variant="success" class="btn-min-width float-right"> -->
							<b-button v-if="$store.state.permission.send" type="button" @click="openSendWoModal" variant="success" class="btn-min-width float-right">
								<i class="fa fa-upload mr-2"></i>
								Set as WO
							</b-button>
							<!-- <button @click="printWorkOrder" class="btn btn-dark-blue pull-right">
								Print
							</button> -->
							<b-dropdown variant="dark-blue" class="pull-right">
								<template #button-content>
        							<i class="fa fa-print mr-2"></i>
    							</template>
        						<b-dropdown-item @click="printWorkOrder">Work Order (PDF)</b-dropdown-item>
        						<b-dropdown-item @click="printWorkOrderImage">Work Order (Image)</b-dropdown-item>
    						</b-dropdown>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="sendWoModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="sendWo">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('sendWoModal')"></i>
                    <h5 class="mb-4">Send Estimation to Work Order</h5>
                    <ResponseAlert ref="response" />
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Date of Receive Car')}" label="Date of Receive Car">
                                <b-form-input type="date" v-model="models.submission_date" v-validate="'required'" data-vv-name="Date of Receive Car">
                                </b-form-input>
                                <div v-if="errors.has('Date of Receive Car')">
                                    <p class="text-danger">{{ errors.first('Date of Receive Car') }}</p>
                                </div>
                            </b-form-group>
							<b-form-group v-bind:class="{ 'is-invalid': errors.has('Current Odometer')}" label="Current Odometer">
                                <b-form-input type="number" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer">
                                </b-form-input>
                                <div v-if="errors.has('Current Odometer')">
                                    <p class="text-danger">{{ errors.first('Current Odometer') }}</p>
                                </div>
                            </b-form-group>
							<b-form-group v-bind:class="{ 'is-invalid': errors.has('Estimation Complete')}" label="Estimation Complete">
                        		<vue-timepicker
                            		format="HH:mm"
                            		v-model="models.estimation_note"
                            		v-validate="'required'"
                            		data-vv-name="Estimation Complete"
                            		:input-class="'form-control w-100 text-left'"
                            		style="font-size: 16px; font-weight: bold;"
                        		/>
                        		<div v-if="errors.has('Estimation Complete')">
                            		<p class="text-danger">{{ errors.first('Estimation Complete') }}</p>
                        		</div>
                    		</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="primary" class="btn-min-width float-right">
									<i class="fa fa-save mr-2"></i>
									Save
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
          	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
            <h5 class="my-4 form-subtitle">Vehicle History</h5>
            <ReportUnitService
                :vehicleNumber="models.vehicle_detail.vehicle_number"
                :fromViewWo="true"
                @close="closeVehicleHistoryModal"
            />
            <!-- <b-modal-footer>
                <button class="btn-action text-muted" @click="closeVehicleHistoryModal">
					<i class="fa fa-times mr-2"></i>
					Close
				</button>
            </b-modal-footer> -->
			</b-card>
        </b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import VueTimepicker from 'vue2-timepicker';
	import 'vue2-timepicker/dist/VueTimepicker.css';

	export default {
		name: 'ViewEstimation',
		components: {
			ResponseAlert,
			ReportUnitService,
			VueTimepicker,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					vehicle_detail: {},
					customer_detail: {},
					parts: [],
					services: [],
					complaints: [],
					submission_date: "",
					odometer_in: "",
				},
				customerDeposits: [],
				serviceDiscounts: [],
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
			hasAnyServiceDiscount() {
    			// Cek apakah ada minimal satu jasa yang punya diskon dan diskonnya valid untuk ditampilkan
    			return this.models.services.some(s => {
      				const discounts = this.serviceDiscountMap[s.service_id] || [];
      				// Syarat diskon tampil, misal: diskon ada dan harga memenuhi syarat
      				return discounts.length > 0 && Number(s.service_price) >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0);
    			});
  			},
  			// List diskon per jasa, hasilnya: { [service_id]: [ {discount_type, value, name}, ... ] }
  			serviceDiscountMap() {
    			const map = {};
    			this.serviceDiscounts.forEach(item => {
      				map[item.service_id] = item.discounts;
    			});
    			return map;
  			},
  			// Hitung semua kombinasi diskon (misal: opsi a dan b)
  			serviceDiscountOptions() {
  				// Untuk setiap jasa, buat array kemungkinan harga setelah diskon
  				const perServiceOptions = this.models.services.map(s => {
    				const price = Number(s.service_price);
    				const discounts = this.serviceDiscountMap[s.service_id] || [];
    				// Jika ada diskon, buat array harga setelah diskon
    				if (discounts.length > 0 && price >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0)) {
      					return discounts.map(d => {
        					if (d.discount_type === 'percent') {
          						return price - (price * Number(d.value) / 100);
        					} else if (d.discount_type === 'nominal') {
          						return price - Number(d.value);
        					} else {
          						return price;
				        	}
      					});
    				} else {
      				// Jika tidak ada diskon, hanya harga asli
      					return [price];
    				}
  				});
  				// Hitung semua kombinasi (cartesian product)
  				const combos = this.cartesianProduct(perServiceOptions);
  				// Setiap kombinasi adalah array harga per jasa, jumlahkan
  				return combos.map(combo => combo.reduce((a, b) => a + b, 0));
			},
  			// Grand total diskon (masing-masing opsi)
  			grandTotalDiscountOptions() {
    			return this.serviceDiscountOptions.map(opt => opt + Number(this.models.total_part || 0));
  			}
		},
		methods: {
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.wo}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				_.models = res.data.data;
			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
            			_.models = res.data.data;

            			// --- Tambahan: Fetch diskon untuk setiap service ---
            			const serviceIds = _.models.services.map(s => s.service_id);
            			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
            			if (serviceIds.length && customerTypeId) {
			                try {
            			        const resDiscount = await _.$axios.post('/discount-service/by-services', {
                        			service_ids: serviceIds,
			                        customer_type_id: customerTypeId
            			        });
                    			const discountsArr = resDiscount.data && resDiscount.data.data ? resDiscount.data.data : [];
                    			const discountsMap = {};
                    			discountsArr.forEach(item => {
                        			discountsMap[item.service_id] = item.discounts;
                    			});
                    			_.models.services.forEach(s => {
                        			s.discounts = discountsMap[s.service_id] || [];
                    			});
                			} catch (e) {
                    			_.models.services.forEach(s => {
                        			s.discounts = [];
                    			});
			                }
            			} else {
                			_.models.services.forEach(s => {
            	        		s.discounts = [];
                			});
			            }
            			// --- END Tambahan ---

						await this.fetchServiceDiscounts();

        			} catch (e) {
            			_.$router.push({ name: 'page404' });
			        }
    			}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this estimation ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Estimation',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			printWorkOrder() {
				const _ = this
				window.open(_.models.print_url);
			},
			printWorkOrderImage() {
        		const _ = this;
        		// Ganti '/print/' jadi '/print-image/' pada url
        		let url = _.models.print_url.replace('/print/', '/print-image/');
        		window.open(url);
    		},
			sendWo(){
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post(`${api.wo}/send/${_.models.id}`, {
							submission_date: _.models.submission_date,
							odometer_in: _.models.odometer_in,
							estimation_note: _.models.estimation_note,
						}).then(() => _.$router.push({
							name: _.config.uri
						}))
						.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			async fetchCustomerDeposits(customer_id) {
        		const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
        		const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
        		this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    		},
			openVehicleHistoryModal() {
                this.$bvModal.show('VehicleHistoryModal');
            },
            closeVehicleHistoryModal() {
                this.$bvModal.hide('VehicleHistoryModal');
            },
			openSendWoModal() {
            	// Set tanggal hari ini (format: YYYY-MM-DD)
            	const today = new Date();
            	const yyyy = today.getFullYear();
            	const mm = String(today.getMonth() + 1).padStart(2, '0');
            	const dd = String(today.getDate()).padStart(2, '0');
            	this.models.submission_date = `${yyyy}-${mm}-${dd}`;
				this.models.estimation_note = "";
            	this.$bvModal.show('sendWoModal');
        	},
			async fetchServiceDiscounts() {
  				const serviceIds = this.models.services.map(s => s.service_id);
  				const customerTypeId = this.models.customer_detail && this.models.customer_detail.customer_type_id;
  				if (!serviceIds.length || !customerTypeId) return;

  				const res = await this.$axios.post(
    				`${api.discount_service}/by-services`,
    				{ service_ids: serviceIds, customer_type_id: customerTypeId }
  				);
 				 this.serviceDiscounts = res.data.data || [];
			},
			cartesianProduct(arr) {
  				return arr.reduce((a, b) => a.flatMap(d => b.map(e => d.concat([e]))), [[]]);
			},
		},
		watch: {
    		'models.customer_id': {
        		immediate: true,
        		handler(val) {
            		if (val) this.fetchCustomerDeposits(val);
        		}
    		},
		},
	}
</script>
