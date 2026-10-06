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
								<b-form-group class="col-md-2" label="Position">
									<b-form-select v-model="config.search.role_id" @change="get">
										<option :value="null">Select Position</option>
										<option v-for="position in role" :key="position.id" :value="position.id">
											{{ position.name }}
										</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Name">
									<b-form-input type="text" v-model="config.search.name" @change="get">
									</b-form-input>
								</b-form-group>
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
										<td>{{ row.name ? row.name : "-" }}</td>
										<td>{{ row.role.name ? row.role.name : "-" }}</td>
										<td>{{ totalWorkOrder(row) }} / {{ budgetPredictionUnit(row) }}</td>
										<td>{{ amountService(row) | currency }} / {{ budgetPredictionService(row) |
											currency }}
										</td>
										<td>{{ checklistOrder(row) | currency }}</td>
										<td>{{ approval(row) | currency }}</td>
										<td>{{ parseFloat(rating(row)).toFixed(2) }}</td>
										<td>{{ unitReturn(row) | currency }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td align="left" colspan="2">
										<b>Total:</b>
									</td>
									<td>{{ totalAmountVehicle }}</td>
									<td>{{ totalAmountService | currency }}</td>
									<td>{{ totalChecklistOrder }}</td>
									<td>{{ totalApproval }}</td>
									<td>{{ totalRating }}</td>
									<td>{{ totalUnitReturn }}</td>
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

				<b-col sm="12">
					<h3>Cashier</h3>
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="configCashier.total_data">
								<tr>
									<th v-for="(row, key) in configCashier.headers" :width="row.width" :key="key"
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
								<template v-if="configCashier.total_data">
									<tr v-for="(row, key) in configCashier.rows" :key="key">
										<td>{{ row.name ? row.name : "-" }}</td>
										<td>{{ row.role.name ? row.role.name : "-" }}</td>
										<td>{{ getBudgetOutcome(row)  }}</td>
										<td>{{ getArCashier(row) }}</td>
										<td>{{ getDebtCashier(row) }}</td>
										<td>{{ getVoidCashier(row) }}</td>
									</tr>
								</template>
								<tr v-if="!configCashier.total_data">
									<td :colspan="configCashier.headers.length" align="center"
										class="text-info-dark no-border"> No
										available
										data. </td>
								</tr>
							</tbody>
							<tfoot v-if="configCashier.total_data">
								<tr>

								</tr>
								<tr>
									<td :colspan="configCashier.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{ configCashier.page }} of {{ configCashier.total_page }}
											</p>
										</div>
										<div class="pull-right pagination mt-25">
											<b-pagination @change="gotoPage" :total-rows="configCashier.total_data"
												v-model="configCashier.page" :per-page="configCashier.per_page">
											</b-pagination>
										</div>
									</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</b-col>

				<b-col sm="12">
					<h3>Admin</h3>
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="configAdmin.total_data">
								<tr>
									<th v-for="(row, key) in configAdmin.headers" :width="row.width" :key="key"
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
								<template v-if="configAdmin.total_data">
									<tr v-for="(row, key) in configAdmin.rows" :key="key">
										<td>{{ row.name ? row.name : "-" }}</td>
										<td>{{ row.role.name ? row.role.name : "-" }}</td>
										<td>{{ getFactureRecapAdmin(row) }}</td>
										<td>{{ getFactureRecapSentAdmin(row) }}</td>
										<td>{{ getDailyOpnameBalanceAdmin(row) }}</td>
										<td>{{ getPurchaseOrderCheckAdmin(row) }}</td>
									</tr>
								</template>
								<tr v-if="!configAdmin.total_data">
									<td :colspan="configAdmin.headers.length" align="center"
										class="text-info-dark no-border"> No
										available
										data. </td>
								</tr>
							</tbody>
							<tfoot v-if="configAdmin.total_data">
								<tr>

								</tr>
								<tr>
									<td :colspan="configAdmin.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{ configAdmin.page }} of {{ configAdmin.total_page }}
											</p>
										</div>
										<div class="pull-right pagination mt-25">
											<b-pagination @change="gotoPage" :total-rows="configAdmin.total_data"
												v-model="configAdmin.page" :per-page="configAdmin.per_page">
											</b-pagination>
										</div>
									</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</b-col>

				<b-col sm="12">
					<h3>Partman</h3>
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="configPartman.total_data">
								<tr>
									<th v-for="(row, key) in configPartman.headers" :width="row.width" :key="key"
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
								<template v-if="configPartman.total_data">
									<tr v-for="(row, key) in configPartman.rows" :key="key">
										<td>{{ row.name ? row.name : "-" }}</td>
										<td>{{ row.role.name ? row.role.name : "-" }}</td>
										<td>{{ getSOGPartman(row) }}</td>
										<td>{{ getCancelFacturePartman(row) }}</td>
										<td>{{ getDailyOpnameBalancePartman(row) }}</td>
										<td>{{ getPurchaseOrderCheckPartman(row) }}</td>
									</tr>
								</template>
								<tr v-if="!configPartman.total_data">
									<td :colspan="configPartman.headers.length" align="center"
										class="text-info-dark no-border"> No
										available
										data. </td>
								</tr>
							</tbody>
							<tfoot v-if="configPartman.total_data">
								<tr>

								</tr>
								<tr>
									<td :colspan="configPartman.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{ configPartman.page }} of {{ configPartman.total_page }}
											</p>
										</div>
										<div class="pull-right pagination mt-25">
											<b-pagination @change="gotoPage" :total-rows="configPartman.total_data"
												v-model="configPartman.page" :per-page="configPartman.per_page">
											</b-pagination>
										</div>
									</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</b-col>

				<b-col sm="12">
					<h3>Workshop Head</h3>
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="configKabeng.total_data">
								<tr>
									<th v-for="(row, key) in configKabeng.headers" :width="row.width" :key="key"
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
								<template v-if="configKabeng.total_data">
									<tr v-for="(row, key) in configKabeng.rows" :key="key">
										<td>{{ row.name ? row.name : "-" }}</td>
										<td>{{ row.role_name ? row.role_name : "-" }}</td>
										<td>{{ unitEntryKabeng(row) }}</td>
										<td>{{ getRatingKabeng(row) }}</td>
										<td>{{ employeePerformanceKabeng(row) }}</td>
										<td>{{ getNettProfitKabeng(row) }}</td>
									</tr>
								</template>
								<tr v-if="!configKabeng.total_data">
									<td :colspan="configKabeng.headers.length" align="center"
										class="text-info-dark no-border"> No
										available
										data. </td>
								</tr>
							</tbody>
							<tfoot v-if="configKabeng.total_data">
								<tr>

								</tr>
								<tr>
									<td :colspan="configKabeng.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{ configKabeng.page }} of {{ configKabeng.total_page }}
											</p>
										</div>
										<div class="pull-right pagination mt-25">
											<b-pagination @change="gotoPage" :total-rows="configKabeng.total_data"
												v-model="configKabeng.page" :per-page="configKabeng.per_page">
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
	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import moment from 'moment';

export default {
	name: 'ReportProductivity',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/productivity',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					role_id: null,
					name: ""
				},
				headers: [{
					title: "Employee",
					value: false,
					align: "text-left",
					width: "20%",
				}, {
					title: "Position",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Amount Vehicle",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Amount Service",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Checklist Order",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Approval",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Customer Satisfaction",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Unit Return",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},

			configCashier: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/productivity-cashier',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					name: ""
				},
				headers: [{
					title: "Employee",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Position",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Budget Outcome",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "AR Payment",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Debt Payment",
					value: false,
					align: "text-left",
					width: "15%",
				},
				{
					title: "No Void Payment",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},
			configAdmin: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/productivity-admin',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					name: ""
				},
				headers: [{
					title: "Employee",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Position",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Facture Recap",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Recap Send",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Daily Opname Balance",
					value: false,
					align: "text-left",
					width: "15%",
				},
				{
					title: "Purchase Order Check",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},

			configPartman: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/productivity-partman',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					name: ""
				},
				headers: [{
					title: "Employee",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Position",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Supply Of Goods",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Cancel Facture",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Daily Opname Balance",
					value: false,
					align: "text-left",
					width: "15%",
				},
				{
					title: "Purchase Order Check",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},

			configKabeng: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/productivity-kabeng',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
				},
				headers: [{
					title: "Employee",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Position",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Unit Entry",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Customer Satisfaction",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Employee Performance",
					value: false,
					align: "text-left",
					width: "15%",
				},
				{
					title: "Nett Profit (Month)",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},
			master: {

			},
			role: []
		}
	},

	created() {
		const _ = this;
		_.get();
		_.getRole();
	},
	computed: {
		totalAmountVehicle() {
			return this.config.rows.reduce((total, row) => total + (parseInt(row.total_work_order) + parseInt(row.total_work_order_sa) + parseInt(row.total_work_order_karu) + parseInt(row.total_work_order_facture_kasir) || 0), 0);
		},
		totalAmountService() {
			return this.config.rows.reduce((total, row) => total + (parseInt(row.amount_service) || 0) + (parseInt(row.amount_service_sa) || 0) + (parseInt(row.amount_service_karu) || 0) + (parseInt(row.amount_service_kasir) || 0), 0);
		},
		totalChecklistOrder() {
			return this.config.rows.reduce((total, row) => total + (parseInt(row.checklist_order) || 0) + (parseInt(row.checklist_order_sa) || 0) + (parseInt(row.checklist_order_karu) || 0) + (parseInt(row.checklist_order_kasir) || 0), 0);
		},
		totalApproval() {
			return this.config.rows.reduce((total, row) => total + (parseInt(row.approval) || 0) + (parseInt(row.approval_sa) || 0) + (parseInt(row.approval_karu) || 0) + (parseInt(row.approval_kasir) || 0), 0);
		},
		totalRating() {
			return this.config.rows.reduce((total, row) => total + (parseInt(row.rating) || 0) + (parseInt(row.rating_sa) || 0) + (parseInt(row.rating_karu) || 0) + (parseInt(row.rating_kasir) || 0), 0);
		},
		totalUnitReturn() {
			return this.config.rows.reduce((total, row) => total + (parseInt(row.unit_return) || 0) + (parseInt(row.unit_return_sa) || 0) + (parseInt(row.unit_return_karu) || 0) + (parseInt(row.unit_return_kasir) || 0), 0);
		}
	},
	methods: {
		toCurrency(value) {
			return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(value).replace(/,/g, '.');
		},
		get() {
			table.get(this.config)
			this.configCashier.search.start_date = this.config.search.start_date;
			this.configCashier.search.end_date = this.config.search.end_date;
			this.configCashier.search.name = this.config.search.name;
			this.configCashier.search.role_id = this.config.search.role_id;

			table.get(this.configCashier)
			this.configAdmin.search.start_date = this.config.search.start_date;
			this.configAdmin.search.end_date = this.config.search.end_date;
			this.configAdmin.search.name = this.config.search.name;
			this.configAdmin.search.role_id = this.config.search.role_id;
			table.get(this.configAdmin)
			this.configPartman.search.start_date = this.config.search.start_date;
			this.configPartman.search.end_date = this.config.search.end_date;
			this.configPartman.search.name = this.config.search.name;
			this.configPartman.search.role_id = this.config.search.role_id;
			table.get(this.configPartman)
			this.configKabeng.search.start_date = this.config.search.start_date;
			this.configKabeng.search.end_date = this.config.search.end_date;
			this.configKabeng.search.name = this.config.search.name;
			this.configKabeng.search.role_id = this.config.search.role_id;
			table.get(this.configKabeng)
		},
		sort(orderby) {
			table.sort(this.config, orderby)
		},
		gotoPage(page) {
			table.gotoPage(this.config, page)
		},
		getRole() {
			const _ = this;
			_.$axios.get(`${api.role}?per_page=All`).then((res) => {
				_.role = res.data.data;
			});
		},
		getArCashier(row) {
			const paid = row.ar_payment_paid_wo + row.ar_payment_paid_so;
			const all = row.ar_payment_all_wo + row.ar_payment_all_so
			return `${paid} / ${all}`;
		},

		getDebtCashier(row) {
			const paid = row.debt_payment_paid_po + row.debt_payment_paid_otc;
			const all = row.debt_payment_all_po + row.debt_payment_all_otc
			return `${paid} / ${all}`;
		},
		getFactureRecapAdmin(row) {
			const paid = row.recap_wo + row.recap_so;
			const facture = row.wo_facture + row.so_facture
			return `${paid} / ${facture}`;
		},
		getFactureRecapSentAdmin(row) {
			const paid = row.wo_recap_sent + row.so_recap_sent;
			const facture = row.wo_recap_all + row.so_recap_all
			return `${paid} / ${facture}`;
		},
		getVoidCashier(row) {
			const pay = row.wo_pay + row.wallet_pay + row.cd_pay + row.of_pay + row.so_pay + row.po_pay;
			const voidAll = row.all_void;
			const result = pay - voidAll;
			return `${result} / ${pay}`;
		},
		getSOGPartman(row) {
			const paid = row.wo_all - row.wo_partman_open;

			return `${paid} / ${row.wo_all}`;
		},
		getCancelFacturePartman(row) {
			const paid = row.po_no_cancel + row.so_no_cancel;
			const all = row.po_all + row.so_all;
			return `${paid} / ${all}`;
		},
		getDailyOpnameBalanceAdmin(row) {
			const checked = row.checked_wo + row.checked_so;
			const all = row.part_wo_all + row.part_so_all;
			return `${checked} / ${all}`;
		},
		getPurchaseOrderCheckAdmin(row) {
			const checked = row.po_checked;
			const all = row.po_all;
			return `${checked} / ${all}`;
		},
		getDailyOpnameBalancePartman(row) {
			const checked = row.checked_wo + row.checked_so;
			const all = row.part_wo_all + row.part_so_all;
			return `${checked} / ${all}`;
		},
		getPurchaseOrderCheckPartman(row) {
			const checked = row.po_checked;
			const all = row.po_checked_all;
			return `${checked} / ${all}`;
		},
		getBudgetOutcome(row) {
			const paid = (parseInt((row.budget_outcome_otc !== null) ? row.budget_outcome_otc : 0) + parseInt((row.budget_outcome_po !== null) ? row.budget_outcome_po : 0));
			const all = row.anggaranOutcome + row.anggaranPurchase;

			let paidToCurrency = this.toCurrency(paid);
			let allToCurrency = this.toCurrency(all);
			return `${paidToCurrency} / ${allToCurrency}`;

			// if (result < 1) {
			// 	return '100%';
			// } else {
			// 	return (100 - ((result * 100) - 100)).toFixed(2) + '%';

			// }
		},

		totalWorkOrder(row) {
			if (row.role.name === 'Mechanic') {
				return row.total_work_order;
			} else if (row.role.name === 'Service Advisor') {
				return row.total_work_order_sa;
			} else if (row.role.name === 'Foreman') {
				return row.total_work_order_karu;
			} else if (row.role.name === 'Kasir' || row.role.name === 'Admin') {
				return row.total_work_order_facture_kasir;
			} else {
				return 0;
			}
		},
		amountService(row) {
			if (row.role.name === 'Mechanic') {
				return row.amount_service;
			} else if (row.role.name === 'Service Advisor') {
				return row.amount_service_sa;
			} else if (row.role.name === 'Foreman') {
				return row.amount_service_karu;
			} else if (row.role.name === 'Kasir' || row.role.name === 'Admin') {
				return row.amount_service_kasir;
			} else {
				return 0;
			}
		},

		checklistOrder(row) {
			if (row.role.name === 'Mechanic') {
				return row.checklist_order;
			} else if (row.role.name === 'Service Advisor') {
				return row.checklist_order_sa;
			} else if (row.role.name === 'Foreman') {
				return row.checklist_order_karu;
			} else if (row.role.name === 'Kasir' || row.role.name === 'Admin') {
				return row.checklist_order_kasir;
			} else {
				return 0;
			}
		},

		approval(row) {
			if (row.role.name === 'Mechanic') {
				return row.approval;
			} else if (row.role.name === 'Service Advisor') {
				return row.approval_sa;
			} else if (row.role.name === 'Foreman') {
				return row.approval_karu;
			} else if (row.role.name === 'Kasir' || row.role.name === 'Admin') {
				return row.approval_kasir;
			} else {
				return 0;
			}
		},
		rating(row) {
			if (row.role.name === 'Mechanic') {
				return row.rating || 0;
			} else if (row.role.name === 'Service Advisor') {
				return row.rating_sa || 0;
			} else if (row.role.name === 'Foreman') {
				return row.rating_karu || 0;
			} else if (row.role.name === 'Kasir' || row.role.name === 'Admin') {
				return row.rating_kasir || 0;
			} else {
				return 0;
			}
		},
		unitReturn(row) {
			if (row.role.name === 'Mechanic') {
				return row.unit_return;
			} else if (row.role.name === 'Service Advisor') {
				return row.unit_return_sa;
			} else if (row.role.name === 'Foreman') {
				return row.unit_return_karu;
			} else if (row.role.name === 'Kasir' || row.role.name === 'Admin') {
				return row.unit_return_kasir;
			} else {
				return 0;
			}
		},
		budgetPredictionUnit(row) {
			if (row.role.name === 'Mechanic') {
				return parseFloat(row.budget_prediction_unit_mechanic).toFixed(0);
			} else if (row.role.name === 'Foreman') {
				return parseFloat(row.budget_prediction_unit_karu).toFixed(0);
			} else if (row.role.name === 'Service Advisor') {
				return parseFloat(row.budget_prediction_unit_sa).toFixed(0);
			} else {
				return 0;
			}
		},
		budgetPredictionService(row) {
			if (row.role.name === 'Mechanic') {
				return parseFloat(row.budget_prediction_mechanic).toFixed(0);
			} else if (row.role.name === 'Foreman') {
				return parseFloat(row.budget_prediction_karu).toFixed(0);
			} else if (row.role.name === 'Service Advisor') {
				return parseFloat(row.budget_prediction_sa).toFixed(0);
			} else {
				return 0;
			}
		},

		unitEntryKabeng(row) {
			const wo = row.wo_close;
			const differenceDate = moment(this.configKabeng.search.end_date).diff(moment(this.configKabeng.search.start_date), 'days') + 1;
			//console.log(differenceDate);
			const target = ((row.target / 3 / 26 + ((row.target / 3 / 26 * 10) / 100)) * differenceDate).toFixed(0);


			return `${wo} / ${target}`;
		},
		getRatingKabeng(row) {
			const rating = (parseFloat(row.wo_rating).toFixed(0));
			return `${rating} / 4.5`;
		},
		getNettProfitKabeng(row) {
			const actual = this.toCurrency(row.actual_nett_profit);
			const target = this.toCurrency(parseFloat(row.target_nett_profit / 3).toFixed(0));

			return `${actual} / ${target}`;
		},
		employeePerformanceKabeng(row) {
			const rating = parseFloat(row.total_raport).toFixed(2);

			return `${rating} / 80`;
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/productivity/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Productivity Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		}
	},
}
</script>