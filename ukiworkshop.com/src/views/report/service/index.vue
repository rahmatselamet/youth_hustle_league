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
								<b-form-group class="col-md-2" label="Division">
									<b-form-select v-model="config.search.division_id" @change="get">
										<option :value="null" selected>Select Division</option>
										<option v-for="division in master.divisions" :key="division.id"
											:value="division.id">
											{{ division.name }}
										</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Service Name">
									<b-form-input type="text" v-model="config.search.key" @change="get">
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
										<td>{{ row.work_order.date | formatDate }}</td>
										<td><button @click="showServiceReport(row.work_order.id)"
												class="btn btn-primary btn-sm">{{ row.work_order.no ? row.work_order.no
													:
													"-" }}</button></td>
										<!-- <td>{{row.work_order.no ? row.work_order.no: "-"}}</td> -->
										<td>{{ row.work_order.vehicle_detail.brand_detail.name ?
											row.work_order.vehicle_detail.brand_detail.name : "-" }}</td>
										<td>{{ row.work_order.vehicle_detail.type_detail.name ?
											row.work_order.vehicle_detail.type_detail.name : "-" }}</td>
										<td>{{ row.work_order.vehicle_detail.model_detail.model ?
											row.work_order.vehicle_detail.model_detail.model : "-" }}</td>
										<td>{{ row.work_order.vehicle_detail.vehicle_number ?
											row.work_order.vehicle_detail.vehicle_number : "-" }}</td>
										<td>{{ (row.service.division) ? row.service.division.name : "-" }}</td>
										<td>{{ row.service_name ? row.service_name : "-" }}</td>
										<td>{{ (row.facture_service_price == null) ? row.service_price :
											row.facture_service_price |
											currency }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<!-- <td colspan="7"></td> -->
									<td align="left" colspan="8">
										Total:
									</td>
									<td align="left">
										{{ total | currency }}
									</td>
								</tr>
								<tr>
									<!-- <td colspan="7"></td> -->
									<td align="left" colspan="8">
										Total All:
									</td>
									<td align="left">
										{{ config.total_all | currency }}
									</td>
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

		<b-modal id="ServiceReport" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('ServiceReport')"></i>
			<h5 class="my-4 form-subtitle">Service Report</h5>
			<div class="row">
				<div class="col-sm-12">
					<ViewWo :models="models" role="service_advisor" @openUnitChecklist="openUnitChecklist"
						@deleteService="deleteService" @deletePart="deletePart" @completeRequest="completeRequest"
						@rejectRequest="rejectRequest" />
				</div>
			</div>
			</b-card>
		</b-modal>
		<b-modal id="unitChecklistModal" size="xl" hide-footer hide-header>
			<form class="form-horizontal">
				<b-card class="position-relative">
					<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('unitChecklistModal')"></i>
					<h5 class="mb-4">Unit Checklist</h5>
					<b-row>
						<b-col md="12" class="mb-2">
							<b-row v-for="(v, k) in master.unit_checklists" :key="k" class="row-section mx-0">
								<b-col md="2" class="py-3 title-section">
									{{ v.name }}
								</b-col>
								<b-col md="9" class="p-4">
									<template v-if="!v.childs.length">
										<div :class="'badge ' + (v.is_need_repair ? 'badge-danger' : 'badge-success')">
											{{ v.result }}</div>
									</template>
									<b-row v-else>
										<b-col md="4" v-for="(c, ck) in v.childs" :key="ck">
											<b-form-group :label="c.name">
												<div
													:class="'badge ' + (c.is_need_repair ? 'badge-danger' : 'badge-success')">
													{{ c.result }}</div>
											</b-form-group>
										</b-col>
									</b-row>
								</b-col>
							</b-row>

							<!-- <div class="d-flex justify-content-end">
								<b-button type="button" @click="$bvModal.hide('unitChecklistModal')" variant="default"
									class="btn-min-width float-right">
									Close
								</b-button>
							</div> -->
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import ViewWo from '@/components/work_order/view';
import moment from 'moment';

export default {
	name: 'ReportService',
	components: {
		ResponseAlert,
		ViewWo
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/service',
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
					division_id: null,
					key: ""
				},
				headers: [{
					title: "Date",
					value: false,
					align: "text-left",
					width: "8%",
				}, {
					title: "WO Number",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Manufacturer",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Type",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Model",
					value: false,
					align: "text-left",
					width: "8%",
				}, {
					title: "Vehicle Number",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Division",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Name",
					value: false,
					align: "text-left",
					width: "25%",
				}, {
					title: "Price",
					value: false,
					align: "text-left",
					width: "12%",
				}
				],
			},
			master: {
				divisions: [],
				unit_checklists: [],
				brands: [],
			},
			models: {}
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getDivision();
	},
	computed: {
		total() {
			return this.config.rows.reduce((total, row) => total + parseInt(row.facture_service_price !== null ? row.facture_service_price : row.service_price), 0);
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
				.post(`${api.report}/service/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					division_id: _.config.search.division_id,
					key: _.config.search.key
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Service Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		getDivision() {
			const _ = this;
			_.$axios.get(`${api.division}?type=service`).then((res) => {
				_.master.divisions = res.data.data.data;
			});
		},

		showServiceReport(id) {
			const _ = this;
			_.getServiceDetail(id);
			_.$bvModal.show('ServiceReport');
		},
		getServiceDetail(id) {
			const _ = this;
			_.$axios.get(`${api.wo}/${id}`).then((res) => {
				_.models = res.data.data;
			});
		},
		openUnitChecklist() {
			const _ = this;
			_.getUnitChecklists();
			_.$bvModal.show('unitChecklistModal');
		},
		getUnitChecklists() {
			const _ = this;
			_.$axios
				.get(`${api.unit_checklist}`)
				.then(res => {
					_.master.unit_checklists = res.data.data;
					_.master.unit_checklists.forEach((v) => {
						const result = _.setUnitChecklistResult(v.id);
						v.result = result.result;
						v.is_need_repair = result.is_need_repair;
						v.childs.forEach((c) => {
							const resultChild = _.setUnitChecklistResult(c.id);
							c.result = resultChild.result;
							c.is_need_repair = resultChild.is_need_repair;
						});
					});
				});
		},
		setUnitChecklistResult(unit_checklist_id) {
			const _ = this;
			let result = {};
			if (_.models.unit_checklists.length) {
				_.models.unit_checklists.forEach((v) => {
					if (v.unit_checklist_id == unit_checklist_id) {
						result.result = v.result;
						result.is_need_repair = v.is_need_repair;
					}
				});
			}
			return result;
		},
		deleteService(id) {
			const _ = this;
			_.$dialog.confirm('Are you sure want to delete this service?', {
				"okText": "Yes",
				"cancelText": "No"
			})
				.then(() => {
					_.$axios.delete(`${api.wo}/service/${id}`)
						.then(() => _.getById())
						.catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				});
		},
		deletePart(id) {
			const _ = this;
			_.$dialog.confirm('Are you sure want to delete this part?', {
				"okText": "Yes",
				"cancelText": "No"
			})
				.then(() => {
					_.$axios.delete(`${api.wo}/part/${id}`)
						.then(() => _.getById())
						.catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				});
		},
		completeRequest(id) {
			const _ = this;
			_.$dialog.confirm('Are you sure want to approve this request?', {
				"okText": "Yes",
				"cancelText": "No"
			})
				.then(() => {
					_.$axios.put(`${api.wo_request}/done/${id}`)
						.then(() => {
							_.getById();
						});
				});
		},
		rejectRequest(id) {
			const _ = this;
			_.$dialog.confirm('Are you sure want to reject this request?', {
				"okText": "Yes",
				"cancelText": "No"
			})
				.then(() => {
					_.$axios.put(`${api.wo_request}/reject/${id}`)
						.then(() => {
							_.getById();
						});
				});
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.division_id = null;
			_.config.search.key = "";
			_.get();
		}
	},
}
</script>