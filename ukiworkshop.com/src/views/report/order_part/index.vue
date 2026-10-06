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
								<b-form-group class="col-md-3" label="Part Code">
									<b-form-input v-model="config.search.part_code"
										@change="() => { config.page = 1; get(); }">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-3" label="Part Name">
									<b-form-input v-model="config.search.part_name"
										@change="() => { config.page = 1; get(); }">
									</b-form-input>
								</b-form-group>
            				</div>
        				</div>
        				<div class="col-sm-12">
            				<div class="d-flex align-items-end">
                				<b-form-group class="col-md-2" label="Moving Analysis">
                    				<b-form-select v-model="config.search.moving_analysis"
                        				@change="() => { config.page = 1; get(); }">
                        				<option :value="null" selected>Select Moving Analysis</option>
                        				<option value="Fast moving">Fast moving</option>
                        				<option value="Medium moving">Medium moving</option>
                        				<option value="Slow moving">Slow moving</option>
                        				<option value="Death stock">Death stock</option>
                    				</b-form-select>
                				</b-form-group>
                				<b-form-group class="col-md-2" label="ABC Revenue">
                    				<b-form-select v-model="config.search.abc_revenue"
                        				@change="() => { config.page = 1; get(); }">
                        				<option :value="null" selected>Select ABC Revenue</option>
                        				<option value="A">A</option>
                        				<option value="B">B</option>
                        				<option value="C">C</option>
                    				</b-form-select>
                				</b-form-group>
                				<b-form-group class="col-md-2" label="ABC Quantity">
                    				<b-form-select v-model="config.search.abc_quantity"
                        				@change="() => { config.page = 1; get(); }">
                        				<option :value="null" selected>Select ABC Quantity</option>
                        				<option value="A">A</option>
                        				<option value="B">B</option>
                        				<option value="C">C</option>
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
									<th rowspan="2">
										<p class="sort text-white">Part Code</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Part Name</p>
									</th>
									<th rowspan="2">
										<p class="text-white">On Hand</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Waiting Delivery</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Last Supplier</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Min Stock</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Reorder Point</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Max Stock</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Stock Level</p>
									</th>
									<th rowspan="2">
										<p class="text-white">Moving Analysis</p>
									</th>
									<th>
										<p class="text-white">ABC Revenue</p>
									</th>
									<th>
										<p class="text-white">ABC Quantity</p>
									</th>

									<!-- <th colspan="2">
										<p class="text-white">ABC Analysis</p>
									</th> -->

								</tr>

								<!-- <tr>
									<th>
										<p class="text-white">Revenue</p>
									</th>
									<th>
										<p class="text-white">Quantity</p>
									</th>
								</tr> -->
							</thead>
							<tbody>
								<template v-if="config.total_data">
									<tr v-for="(row, key) in config.rows" :key="key">
										<td>{{ row.code || "-" }}</td>
										<td>{{ row.part_name || "-" }}</td>
										<td>{{ row.stock | decimalCurrency }}</td>
										<td>{{ (row.pending_qty_sum - row.pending_qty_receive)|| "-" }}</td>
										<td>{{ (row.purchase_order_items[0]) ?
											row.purchase_order_items[0].purchase_order.supplier_detail.name : "-"
											}}
										</td>
										<!-- <td>{{ row.getSafetyStock || "0" }}</td>
										<td>{{ parseFloat(row.rop_value).toFixed(0) || "0" }}</td>
										<td>{{ row.getMax || "0" }}</td>
										<td>{{ row.stock_levels || "0" }}</td>
										<td>{{ row.moving_analysis }}</td>
										<td>{{ row.partData || "-" }}</td>
										<td>{{ row.partDataQuantity || "-" }}</td> -->
										<td>{{ row.minimum_stock || "0" }}</td>
            							<td>{{ row.reorder_point || "0" }}</td>
            							<td>{{ row.maximum_stock || "0" }}</td>
            							<td>{{ row.stock_level || "0" }}</td>
            							<td>{{ row.moving_analysis || "-" }}</td>
            							<td>{{ row.abc_revenue || "-" }}</td>
            							<td>{{ row.abc_quantity || "-" }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
									<!-- <td colspan="12" class="text-center no-border">
										<div class="spinner-border text-danger" role="status">
											<span class="sr-only">Loading...</span>
										</div>
									</td> -->
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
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
	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';


export default {
	name: 'ReportOrderPart',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/order-part',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "id",
				sort: "asc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					part_code: "",
					part_name: "",
					moving_analysis: null,
					abc_revenue: null,
					abc_quantity: null,
				},
				headers: [
					{
						title: "Part Code",
						value: false,
						align: "text-left",
					}, {
						title: "Part Name",
						value: false,
						align: "text-left",
					}, {
						title: "On hand",
						value: false,
						align: "text-left",
					}, {
						title: "Waiting Delivery",
						value: false,
						align: "text-left",
					}, {
						title: "Last Supplier",
						value: false,
						align: "text-left",
					}, {
						title: "Min Stock",
						value: false,
						align: "text-left",
					}, {
						title: "Reorder Point",
						value: false,
						align: "text-left",
					}, {
						title: "Max Stock",
						value: false,
						align: "text-left",
					}, {
						title: "Stock Level",
						value: false,
						align: "text-left",
					}, {
						title: "Moving Analysis",
						value: false,
						align: "text-left",
					}
				],
			},
			master: {
				brands: []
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
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/order-part/export/`, {
					branch_id: _.config.search.branch_id,
					part_code: _.config.search.part_code,
					part_name: _.config.search.part_name,
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', 'Order Part Report.xlsx');
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		reset() {
			const _ = this;
			_.config.search.part_code = "";
			_.config.search.part_name = "";
			_.get();
		}
	},
}
</script>