<template>
	<form class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}} 
						<span class="badge badge-primary">{{models.nik}}</span>
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="2" class="mb-2 text-center">
						<b-img :src="models.photo" thumbnail />
					</b-col>
					<b-col md="10" class="mb-2">
						<b-row>
							<b-col md="6" class="mb-2">
								<b-form-group label="Name">
									{{models.name}}
								</b-form-group>
								<b-form-group label="Gender">
									{{models.gender === 'L' ? 'Male' : 'Female'}}
								</b-form-group>
								<b-form-group label="Identity Card Number">
									{{models.identity_card_number}}
								</b-form-group>
							</b-col>
							<b-col md="6" class="mb-2">
								<b-form-group label="Birth Place">
									{{models.birth_place}}
								</b-form-group>
								<b-form-group label="Date of Birth">
									{{models.dob | formatDate}}
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Contact Information</h5>
						<b-row>
							<b-col md="6" class="mb-2">
								<b-form-group label="Phone">
									{{models.phone}}
								</b-form-group>
							</b-col>
							<b-col md="6" class="mb-2">
								<b-form-group label="Email">
									{{models.email}}
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Address Information</h5>
						<b-row>
							<b-col md="6">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Address')}" label="Address">
									{{models.address}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Province">
									{{models.province.name}}
								</b-form-group>
								<b-form-group label="City">
									{{models.city.name}}
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Administration Information</h5>
						<b-row>
							<b-col md="6">
								<b-form-group  label="Status">
									{{models.status}}
								</b-form-group>
								<b-form-group label="Position">
									{{models.role ? models.role.name : "-"}}
								</b-form-group>
								<template v-if="models.role">
									<b-form-group v-if="models.role.name === 'Mechanic'" label="Stall">
										{{models.stall ? models.stall.name : "-"}}
									</b-form-group>
									<b-form-group v-if="models.role.name === 'Mechanic'" label="Foreman">
										{{models.karu ? models.karu.name : "-"}}
									</b-form-group>
								</template>
								<b-form-group label="Bank Name">
									{{models.bank_name}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Date of Start Work">
									{{models.start_work | formatDate}}
								</b-form-group>
								<b-form-group label="Salary Group">
									{{models.salary_group}} | {{ models.employee_level.basic_salary | currency }}
								</b-form-group>
								<b-form-group label="Account Number">
									{{models.account_number}}
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Uniform Size Information</h5>
						<b-row>
							<b-col md="6">
								<b-form-group label="Clothes Size">
									{{models.clothes_size}}
								</b-form-group>
								<b-form-group label="Trouser Size">
									{{models.trouser_size}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Shoe Size">
									{{models.shoe_size}}
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Report</h5>
						<b-row>
							<b-form-group class="col-md-2" label="Start Date">
								<b-form-input type="date" v-model="config.start_date" @change="getReport">
								</b-form-input>
							</b-form-group>
							<b-form-group class="col-md-2" label="End Date">
								<b-form-input type="date" v-model="config.end_date" @change="getReport">
								</b-form-input>
							</b-form-group>
						</b-row>
						<b-row>
							<b-col md="3">
								<b-form-group label="Productivity">
									{{formattedNumber(report.productivity)}}%
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Attendance">
									{{formattedNumber(report.attendance)}}%
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Cleanliness">
									{{formattedNumber(report.cleanliness)}}%
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Actual Work Day">
									{{formattedNumber(report.actual_work_day)}} Days
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Actual Work Hour">
									{{formattedNumber(report.actual_work_hour)}} Hours
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Total Late">
									{{formattedNumber(report.total_late)}} Minutes
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Total Early Leave">
									{{formattedNumber(report.total_early_leave)}} Minutes
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Target Revenue">
									{{formattedNumber(report.target_revenue)}}
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Report Score">
									{{formattedNumber(report.score)}}
								</b-form-group>
							</b-col>
							<b-col md="3">
								<b-form-group label="Bonus">
									{{formattedNumber(report.bonus)}}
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
						<div class="d-flex align-items-center">
							<button v-if="$store.state.permission.delete" type="button" @click="destroy()" title="Delete" class="btn-action text-danger mr-2">
								<i class="fa fa-trash mr-2"></i>
								Delete
							</button>
							<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn btn-primary">
								<i class="fa fa-pencil mr-2"></i>
								Edit
							</router-link>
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
	import { formattedNumber } from '@/utils/helpers';
	import moment from 'moment';

	export default {
		name: 'ViewUser',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					start_date: moment().startOf('month').format('YYYY-MM-DD'),
					end_date: moment().endOf('month').format('YYYY-MM-DD')
				},
				models: {},
				report: {}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getReport();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.user}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models = data;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getReport() {
				const _ = this;
				_.$axios.get(`${api.user}/report/${_.$route.params.id}`, {
					params: {
						start_date: _.config.start_date,
						end_date: _.config.end_date,
					}
				})
				.then(res => {
					const { data } = res.data;
					_.report = data;
				});
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete<br>this employee data ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Employee',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.user}/${_.models.id}`)
						.then(res => {
							_.$refs.response.setResponse(res.data.message, 'success');
							_.$router.push({
								name: _.config.uri
							})
						})
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			formattedNumber(val) {
				return formattedNumber(val);
			}
		}
	}
</script>