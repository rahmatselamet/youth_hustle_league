<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<span class="badge badge-primary">{{models.no}}</span>
					</strong>
				</div>
				<ResponseAlert ref="response" />

				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Payslip Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="4">
								<b-form-group label="No">
									{{ models.no }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Form Date">
									{{ models.created_at | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Period">
									{{ models.start_date | formatDate }} - {{ models.end_date | formatDate }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>

				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Employee Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row v-if="models.employee_detail">
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.employee_detail.nik }} - {{ models.employee_detail.name }}
								</b-form-group>
								<b-form-group label="Grade">
									{{ models.employee_detail.employee_grade ? models.employee_detail.employee_grade.name : '-' }}
								</b-form-group>
								<b-form-group label="Level">
									{{ models.employee_detail.employee_level ? models.employee_detail.employee_level.name : '-' }} | {{ models.employee_detail.employee_level.basic_salary | currency }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Email">
									{{ models.employee_detail.email || '-' }}
								</b-form-group>
								<b-form-group label="Phone">
									{{ models.employee_detail.phone || '-' }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.employee_detail.address }}<br>
									<template v-if="models.employee_detail.city && models.employee_detail.province">
										{{ models.employee_detail.city.name }} {{ models.employee_detail.province.name }}
									</template>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>

				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Salary Component
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Total Work Hour">
									{{ models.total_work_hours }} Hours
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Actual Work Hour">
									{{ models.actual_work_hours }} Hours
								</b-form-group>
							</b-col>
						</b-row>
						<b-row>
							<p class="col-md-12 justify-content-start fw-700 text-success" style="font-size: 20px;">Debit</p>
							<template v-for="(v,k) in models.items"> 
								<b-col v-if="v.type == 'D'" :key="k" md="6">
									<b-form-group :label="v.note">
										{{ v.amount | currency }}
										<div v-if="v.name === 'Monthly Bonus' && models.start_date_bonus && models.end_date_bonus" style="font-size: 12px; color: #888;">
               								Period: {{ models.start_date_bonus | formatDate }} - {{ models.end_date_bonus | formatDate }}
            							</div>
									</b-form-group>
								</b-col>
							</template>

							<p class="col-md-12 justify-content-start fw-700 text-danger" style="font-size: 20px;">Credit</p>
							<template v-for="(v,k) in models.items"> 
								<b-col v-if="v.type == 'K'" :key="k" md="6">
									<b-form-group :label="v.note">
										{{ v.amount | currency }}
									</b-form-group>
								</b-col>
							</template>
						</b-row>
					</b-col>
				</b-row>

				<b-row v-if="models.final_score > 0" class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Report
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Attendance">
									{{ models.actual_absent_percentage | currency }}%
								</b-form-group>
								<b-form-group label="Cleanliness">
									{{ models.actual_cleanliness_percentage | currency }}%
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Productivity">
									{{ models.actual_sop_percentage | currency }}%
								</b-form-group>
							</b-col>
						</b-row>
						<b-row>
							<b-col md="6">
								<b-form-group label="Report Score">
									{{ models.final_score | currency }}%
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Criteria">
									{{ models.score_criteria }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>

				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Summary
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="12">
								<b-form-group label="Total Debit">
									{{ models.total_debit | currency }}
								</b-form-group>
								<b-form-group label="Total Credit">
									{{ models.total_credit | currency }}
								</b-form-group>
								<b-form-group label="Take Home Pay">
									<h5>{{ models.take_home_pay | currency }}</h5>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>

				<template #footer>
					<template>
						<div class="d-flex justify-content-between align-items-center">
							<div>
								<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
									<i class="fa fa-arrow-left mr-2"></i>
									Back
								</button>
							</div>
							<div class="d-flex align-items-center">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-trash mr-1"></i>
									Delete
								</button>
								<button type="button" @click="printPayslip" class="btn btn-dark-blue pull-right">
									<i class="fa fa-print"></i>
								</button>
							</div>
						</div>
					</template>
				</template>
			</b-card>
		</div>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewPayslip',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					employee_detail: {},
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
					_.$axios.get(`${api.payslip}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			printPayslip(){
				const _ = this
				window.open(_.models.print_url);
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this payslip ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Payslip',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.payslip}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
		},
	}
</script>