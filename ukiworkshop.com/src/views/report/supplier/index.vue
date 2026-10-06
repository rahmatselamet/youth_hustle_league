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
								<b-form-group class="col-md-2" label="Supplier">
									<b-form-select v-model="config.search.supplier_id" @change="get">
										<b-form-select-option :value="null">Select Supplier</b-form-select-option>
										<b-form-select-option v-for="supplier in master.suppliers" :key="supplier.id"
											:value="supplier.id">
											{{ supplier.name }}
										</b-form-select-option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Payment Status">
									<b-form-select v-model="config.search.status" @change="get">
										<b-form-select-option :value="null">Select Payment Status</b-form-select-option>
										<b-form-select-option value="paid">Paid</b-form-select-option>
										<b-form-select-option value="partial_payment">Partial
											Payment</b-form-select-option>
										<b-form-select-option value="waiting_payment">Waiting
											Payment</b-form-select-option>
									</b-form-select>
								</b-form-group>
							</div>
						</div>
					</b-row>

					<b-row>
						<div class="col-sm-12">
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-3" label="Type">
									<b-form-select v-model="config.search.type" @change="get">
										<option :value="null" selected>Select Type</option>
										<option value="PO">PO</option>
										<option value="OUTCOME">OUTCOME</option>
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
										<td>{{ row.due_date | formatDate }}</td>
										<td>{{ row.type }}</td>
										<td><button @click="showSupplier(row.document_code, row.type)"
												class="btn btn-primary btn-sm">{{ row.document_code }}</button></td>
										<td>{{ row.supplier }}</td>
										<td>{{ row.total | currency }}</td>
										<td>{{ row.status_display }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td colspan="5">Total :</td>
									<td>{{ total | currency }}</td>
									<td></td>
								</tr>
								<tr>
									<td colspan="5">
										Total All :
									</td>
									<td> {{ config.total_all | currency }}</td>
									<td colspan=""></td>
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

		<b-modal id="SupplierModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('SupplierModal')"></i>
			<h5 class="my-4 form-subtitle">Supplier Report</h5>
			<iframe v-if="supplier_link" :src="supplier_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="OutcomeModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('OutcomeModal')"></i>
			<h5 class="my-4 form-subtitle">Supplier Report</h5>
			<iframe v-if="outcome_link" :src="outcome_link" width="100%" height="700" frameBorder="0"></iframe>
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
	name: 'ReportSupplier',
	components: {
		ResponseAlert
	},
	data() {
		return {
			supplier_link: null,
			outcome_link: null,
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/supplier',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				total_all: 0,
				page: 1,
				orderby: "date",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					supplier_id: null,
					status: null,
					type: null
				},
				headers: [
					{
						title: "Date",
						value: false,
						align: "text-left",
					}, {
						title: "Due Date",
						value: false,
						align: "text-left",
					}, {
						title: "Type",
						value: false,
						align: "text-left",
					}, {
						title: "Document Code",
						value: false,
						align: "text-left",
					}, {
						title: "Supplier & Vendor",
						value: false,
						align: "text-left",
					}, {
						title: "Total",
						value: false,
						align: "text-left",
					}, {
						title: "Payment Status",
						value: false,
						align: "text-left",
					}
				],
			},
			master: {
				suppliers: []
			}
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getSupplier();
	},
	computed: {
		total() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.total) || 0), 0);
		},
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
		showSupplier(id, type) {
			const _ = this;
			if (type == 'PO') {
				_.supplier_link = `${process.env.VUE_APP_URL}/#/purchase-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('SupplierModal');
			} else if (type == 'OUTCOME') {
				_.outcome_link = `${process.env.VUE_APP_URL}/#/outcome-facture/view/${id}?format=lite`;
				_.$bvModal.show('OutcomeModal');
			}
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/supplier/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					supplier_id: _.config.search.supplier_id,
					status: _.config.search.status,
					type: _.config.search.type
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Supplier & Vendor Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		getSupplier() {
			const _ = this;
			_.$axios.get(`${api.supplier}?status=active&per_page=All&branch_id=${_.config.search.branch_id}`).then((res) => {
				_.master.suppliers = res.data.data;
			});
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.supplier_id = null;
			_.config.search.status = null;
			_.config.search.type = null;
			_.get();
		}
	},
}
</script>