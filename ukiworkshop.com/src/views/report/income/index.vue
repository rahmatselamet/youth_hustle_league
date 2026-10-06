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
							</div>
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-2" label="Type">
									<b-form-select v-model="config.search.type" @change="get">
										<option :value="null">Select Type</option>
										<option value="SO">Sales Order</option>
										<option value="WO">Work Order</option>
										<option value="SM">Customer Deposit</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Customer">
									<b-form-input type="text" v-model="config.search.customer" @change="get"
										placeholder="Enter Customer">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Purpose">
									<b-form-select v-model="config.search.wallet_id" @change="get">
										<option :value="null">Select Purpose</option>
										<option v-for="purpose in master.purposes" :key="purpose.id"
											:value="purpose.id">
											{{ purpose.name }}
										</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Status">
									<b-form-select v-model="config.search.status" @change="get">
										<option :value="null">Select Status</option>
										<option value="waiting_payment">Waiting Payment</option>
										<option value="partial_payment">Partial Payment</option>
										<option value="paid">Paid</option>
										<option value="approve">Approve</option>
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
										<td><button @click="showIncomeReport(row.id, row.type)"
												class="btn btn-primary btn-sm">{{ row.document_code }}</button></td>
										<td>{{ row.type }}</td>
										<td>{{ typeof row.customer === 'string' ? JSON.parse(row.customer).customer_type.name :
											"-" }}</td>
										<td>{{ typeof row.customer === 'string' ? JSON.parse(row.customer).name :
											row.customer.name }}</td>
										<td>{{ JSON.parse(row.vehicle).vehicle_number || '-' }}</td>
										<td>{{ getWallet(row) }}</td>
										<td>{{ row.status }}</td>
										<td>{{ row.total_service_price | currency }}</td>

										<td>{{ row.total_part_price | currency }}</td>
										<td>{{ row.total | currency }}</td>

										<td>{{ row.total_hpp_price | currency }}</td>
										<td>{{ (parseFloat(row.discount) || 0) + (parseFloat(row.discount_service) || 0) +
											(parseFloat(row.discount_part) || 0) | currency }}</td>
										<td>{{ row.total - row.total_hpp_price | currency }}</td>

									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">

								<tr>
									<td align="left" colspan="8">
										<b>Total:</b>
									</td>
									<td>{{ totalService | currency }}</td>
									<td>{{ totalPart | currency }}</td>
									<td>{{ totalAll | currency }}</td>
									<td>{{ totalHPP | currency }}</td>
									<td>{{ totalDiscount | currency }}</td>
									<td>{{ totalGrossProfit | currency }}</td>
								</tr>
								<tr>
									<td colspan="8">
										Total All :
									</td>
									<td> {{ config.total_all.total_service | currency }}</td>
									<td> {{ config.total_all.total_part | currency }}</td>
									<td> {{ config.total_all.total | currency }}</td>
									<td> {{ config.total_all.total_hpp | currency }}</td>
									<td> {{ config.total_all.total_discount | currency }}</td>
									<td> {{ config.total_all.total_gross_profit | currency }}</td>
									<td colspan="3"></td>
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

		<b-modal id="IncomeReportWO" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('IncomeReportWO')"></i>
			<h5 class="my-4 form-subtitle">Income Report</h5>
			<iframe v-if="wo_link" :src="wo_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="IncomeReportSO" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('IncomeReportSO')"></i>
			<h5 class="my-4 form-subtitle">Income Report</h5>
			<iframe v-if="so_link" :src="so_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="IncomeReportSM" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('IncomeReportSM')"></i>
			<h5 class="my-4 form-subtitle">Income Report</h5>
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
	name: 'ReportOutcome',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/income',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				total_all: null,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					wallet_id: null,
					type: null,
					customer: null,
					status: null
				},
				headers: [{
					title: "Date",
					value: false,
					align: "text-left",
				}, {
					title: "Inv. Document",
					value: false,
					align: "text-left",
				}, {
					title: "Type",
					value: false,
					align: "text-left",
				}, {
					title: "Customer Type",
					value: false,
					align: "text-left",
				},{
					title: "Customer",
					value: false,
					align: "text-left",
				}, {
					title: "Vehicle Number",
					value: false,
					align: "text-left",
					width: "10",
				}, {
					title: "Purpose Funds",
					value: false,
					align: "text-left",
				}, {
					title: "Payment Status",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Service",
					value: false,
					align: "text-left",
				}, {
					title: "Sparepart",
					value: false,
					align: "text-left",
				}, {
					title: "Total",
					value: false,
					align: "text-left",
				}, {
					title: "Total Base Price",
					value: false,
					align: "text-left",
				}, {
					title: "Discount",
					value: false,
					align: "text-left",
				}, {
					title: "Gross Profit",
					value: false,
					align: "text-left",
				}

				],
			},
			master: {
				purposes: [],
				customers: []
			},
			wo_link: null,
			so_link: null,
			cd_link: null
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getPurpose();
		_.getCustomer();

	},
	computed: {
		totalService() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.total_service_price) || 0), 0);
		},
		totalPart() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.total_part_price) || 0), 0);
		},
		totalAll() {
			return this.config.rows.reduce((totalAll, row) => totalAll + (parseFloat(row.total) || 0), 0);
		},
		totalHPP() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.total_hpp_price) || 0), 0);
		},
		totalDiscount() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.discount || 0) + parseFloat(row.discount_service || 0) + parseFloat(row.discount_part || 0)), 0);
		},
		totalGrossProfit() {
			return this.config.rows.reduce((totalGrossProfit, row) => totalGrossProfit + (parseFloat(row.total) - parseFloat(row.total_hpp_price) || 0), 0);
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
		getWallet(row) {
			if (row.type !== 'CD') {
				const wallet = []
				if (Array.isArray(row.payments)) {
					row.payments.forEach(element => {
						wallet.push(element.wallet_detail.name)
					});
				}
				return wallet.join(', ')
			} else {
				return row.wallet_name
			}
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/income/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					wallet_id: _.config.search.wallet_id,
					type: _.config.search.type,
					customer: _.config.search.customer,
					status: _.config.search.status
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Income Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		showIncomeReport(id, type) {
			const _ = this;

			if (type == 'WO') {
				// _.getWoDetail(id);
				_.wo_link = `${process.env.VUE_APP_URL}/#/work-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('IncomeReportWO');
			} else if (type == 'SO') {
				// _.getSODetail(id);
				_.so_link = `${process.env.VUE_APP_URL}/#/sales-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('IncomeReportSO');
			} else if (type == 'CD') {
				// _.getSMDetail(id);
				_.cd_link = `${process.env.VUE_APP_URL}/#/customer-deposit/view/${id}?format=lite`;
				_.$bvModal.show('IncomeReportSM');
			}
		},
		getPurpose() {
			const _ = this;
			_.$axios.get(`${api.wallet}?per_page=All&branch_id=${_.$cookies.get('branchId')}`).then((res) => {
				_.master.purposes = res.data.data;
			});
		},
		getCustomer() {
			const _ = this;
			_.$axios.get(`${api.customer}?per_page=All&branch_id=${_.$cookies.get('branchId')}`).then((res) => {
				_.master.customers = res.data.data;
			});
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.wallet_id = null;
			_.config.search.type = null;
			_.config.search.customer = null;
			_.config.search.status = null;
			_.get();
		}
	},
}
</script>