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
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('code')}" label="Code">
							<b-form-input v-model="models.code" v-validate="'required'" data-vv-name="code">
							</b-form-input>
							<div v-if="errors.has('code')">
								<p class="text-danger">{{ errors.first('code') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
							</div>
						</b-form-group>

						
						
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('top')}" label="Max Due Date">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>Day</strong></b-input-group-text>
								</template>
								<b-form-input v-model="models.top" v-validate="'required'"
									data-vv-name="top"  type="number" step="any">
								</b-form-input>
								<div v-if="errors.has('top')">
									<p class="text-danger">{{ errors.first('top') }}</p>
								</div>
							</b-input-group>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('limit')}" label="Max Limit">
							<money class="form-control" v-model="models.limit"  v-validate="'required'" data-vv-name="limit">
							</money>
							<div v-if="errors.has('limit')">
								<p class="text-danger">{{ errors.first('limit') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Need Contract Number?">
							<div class="col-sm-12 no-padding">
								<label class="radio-inline no-padding">
									<input type="radio" v-model="models.need_contract" :value="1">
									Yes
								</label>
								<label class="radio-inline">
									<input type="radio" v-model="models.need_contract" :value="0">
									No
								</label>
							</div>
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
		name: 'FormCusType',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					name: "",
					top : 0,
					limit : 0,
					need_contract: 0,
					status: "active",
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
					_.$axios.get(`${api.customer_type}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.code = data.code;
							_.models.name = data.name;
							_.models.top = data.top;
							_.models.limit = data.limit;
							_.models.need_contract = data.need_contract;
							_.models.status = data.status;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.customer_type, _.models);
						} else {
							request = _.$axios.post(`${api.customer_type}/${_.$route.params.id}`, _.models);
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