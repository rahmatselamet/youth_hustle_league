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
										<td><b>{{row.code}}</b></td>
										<td>{{row.part_name}}</td>
										<td>{{row.stock | decimalCurrency}}</td>
										<td>{{row.hpp | currency}}</td>
										<td>{{row.price | currency}}</td>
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
	export default {
		name: 'ReportStockSparepart',
		components: {
			ResponseAlert
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.report + '/stock-sparepart',
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "part_name",
					sort: "asc",
					search: {
						branch_id: this.$cookies.get('branchId'),
					},
					headers: [{
						title: "Code",
						value: false,
						align: "text-left",
						width: "15%",
					},{
						title: "Name",
						value: false,
						align: "text-left",
						width: "20%",
					},{
						title: "On Hand",
						value: false,
						align: "text-left",
						width: "15%",
					},{
						title: "Base Price",
						value: false,
						align: "text-left",
						width: "15%",
					},{
						title: "Price",
						value: false,
						align: "text-left",
						width: "15%",
					}],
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
				.post(`${api.report}/stock-sparepart/export/`, {
					branch_id: _.config.search.branch_id,
					start_date_submission: _.config.search.start_date_submission,
					end_date_submission: _.config.search.end_date_submission,
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], {type:'application/vnd.ms-excel'}));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', 'Stock Sparepart Report.xlsx');
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
			}
		},
	}
</script>