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
							<div class="d-flex align-items-center">
								<b-form-group class="col-md-3" label="Start Date">
									<b-form-input type="date" v-model="config.search.start_date" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-3" label="End Date">
									<b-form-input type="date" v-model="config.search.end_date" @change="get">
									</b-form-input>
								</b-form-group>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-3" label="Part Code">
									<b-form-input type="text" v-model="config.search.part_code" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-3" label="Part Name">
									<b-form-input type="text" v-model="config.search.part_name" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Brand">
									<b-form-input type="text" v-model="config.search.brand_name" @change="get"
										placeholder="Enter Brand">
									</b-form-input>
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
					<div class="table-responsive-lg table-brown">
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
										<td><button @click="showPartReport(row.id, row.type)"
												class="btn btn-primary btn-sm">{{
													row.document_code }}</button></td>
										<td>{{ row.division_name ? row.division_name : "-" }}</td>
										<td>{{ row.sub_division_name ? row.sub_division_name : "-" }}</td>
										<td>{{ row.part_code ? row.part_code : "-" }}</td>
										<td>{{ row.part_name ? row.part_name : "-" }}</td>
										<td>{{ row.brand_name ? row.brand_name : "-" }}</td>
										<td>{{ row.qty ? row.qty : "-" }}</td>
										<td>{{ row.discount ? row.discount : "-" }}</td>
										<td>{{ row.price | currency }}</td>
										<!-- <td>{{ row.on_hand ? (row.on_hand | currency) : "-" }}</td> -->
										<td>{{ row.on_hand | decimalCurrency }}</td>
										<td align="center" v-if="$store.state.permission.read_checkbox">
											<input type="checkbox" v-model="row.is_checked" @change="changeChecked(row)"
												:disabled="!$store.state.permission.update_checkbox">
										</td>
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
									<td align="left" colspan="7">
										Total:
									</td>

									<td>{{ totalQty }}</td>
									<td></td>
									<td align="left">
										{{ total | currency }}
									</td>
									<td></td>
								</tr>
								<tr>
									<td colspan="9"> Total All : </td>
									<td>{{ config.total_all | currency }}</td>
									<td></td>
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

		<b-modal id="PartSOReport" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('PartSOReport')"></i>
			<h5 class="my-4 form-subtitle">Part Report</h5>
			<iframe v-if="so_link" :src="so_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="PartWOReport" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('PartWOReport')"></i>
			<h5 class="my-4 form-subtitle">Part Report</h5>
			<iframe v-if="wo_link" :src="wo_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>

		<b-modal id="PartCOReport" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('PartCOReport')"></i>
			<h5 class="my-4 form-subtitle">Part Report</h5>
			<iframe v-if="co_link" :src="co_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>
	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import moment from 'moment';
import axios from "axios";

export default {
	name: 'ReportPart',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/part',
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
					part_code: "",
					part_name: "",
					brand_name: null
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
					title: "Division",
					value: false,
					align: "text-left",
				}, {
					title: "Sub Division",
					value: false,
					align: "text-left",
				}, {
					title: "Part Code",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Part Name",
					value: false,
					align: "text-left",
				}, {
					title: "Brand",
					value: false,
					align: "text-left",
				}, {
					title: "Qty",
					value: false,
					align: "text-left",
				}, {
					title: "Discount",
					value: false,
					align: "text-left",
				}, {
					title: "Price",
					value: false,
					align: "text-left",
				}, {
					title: "On Hand",
					value: false,
					align: "text-left",
				}
				],
			},
			master: {
				brands: [],
				type: null,
			},
			models: {
				items: []
			},
			so_link: null,
			wo_link: null,
			co_link: null,
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getBrand();

		if (_.$store.state.permission.read_checkbox) {
			_.config.headers.push({
				title: "Checked",
				value: false,
				align: "text-right",
			})
		}
	},
	computed: {
		total() {
			return this.config.rows.reduce((total, row) => total + parseFloat(row.price), 0);
		},
		totalQty() {
			return this.config.rows.reduce((total, row) => total + parseFloat(row.qty), 0);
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
				.post(`${api.report}/part/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					part_code: _.config.search.part_code,
					part_name: _.config.search.part_name,
					brand_name: _.config.search.brand_name
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Part Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		getBrand() {
			const _ = this;
			_.$axios.get(`${api.brand}?status=active&per_page=All`).then((res) => {
				_.master.brands = res.data.data;
			});
		},
		showPartReport(id, type) {
			const _ = this;
			if (type == 'SO') {
				_.so_link = `${process.env.VUE_APP_URL}/#/sales-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('PartSOReport');
				_.master.type = 'SO';
			} else if (type == 'CO') {
				_.co_link = `${process.env.VUE_APP_URL}/#/consumable/view/${id}?format=lite`;
				_.$bvModal.show('PartCOReport');
				_.master.type = 'CO';
			} else if (type == 'WO') {
				_.wo_link = `${process.env.VUE_APP_URL}/#/work-order-facture/view/${id}?format=lite`;
				_.$bvModal.show('PartWOReport');
				_.master.type = 'WO';
			}
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.part_code = "";
			_.config.search.part_name = "";
			_.config.search.brand_name = "";
			_.get();
		},
		changeChecked(row) {
			const _ = this;
			const is_checked = row.is_checked ? 1 : 0;
			axios.post(`${api.part}/checked-part-report/`, {
				part_id: row.part_id,
				is_checked: is_checked,
				date: row.date,
				module_type: row.type,
				module_id: row.id,
			}).then((res) => {
				console.log(res);
			});
		}
	},
}
</script>