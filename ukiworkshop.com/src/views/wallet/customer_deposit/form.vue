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
									<input type="date" v-model="models.date" v-validate="'required'" data-vv-name="Estimation Date"/>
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
						<b-row>
							<b-col md="12">
								<b-form-group>
									<div class="form-group-border p-2">
										<div class="text-center">
											<input type="hidden" v-validate="'required'" v-model="models.customer_id" data-vv-name="Customer">
											<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.customer_modal.show('customer_id')">
												<i class="fa fa-search mr-2" /> Search Customer
											</a>
										</div>
										<b-form-group class="mt-2" v-if="models.customer.id">
											<b>Name</b> : {{ models.customer.name }} <br>
											<p class="m-0" v-if="models.customer">
												<b>Address</b> : 
												{{ models.customer.address }}
												<template v-if="models.customer.city && models.customer.province">
													{{ models.customer.city.name }} {{ models.customer.province.name }}
												</template>
											</p>
											<p class="m-0" v-if="models.customer"><b>Phone</b> : {{ models.customer.phone }}</p>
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
				<b-row class="row-section mx-0" v-if="models.customer.customer_type_id == 7">
					<b-col md="3" class="py-3 title-section">
						Additional Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="12" v-if="models.customer.customer_type_id == 7">
								<b-form-group label="Cust. Name">
  									<b-form-input v-model="models.cust_name" v-validate="'required'" data-vv-name="Cust Name"></b-form-input>
  										<div v-if="errors.has('Cust Name')">
    										<p class="text-danger">{{ errors.first('Cust Name') }}</p>
  										</div>
								</b-form-group>
								<b-form-group label="Contact">
  									<b-form-input v-model="models.cust_contact" v-validate="'required'" data-vv-name="Contact"></b-form-input>
  										<div v-if="errors.has('Contact')">
    										<p class="text-danger">{{ errors.first('Contact') }}</p>
  										</div>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row>
  					<b-col md="12" class="mb-2">
    					<b-form-checkbox
      						v-model="showPartInfo"
      						switch
      						size="sm"
      						@change="onTogglePartInfo"
    					>
      						Deposit for Parts
    					</b-form-checkbox>
    					<!-- <div v-if="showPartInfo" class="mt-2 text-success">
      						Sparepart mode is ON, you can add spareparts below.
    					</div> -->
  					</b-col>
				</b-row>
				<b-row v-if="showPartInfo" class="row-section mx-0">
  						<b-col md="3" class="py-3 title-section">
    						Order Part Information
  						</b-col>
  						<b-col md="9" class="py-3">
    						<table class="table">
      							<thead>
        							<tr>
          								<th width="25%">Part</th>
          								<th class="text-right" width="10%">Qty</th>
          								<th class="text-right" width="15%">Price</th>
          								<th class="text-right" width="15%">Total</th>
          								<th class="text-center" width="15%"></th>
        							</tr>
      							</thead>
      							<tbody>
        							<template v-if="models.parts && models.parts.length > 0">
          								<tr v-for="(v,k) in models.parts" :key="k">
            								<td>
              									<div class="form-group-border">
                									<div v-if="!v.part.id" class="text-center">
                  										<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.part.show(k, '', '', false)">
                    										<i class="fa fa-search mr-2" />Search Part
                  										</a>
                									</div>
                									<div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k, '', '', false)">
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
              									<input type="number" min="0" class="form-control text-right" v-model="v.price" step="any" />
            								</td>
            								<td align="right">
              									{{((v.price * v.qty) - v.discount) | currency}}
            								</td>
            								<td align="center">
              									<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
                									<i class="fa fa-plus"></i>
              									</a>
              									<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.parts.splice(k, 1)">
                									<i class="fa fa-trash"></i>
              									</a>
            								</td>
          								</tr>
        							</template>
        							<tr v-else>
          								<td colspan="5" align="center">
            								<a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm">
												<i class="fa fa-plus mr-2"/>
												Part
											</a>
          								</td>
        							</tr>
      							</tbody>
    						</table>
  						</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Transaction Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Wallet')}" label="Wallet">
							<select v-model="models.wallet_id" v-validate="'required'" data-vv-name="Wallet" class="form-control">
								<option value="">Select Wallet</option>
								<option v-for="(v,i) in masters.wallets" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Wallet')">
								<p class="text-danger">{{ errors.first('Wallet') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Amount')}" label="Amount">
							<money v-model="models.amount" class="form-control"></money>
							<input type="hidden" v-model="models.amount" v-validate="'required'" data-vv-name="Amount"/>
							<div v-if="errors.has('Amount')">
								<p class="text-danger">{{ errors.first('Amount') }}</p>
							</div>
							<small v-if="showPartInfo && totalPartAmount > 0" style="font-size: 13px;">
    							Down Payment required: <strong>{{ dpRequired | currency }}</strong>
  							</small>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Note') }" label="Note">
    						<textarea rows="3" class="form-control" v-model="models.note" v-validate="'required'" data-vv-name="Note"></textarea>
    						<div v-if="errors.has('Note')">
        						<p class="text-danger">{{ errors.first('Note') }}</p>
    						</div>
						</b-form-group>
						<b-form-group v-if="isCashlessWallet" v-bind:class="{ 'is-invalid': errors.has('Receipt')}" label="Upload Receipt">
							<input type="hidden" v-model="models.file" :v-validate="isCashlessWallet ? 'required' : ''" data-vv-name="Receipt"/>
							<input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" v-on:change="uploadFile($event)"/>
							<small v-if="isCashlessWallet" class="text-muted">Receipt is required for cashless wallet.</small>
							<p v-if="models.file" class="help-text">
								<!-- <a :href="models.file" target="_blank">View Receipt</a> -->
								<a :href="fileUrl" target="_blank">View Receipt</a>
							</p>
							<div v-if="errors.has('Receipt')">
								<p class="text-danger">{{ errors.first('Receipt') }}</p>
							</div>
						</b-form-group>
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
			<CustomerModal ref="customer_modal" @selectCustomer="selectCustomer"/>
			<PartModal ref="part" @selectPart="selectPart"/>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import CustomerModal from '@/components/modals/customer';
	import PartModal from '@/components/modals/part';
	import moment from 'moment';

	export default {
		name: 'FormCustomerDeposit',
		components: {
			ResponseAlert,
			CustomerModal,
			PartModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				showPartInfo: false,
				models: {
					date: moment().format('YYYY-MM-DD'),
					wallet_id: "",
					customer_id: "",
					customer: {},
					amount:'',
					note: '',
					file: '',
					cust_name: '',
					cust_contact: '',
					parts: [],
				},
				masters: {
					wallets: [],
				},
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getWallets();
		},
		methods: {
			getWallets() {
				const _ = this;
				_.$axios
				.get(`${api.wallet}`, {
					params: {
						branch_id: this.$cookies.get('branchId'),
						orderby: 'id',
						sort: 'asc',
					}
				}).then(res => {
					_.masters.wallets = res.data.data.data;
				});
			},
			selectCustomer(target, row){
				const _ = this;
				_.models.customer_id = row.id;	
				_.models.customer = row;
				// Reset field jika customer_type_id bukan 7
    			if (row.customer_type_id != 7) {
        			_.models.cust_name = '';
        			_.models.cust_contact = '';
    			}
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.customer_deposit}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.date = moment(data.date).format('YYYY-MM-DD');
							_.models.note = data.note;
							_.models.wallet_id = data.wallet_id;
							_.models.customer_id = data.customer_id;
							_.models.customer = data.customer;
							_.models.amount = data.amount;
							_.models.file = data.file;
							// Tambahan untuk Additional Information
                			_.models.cust_name = data.cust_name || '';
                			_.models.cust_contact = data.cust_contact || '';
                			// Tambahan untuk Part Information
                			if (data.items && Array.isArray(data.items) && data.items.length > 0) {
                    			_.showPartInfo = true;
                    			_.models.parts = data.items.map(item => ({
                        			part_id: item.part_id,
                        			part: item.part_detail,
                        			price: item.price,
                        			qty: item.qty,
                        			status: 'ready',
                        			note: '/',
                        			discount: 0,
                        			discount_detail: {}
                    			}));
                			} else {
                    			_.showPartInfo = false;
                    			_.models.parts = [];
                			}
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			// uploadFile(event) {
			// 	const _ = this;
            //     const file = event.target.files[0];
			// 	_.FormData = new FormData();
			// 	_.FormData.append('file', file);
			// 	_.$axios.post(`upload`, _.FormData)
			// 	.then((resp) => {
			// 		_.models.file = resp.data.data.file;
			// 	});
            // },
			uploadFile(event) {
    			const _ = this;
    			const file = event.target.files[0];
    			_.FormData = new FormData();
    			_.FormData.append('file', file);

    			// Ambil nama menu dari route (misal: 'customer_deposit')
    			// const menu = _.config.uri || 'customer_deposit';
    			_.FormData.append('menu', 'customer_deposit');

    			// Ambil branch_id dari user login
    			const branch_id = this.$cookies.get('branchId');
    			_.FormData.append('branch_id', branch_id);

    			// Ambil path relatif file lama jika ada
    			if (_.models.file) {
        			const oldFileName = _.models.file.replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
    			}

    			_.$axios.post(`upload`, _.FormData)
    			.then((resp) => {
        			_.models.file = resp.data.data.file;
    			});
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						// Validasi DP minimal jika ada part
            			if (_.showPartInfo) {
                			// Wajib isi minimal 1 part
                			if (!_.models.parts.length) {
                    			_.$refs.response.setResponse(
                        			'Please add at least 1 part, because "Deposit for Parts" is active.',
                        			'danger'
                    			);
                    			return;
                			}
                			// Wajib isi part, qty, price di setiap row
                			for (let i = 0; i < _.models.parts.length; i++) {
                    			const p = _.models.parts[i];
                    			if (!p.part.id || !p.qty || !p.price) {
                        			_.$refs.response.setResponse(
                            			`Please complete all part, qty, and price fields for each part.`,
                            			'danger'
                        			);
                        			return;
                    			}
                			}
							// Validasi DP minimal
                			if (_.totalPartAmount > 0 && parseFloat(_.models.amount) < _.dpRequired) {
                    			_.$refs.response.setResponse(
                        			`Sorry, the minimum for DP is 50% : ${Number(_.dpRequired).toLocaleString('id-ID')}`,
                        			'danger'
                    			);
                    			return;
                			}
            			}
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.customer_deposit, _.models);
						} else {
							request = _.$axios.put(`${api.customer_deposit}/${_.$route.params.id}`, _.models);
						}
						request
							.then((resp) =>{
								_.$router.push({
									name: "viewCustomerDeposit",
									params: {
										id: resp.data.data.id
									}
								})
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			onTogglePartInfo() {
				if (!this.showPartInfo) {
					// Reset jika toggle dimatikan
					this.models.parts = [];
				}
			},
			addParts() {
				this.models.parts.push({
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
			selectPart(target, row) {
				this.models.parts[target].part = row;
				this.models.parts[target].part_id = row.id;
				this.models.parts[target].price = row.price;
			},
		},
		computed: {
  			totalPartAmount() {
    			if (!this.showPartInfo || !this.models.parts.length) return 0;
    			return this.models.parts.reduce((sum, v) => {
      			return sum + ((parseFloat(v.price) || 0) * (parseFloat(v.qty) || 0));
    			}, 0);
  			},
  			dpRequired() {
    			return this.totalPartAmount * 0.5;
  			},
			isCashlessWallet() {
    			const wallet = this.masters.wallets.find(w => w.id == this.models.wallet_id);
    			return wallet && wallet.type === 'cashless';
  			},
			fileUrl() {
    			// Ambil base URL dari .env frontend
    			let baseUrl = process.env.VUE_APP_API;
    			baseUrl = baseUrl.replace(/\/api\/v1$/, '');
    			// Jika models.file sudah berupa URL, langsung return
    			if (typeof this.models.file === 'string' && /^https?:\/\//.test(this.models.file)) {
    	  			return this.models.file;
    			}
    			// Jika kosong, return kosong
    			if (!this.models.file) return '';
			    // Jika path, gabungkan dengan base URL
    			return baseUrl + '/storage/' + this.models.file;
  			},
		},
	}
</script>