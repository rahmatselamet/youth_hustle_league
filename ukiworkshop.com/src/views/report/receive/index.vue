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
								<b-form-group class="col-md-2" label="Type">
									<b-form-select v-model="config.search.type" @change="get">
										<option :value="null">Select Type</option>
										<option value="SO">Sales Order</option>
										<option value="WO">Work Order</option>
										<!-- <option value="CD">Customer Deposit</option> -->
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-4" label="Customer">
									<b-form-input v-model="config.search.customer" @change="get"
										placeholder="Enter Customer Name"></b-form-input>
								</b-form-group>
							</div>
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-2" label="Vehicle Number">
									<b-form-input v-model="config.search.vehicle_number" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="SPK">
									<b-form-input v-model="config.search.spk" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="No. Facture Recap">
									<b-form-input v-model="config.search.no_facture_recap" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Status Facture Recap">
									<b-form-select v-model="config.search.status_recap" @change="get">
										<option :value="null">Select Status</option>
										<option value="waiting_for_send">Waiting for Send</option>
										<option value="sent">Sent</option>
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
										<td><button @click="showReceiveReport(row.document_code, row.type)"
												class="btn btn-primary btn-sm">{{ row.document_code }}</button></td>
										<td>{{ row.type }}</td>
										<td>{{ row.customer }}</td>
										<td>{{ row.vehicle_number }}</td>
										<td>{{ row.spk }}</td>
										<td>{{ row.no_facture_recap }}</td>
										<td>{{ (row.facture_amount - row.total_payments) | currency }}</td>
										<td>{{ row.recap_status }}</td>
										<td>{{ row.payment_status }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<!-- <td colspan="4"></td> -->
									<td align="left" colspan="7">
										Total:
									</td>
									<td>{{ total | currency }}</td>
									<td colspan="3"></td>
								</tr>
								<tr>
									<!-- <td colspan="4"></td> -->
									<td align="left" colspan="7">
										Total All:
									</td>
									<td>{{ config.total_all | currency }}</td>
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

		<b-modal id="ReceiveReportWO" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('ReceiveReportWO')"></i>
			<h5 class="my-4 form-subtitle">Receive Report</h5>
			<iframe v-if="wo_link" :src="wo_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="ReceiveReportSO" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('ReceiveReportSO')"></i>
			<h5 class="my-4 form-subtitle">Receive Report</h5>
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
	name: 'ReportReceive',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/receive',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				total_all: 0,
				orderby: "",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					type: null,
					customer: null,
					vehicle_number: null,
					spk: null,
					no_facture_recap: null,
					status_recap: null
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
					title: "Type",
					value: false,
					align: "text-left",
					width: "5%",
				}, {
					title: "Customer",
					value: false,
					align: "text-left",
					width: "22%",
				}, {
					title: "Vehicle Number",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "SPK",
					value: false,
					align: "text-left",
					width: "13%",
				}, {
					title: "No. Facture Recap",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Facture Amount",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Status Recap",
					value: false,
					align: "text-left",
					width: "18%",
				}, {
					title: "Payment Status",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},
			master: {
				purposes: [],
				customers: []
			},
			receive_detail: null,
			wo_detail: null,
			so_link: null,
			wo_link: null
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getCustomer();

	},
	computed: {
		total() {
			return this.config.rows.reduce((total, row) => total + ((parseFloat(row.facture_amount) - parseFloat(row.total_payments || 0)) || 0), 0);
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
				.post(`${api.report}/receive/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					type: _.config.search.type,
					customer: _.config.search.customer,
					status_recap: _.config.search.status_recap,
					vehicle_number: _.config.search.vehicle_number,
					spk: _.config.search.spk,
					no_facture_recap:_.config.search.no_facture_recap
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Receive Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		showReceiveReport(id, type) {
			const _ = this;

			if (type == 'WO') {
				// _.getWoDetail(id);
				_.wo_link = `${process.env.VUE_APP_URL}/#/work-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('ReceiveReportWO');
			} else if (type == 'SO') {
				// _.getSODetail(id);
				_.so_link = `${process.env.VUE_APP_URL}/#/sales-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('ReceiveReportSO');
			}
		},
		getWoDetail(id) {
			const _ = this;
			_.$axios.get(`${api.wo_facture}/${id}`).then((res) => {
				_.wo_detail = res.data.data;

			});
		},
		getSODetail(id) {
			const _ = this;
			_.$axios.get(`${api.sales_order_facture}/${id}`).then((res) => {
				_.receive_detail = res.data.data;
			});
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.type = null;
			_.config.search.customer = null;
			_.config.search.status_recap = null;
			_.config.search.vehicle_number = null;
			_.config.search.spk = null;
			_.config.search.no_facture_recap = null;
			_.get();
		}
	},
}
</script>