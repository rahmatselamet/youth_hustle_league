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
								<b-form-group class="col-md-3" label="Customer">
									<b-form-input type="text" v-model="config.search.customer" @change="get"
										placeholder="Enter Customer">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Part Code">
									<b-form-input type="text" v-model="config.search.part_code" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Part Name">
									<b-form-input type="text" v-model="config.search.part_name" @change="get">
									</b-form-input>
								</b-form-group>
							</div>
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-4" label="Employee">
									<b-form-input type="text" v-model="config.search.employee" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Status">
									<b-form-select v-model="config.search.status" @change="get">
										<option :value="null">Select Status</option>
										<option value="waiting_payment">Waiting Payment</option>
										<option value="partial_payment">Partial Payment</option>
										<option value="paid">Paid</option>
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
										<td>{{ row.so_facture.date | formatDate }}</td>
										<td>
											<button @click="showSO(row.so_facture.no)" class="btn btn-primary btn-sm">{{
												row.so_facture.no || '-' }}</button>
										</td>
										<td>{{ row.so_facture.customer_detail.name || '-' }}</td>
										<td>{{ (row.so_facture.customer_detail.customer_type) ?
											row.so_facture.customer_detail.customer_type.name : '-' }}
										</td>
										<td>{{ row.part_detail.code || '-' }}</td>
										<td>{{ row.part_detail.part_name || '-' }}</td>
										<td>{{ row.qty || '-' }}</td>
										<td>{{ row.part_detail.hpp | currency }}</td>
										<td>{{ row.price | currency }}</td>
										<td>{{ row.subtotal | currency }}</td>
										<td>{{ row.subtotal - (row.qty * row.part_detail.hpp) | currency }}</td>
										<td>{{ row.so_facture.sales_order.pickup_by }}</td>
										<td>{{ row.so_facture.status_display || '-' }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td align="left" colspan="6">
										Total:
									</td>
									<td>{{ totalQty }}</td>
									<td>{{ totalHpp | currency }}</td>
									<td>{{ totalPrice | currency }}</td>
									<td>{{ totalSubtotal | currency }}</td>
									<td>{{ totalGrossProfit | currency }}</td>
									<td colspan="2"></td>
								</tr>
								<tr>
									<td colspan="6">
										Total All :
									</td>
									<td> {{ config.total_all.qty | currency }}</td>
									<td> {{ config.total_all.base_price | currency }}</td>
									<td> {{ config.total_all.sell_price | currency }}</td>
									<td> {{ config.total_all.grand_total | currency }}</td>
									<td> {{ config.total_all.gross_profit | currency }}</td>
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

		<b-modal id="SOModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('SOModal')"></i>
			<h5 class="my-4 form-subtitle">Sales Order Report</h5>
			<iframe v-if="so_link" :src="so_link" width="100%" height="700" frameBorder="0"></iframe>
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
	name: 'ReportSalesOrder',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/sales-order',
				rows: [],
				total_data: 0,
				total_page: 0,
				total_all: {},
				per_page: 10,
				page: 1,
				orderby: "created_at",
				sort: "asc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					customer: null,
					status: null,
					part_code: null,
					part_name: null,
					employee: null,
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
					title: "Customer Type",
					value: false,
					align: "text-left",
				}, {
					title: "Part Code",
					value: false,
					align: "text-left",
				}, {
					title: "Part Name",
					value: false,
					align: "text-left",
				}, {
					title: "Qty",
					value: false,
					align: "text-left",
				}, {
					title: "Base Price",
					value: false,
					align: "text-left",
				}, {
					title: "Sell Price",
					value: false,
					align: "text-left",
				}, {
					title: "Grand Total",
					value: false,
					align: "text-left",
				}, {
					title: "Gross Profit",
					value: false,
					align: "text-left",
				}, {
					title: "Employee",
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
			so_link: null
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getCustomer();
	},
	computed: {
		totalQty() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.qty) || 0), 0);
		},
		totalHpp() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.part_detail.hpp) || 0), 0);
		},
		totalPrice() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.price) || 0), 0);
		},
		totalSubtotal() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.subtotal) || 0), 0);
		},
		totalGrossProfit() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.subtotal - (row.qty * row.part_detail.hpp)) || 0), 0);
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
				.post(`${api.report}/sales-order/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					customer: _.config.search.customer_id,
					status: _.config.search.status
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Sales Order Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		showSO(id) {
			const _ = this;
			_.so_link = `${process.env.VUE_APP_URL}/#/sales-order-facture/view/${id}?format=lite`;
			_.$bvModal.show('SOModal');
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
			_.config.search.part_code = null;
			_.config.search.part_name = null;
			_.config.search.employee = null;
			_.get();
		}
	},
}
</script>