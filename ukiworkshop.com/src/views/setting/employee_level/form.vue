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
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Employee Grade')}" label="Employee Grade">
							<select v-model="models.employee_grade_id" v-validate="'required'" data-vv-name="Employee Grade" class="form-control">
								<option value="">Select Employee Grade</option>
								<option v-for="(v,i) in masters.employee_grades" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Employee Grade')">
								<p class="text-danger">{{ errors.first('Employee Grade') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Basic Salary">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>Rp</strong></b-input-group-text>
								</template>
								<money class="form-control" required v-model="models.basic_salary"></money>
							</b-input-group>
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
		name: 'FormEmployeeLevel',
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
					employee_grade_id: "",
					name: "",
					basic_salary: 0,
					status: "active",
				},
				masters: {
					employee_grades: [],
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getEmployeeGrades();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.employee_level}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.branch_id = data.branch_id;
							_.models.employee_grade_id = data.employee_grade_id;
							_.models.name = data.name;
							_.models.basic_salary = data.basic_salary;
							_.models.status = data.status;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getEmployeeGrades() {
				const _ = this
				_.$axios.get(api.employee_grade, {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				}).then(res => _.masters.employee_grades = res.data.data.data);
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.employee_level, _.models);
						} else {
							request = _.$axios.post(`${api.employee_level}/${_.$route.params.id}`, _.models);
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