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
						<!-- Radio buttons for cash or cashless -->
						<b-form-group label="Payment Method">
							<b-form-radio v-model="models.type" value="cash">Cash</b-form-radio>
							<b-form-radio v-model="models.type" value="cashless">Cashless</b-form-radio>
						</b-form-group>

						<!-- Common fields -->
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Wallet Name">
						<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="name"></b-form-input>
						<div v-if="errors.has('name')">
							<p class="text-danger">{{ errors.first('name') }}</p>
						</div>
						</b-form-group>

						<!-- Conditional fields for cashless -->
						<template v-if="models.type === 'cashless'">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('bank_name')}" label="Bank Name">
							<b-form-input v-model="models.bank_name" v-validate="'required'" data-vv-name="bank_name"></b-form-input>
							<div v-if="errors.has('bank_name')">
							<p class="text-danger">{{ errors.first('bank_name') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('account_number')}" label="Account Number">
							<b-form-input type="number" min="0" v-model="models.account_number" v-validate="'required'" data-vv-name="account_number" />
							<div v-if="errors.has('account_number')">
							<p class="text-danger">{{ errors.first('account_number') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('account_name')}" label="Account Name">
							<b-form-input v-model="models.account_name" v-validate="'required'" data-vv-name="account_name"></b-form-input>
							<div v-if="errors.has('account_name')">
							<p class="text-danger">{{ errors.first('account_name') }}</p>
							</div>
						</b-form-group>
						</template>

						<b-form-group label="Cashflow">
    						<b-form-checkbox v-model="models.cashflow" switch>
        						Part of Cashflow
    						</b-form-checkbox>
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
		name: 'FormWallet',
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
					bank_name: "",
					account_number: "",
					account_name: "",
					type: 'cash',
					cashflow: false,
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
					_.$axios.get(`${api.wallet}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models = data
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			validateAccountNumber() {
				const _ = this;
				const accountNumber = _.models.account_number;

				if (accountNumber > 9) {
					_.models.account_number = 9;
				} else if (accountNumber < 0) {
					_.models.account_number = 0;
				}
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let requestData = _.models;
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.wallet, requestData);
						} else {
							request = _.$axios.patch(`${api.wallet}/${_.$route.params.id}`, requestData);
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