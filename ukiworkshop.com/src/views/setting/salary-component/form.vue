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
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Position')}" label="Position">
							<select v-model="models.role_id" v-validate="'required'" data-vv-name="Position"
								class="form-control">
								<option value="">Select Position</option>
								<option v-for="(v,i) in masters.roles" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Position')">
								<p class="text-danger">{{ errors.first('Position') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Code')}" label="Code">
							<b-form-input v-model="models.code" v-validate="'required'" data-vv-name="Code">
							</b-form-input>
							<div v-if="errors.has('Code')">
								<p class="text-danger">{{ errors.first('Code') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Amount')}" label="Amount">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>Rp</strong></b-input-group-text>
								</template>
								<money class="form-control" v-model="models.amount">
								</money>
							</b-input-group>
							<input type="hidden" v-model="models.amount" v-validate="'required'" data-vv-name="Amount"/>
							<div v-if="errors.has('Amount')">
								<p class="text-danger">{{ errors.first('Amount') }}</p>
							</div>
						</b-form-group>
					</b-col>
				</b-row>
				<template #footer>
					<b-button type="submit" variant="primary" class="btn-min-width float-right">
						Save
					</b-button>
					<b-button type="button" variant="light" class="btn-min-width float-right" @click="$router.go(-1)">
						Back
					</b-button>
				</template>
			</b-card>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'FormSalaryComponent',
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
					role_id: "",
					code: "",
					name: "",
					amount: "",
				},
				masters: {
					roles: []
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getRoles();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.salary_component}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.branch_id = data.branch_id;
							_.models.role_id = data.role_id;
							_.models.code = data.code;
							_.models.name = data.name;
							_.models.amount = data.amount;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getRoles() {
				const _ = this
				_.$axios.get(api.role, {
					params: {
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				}).then(res => _.masters.roles = res.data.data.data);
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.salary_component, _.models);
						} else {
							request = _.$axios.post(`${api.salary_component}/${_.$route.params.id}`, _.models);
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