src/views/sestting/asset form.vue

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
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Invoice Number')}" label="Invoice Number">
							<b-form-input v-model="models.invoice_number" v-validate="'required'" data-vv-name="Invoice Number">
							</b-form-input>
							<div v-if="errors.has('Invoice Number')">
								<p class="text-danger">{{ errors.first('Invoice Number') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Supplier')}" label="Supplier">
							<b-form-input v-model="models.supplier_id" v-validate="'required'" data-vv-name="Supplier">
							</b-form-input>
							<div v-if="errors.has('Supplier')">
								<p class="text-danger">{{ errors.first('Supplier') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="name">
							</b-form-input>
							<div v-if="errors.has('name')">
								<p class="text-danger">{{ errors.first('name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Brand')}" label="Brand">
							<b-form-input v-model="models.brand" v-validate="'required'" data-vv-name="Brand">
							</b-form-input>
							<div v-if="errors.has('Brand')">
								<p class="text-danger">{{ errors.first('Brand') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Model')}" label="Model">
							<b-form-input v-model="models.model" v-validate="'required'" data-vv-name="Model">
							</b-form-input>
							<div v-if="errors.has('Model')">
								<p class="text-danger">{{ errors.first('Model') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Type')}" label="Type">
							<b-form-input v-model="models.type" v-validate="'required'" data-vv-name="Type">
							</b-form-input>
							<div v-if="errors.has('Type')">
								<p class="text-danger">{{ errors.first('Type') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Serial Number')}" label="Serial Number">
							<b-form-input v-model="models.serial_number" v-validate="'required'" data-vv-name="Serial Number">
							</b-form-input>
							<div v-if="errors.has('Serial Number')">
								<p class="text-danger">{{ errors.first('Serial Number') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Acquisition Value')}" label="Acquisition Value">
    						<b-form-input 
        						v-model="models.acquisition_value"
        						v-validate="'required'" 
        						data-vv-name="Acquisition Value"
        						@input="formatRupiah('acquisition_value')"
    						></b-form-input>
    						<div v-if="errors.has('Acquisition Value')">
        						<p class="text-danger">{{ errors.first('Acquisition Value') }}</p>
    						</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Economic Age')}" label="Economic Age">
							<b-form-input v-model="models.economic_age" v-validate="'required'" data-vv-name="Economic Age">
							</b-form-input>
							<div v-if="errors.has('Economic Age')">
								<p class="text-danger">{{ errors.first('Economic Age') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Residual Value')}" label="Residual Value">
    						<b-form-input 
        						v-model="models.residual_value" 
        						v-validate="'required'" 
        						data-vv-name="Residual Value" 
        						:placeholder="suggestedResidualPlaceholder"
        						@input="formatRupiah('residual_value')"
    						></b-form-input>
    						<div v-if="errors.has('Residual Value')">
        					<p class="text-danger">{{ errors.first('Residual Value') }}</p>
    						</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Asset Location')}" label="Asset Location">
							<b-form-input v-model="models.asset_location" v-validate="'required'" data-vv-name="Asset Location">
							</b-form-input>
							<div v-if="errors.has('Asset Location')">
								<p class="text-danger">{{ errors.first('Asset Location') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Asset Type')}" label="Asset Type">
							<select v-model="models.asset_type_id" v-validate="'required'" data-vv-name="Asset Type"
								class="form-control">
								<option value="">Select Asset Type</option>
								<option v-for="(v,i) in data.assetTypeOptions" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Asset Type')">
								<p class="text-danger">{{ errors.first('Asset Type') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Purchase Date')}" label="Purchase Date">
							<b-form-input type="date" v-model="models.purchase_date" v-validate="'required'" data-vv-name="Purchase Date">
							</b-form-input>
							<div v-if="errors.has('Purchase Date')">
								<p class="text-danger">{{ errors.first('Purchase Date') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Use Date')}" label="Use Date">
							<b-form-input type="date" v-model="models.usedby_date" v-validate="'required'" data-vv-name="Use Date">
							</b-form-input>
							<div v-if="errors.has('Use Date')">
								<p class="text-danger">{{ errors.first('Use Date') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Annual Tax Payment Date')}" label="Annual Tax Payment Date">
							<b-form-input type="date" v-model="models.annual_tax_payment_date" v-validate="'required'" data-vv-name="Annual Tax Payment Date">
							</b-form-input>
							<div v-if="errors.has('Annual Tax Payment Date')">
								<p class="text-danger">{{ errors.first('Annual Tax Payment Date') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Condition')}" label="Condition">
							<b-form-input v-model="models.condition" v-validate="'required'" data-vv-name="condition">
							</b-form-input>
							<div v-if="errors.has('Condition')">
								<p class="text-danger">{{ errors.first('Condition') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Acquisition Method')}" label="Acquisition Method">
							<b-form-input v-model="models.acquisition_method" v-validate="'required'" data-vv-name="Acquisition Method">
							</b-form-input>
							<div v-if="errors.has('Acquisition Method')">
								<p class="text-danger">{{ errors.first('Acquisition Method') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Note')}" label="Note">
							<b-form-input v-model="models.note" v-validate="'required'" data-vv-name="Note">
							</b-form-input>
							<div v-if="errors.has('Note')">
								<p class="text-danger">{{ errors.first('Note') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Image')}" label="Image">
							<input id="file-input" type="file" accept="image/png, image/gif, image/jpeg, image/jpg" v-on:change="AddPhoto" />
							<div v-if="data.image" class="help-block">
								<a target="_blank" :href="data.image">Show Image</a>
							</div>
							<div v-if="errors.has('Image')">
								<p class="text-danger">{{ errors.first('Image') }}</p>
							</div>
						</b-form-group>
					</b-col>
				</b-row>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"/>
								Back
							</button>
						</div>
						<div>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"/>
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
		name: 'FormAsset',
		components: {
			ResponseAlert
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					invoice_number: "",
					supplier_id: "",
					name: "",
					brand: "",
					model: "",
					type: "",
					serial_number: "",
					acquisition_value: "",
					residual_value: "",
					asset_location: "",
					asset_type_id: "",
					purchase_date: "",
					usedby_date: "",
					condition: "",
					acquisition_method: "",
					economic_age: "",
					note: "",
					photo: "",
					annual_tax_payment_date:"",
					branch_id: this.$cookies.get('branchId'),
					supplier: ""
				},
				acquisition_value: null,
        		residual_value: null,
				data: {
					assetTypeOptions: [],
					image: ""
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getAssetTypes();
			// Tambahan format saat pertama kali load
    		if (_.models.acquisition_value) {
       			_.formatRupiah('acquisition_value');
    		}
    		if (_.models.residual_value) {
        	_.formatRupiah('residual_value');
    		}
		},
		computed: {
			suggestedResidual() {
				const acquisitionValue = parseFloat(this.models.acquisition_value.toString().replace(/\./g, ''));
				if (!isNaN(acquisitionValue)) {
					return (acquisitionValue * 0.45).toFixed(0);
				}
				return null;
			},
			suggestedResidualPlaceholder() {
				return this.suggestedResidual !== null ? ` ${parseInt(this.suggestedResidual).toLocaleString('id-ID')}` : '0';
			},
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.asset}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.data.image = data.photo;
							delete data.photo;
							_.models = data;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getAssetTypes() {
				const _ = this;
				_.$axios.get('asset-type')
					.then(res => {
						const { data } = res.data.data;
						_.data.assetTypeOptions = data;
					});
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						// Unformat dulu
						_.models.acquisition_value = _.models.acquisition_value.toString().replace(/\./g, '');
						_.models.residual_value = _.models.residual_value.toString().replace(/\./g, '');
						let requestData = _.models;
						let formData = new FormData();
						for (const i in requestData) {
							if(_.models[i]){
								formData.append(i, _.models[i]);
							}
						}
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.asset, formData);
						} else {
							request = _.$axios.post(`${api.asset}/${_.$route.params.id}?_method=PATCH`, formData);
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
			// AddPhoto(event) {
			// 	this.models.photo = event.target.files[0];
			// 	this.vars.photo = event.target.files[0];
			// },
			AddPhoto(event) {
    			const file = event.target.files[0];
    			let oldFile = '';
    			// Ambil nama file lama dari URL jika ada
    			if (typeof this.data.image === 'string' && this.data.image.startsWith('http')) {
        			oldFile = this.data.image.replace(/^.*\/storage\//, '');
    			}
    			const formData = new FormData();
    			formData.append('file', file);

				// Tambahkan menu dan branch_id
    			formData.append('menu', 'asset');
    			formData.append('branch_id', this.models.branch_id);

    			if (oldFile) {
        			formData.append('old_file', oldFile);
    			}

    			this.$axios.post('upload', formData)
        			.then(resp => {
            			this.models.photo = resp.data.data.file;
            			this.data.image = resp.data.data.url;
        			});
			},
			formatRupiah(fieldName) {
				let value = this.models[fieldName];
				if (value) {
					value = value.toString().replace(/\D/g, '');
					this.models[fieldName] = parseFloat(value).toLocaleString('id-ID');
				} else {
					this.models[fieldName] = '';
				}
			}
		}
	}
</script>