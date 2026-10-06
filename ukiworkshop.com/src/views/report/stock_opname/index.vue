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
								<b-form-group class="col-md-2" label="Part Code">
									<b-form-input v-model="config.search.part_code" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Part Name">
									<b-form-input v-model="config.search.part_name" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-3" label="Brand">
									<b-form-input v-model="config.search.merk" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group>
									<b-form-checkbox v-model="config.search.on_hand" @change="get" class="mb-3">
										Ready Stock
									</b-form-checkbox>
								</b-form-group>
								<b-form-group class="ml-3 " v-if="!$store.state.permission.checkbox">
									<button @click="reset" class="btn-action text-muted mb-3">
										<i class="fa fa-refresh mr-2"></i>
										Reset
									</button>
									<button @click="exportExcel" class="btn-action text-success mb-3">
										<i class="fa fa-download mr-2"></i>
										Download Excel
									</button>
								</b-form-group>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-2" label="Year" label-for="year-select"
									v-if="$store.state.permission.checkbox">
									<b-form-select v-model="config.search.year_opname" :options="master.yearOptions"
										@change="get" id="year-select" class="mb-4">
										<option :value="null" disabled>Select an option</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Month" label-for="year-select"
									v-if="$store.state.permission.checkbox">
									<b-form-select v-model="config.search.month_opname" :options="master.monthOptions"
										@change="get" id="year-select" class="mb-4">
										<option :value="null" disabled>Select an option</option>
									</b-form-select>
								</b-form-group>


								<b-form-group class="ml-3 " v-if="$store.state.permission.checkbox">
									<button @click="reset" class="btn-action text-muted mb-3">
										<i class="fa fa-refresh mr-2"></i>
										Reset
									</button>
									<button @click="exportExcel" class="btn-action text-success mb-3">
										<i class="fa fa-download mr-2"></i>
										Download Excel
									</button>
								</b-form-group>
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
										<td>{{ (row.division) ? row.division.name : "-" }}</td>
										<td>{{ row.code || "-" }}</td>
										<td>{{ row.part_name || "-" }}</td>
										<td>{{ row.merk || "-" }}</td>
										<td>{{ row.stock || "-" }}</td>
										<td>{{ row.hpp | currency }}</td>
										<td>{{ row.price | currency }}</td>
										<td>{{ row.location_1 || "-" }}</td>
										<td>{{ row.location_2 || "-" }}</td>
										<td>{{ row.stock * row.hpp | currency }}</td>
										<td>{{ row.stock * row.price | currency }}</td>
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
									<td colspan="9">
										Total :
									</td>
									<td> {{ totalHpp | currency }}</td>
									<td> {{ totalPrice | currency }}</td>
								</tr>
								<tr>
									<td colspan="9">
										Total All :
									</td>
									<td> {{ config.total_all.total_hpp | currency }}</td>
									<td> {{ config.total_all.total_sell_price | currency }}</td>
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
	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import axios from "axios";
import moment from 'moment';

export default {
	name: 'ReportStockOpname',
	components: {
		ResponseAlert
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/stock-opname',
				rows: [],
				total_data: 0,
				total_page: 0,
				total_all: {},
				per_page: 10,
				page: 1,
				orderby: "created_at",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					part_code: "",
					part_name: "",
					merk: null,
					on_hand: false,
					year_opname: new Date().getFullYear(),
					month_opname: new Date().getMonth() + 1,
				},
				headers: [
					{
						title: "Divisi",
						value: false,
						align: "text-left",
					}, {
						title: "Part code",
						value: false,
						align: "text-left",
					}, {
						title: "Part name",
						value: false,
						align: "text-left",
					}, {
						title: "Brand",
						value: false,
						align: "text-left",
					}, {
						title: "On Hand",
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
						title: "Location 1",
						value: false,
						align: "text-left",
					}, {
						title: "Location 2",
						value: false,
						align: "text-left",
					}, {
						title: "Total Base Price",
						value: false,
						align: "text-left",
					}, {
						title: "Total Sell Price",
						value: false,
						align: "text-left",
					}
				],
			},
			master: {
				brands: [],
				yearOptions: [],
				monthOptions: []
			}
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getBrand();
		_.initializeYearOptions();
		_.initializeMonthOptions();

		if (_.$store.state.permission.read_checkbox) {
			_.config.headers.push({
				title: "Checked",
				value: false,
				align: "text-left",
			})
		}
	},
	computed: {
		totalHpp() {
			return this.config.rows.reduce((acc, row) => acc + row.stock * row.hpp, 0);
		},
		totalPrice() {
			return this.config.rows.reduce((acc, row) => acc + row.stock * row.price, 0);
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
				.post(`${api.report}/stock-opname/export/`, {
					branch_id: _.config.search.branch_id,
					part_code: _.config.search.part_code,
					part_name: _.config.search.part_name,
					merk: _.config.search.merk,
					on_hand: true
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Stock Opname Report ${moment().format('DD-MM-YYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		// changeOnHand(){
		// 	const _ = this;
		// 	_.config.search.on_hand = true;
		// 	_.get();
		// },
		getBrand() {
			const _ = this;
			_.$axios.get(`${api.brand}?status=active&per_page=All`).then((res) => {
				_.master.brands = res.data.data;
			});
		},
		reset() {
			const _ = this;
			_.config.search.part_code = "";
			_.config.search.part_name = "";
			_.config.search.merk = null;
			_.get();
		},
		initializeYearOptions() {
			const currentYear = new Date().getFullYear();
			const startYear = 2020;
			let options = [];

			for (let year = startYear; year <= currentYear; year++) {
				options.push({ value: year, text: year.toString() });
			}

			this.master.yearOptions = options;
		},
		initializeMonthOptions() {
			this.master.monthOptions = [...Array(12).keys()].map(i => ({ value: i + 1, text: (i + 1).toString() }));
		},
		changeChecked(row) {
			const _ = this;
			const is_checked = row.is_checked ? 1 : 0;
			axios.post(`${api.part}/checked-stock-opname/`, {
				part_id: row.id,
				is_checked: is_checked,
				year: _.config.search.year_opname,
				month: _.config.search.month_opname,
			}).then((res) => {
				console.log(res);
			});
		}
	},
}
</script>