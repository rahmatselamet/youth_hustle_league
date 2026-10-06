<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{ $route.meta.label }}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-12">
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-2" label="Start Date">
									<b-form-input type="date" v-model="config.search.start_date" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="End Date">
									<b-form-input type="date" v-model="config.search.end_date" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Purpose">
									<b-form-select v-model="config.search.purpose_id" @change="get">
										<option :value="null" selected>Select Purpose</option>
										<option v-for="purpose in master.purposes" :key="purpose.id"
											:value="purpose.id">
											{{ purpose.name }}
										</option>
									</b-form-select>
								</b-form-group>

								<b-form-group class="col-md-2" label="Employee">
									<b-form-select v-model="config.search.employee_id" @change="get">
										<option :value="null" selected>Select Employee</option>
										<option v-for="employee in master.employees" :key="employee.id"
											:value="employee.id">
											{{ employee.name }}
										</option>
									</b-form-select>
								</b-form-group>
								<button @click="reset" class="btn-action text-muted mb-3">
									<i class="fa fa-refresh mr-2"></i>
									Reset
								</button>
								<button @click="exportExcel" class="btn-action text-success mb-3">
									<i class="fa fa-download mr-2"></i>
									Download Excel
								</button>
							</div>
						</div>
					</b-row>
				</div>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="config.total_data">
								<tr>
									<th v-for="(row, key) in config.headers" :width="row.width" :key="key"
										:class="row.class">
										<a v-if="row.value" class="sort dark-font" v-on:click="sort(row.value)"
											href="javascript:void(0)">
											{{ row.title }}
											<i :id="row.value" class="fa fa-sort"></i>
										</a>
										<a v-else class="sort dark-font" :id="row.value" href="javascript:void(0)">
											{{ row.title }}
										</a>
									</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="config.total_data">
									<tr v-for="(row, key) in config.rows" :key="key">
										<td>{{ row.outcomes.date | formatDate }}</td>
										<td><button @click="showOutcomeReport(row.outcomes_facture.no)"
												class="btn btn-primary btn-sm">{{ row.outcomes_facture.no }}</button>
										</td>
										<td>{{ row.outcomes.employee_detail.name ? row.outcomes.employee_detail.name :
											"-" }}</td>
										<td>{{ row.outcomes.note ? row.outcomes.note : "-" }}</td>
										<td>{{ row.outcomes.outcome_purpose.name ? row.outcomes.outcome_purpose.name :
											"-" }}</td>
										<td>{{ row.wallet_detail.name ? row.wallet_detail.name : "-" }}</td>
										<td>{{ row.payment_amount | currency }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>

							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td colspan="5"></td>
									<td align="left">
										Total:
									</td>
									<td align="left">
										{{ total | currency }}
									</td>
								</tr>
								<tr>
									<td colspan="5"></td>
									<td align="left">
										Total All:
									</td>
									<td align="left">
										{{ config.total_all | currency }}
									</td>
								</tr>
								<tr>
									<td :colspan="config.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{ config.page }} of {{ config.total_page }}</p>
										</div>
										<div class="pull-right pagination mt-25">
											<b-pagination @change="gotoPage" :total-rows="config.total_data"
												v-model="config.page" :per-page="config.per_page">
											</b-pagination>
										</div>
									</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</b-col>
			</b-row>
		</b-card>

		<b-modal id="OutcomeReport" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('OutcomeReport')"></i>
			<h5 class="my-4 form-subtitle">Outcome Report</h5>
			<iframe v-if="wo_link" :src="wo_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>
	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import moment from 'moment';

export default {
	name: 'ReportOutcome',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/outcome',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				total_all: 0,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					purpose_id: null,
					employee_id: null
				},
				headers: [{
					title: "Date",
					value: false,
					align: "text-left",
					width: "8%",
				}, {
					title: "Inv. Document",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Employee",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Description",
					value: false,
					align: "text-left",
					width: "25%",
				}, {
					title: "Purpose",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Source Funds",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Total",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},
			master: {
				purposes: [],
				employees: []
			},
			outcome_detail: {},
			wo_link: null,

		}
	},
	created() {
		const _ = this;
		_.get();
		_.getPurpose();
		_.getEmployee();
	},
	computed: {
		total() {
			return this.config.rows.reduce((total, row) => total + parseInt(row.payment_amount), 0);
		}
	},
	methods: {
		get() {
			table.get(this.config)
		},
		sort(orderby) {
			table.sort(this.config, orderby)
		},
		gotoPage(page) {
			table.gotoPage(this.config, page)
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/outcome/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					purpose_id: _.config.search.purpose_id,
					employee_id: _.config.search.employee_id
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Outcome Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		getPurpose() {
			const _ = this;
			_.$axios.get(`${api.purpose_outcomes}?per_page=All`).then((res) => {
				_.master.purposes = res.data.data;
			});
		},
		getEmployee() {
			const _ = this;
			const branchId = this.$cookies.get('branchId');
			_.$axios.get(`${api.user}?branch_id=${branchId}`).then((res) => {
				_.master.employees = res.data.data.data;
			});
		},
		showOutcomeReport(factureNo) {
			const _ = this;
			// _.getOutcomeDetail(factureNo);
			_.wo_link = `${process.env.VUE_APP_URL}/#/outcome-facture/view/${factureNo}?format=lite`;
			_.$bvModal.show('OutcomeReport');
		},
		getOutcomeDetail(id) {
			const _ = this;
			_.$axios.get(`${api.outcome_facture_payment}/${id}`).then((res) => {
				_.outcome_detail = res.data.data;
			});
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.purpose_id = null;
			_.config.search.employee_id = null;
			_.get();
		}
	},
}
</script>