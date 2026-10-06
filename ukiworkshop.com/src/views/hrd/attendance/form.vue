<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">
						{{$route.meta.label}}
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Employee Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="12">
								<b-form-group label="Employee">
									<div class="form-group-border p-2">
										<div class="text-center">
											<input type="hidden" v-validate="'required'" v-model="models.employee_id" data-vv-name="Employee">
											<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('employee_id')">
												<i class="fa fa-search mr-2" /> Search Employee
											</a>
										</div>
										<b-form-group class="mt-2" v-if="models.employee.id">
											Name : {{ models.employee.name }} <br>
											<p class="m-0" v-if="models.employee">
												Address : {{ models.employee.address }}<br>
												<template v-if="models.employee.city && models.employee.province">
													{{ models.employee.city.name }} {{ models.employee.province.name }}
												</template>
											</p>
											<p class="m-0" v-if="models.employee">Phone : {{ models.employee.phone }}</p>
										</b-form-group>
									</div>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Date and Time Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="4">
								<b-form-group label="Date" v-bind:class="{'is-invalid': errors.has('Date')}">
									<input type="date" class="form-control" v-model="models.date" v-validate="'required'" data-vv-name="Date"/>
									<div v-if="errors.has('Date')">
										<p class="text-danger">{{ errors.first('Date') }}</p>
									</div>
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Entered at" v-bind:class="{'is-invalid': errors.has('Entered at')}">
									<vue-timepicker format="HH:mm" :input-class="'form-control'" :hide-clear-button="true" v-model="models.entered_at"></vue-timepicker>
									<input type="hidden" v-model="models.entered_at.HH" v-validate="'required'" data-vv-name="Entered at"/>
									<div v-if="errors.has('Entered at')">
										<p class="text-danger">{{ errors.first('Entered at') }}</p>
									</div>
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Leaved at">
									<vue-timepicker format="HH:mm" :input-class="'form-control'" v-model="models.leaved_at"></vue-timepicker>
								</b-form-group>
							</b-col>
						</b-row>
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
			<EmployeeModal ref="employee_modal" @selectEmployee="selectEmployee"/>
		</div>
	</form>
</template>
<style>
.vue__time-picker input.display-time{
	width: 100%;
	height: calc(2.5em + 0.75rem + 2px);
	border: 1px solid var(--uki-border-soft, rgba(177, 76, 14, 0.2509803922));
}
</style>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import EmployeeModal from '@/components/modals/employee';
	import moment from 'moment';

	import VueTimepicker from 'vue2-timepicker';
	import 'vue2-timepicker/dist/VueTimepicker.css';

	export default {
		name: 'FormAttendance',
		components: {
			ResponseAlert,
			EmployeeModal,
			VueTimepicker
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					branch_id: this.$cookies.get('branchId'),
					date: moment().format('YYYY-MM-DD'),
					entered_at: {
						HH: moment().format('HH'),
						mm: moment().format('mm'),
					},
					leaved_at: {
						HH: null,
						mm: null
					},
					employee_id: "",
					employee: {},
				},
				masters: {
					
				},
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		methods: {
			selectEmployee(target, row){
				const _ = this;
				_.models.employee_id = row.id;	
				_.models.employee = row;
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.attendance}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.date = moment(data.date, 'YYYY-MM-DD').format('YYYY-MM-DD');
							_.models.employee_id = data.employee_id;
							_.models.employee = data.employee;
							_.models.entered_at = {
								HH: moment(data.actual_entered_at, 'YYYY-MM-DD HH:mm:ss').format('HH'),
								mm: moment(data.actual_entered_at, 'YYYY-MM-DD HH:mm:ss').format('mm'),
							};
							if(data.leaved_at){
								_.models.leaved_at = {
									HH: moment(data.actual_leaved_at, 'YYYY-MM-DD HH:mm:ss').format('HH'),
									mm: moment(data.actual_leaved_at, 'YYYY-MM-DD HH:mm:ss').format('mm'),
								}
							}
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
							request = _.$axios.post(api.attendance, _.models);
						} else {
							request = _.$axios.put(`${api.attendance}/${_.$route.params.id}`, _.models);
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
		},
	}
</script>