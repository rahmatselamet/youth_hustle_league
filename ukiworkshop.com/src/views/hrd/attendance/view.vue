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
						Employee Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row v-if="models.employee">
							<b-col md="6">
								<b-form-group label="Employee Name">
									{{ models.employee.nik }} - {{ models.employee.name }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Email">
									{{ models.employee.email || '-' }}
								</b-form-group>
							</b-col>
							
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.employee.phone || '-' }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Address">
									{{ models.employee.address }}<br>
									<template v-if="models.employee.city && models.employee.province">
										{{ models.employee.city.name }} {{ models.employee.province.name }}
									</template>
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
								<b-form-group label="Date">
									{{ models.date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Entered at">
									{{ models.entered_at | formatTime }}
								</b-form-group>
								<b-form-group label="Actual Entered at">
									{{ models.actual_entered_at | formatTime }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Leaved at">
									{{ models.leaved_at | formatTime }}
								</b-form-group>
								<b-form-group label="Actual Leaved at">
									{{ models.actual_leaved_at | formatTime }}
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
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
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
		name: 'ViewAttendance',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					employee: {},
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
					_.$axios.get(`${api.attendance}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this attendance ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Attendance',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.attendance}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
		},
	}
</script>