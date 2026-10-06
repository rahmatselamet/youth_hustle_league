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
						Period Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="4">
								<b-form-group label="Start Date" v-bind:class="{'is-invalid': errors.has('Start Date')}">
									<input type="date" class="form-control" v-model="models.start_date" v-validate="'required'" data-vv-name="Start Date"/>
									<div v-if="errors.has('Start Date')">
										<p class="text-danger">{{ errors.first('Start Date') }}</p>
									</div>
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="End Date" v-bind:class="{'is-invalid': errors.has('End Date')}">
									<input type="date" class="form-control" v-model="models.end_date" v-validate="'required'" data-vv-name="End Date"/>
									<div v-if="errors.has('End Date')">
										<p class="text-danger">{{ errors.first('End Date') }}</p>
									</div>
								</b-form-group>
							</b-col>
						</b-row>
						<b-row>
							<b-col md="12">
								<b-form-group label="">
									<label class="checkbox-inline no-padding">
										<input type="checkbox" v-model="models.fl_generate_bonus" :true-value="true" :false-value="false">
										Generate Monthly Bonus and Report
									</label>
								</b-form-group>
							</b-col>
							<template v-if="models.fl_generate_bonus">
								<b-col md="4">
									<b-form-group label="Start Date Bonus" v-bind:class="{'is-invalid': errors.has('Start Date Bonus')}">
										<input type="date" class="form-control" v-model="models.start_date_bonus" v-validate="'required'" data-vv-name="Start Date Bonus"/>
										<div v-if="errors.has('Start Date Bonus')">
											<p class="text-danger">{{ errors.first('Start Date Bonus') }}</p>
										</div>
									</b-form-group>
								</b-col>
								<b-col md="4">
									<b-form-group label="End Date Bonus" v-bind:class="{'is-invalid': errors.has('End Date Bonus')}">
										<input type="date" class="form-control" v-model="models.end_date_bonus" v-validate="'required'" data-vv-name="End Date Bonus"/>
										<div v-if="errors.has('End Date Bonus')">
											<p class="text-danger">{{ errors.first('End Date Bonus') }}</p>
										</div>
									</b-form-group>
								</b-col>
							</template>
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
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'FormPayslip',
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
					start_date: "",
					end_date: "",
					fl_generate_bonus: false,
					start_date_bonus: "",
					end_date_bonus: "",
				},
				masters: {
					
				},
			}
		},
		created() {

		},
		methods: {
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post(`${api.payslip}/generate`, _.models)
							.then(res => {
								// Tampilkan pesan sukses (termasuk info skip) sebelum redirect
								_.$refs.response.setResponse(res.data.message, 'success');
								setTimeout(() => {
									_.$router.push({
										name: _.config.uri
									})
								}, 5000); // kasih delay 10 detik supaya user sempat baca pesan
							})
							.catch(error => {
    							_.$refs.response.setResponse(error.response.data.message, 'danger');
							});
					} else {
						window.scrollTo(0, 0);
					}
				});
			}
		},
	}
</script>