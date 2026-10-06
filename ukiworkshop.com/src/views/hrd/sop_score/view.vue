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
						Date Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="4">
								<b-form-group label="Date">
									{{ models.date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Score">
									{{ models.score }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<template #footer>
					<template>
						<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
							Edit
						</router-link>
						<b-button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-min-width float-right">
							Delete
						</b-button>
						<b-button type="button" variant="light" class="btn-min-width float-right" @click="$router.go(-1)">
							Back
						</b-button>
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
		name: 'ViewSopScore',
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
					_.$axios.get(`${api.sop_score}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm('Are you sure want to delete this data?', {
						"okText": "Yes",
						"cancelText": "No"
					})
					.then(() => {
						_.$axios.delete(`${api.sop_score}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
		},
	}
</script>