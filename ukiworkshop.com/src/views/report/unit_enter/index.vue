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
									<b-form-input type="date" v-model="config.search.start_date_submission"
										@change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="End Date">
									<b-form-input type="date" v-model="config.search.end_date_submission" @change="get">
									</b-form-input>
								</b-form-group>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-3" label="Car Manufacture">
									<b-form-select v-model="config.search.brand_id" @change="get">
										<option :value="null" selected>Select Car Manufacture</option>
										<option v-for="brand in master.brands" :key="brand.id" :value="brand.id">
											{{ brand.name }}
										</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-3" label="Type">
									<b-form-select v-model="config.search.type_id" @change="get">
										<option :value="null" selected>Select Type</option>
										<option v-for="type in master.types" :key="type.id" :value="type.id">
											{{ type.name }}
										</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-3" label="Model">
									<b-form-select v-model="config.search.model_id" @change="get">
										<option :value="null" selected>Select Model</option>
										<option v-for="model in master.models" :key="model.id" :value="model.id">
											{{ model.model }} {{model.engine_name}} {{model.cc}} CC {{model.cylinder}} CYL {{model.year}} - {{model.year_end}}
										</option>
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
										<td>{{ row.submission_date | formatDate }}</td>
										<td><button @click="showUnitEnterReport(row.id)"
												class="btn btn-primary btn-sm">{{ row.no }}</button></td>
										<td>{{ row.vehicle_detail.brand_detail ? row.vehicle_detail.brand_detail.name :
											"-" }}</td>
										<td>{{ row.vehicle_detail.type_detail ? row.vehicle_detail.type_detail.name :
											"-" }}</td>
										<td>{{ row.vehicle_detail.model_detail ? row.vehicle_detail.model_detail.model :
											"-" }}</td>
										<td>{{ row.vehicle_detail ? row.vehicle_detail.vehicle_number : "-" }}</td>
										<td>{{ row.created_by.name ? row.created_by.name : "-" }}</td>
										<td>{{ row.karu_detail ? row.karu_detail.name : "-" }}</td>
										<!-- <td>
											<span>
												{{ row.assignments.map(assignment => assignment.mechanic.name ||
													'-').join(', ') }}
											</span>
										</td> -->
										<td>
  											<span>
    											{{
      												Array.from(
        												new Set(
          													row.assignments.map(a => a.mechanic.name).filter(Boolean)
        												)
      												).join(', ')
    											}}
  											</span>
										</td>
										<td>{{ row.odometer_in | currency }}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td :colspan="config.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{ config.page }} of {{ config.total_page }}</p>
											<b>Total Unit Entry : {{ config.total_data }}</b>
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

		<b-modal id="UnitEnterReport" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
			<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('UnitEnterReport')"></i>
			<h5 class="my-4 form-subtitle">Unit Entry Report</h5>
			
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
	name: 'ReportUnitEnter',
	components: {
		ResponseAlert,
		ViewWo
	},
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/unit-enter',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "submission_date",
				sort: "desc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date_submission: moment().format('YYYY-MM-DD'),
					end_date_submission: moment().format('YYYY-MM-DD'),
					status: 'not_estimation',
					brand_id: null,
					type_id: null,
					model_id: null,
				},
				headers: [{
					title: "Date Enter",
					value: false,
					align: "text-left",
				}, {
					title: "WO Number",
					value: false,
					align: "text-left"
				}, {
					title: "Car Manufacture",
					value: false,
					align: "text-left"
				}, {
					title: "Type",
					value: false,
					align: "text-left"
				}, {
					title: "Model",
					value: false,
					align: "text-left"
				}, {
					title: "Vehichle Number",
					value: false,
					align: "text-left"
				}, {
					title: "SA",
					value: false,
					align: "text-left"
				}, {
					title: "Foreman",
					value: false,
					align: "text-left"
				}, {
					title: "Mechanics",
					value: false,
					align: "text-left"
				}, {
					title: "Current Odometer",
					value: false,
					align: "text-left"
				}
				],
			},
			master: {
				brands: [],
				types: [],
				models: [],
				unit_checklists: []
			},
			wo_detail: {},
			models: {}
		}

	},
	watch: {
  		'config.search.brand_id'(val) {
    		this.config.search.type_id = null;
    		this.config.search.model_id = null;
    		this.getType();
    		this.master.types = [];
    		this.master.models = [];
  		},
  		'config.search.type_id'(val) {
    		this.config.search.model_id = null;
    		this.getModel();
    		this.master.models = [];
  		}
	},
	created() {
		const _ = this;
		_.get();
		_.getBrand();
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
				.post(`${api.report}/unit-enter/export/`, {
					branch_id: _.config.search.branch_id,
					start_date_submission: _.config.search.start_date_submission,
					end_date_submission: _.config.search.end_date_submission,
					status: 'not_estimation',
					brand_id: _.config.search.brand_id,
					type_id: _.config.search.type_id,
					model_id: _.config.search.model_id,
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Unit Entry Report ${moment(_.config.search.start_date_submission).format('DDMMYYYY')} - ${moment(_.config.search.end_date_submission).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		getBrand() {
			const _ = this;
			_.$axios.get(`${api.brand}?status=active&per_page=All&orderby=name&sort=asc`).then((res) => {
				_.master.brands = res.data.data;
			});
		},
		getType() {
  			const _ = this;
  			let url = `${api.types}?status=active&per_page=All&orderby=name&sort=asc`;
  			if (_.config.search.brand_id) {
    			url += `&brand_id=${_.config.search.brand_id}`;
  			}
  			_.$axios.get(url).then((res) => {
    			_.master.types = res.data.data;
  			});
		},
		getModel() {
  			const _ = this;
  			let url = `${api.model}?status=active&per_page=All&orderby=model&sort=asc`;
  			if (_.config.search.type_id) {
    			url += `&type_id=${_.config.search.type_id}`;
  			}
  			_.$axios.get(url).then((res) => {
    			_.master.models = res.data.data;
  			});
		},
		showUnitEnterReport(id) {
			const _ = this;
			_.getUnitEnterDetail(id);
			_.$bvModal.show('UnitEnterReport');
		},
		getUnitEnterDetail(id) {
			const _ = this;
			_.$axios.get(`${api.wo}/${id}`).then((res) => {
				_.wo_detail = res.data.data;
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
			_.config.search.start_date_submission = "";
			_.config.search.end_date_submission = "";
			_.config.search.brand_id = null;
			this.config.search.type_id = null;
  			this.config.search.model_id = null;
  			this.master.types = [];
  			this.master.models = [];
			_.get();
		}
	},
}
</script>