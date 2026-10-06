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
							<b-form>
								<b-form-group label="Date Report" label-for="vehicle-number-input">
									<b-input-group>
										<b-form-datepicker id="date-input" v-model="master.date"
											placeholder="Enter date" @input="changeDate"></b-form-datepicker>
										<!-- <b-input-group-append>
											<b-button variant="success" @click="exportExcel">Export</b-button>
										</b-input-group-append> -->
										<div class="input-group-prepend">
											<div class="input-group-text-success" @click="exportExcel" style="cursor:pointer;">
												<i class="fa fa-download mr-2"></i>
												Export
											</div>
										</div>
									</b-input-group>
								</b-form-group>
							</b-form>
						</div>
					</b-row>
				</div>

			</b-row>
		</b-card>
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">Revenue</strong>
			</div>
			<b-row>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<div>
							<table class="table b-table table-striped">
								<thead>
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
									<template v-if="config.rows.length > 0">
										<tr v-for="(row, key) in config.rows" :key="key">
											<td>{{ row.date | formatDate }}</td>
											<td>{{ row.type }}</td>
											<td><button @click="showDailyReportRevenue(row.document_code, row.type)"
													class="btn btn-primary btn-sm">{{ row.document_code }}</button></td>
											<td>
												{{ row.description }} <br>
												Customer: {{ row.customer }} <br>
												Vehicle Number: {{ row.vehicle_number }}
											</td>
											<td>{{ getWallet(row) }}</td>
											<td>{{ row.total | currency }}</td>
											<td>{{ row.status }}</td>
										</tr>
									</template>
									<tr v-else>
										<td :colspan="config.headers.length" align="center"
											class="text-info-dark no-border"> No available data. </td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="5" align="right"><strong>Total</strong></td>
										<td>{{ config.rows.reduce((sum, row) => sum + row.total, 0) | currency }}</td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</b-col>
			</b-row>
		</b-card>

		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">Outcome</strong>
			</div>
			<b-row>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<div>
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th v-for="(row, key) in configOutcome.headers" :width="row.width" :key="key"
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
									<template v-if="configOutcome.rows.length > 0">
										<tr v-for="(row, key) in configOutcome.rows" :key="key">
											<td>{{ row.date | formatDate }}</td>
											<td>{{ row.type }}</td>
											<td><button @click="showDailyReportOutcome(row.facture_no, row.type)"
													class="btn btn-primary btn-sm">{{ row.document_code }}</button></td>
											<td>
												{{ row.description }} <br>
												Supplier: {{ row.supplier }}
											</td>
											<td>{{ row.wallet.type }}</td>
											<td>{{ row.total | currency }}</td>
											<td>{{ row.status }}</td>
										</tr>
									</template>
									<tr v-else>
										<td :colspan="configOutcome.headers.length" align="center"
											class="text-info-dark no-border"> No available data. </td>
									</tr>
								</tbody>
								<tfoot>
									<tr>
										<td colspan="5" align="right"><strong>Total</strong></td>
										<td>{{ configOutcome.rows.reduce((sum, row) => sum + row.total, 0) | currency }}
										</td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</b-col>
			</b-row>
		</b-card>

		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">Summary</strong>
			</div>
			<b-row>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<div>
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th v-for="(row, key) in configSummary.headers" :width="row.width" :key="key"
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
									<template v-if="configSummary.rows.length > 0">
										<tr v-for="(row, key) in configSummary.rows" :key="key">
											<td>{{ row.name }}</td>
											<td>{{ row.cashFlow_sum | currency }}</td>
											<td>{{ row.cashFlow_outcome | currency }}</td>
											<td>{{ row.cashFlow_sum - row.cashFlow_outcome | currency }}</td>
											<td>{{ row.last_saldo + row.cashFlow_sum - row.cashFlow_outcome | currency
												}}</td>
										</tr>
									</template>
									<tr v-else>
										<td :colspan="configSummary.headers.length" align="center"
											class="text-info-dark no-border"> No available data. </td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</b-col>
			</b-row>
		</b-card>

		<b-modal id="RevenueWO" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('RevenueWO')"></i>
			<h5 class="my-4 form-subtitle">Revenue Report</h5>
			<iframe v-if="wo_link" :src="wo_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="RevenueSO" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('RevenueSO')"></i>
			<h5 class="my-4 form-subtitle">Revenue Report</h5>
			<iframe v-if="so_link" :src="so_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>


		<b-modal id="RevenueCD" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('RevenueCD')"></i>
			<h5 class="my-4 form-subtitle">Revenue Report</h5>
			<iframe v-if="cd_link" :src="cd_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="RevenueWallet" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('RevenueWallet')"></i>
			<h5 class="my-4 form-subtitle">Revenue Report</h5>
			<iframe v-if="wallet_link" :src="wallet_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>



		<b-modal id="DailyReportOutcome" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('DailyReportOutcome')"></i>
			<h5 class="my-4 form-subtitle">Outcome Report</h5>
			<iframe v-if="outcome_link" :src="outcome_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="DailyReportPO" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('DailyReportPO')"></i>
			<h5 class="my-4 form-subtitle">Outcome Report</h5>
			<iframe v-if="po_link" :src="po_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="DailyReportOTC" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('DailyReportOTC')"></i>
			<h5 class="my-4 form-subtitle">Outome Report</h5>
			<iframe v-if="otc_wallet_link" :src="otc_wallet_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>



	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import moment from 'moment'
export default {
	name: 'ReportDaily',
	components: {
		ResponseAlert
	},
	data() {
		return {
			outcome_link: '',
			po_link: '',
			wo_link: '',
			cd_link: '',
			wallet_link: '',
			otc_wallet_link: '',
			so_link: '',
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/daily',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					type: "revenue",
					branch_id: this.$cookies.get('branchId'),
				},
				headers: [
					{
						title: "Date",
						value: false,
						align: "text-left",
						width: "10%",
					},
					{
						title: "Type",
						value: false,
						align: "text-left",
						width: "10%",
					}, {
						title: "No Document",
						value: false,
						align: "text-left",
						width: "12%",
					}, {
						title: "Description",
						value: false,
						align: "text-left",
						width: "40%",
					}, {
						title: "Payment Type",
						value: false,
						align: "text-left",
						width: "10%",
					}, {
						title: "Amount",
						value: false,
						align: "text-left",
						width: "10%",
					}, {
						title: "Status",
						value: false,
						align: "text-left",
						width: "20%",
					}
				],
			},
			configOutcome: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/daily',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					type: "outcome",
					branch_id: this.$cookies.get('branchId'),
				},
				headers: [
					{
						title: "Date",
						value: false,
						align: "text-left",
						width: "10%",
					},
					{
						title: "Type",
						value: false,
						align: "text-left",
						width: "10%",
					}, {
						title: "No Document",
						value: false,
						align: "text-left",
						width: "12%",
					}, {
						title: "Description",
						value: false,
						align: "text-left",
						width: "40%",
					}, {
						title: "Payment Type",
						value: false,
						align: "text-left",
						width: "10%",
					}, {
						title: "Amount",
						value: false,
						align: "text-left",
						width: "10%",
					}, {
						title: "Status",
						value: false,
						align: "text-left",
						width: "20%",
					}
				],
			},
			configSummary: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/daily',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					type: "summary",
					branch_id: this.$cookies.get('branchId'),
				},
				headers: [
					{
						title: "Wallet Name",
						value: false,
						align: "text-left",
						width: "25%",
					}, {
						title: "Total Revenue",
						value: false,
						align: "text-left",
						width: "25%",
					}, {
						title: "Total Outcome",
						value: false,
						align: "text-left",
						width: "25%",
					}, {
						title: "Result",
						value: false,
						align: "text-left",
						width: "25%",
					}, {
						title: "Balance",
						value: false,
						align: "text-left",
						width: "25%",
					},
				],
			},
			master: {
				date: "",
				branch_id: this.$cookies.get('branchId'),
			},
			revenue_detail: {}
		}
	},
	created() {
		const _ = this;
		_.get();

	},
	methods: {
		get() {
			table.getNoPaginate(this.config)
			table.getNoPaginate(this.configOutcome)
			table.getNoPaginate(this.configSummary)
		},
		sort(orderby) {
			table.sort(this.config, orderby)
		},
		gotoPage(page) {
			table.gotoPage(this.config, page)
			table.gotoPage(this.configOutcome, page)
			table.gotoPage(this.configSummary, page)
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/daily/export/`, {
					date: _.master.date,
					branch_id: _.master.branch_id
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Daily Report ${moment(_.master.date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		showDailyReportRevenue(id, type) {
			const _ = this;
			if (type == "WO") {
				_.wo_link = `${process.env.VUE_APP_URL}/#/work-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('RevenueWO');
			} else if (type == "SO") {
				_.so_link = `${process.env.VUE_APP_URL}/#/sales-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('RevenueSO');
			} else if (type == "CD") {
				_.cd_link = `${process.env.VUE_APP_URL}/#/customer-deposit/view/${id}?format=lite`;
				_.$bvModal.show('RevenueCD');
			} else if (type == 'WALLET') {
				_.wallet_link = `${process.env.VUE_APP_URL}/#/wallet-transaction/view/${id}?format=lite`;
				_.$bvModal.show('RevenueWallet');
			}
		},
		showDailyReportOutcome(id, type) {
			const _ = this;
			if (type == "OUTCOME") {
				_.outcome_link = `${process.env.VUE_APP_URL}/#/outcome-facture/view/${id}?format=lite`;
				_.$bvModal.show('DailyReportOutcome');
			} else if (type == 'WALLET') {
				_.otc_wallet_link = `${process.env.VUE_APP_URL}/#/wallet-transaction/view/${id}?format=lite`;
				_.$bvModal.show('DailyReportOTC');
			} else if (type == 'PO') {
				_.po_link = `${process.env.VUE_APP_URL}/#/purchase-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('DailyReportPO');
			}
		},
		reset() {
			const _ = this;
			_.master.date = "";
			_.get();
		},
		getWallet(row) {
			if (row.type == "WALLET" && row.type_payment == "T") {
				try {
					return JSON.parse(row.wallet_destination).type
				} catch (e) {
					return '-'
				}
			} else {
				try {
					return JSON.parse(row.wallet).type
				} catch (e) {
					return '-'
				}
			}
		},
		// getWallet(row,type) {
		// 	if(type == 'CD' || type == 'WALLET'){
		// 		try {
		// 			return JSON.parse(row).type;
		// 		} catch (e) {
		// 			return '-';
		// 		}
		// 	} else {
		// 		const wallet = [];
		// 		row.forEach(element => {
		// 			if (element.wallet_detail) {
		// 				wallet.push(element.wallet_detail.type);
		// 			}
		// 		});
		// 		return wallet.join(', ');
		// 	}
		// },
		// getDate(row,type) {
		// 	if(type == 'WALLET' || type == 'CD'){
		// 		return moment(row.date).format('YYYY/MM/DD')
		// 	} else {
		// 		const date = [];
		// 		row.payments.forEach(element => {
		// 			if (element.wallet_detail) {
		// 				const dateNow = moment(element.date).format('YYYY/MM/DD')
		// 				date.push(dateNow);
		// 			}
		// 		});
		// 		return date.join(', ');
		// 	}
		// },
		changeDate() {
			const _ = this;
			_.config.search.date = _.master.date;
			_.configOutcome.search.date = _.master.date;
			_.configSummary.search.date = _.master.date;
			_.get();
		}
	},

}
</script>