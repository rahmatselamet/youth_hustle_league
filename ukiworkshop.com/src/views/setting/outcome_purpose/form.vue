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

						<!-- Common fields -->
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Name">
						<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="name"></b-form-input>
						<div v-if="errors.has('name')">
							<p class="text-danger">{{ errors.first('name') }}</p>
						</div>
						</b-form-group>

						<!-- Conditional fields for cashless -->
						
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('code')}" label="Code">
							<b-form-input v-model="models.code" v-validate="'required'" data-vv-name="code"></b-form-input>
							<div v-if="errors.has('code')">
							<p class="text-danger">{{ errors.first('code') }}</p>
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
		name: 'FormOutcomePurpose',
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
					code: ""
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
					_.$axios.get(`${api.purpose_outcomes}/${_.$route.params.id}`)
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
							request = _.$axios.post(api.purpose_outcomes, requestData);
						} else {
							request = _.$axios.patch(`${api.purpose_outcomes}/${_.$route.params.id}`, requestData);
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