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
								<b-form-group class="col-md-2" label="Customer">
									<b-form-input type="text" v-model="config.search.customer" @change="get"
										placeholder="Enter Customer Name">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Status">
									<b-form-select v-model="config.search.status" @change="get">
										<option :value="null" selected>Select Status</option>
										<option value="waiting_approval">Waiting Approval</option>
										<option value="reject">Reject</option>
										<option value="approve">Approve</option>
										<option value="void">Void</option>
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
										<td>{{ row.date | formatDate }}</td>
										<td>
											<button @click="showCDReport(row.no)" class="btn btn-primary btn-sm">{{
												row.no || '-' }}</button>
										</td>
										<td>{{ row.customer.name || '-' }}</td>
										<td>{{ row.note || '-' }}</td>
										<td>{{ row.amount | currency }}</td>
										<td>{{ row.status_display || '-' }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<!-- <td colspan="6"></td> -->
									<td align="left" colspan="4">
										Total:
									</td>
									<td>{{ total | currency }}</td>
									<td>{{ total | currency }}</td>
									<td colspan="2"></td>
								</tr>
								<tr>
									<td align="left" colspan="4">
										Total All :
									</td>
									<td>{{ config.total_all | currency }}</td>
									<td>{{ config.total_all | currency }}</td>
									<td colspan="2"></td>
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

		<b-modal id="CDModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('CDModal')"></i>
			<h5 class="my-4 form-subtitle">Customer Deposit Report</h5>
			<iframe v-if="cd_link" :src="cd_link" width="100%" height="700" frameBorder="0"></iframe>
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
	name: 'ReportCustomerDeposit',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/customer-deposit',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				total_all: 0,
				page: 1,
				orderby: "date",
				sort: "asc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					customer: null,
					status: null
				},
				headers: [{
					title: "Date",
					value: false,
					align: "text-left",
				}, {
					title: "Document Code",
					value: false,
					align: "text-left",
				}, {
					title: "Customer",
					value: false,
					align: "text-left",
				}, {
					title: "Description",
					value: false,
					align: "text-left",
				}, {
					title: "Total Deposit",
					value: false,
					align: "text-left",
				}, {
					title: "Status",
					value: false,
					align: "text-left",
				}
				],
			},
			master: {
				customers: []
			},
			cd_link: null
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getCustomer();
	},
	computed: {
		total() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.amount) || 0), 0);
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
		showCDReport(id) {
			const _ = this;

			_.cd_link = `${process.env.VUE_APP_URL}/#/customer-deposit/view/${id}?format=lite`;
			_.$bvModal.show('CDModal');
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/customer-deposit/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					customer: _.config.search.customer,
					status: _.config.search.status
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Customer Deposit Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		getCustomer() {
			const _ = this;
			_.$axios.get(`${api.customer}?status=active&per_page=All`).then((res) => {
				_.master.customers = res.data.data;
			});
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.customer = null;
			_.config.search.status = null;
			_.get();
		}
	},
}
</script>