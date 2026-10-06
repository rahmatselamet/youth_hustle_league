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
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Supplier Type')}" label="Supplier Type">
							<select v-model="models.supplier_type" v-validate="'required'" data-vv-name="Supplier Type" class="form-control">
								<option value="">Select Supplier Type</option>
								<option value="Temporary Supplier">Temporary Supplier</option>
								<option value="Goods Direct Supplier">Goods Direct Supplier</option>
								<option value="Goods Supplier">Goods Supplier</option>
							</select>

							<div v-if="errors.has('Supplier Type')">
								<p class="text-danger">{{ errors.first('Supplier Type') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Address')}" label="Address">
							<textarea class="form-control" rows="3" v-model="models.address" v-validate="'required'" data-vv-name="Address"/>
							<div v-if="errors.has('Address')">
								<p class="text-danger">{{ errors.first('Address') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Phone')}" label="Phone">
							<b-form-input v-model="models.phone" v-validate="'required'" data-vv-name="Phone">
							</b-form-input>
							<div v-if="errors.has('Phone')">
								<p class="text-danger">{{ errors.first('Phone') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Email">
							<b-form-input type="email" v-model="models.email">
							</b-form-input>
						</b-form-group>

						<h5 class="my-4 form-subtitle">Sales Information</h5>
						<b-form-group label="Name">
							<b-form-input v-model="models.sales_name">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Phone">
							<b-form-input v-model="models.sales_phone">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Email">
							<b-form-input type="email" v-model="models.sales_email">
							</b-form-input>
						</b-form-group>
						<h5 class="my-4 form-subtitle">PIC Admin Information</h5>
						<b-form-group label="Name">
							<b-form-input v-model="models.pic_admin_name">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Phone">
							<b-form-input v-model="models.pic_admin_phone">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Email">
							<b-form-input type="email" v-model="models.pic_admin_email">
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
						<h5 class="my-4 form-subtitle">Payment Information</h5>
						
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('payment method')}" label="payment method">
							<select v-model="models.payment_method" v-validate="''" data-vv-name="payment method" class="form-control">
								<option value="">Select payment method</option>
								<option v-for="(v,i) in masters.payment_method" :value="v.name" :key="i">
									{{v.name}}
								</option>
							</select>

							<div v-if="errors.has('payment method')">
								<p class="text-danger">{{ errors.first('payment method') }}</p>
							</div>
						</b-form-group>


						<b-form-group label="Bank Name">
    						<b-form-input v-model="models.bank_name"></b-form-input>
						</b-form-group>
						<b-form-group label="Account Number">
    						<b-form-input v-model="models.no_account"></b-form-input>
						</b-form-group>
						<b-form-group label="Account Name">
    						<b-form-input v-model="models.account_name"></b-form-input>
						</b-form-group>
						<b-form-group label="Status">
							<div class="col-sm-12 no-padding">
								<label class="radio-inline no-padding">
									<input type="radio" v-model="models.status" value="active">
									<span class="badge badge-success">Active</span>
								</label>
								<label class="radio-inline">
									<input type="radio" v-model="models.status" value="incative">
									<span class="badge badge-danger">Incative</span>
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
		name: 'FormSupplier',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					branch_id: this.$cookies.get('branchId'),
					name: "",
					phone: "",
					email: "",
					address: "",
					supplier_type: "",
					payment_method: "",
					no_account: "",
					bank_name: "",
    				account_name: "",
					sales_name: "",
					sales_phone: "",
					sales_email: "",
					pic_admin_name: "",
					pic_admin_phone: "",
					pic_admin_email: "",
					top: 0,
					limit: 0,
					status: "active",
				},
				masters: {
					payment_method: [],
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getPaymentMethod();
			
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.supplier}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getPaymentMethod(){
				const _ = this;
				_.$axios
				.get(`${api.payment_method}`, {})
				.then(res => _.masters.payment_method = res.data.data.data);
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.supplier, _.models);
						} else {
							request = _.$axios.post(`${api.supplier}/${_.$route.params.id}`, _.models);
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
			}
		}
	}
</script>