<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="6" class="mb-2 mx-auto">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Branch')}" label="Branch">
    						<multiselect
        						v-model="models.branch_ids"
        						:options="data.branchOptions"
        						:multiple="true"
        						:close-on-select="false"
        						:clear-on-select="false"
        						:preserve-search="true"
        						placeholder="Select Branch"
        						label="name"
        						track-by="id"
        						:preselect-first="false"
								:disabled="isBranchReadonly"
    						>
        						<template #option="{ option }">
            						<span>{{ option.name }}</span>
        						</template>
    						</multiselect>
    						<div v-if="errors.has('Branch')">
        						<p class="text-danger">{{ errors.first('Branch') }}</p>
    						</div>
    						<b-button size="sm" variant="link" @click="selectAllBranches" :disabled="isBranchReadonly">Select All Branches</b-button>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Division Service')}" label="Division Service">
							<select v-model="models.division_id" @change="getSubDivisions(true)" v-validate="'required'" data-vv-name="Division Service" class="form-control">
								<option value="">Select Division Service</option>
								<option v-for="(v,i) in data.divisionOptions" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Division Service')">
								<p class="text-danger">{{ errors.first('Division Service') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Sub Division Service">
							<select v-model="models.sub_division_id" v-validate="'required'" data-vv-name="Division Service" class="form-control">
								<option :value="0">Select Sub Division Service</option>
								<option v-for="(v,i) in data.subDivisionOptions" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('service_name')}" label="Service Name">
							<b-form-input v-model="models.service_name" v-validate="'required'" data-vv-name="service_name">
							</b-form-input>
							<div v-if="errors.has('service_name')">
								<p class="text-danger">{{ errors.first('service_name') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Other Name">
    						<b-form-input v-model="models.other_name"></b-form-input>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('code')}" label="Code">
							<b-form-input v-model="models.code" v-validate="'required'" data-vv-name="code">
							</b-form-input>
							<div v-if="errors.has('code')">
								<p class="text-danger">{{ errors.first('code') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Service Time')}" label="Service Time (Hour)">
							<b-form-input v-model="models.service_time" @keyup="models.price = Math.round(models.service_time * data.flat_rate)" v-validate="'required'" data-vv-name="Service Time"  type="number" step="any">
							</b-form-input>
							<div v-if="errors.has('Service Time')">
								<p class="text-danger">{{ errors.first('Service Time') }}</p>
							</div>
						</b-form-group>
						
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Price')}">
    						<label class="fw-500">Price (Flat Rate : {{ data.flat_rate | currency }}) </label>
    						<money
        						v-model="models.price"
        						class="form-control"
        						:readonly="isPriceLocked"
    						></money>
    						<b-form-checkbox
        						v-model="editPrice"
        						class="mt-2"
        						switch
        						size="sm"
        						@change="onToggleEditPrice"
    						>
        						Edit Price
    						</b-form-checkbox>
    						<div v-if="editPrice && !editPriceVerified" class="mt-2">
        						<b-input-group>
            						<b-form-input
                						class="rounded"
                						v-model="editPricePassword"
                						type="password"
                						placeholder="Enter Verification Password"
                						@keyup.enter="verifyEditPricePassword"
										@keydown.enter.prevent
            						/>
            						<b-input-group-append class="ml-3">
                						<b-button
                    						class="rounded"
                    						size="sm"
                    						variant="primary"
                    						:disabled="editPriceVerifying"
                    						@click="verifyEditPricePassword"
                						>Verification</b-button>
            						</b-input-group-append>
        						</b-input-group>
        						<div v-if="editPriceError" class="text-danger mt-1">{{ editPriceError }}</div>
    						</div>
    						<div v-if="editPriceVerified" class="text-success mt-2">
        						Password is correct, please edit Price.
    						</div>
    						<input type="hidden" v-model="models.price" v-validate="'required'" data-vv-name="Price"/>
    						<div v-if="errors.has('Price')">
        						<p class="text-danger">{{ errors.first('Price') }}</p>
    						</div>
						</b-form-group>
						<b-form-group label="Model">
							<multiselect v-model="models.models" :options="data.modelOptions" :multiple="true" :close-on-select="false" :clear-on-select="false"
								:preserve-search="true" placeholder="Select Model" 
								label="model" track-by="key" :custom-label="customLabel" :show-labels="false" :preselect-first="true">
								<template #option="{ option }">
									<div>
										{{option.brand ? option.brand.name : ''}} {{option.type ? option.type.name : ''}} {{option.model}} {{option.engine_name}} {{option.cc}} CC {{option.cylinder}} CYL {{option.year}} - {{option.year_end}}
									</div>
								</template>
							</multiselect>
						</b-form-group>
						<b-form-group label="Other Information">
							<b-form-input v-model="models.other_information">
							</b-form-input>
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
			<b-modal v-model="showVerifyModal" hide-footer hide-header no-close-on-backdrop no-close-on-esc>
    			<b-card>
        			<h5 class="mb-4">Verification Required</h5>
        			<div class="text-danger mb-2">
            			Be careful !!! <br><br>This is the "SERVICE COUPON" data.<br><br>If you want to change this data,<br>Please contact your manager.
        			</div>
        			<b-form-group label="Verify Password">
            			<b-input-group>
                			<b-form-input
                    			v-model="verificationPassword"
                    			type="password"
                    			placeholder="Enter Verification Password"
                    			@keyup.enter="verifyPassword"
								@keydown.enter.prevent
                			/>
                			<b-input-group-append>
                    			<b-button
                        			variant="primary"
                        			:disabled="verifying"
                        			@click="verifyPassword"
                    			>Verify</b-button>
                			</b-input-group-append>
            			</b-input-group>
            			<div v-if="verifyError" class="text-danger mt-1">{{ verifyError }}</div>
            			<div v-if="isVerified" class="text-success mt-2">
                			Password is correct, you may edit this service.
            			</div>
        			</b-form-group>
    			</b-card>
			</b-modal>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import Multiselect from 'vue-multiselect'

	export default {
		name: 'FormService',
		components: {
			ResponseAlert,
			Multiselect
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					branch_id: this.$cookies.get('branchId'),
					branch_ids: [],
					division_id: "",
					sub_division_id: 0,
					service_name: "",
					other_name: "",
					service_time: "",
					price: 0,
					code:"",
					other_information: "",
					models: [],
				},
				data: {
					branchOptions: [],
					divisionOptions: [],
					subDivisionOptions: [],
					modelOptions: [],
					flat_rate: 0,
				},
				showVerifyModal: false,
        		verificationPassword: '',
        		isVerified: false,
        		verifyError: '',
        		verifying: false,

				editPrice: false,
        		editPricePassword: '',
        		editPriceVerified: false,
        		editPriceVerifying: false,
        		editPriceError: '',
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getDivisions();
			_.getModels();
			_.getBranch();
			_.getBranches();

			// Set branch_ids otomatis jika add new dan bukan super admin
    		if (!this.$route.params.id && Number(this.$store.state.user.role_id) !== 1) {
        		const setBranchIds = () => {
            		if (_.data.branchOptions.length) {
                		const branchId = Number(this.$cookies.get('branchId'));
                		_.models.branch_ids = _.data.branchOptions.filter(b => b.id === branchId);
            		} else {
                		setTimeout(setBranchIds, 100);
            		}
        		};
        		setBranchIds();
    		}
		},
		computed: {
			// isPriceLocked() {
			// 	return !this.editPrice || !this.isVerified;
			// },
			isPriceLocked() {
        		// Jika toggle editPrice aktif, cek editPriceVerified
        		if (this.editPrice) {
            		return !this.editPriceVerified;
        		}
        		// Jika tidak edit price, cek isVerified (untuk modal lain)
        		return !this.isVerified;
    		},
			branchId() {
    			// Ambil branch_id dari branch yang dipilih, fallback ke branchId cookie
    			return this.$cookies.get('branchId');
			},
			isBranchReadonly() {
    			return Number(this.$store.state.user.role_id) !== 1;
  			},
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.service}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;

							_.models.service_name = data.service_name;
							_.models.other_name = data.other_name;
							_.models.service_time = data.service_time;
							_.models.branch_id = data.branch_id;
							_.models.price = data.price;
							_.models.division_id = data.division_id;
							_.models.sub_division_id = data.sub_division_id;
							_.models.code = data.code;
							_.models.other_information = data.other_information;

							// Tunggu branchOptions sudah ada
							const setBranchIds = () => {
                    			if (_.data.branchOptions.length) {
                        			if (Number(this.$store.state.user.role_id) === 1) {
                            			// Super admin: multi branch
                            			_.models.branch_ids = _.data.branchOptions.filter(opt => (data.branch_ids || []).includes(opt.id));
                        			} else {
                            			// User biasa: hanya branch login
                            			const branchId = Number(this.$cookies.get('branchId'));
                            			_.models.branch_ids = _.data.branchOptions.filter(b => b.id === branchId);
                        			}
                    			} else {
                        			setTimeout(setBranchIds, 100);
                    			}
                			};
                			setBranchIds();

							let model = [];
							data.models.forEach((val) => {
								model.push(val.model_detail)
							});

							_.models.models = model;
							_.getSubDivisions(false);

							// Tambahan: cek sub_division_id
                			if (Number(data.sub_division_id) === 309) {
                    			_.showVerifyModal = true;
                			}

						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getBranch() {
				const _ = this;
				_.$axios.get(`${api.branch}/${_.$cookies.get('branchId')}`)
				.then(res => {
					const { data } = res.data;
					_.data.flat_rate = Number(data.flat_rate);
				});
			},
			getBranches() {
				//console.log('getBranches dipanggil');
				const _ = this;
				_.$axios.get('branch', {
					params: {
						status: 'active',
						per_page: "All"
					}
				}).then(res => {
					const branches = res.data.data || [];
					//console.log('branchOptions:', branches);
					_.data.branchOptions = branches;
				});
			},
			selectAllBranches() {
        		this.models.branch_ids = [...this.data.branchOptions];
    		},
			getDivisions() {
				const _ = this;
				_.$axios.get('division', {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status:'active',
						type: 'service',
						parent_id: 0,
						per_page: "All"
					}
				}).then(res => {
					const { data } = res.data;
					_.data.divisionOptions = data;
				});
			},
			getSubDivisions(setValue) {
				const _ = this;
				_.data.subDivisionOptions = [];
				_.$axios.get('division', {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status:'active',
						type: 'service',
						parent_id: _.models.division_id,
						per_page: "All"
					}
				}).then(res => {
					const { data } = res.data;
					_.data.subDivisionOptions = data;
					if(setValue){
						_.models.sub_division_id = 0;
					}
				});
			},
			getModels() {
				const _ = this;
				_.$axios.get('model',{
					params: {
						status:'active',
						per_page:"All",
					}
				})
					.then(res => {
						const { data } = res.data;
						_.data.modelOptions = data;
					}).catch(() => _.$router.push({
						name: 'page404'
					}));
			},
			customLabel ({brand, type, model, engine_name, cc, cylinder, year, year_end}) {
				return ( brand ? brand.name : '') + ' ' + (type ? type.name : '') +' '+ model + ' ' + engine_name +' ' + cc + ' CC ' + cylinder + ' CYL ' + year + '-' + year_end;
			},
			save() {
				const _ = this;
				// Paksa branch_ids hanya cabang user login jika bukan super admin
    			if (Number(this.$store.state.user.role_id) !== 1) {
        			const branchId = Number(this.$store.state.user.branch_id);
        			_.models.branch_ids = _.data.branchOptions.filter(b => b.id === branchId);
    			}
				
				_.$validator.validate().then(valid => {
					if (valid) {

						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.service, _.models);
						} else {
							request = _.$axios.patch(`${api.service}/${_.$route.params.id}`, _.models);
						}
						request
							.then(() => _.$router.push({
								name: _.config.uri
							}))
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			async verifyPassword() {
    			this.verifying = true;
    			this.verifyError = '';
    			try {
        			const res = await this.$axios.post('branch/verify-password', {
            			branch_id: this.branchId,
            			password: this.verificationPassword,
        			});
        			if (res.data && res.data.success) {
            			this.isVerified = true;
            			this.verifyError = '';
            			setTimeout(() => {
                			this.showVerifyModal = false;
            			}, 700);
        			} else {
            			this.isVerified = false;
            			this.verifyError = res.data.message || 'Please contact management';
        			}
    			} catch (e) {
        			this.isVerified = false;
        			this.verifyError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
    			}
    			this.verifying = false;
			},
			onToggleEditPrice() {
    			if (!this.editPrice) {
        			this.editPriceVerified = false;
        			this.editPricePassword = '';
        			this.editPriceError = '';
    			}
			},
			async verifyEditPricePassword() {
    			this.editPriceVerifying = true;
    			this.editPriceError = '';
    			try {
        			const res = await this.$axios.post('branch/verify-password', {
            			branch_id: this.branchId,
            			password: this.editPricePassword,
        			});
        			if (res.data && res.data.success) {
            			this.editPriceVerified = true;
            			this.editPriceError = '';
        			} else {
            			this.editPriceVerified = false;
            			this.editPriceError = res.data.message || 'Please contact management';
        			}
    			} catch (e) {
        			this.editPriceVerified = false;
        			this.editPriceError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
    			}
    			this.editPriceVerifying = false;
			},
		}
	}
</script>