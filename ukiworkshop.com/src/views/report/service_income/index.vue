<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{$route.meta.label}}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-12">
							<div class="d-flex align-items-center">
								<b-form-group class="col-md-2" label="Start Date">
									<b-form-input type="date" v-model="config.search.start_date" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="End Date">
									<b-form-input type="date" v-model="config.search.end_date" @change="get">
									</b-form-input>
								</b-form-group>
								<button @click="exportExcel" class="btn btn-default ml-2">Download Excel</button>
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
											{{row.title}}
											<i :id="row.value" class="fa fa-sort"></i>
										</a>
										<a v-else class="sort dark-font" :id="row.value" href="javascript:void(0)">
											{{row.title}}
										</a>
									</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="config.total_data">
									<tr v-for="(row, key) in config.rows" :key="key">
										<td>{{row.date | formatDate}}</td>
										<td><b>{{row.no}}</b></td>
										<td>
											<span v-if="row.work_order_detail.customer_detail">
												{{ row.work_order_detail.customer_detail.name }}
											</span>
										</td>
										<td>
											<span v-if="row.work_order_detail.vehicle_detail">
												{{ row.work_order_detail.vehicle_detail.vehicle_number }}
											</span>
										</td>
										<td>{{row.grand_total | currency}}</td>
										<td>{{row.status_display}}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center" class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td :colspan="config.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{config.page}} of {{config.total_page}}</p>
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
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import moment from 'moment';

	export default {
		name: 'ReportIncomeService',
		components: {
			ResponseAlert
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.report + '/service-income',
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						start_date: moment().format('YYYY-MM-DD'),
						end_date: moment().format('YYYY-MM-DD'),
					},
					headers: [{
						title: "Date",
						value: "date",
						align: "text-left",
						width: "12%",
					},{
						title: "Facture No",
						value: "no",
						align: "text-left",
						width: "15%",
					}, {
						title: "Customer",
						value: "customer_id",
						align: "text-left",
						width: "20%",
					}, {
						title: "Vehicle Number",
						value: "vehicle_id",
						align: "text-left",
						width: "15%",
					},  {
						title: "Grand Total",
						value: "grand_total",
						align: "text-left",
						width: "15%",
					},  {
						title: "Status",
						value: "status",
						align: "text-left",
						width: "12%",
					}
					],
				},
				master: {
					
				}
			}
		},
		created() {
			const _ = this;
			_.get();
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
			exportExcel(){
				const _ = this;
				_.$axios.defaults.responseType = 'blob'
				_.$axios
				.post(`${api.report}/service-income/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], {type:'application/vnd.ms-excel'}));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', 'Service Income Report.xlsx');
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
			}
		},
	}
</script>