<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{ $route.meta.label }}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="6" class="mb-2 mx-auto">

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('type') }" label="Type">
							<b-form-select v-model="models.type" v-validate="'required'" data-vv-name="type">
								<b-form-select-option v-for="type in types" :key="type.value" :value="type.value">{{
									type.label }}</b-form-select-option>
							</b-form-select>
							<div v-if="errors.has('type')">
								<p class="text-danger">{{ errors.first('type') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('year') }" label="Year">
							<b-form-select v-model="models.year" :options="master.yearOptions" id="year-select"
								class="mb-4">
								<option :value="null" disabled>Select an option</option>
							</b-form-select>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('quarter') }" label="Quarter">
							<b-form-select v-model="models.quarter" v-validate="'required'" data-vv-name="quarter">
								<b-form-select-option :value="1">1</b-form-select-option>
								<b-form-select-option :value="2">2</b-form-select-option>
								<b-form-select-option :value="3">3</b-form-select-option>
								<b-form-select-option :value="4">4</b-form-select-option>
							</b-form-select>
							<div v-if="errors.has('quarter')">
								<p class="text-danger">{{ errors.first('quarter') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('amount') }" label="Amount">
							<!-- <b-form-input v-model="models.amount" v-validate="'required'" data-vv-name="amount"></b-form-input> -->
							<money v-model="models.amount" class="form-control"></money>
							<div v-if="errors.has('amount')">
								<p class="text-danger">{{ errors.first('amount') }}</p>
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
	name: 'FormWallet',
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
				type: '',
				amount: "",
				quarter: "",
				year: null,
			},
			master: {
				yearOptions: []
			},
			types: [
				{ value: 'outcome', label: 'Outcome' },
				{ value: 'purchase_order', label: 'Purchase Order' },
				{ value: 'unit', label: 'Unit' },
				{ value: 'revenue', label: 'Revenue' },
				{ value: 'service', label: 'Service' },
				{ value: 'part', label: 'Part' },
				{ value: 'sales_order', label: 'Sales Order' },
				{ value: 'nett', label: 'Nett' }
			]
		}
	},
	created() {
		let _ = this
		_.getById();
		_.initializeYearOptions();
	},
	methods: {
		initializeYearOptions() {
			this.master.yearOptions = this.getYearOptions();
		},
		getYearOptions() {
			const currentYear = new Date().getFullYear();
			const startYear = 2020;
			let options = [];

			for (let year = startYear; year <= currentYear; year++) {
				options.push({ value: year, text: year.toString() });
			}

			return options;
		},
		getById() {
			const _ = this;
			if (_.$route.params.id) {
				_.$axios.get(`${api.budget}/${_.$route.params.id}`)
					.then(res => {
						const { data } = res.data;
						_.models = data
					}).catch(() => _.$router.push({
						name: 'page404'
					}));
			}
		},
		save() {
			const _ = this;
			_.$validator.validate().then(valid => {
				if (valid) {
					let requestData = _.models;
					let request = "";
					if (!_.$route.params.id) {
						request = _.$axios.post(api.budget, requestData);
					} else {
						request = _.$axios.patch(`${api.budget}/${_.$route.params.id}`, requestData);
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