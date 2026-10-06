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
						<b-form-group>
							<b-form-checkbox v-model="models.is_new_customer">Is New Customer?</b-form-checkbox>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('customer type')}" label="Customer Type">
							<select v-model="models.customer_type_id" @change="getLimitTop" v-validate="'required'" data-vv-name="customer type" class="form-control">
								<option value="">Select Customer Type</option>
								<option v-for="(v,i) in masters.customer_types" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('customer type')">
								<p class="text-danger">{{ errors.first('customer type') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="name">
							</b-form-input>
							<div v-if="errors.has('name')">
								<p class="text-danger">{{ errors.first('name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('address')}" label="Address">
							<textarea class="form-control" rows="3" v-model="models.address" v-validate="'required'" data-vv-name="address"/>
							<div v-if="errors.has('address')">
								<p class="text-danger">{{ errors.first('address') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('province')}" label="Province">
							<select v-model="models.province_id" @change="getCities(true)" v-validate="'required'" data-vv-name="province"
								class="form-control">
								<option value="">Select Province</option>
								<option v-for="(v,i) in masters.provinces" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('province')">
								<p class="text-danger">{{ errors.first('province') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('City')}" label="City">
							<select v-model="models.city_id" v-validate="'required'" data-vv-name="City"
								class="form-control">
								<option value="">Select City</option>
								<option v-for="(v,i) in masters.cities" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('City')">
								<p class="text-danger">{{ errors.first('City') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Maps">
    						<div class="input-group group-transparent">
        						<b-form-input
            						v-model="models.maps"
            						type="url"
            						placeholder="https://www.google.com/maps/place/. . ."
        						></b-form-input>
        						<div class="input-group-append">
            						<button
                						class="input-group-text"
                						type="button"
                						@click="openMapsPopup"
                						title="Open Maps"
            						>
                						<i class="fa fa-map-marker text-danger"></i>
										<a class="text-danger ml-2">View On Maps</a>
	            					</button>
        						</div>
								<div class="input-group-append">
									<button
                						class="input-group-text"
                						type="button"
                						:disabled="extractingCoordinates"
                						@click="extractCoordinatesFromMaps"
            						>
                						<i class="fa fa-crosshairs text-success"></i>
                						<!-- {{ extractingCoordinates ? 'Loading...' : 'Get Coordinates' }} -->
										<a class="text-success ml-2">Get Coordinates</a>
            						</button>
								</div>
    						</div>
    						<small class="text-muted">
        						"View on Maps", copy the url, and click "Get Coordinates" for latitude and longitude values.
    						</small>
						</b-form-group>
						<b-row>
    						<b-col md="6">
        						<b-form-group label="Latitude">
            						<b-form-input
                						v-model="models.latitude"
                						type="number"
                						step="any"
                						placeholder="-6.2000000"
            						/>
        						</b-form-group>
    						</b-col>
    						<b-col md="6">
        						<b-form-group label="Longitude">
            						<b-form-input
                						v-model="models.longitude"
                						type="number"
                						step="any"
                						placeholder="106.8166667"
            						/>
        						</b-form-group>
    						</b-col>
						</b-row>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Phone')}" label="Phone">
							<b-form-input v-model="models.phone" v-validate="'required|min:10'" data-vv-name="Phone" type='number'>
							</b-form-input>
							<div v-if="errors.has('Phone')">
								<p class="text-danger">{{ errors.first('Phone') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Phone Alternative')}" label="Phone Alternative" >
							<b-form-input v-model="models.phone_alternative"  v-validate="'min:10'" data-vv-name="Phone Alternative" type='number'>
							</b-form-input>
							<div v-if="errors.has('Phone Alternative')">
								<p class="text-danger">{{ errors.first('Phone Alternative') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Email">
							<b-form-input type="email" v-model="models.email">
							</b-form-input>
						</b-form-group>

						<b-form-group>
							<b-form-checkbox v-model="isPICAdmin">Is PIC Admin?</b-form-checkbox>
						</b-form-group>

						<div v-if="isPICAdmin || models.pic_admin !== null">
							<h5 class="my-4 form-subtitle">PIC Admin Information</h5>
							<b-form-group label="Name">
								<b-form-input v-model="models.pic_admin"></b-form-input>
							</b-form-group>
							<b-form-group label="Phone">
								<b-form-input v-model="models.pic_admin_phone"></b-form-input>
							</b-form-group>
						</div>


						<h5 class="my-4 form-subtitle">PIC Information</h5>
						<b-form-group label="Name">
							<b-form-input v-model="models.pic_name">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Phone">
							<b-form-input v-model="models.pic_phone" type='number'>
							</b-form-input>
						</b-form-group>
						<b-form-group label="Notes">
							<b-form-input v-model="models.pic_notes">
							</b-form-input>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Limit Information</h5>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('top')}" label="Max Due Date">
							<money v-model="models.top" class="form-control"></money>
							<input type="hidden" v-model="models.top" v-validate="'required'" data-vv-name="top"/>
							<div v-if="errors.has('top')">
								<p class="text-danger">{{ errors.first('top') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('limit')}" label="Max Limit">
							<money v-model="models.limit" class="form-control"></money>
							<input type="hidden" v-model="models.limit" v-validate="'required'" data-vv-name="limit"/>
							<div v-if="errors.has('limit')">
								<p class="text-danger">{{ errors.first('limit') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Contact Number')}" v-if="models.need_contract == 1" label="Contract Number">
							<b-form-input v-model="models.contract_number" v-validate="'required'" data-vv-name="Contact Number">
							</b-form-input>
							<div v-if="errors.has('Contact Number')">
								<p class="text-danger">{{ errors.first('Contact Number') }}</p>
							</div>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Member Information</h5>
						<b-form-group label="Is Member?">
							<div class="col-sm-12 no-padding">
								<label class="radio-inline no-padding">
									<input type="radio" v-model="models.is_member" :value="1">
									<span class="badge badge-success">Yes</span>
								</label>
								<label class="radio-inline">
									<input type="radio" v-model="models.is_member" :value="0">
									<span class="badge badge-danger">No</span>
								</label>
							</div>
						</b-form-group>

						<b-row >
							<b-col md=6>
								<b-form-group v-if="models.is_member === 1" label="Member Valid From">
									<b-form-input type="date" v-model="models.member_start_at" v-validate="'required'" data-vv-name="Member Valid From">
									</b-form-input>
									<div v-if="errors.has('Member Valid From')">
										<p class="text-danger">{{ errors.first('Member Valid From') }}</p>
									</div>
								</b-form-group>
							</b-col>

							<b-col md=6>
								<b-form-group v-if="models.is_member === 1" label="Member Valid Untils">
									<b-form-input type="date" v-model="models.member_expired_at" v-validate="'required'" data-vv-name="Member Valid Untils">
									</b-form-input>
									<div v-if="errors.has('Member Valid Untils')">
										<p class="text-danger">{{ errors.first('Member Valid Untils') }}</p>
									</div>
								</b-form-group>
							</b-col>
						</b-row>

						<b-form-group label="Card Number" v-if="models.is_member === 1">
							<b-form-input type="number" v-model="models.card_number">
							</b-form-input>
						</b-form-group>
						
						<b-form-group label="Status">
							<div class="col-sm-12 no-padding">
								<label class="radio-inline no-padding">
									<input type="radio" v-model="models.status" value="active">
									<span class="badge badge-success">Active</span>
								</label>
								<label class="radio-inline">
									<input type="radio" v-model="models.status" value="inactive">
									<span class="badge badge-danger">Inactive</span>
								</label>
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
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'FormCustomer',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				isPICAdmin: false,
				extractingCoordinates: false,
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					branch_id: this.$cookies.get('branchId'),
					customer_type_id: "",
					name: "",
					phone: "",
					email: "",
					address: "",
					province_id: "",
					city_id: "",
					maps: "",
					latitude: "",
					longitude: "",
					pic_name: "",
					pic_phone: "",
					pic_notes:"",
					pic_admin: null,
					pic_admin_phone: "",
					top: 0,
					limit: 0,
					status: "active",
					is_member:0,
					is_new_customer: true,
					need_contract: 0,
					contract_number: "",
					member_expired_at: null,
					card_number:null,
					deposit: 0,
					member_start_at:null,
					phone_alternative:null
				},
				masters: {
					customer_types: [],
					provinces: [],
					cities: []
				}
			}
		},
		async created() {
			let _ = this
			await _.getById();
			_.getCustomerTypes();
			_.getProvinces();
			_.isPICAdmin = (_.models.pic_admin !== null) ? true : false
		},
		watch: {
			isPICAdmin(newValue) {
				if (!newValue) {
					// If isPICAdmin is unchecked, set the values to null
					this.models.pic_admin = null;
					this.models.pic_admin_phone = null;
				}
			}
		},
		methods: {
			async getById() {
				const _ = this;
				if (_.$route.params.id) {
					await _.$axios.get(`${api.customer}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
							});
							_.models.need_contract = _.models.contract_number ? 1 : 0;
							_.getCities(false);
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getCustomerTypes(){
				const _ = this;
				_.$axios
				.get(`${api.customer_type}`, {
					params: {
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.customer_types = res.data.data.data);
			},
			getLimitTop(){
				const _ = this;
				_.masters.customer_types.forEach((v) => {
					if(v.id == _.models.customer_type_id){
						_.models.limit = v.limit;
						_.models.top = v.top;
						_.models.need_contract = v.need_contract;
					}
				});
			},
			getProvinces(){
				const _ = this;
				_.$axios
				.get(`${api.province}`, {
					params: {
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.provinces = res.data.data);
			},
			getCities(setCityValue){
				const _ = this;
				_.$axios
				.get(`${api.city}`, {
					params: {
						province_id: _.models.province_id,
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res =>{
					if(setCityValue){
						_.models.city_id = '';
					}
					_.masters.cities = res.data.data
				});
			},
			async checkNameExists(name) {
        		const res = await this.$axios.get(`${api.customer}/check-name`, { params: { name } });
        		return res.data.exists;
    		},
			doSave() {
			// save () {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.customer, _.models);
						} else {
							request = _.$axios.post(`${api.customer}/${_.$route.params.id}`, _.models);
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
			async save() {
    			const _ = this;
    			_.$validator.validate().then(async valid => {
        			if (valid) {
            			// Cek nama customer, baik tambah maupun edit
            			const exists = await _.checkNameExists(_.models.name);

            			// Jika tambah, atau edit dan nama sudah ada serta nama yang diinput bukan milik sendiri
            			if (exists) {
                			// Jika edit, pastikan nama yang sama bukan milik sendiri
                			let isOwn = false;
                			if (_.$route.params.id) {
                    			// Ambil data customer by id
                    			const res = await _.$axios.get(`${api.customer}/${_.$route.params.id}`);
                    			const current = res.data.data.name;
                    			if (current && current.toLowerCase() === _.models.name.toLowerCase()) {
                        			isOwn = true;
			                    }
            			    }
                			if (!isOwn) {
                    			_.$dialog.confirm(
			                        `
            			            <div class="delete-dialog-custom text-center">
                        			    <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            			<div class="mb-1 mt-3 font-weight-bold">
                                			Customer name is already registered.<br>
                                			Do you want to proceed with saving?
                            			</div>
                        			</div>
                        			`,
                        			{
                            			okText: '<i class="fa fa-check"></i> Yes, Proceed',
                            			okClass: 'btn btn-primary',
                            			cancelText: 'Cancel',
                            			html: true
			                        }
            			        ).then(() => {
                        			_.doSave();
                    			});
                    			return;
			                }
            			}
            			_.doSave();
        			} else {
            			window.scrollTo(0, 0);
			        }
    			});
			},
			submitForm() {
				// Perform additional validation before submitting the form
				if (this.models.is_member === 1 && this.models.member_start_at && this.models.member_expired_at) {
					const startAt = new Date(this.models.member_start_at);
					const expiredAt = new Date(this.models.member_expired_at);

					// Check if Member Valid Until is greater than or equal to Member Valid From
					if (expiredAt < startAt) {
					// Show an error message or handle the validation error as needed
					this.$bvToast.toast('Member Valid Until must be greater than or equal to Member Valid From', {
						title: 'Validation Error',
						variant: 'danger',
					});
					return false;
					}
				}

				// Proceed with form submission if validation passes
				// Your form submission logic here

				return true;
			},
			openMapsPopup() {
    			const rawUrl = (this.models.maps || '').trim();
    			const url = rawUrl
        			? (/^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`)
        			: 'https://www.google.com/maps';

    			const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(
        			navigator.userAgent
    			);

    			if (isMobile) {
        			window.location.href = url;
        			return;
    			}

    			const width = 1200;
    			const height = 600;
    			const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
    			const top = window.screenY + Math.max(0, (window.outerHeight - height) / 2);

    			window.open(
        			url,
        			'CustomerMapsPopup',
        			`width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
    			);
			},
			async extractCoordinatesFromMaps() {
    			const _ = this;
    			const rawUrl = (_.models.maps || '').trim();

    			if (!rawUrl) {
        			_.$refs.response.setResponse('Please fill Maps URL first.', 'danger');
        			return;
    			}

    			_.extractingCoordinates = true;

    			try {
        			const res = await _.$axios.post(`${api.maps}/extract-coordinate`, {
            			url: rawUrl,
        			});

        			const data = res.data.data || {};

        			_.models.maps = data.resolved_url || _.models.maps;
        			_.models.latitude = data.latitude;
        			_.models.longitude = data.longitude;

        			_.$bvToast.toast('Coordinates loaded successfully.', {
            			title: 'Success',
            			variant: 'success',
        			});
    			} catch (error) {
        			const message = error && error.response && error.response.data && error.response.data.message
            			? error.response.data.message
            			: 'Failed to extract coordinates.';
        			_.$refs.response.setResponse(message, 'danger');
    			} finally {
        			_.extractingCoordinates = false;
			    }
			},
		}
	}
</script>