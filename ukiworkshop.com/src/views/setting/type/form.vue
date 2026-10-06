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
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Manufacturer')}" label="Manufacturer">
							<select v-model="models.brand_id" v-validate="'required'" data-vv-name="Manufacturer"
								class="form-control">
								<option value="">Select Manufacturer</option>
								<option v-for="(v,i) in masters.brands" :value="v.id" :key="i">
									{{ v.name }}
								</option>
							</select>
							<div v-if="errors.has('Manufacturer')">
								<p class="text-danger">{{ errors.first('Manufacturer') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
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
		name: 'FormType',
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
					brand_id: "",
					status: "active",
				},
				masters: {
					brands: [],
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getBrands();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.types}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.name = data.name;
							_.models.brand_id = data.brand_id;
							_.models.status = data.status;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getBrands() {
				const _ = this
				_.$axios.get(api.brand, {
					params: {
						status: 'active',
						orderby: 'name',
						sort: 'asc',
						per_page: 'All',
					}
				}).then(res => _.masters.brands = res.data.data);
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.types, _.models);
						} else {
							request = _.$axios.post(`${api.types}/${_.$route.params.id}`, _.models);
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