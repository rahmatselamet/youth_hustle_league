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
							<b-form>
								<b-form-group label="Vehicle Number" label-for="vehicle-number-input">
									<div class="input-group group-transparent" style="width:100%;">
										<input type="text" id="vehicle-number-input" v-model="config.search.vehicle_number"
											placeholder="Example : A1234BB (use capital letters for export)" @change="get" class="form-control"/>
										<div class="input-group-prepend">
											<div class="input-group-text-success" @click="exportExcel" style="cursor:pointer;">
												<i class="fa fa-download mr-2"></i>
												Export
											</div>
										</div>
									</div>
								</b-form-group>
							</b-form>
						</div>
					</b-row>
				</div>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<div v-if="config.search.vehicle_number !== ''">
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
										<tr v-for="(row, key) in filterConfigRows" :key="key"
											:class="{
    											'text-muted': row.work_order.branch && row.work_order.branch.id !== userBranchId
  											}"
										>
											<td v-if="key === 0 || row.work_order.no !== filterConfigRows[key - 1].work_order.no">
                								<b>{{ row.work_order.branch ? row.work_order.branch.name : '-' }}</b>
            								</td>
											<td v-else></td>
											<td v-if="key === 0 || row.work_order.no !== filterConfigRows[key - 1].work_order.no">
												<template v-if="fromViewWo">
        											<a
            											:href="`#/work-order/view/${row.work_order.id}`"
            											target="_blank"
            											class="btn btn-link btn-sm"
        											>
            											<strong class="text-underline">{{ row.work_order.no }}</strong>
        											</a>
    											</template>
    											<template v-else>
													<button @click="showServiceReport(row.work_order.id)"
														class="btn btn-primary btn-sm">
														{{ row.work_order.no }}
													</button>
												</template>
											</td>
											<td v-else></td>
											<td
												v-if="key === 0 || row.work_order.no !== filterConfigRows[key - 1].work_order.no">
												<b>{{ row.work_order.date | formatDate }}</b>
											</td>
											<td v-else></td>
											<td
												v-if="key === 0 || row.work_order.no !== filterConfigRows[key - 1].work_order.no">
												<b>{{ row.work_order.customer_detail.name }}</b>
											</td>
											<td v-else></td>
											<td
												v-if="key === 0 || row.work_order.no !== filterConfigRows[key - 1].work_order.no">
												<b>{{ row.work_order.vehicle_detail.vehicle_number }}</b>
											</td>
											<td v-else></td>
											<td
												v-if="key === 0 || row.work_order.no !== filterConfigRows[key - 1].work_order.no">
												<b>{{
													row.work_order.vehicle_detail.brand_detail.name }} - {{
														row.work_order.vehicle_detail.model_detail.type.name }} - {{
														row.work_order.vehicle_detail.model_detail.model }} </b>
											</td>
											<td v-else></td>
											<td
												v-if="key === 0 || row.work_order.no !== filterConfigRows[key - 1].work_order.no">
												<b>{{ row.work_order.odometer_in }}</b>
											</td>
											<td v-else></td>
											<!-- Kolom Service, SA, Mechanic selalu diisi -->
											<td><b>{{ row.service_name || "-" }}</b></td>
											<td><b>{{ row.work_order.created_by.name }}</b></td>
											<td><b>{{
												(row.work_order_assignment) ?
													row.work_order_assignment.mechanic.name : "-"
											}}</b></td>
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
					</div>
				</b-col>
			</b-row>
		</b-card>

		<b-modal id="ServiceReport" size="xl" hide-footer hide-header>
			<h5 class="my-4 form-subtitle">Vehilce Story</h5>

			<div class="row">
				<div class="col-sm-12">
					<ViewWo :models="models" role="service_advisor" @openUnitChecklist="openUnitChecklist"
						@deleteService="deleteService" @deletePart="deletePart" @completeRequest="completeRequest"
						@rejectRequest="rejectRequest" />
				</div>
			</div>
			<b-modal-footer>
				<b-button variant="secondary" @click="closeModal">Close</b-button>
			</b-modal-footer>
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

							<div class="d-flex justify-content-end">
								<b-button type="button" @click="$bvModal.hide('unitChecklistModal')" variant="default"
									class="btn-min-width float-right">
									Close
								</b-button>
							</div>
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

export default {
	name: 'ReportUnitService',
	components: {
		ResponseAlert,
		ViewWo
	},
	props: {
        vehicleNumber: {
            type: String,
            default: ''
        },
		fromViewWo: {
            type: Boolean,
            default: false
        }
    },
	data() {
		return {
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/unit-service',
				rows: [],
				total_data: 0,
				total_page: 0,
				per_page: 10,
				page: 1,
				orderby: "",
				sort: "desc",
				search: {
					vehicle_number: ""
				},
				headers: [{
                    title: "Branch",
                    value: false,
                    align: "text-left",
                    width: "10%",
                },{
					title: "No. WO",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Date WO",
					value: false,
					align: "text-left",
					width: "5%",
				}, {
					title: "Customer",
					value: false,
					align: "text-left",
					width: "23%",
				}, {
					title: "Vehicle Number",
					value: false,
					align: "text-left",
					width: "10%",
				}, {
					title: "Model",
					value: false,
					align: "text-left",
					width: "12%",
				}, {
					title: "Odometer",
					value: false,
					align: "text-left",
					width: "8%",
				}, {
					title: "Service",
					value: false,
					align: "text-left",
					width: "25%",
				}, {
					title: "SA",
					value: false,
					align: "text-left",
					width: "15%",
				}, {
					title: "Mechanic",
					value: false,
					align: "text-left",
					width: "15%",
				}
				],
			},
			master: {
				unit_checklists: [],
			},
			models: {},
			userBranchId: 0,
		}
	},
	created() {
    	const _ = this;
    	_.get();

    	// Ambil branch user dari API
    	_.$axios.get('/auth/me').then(res => {
        	if (res.data && res.data.data && res.data.data.branch) {
            	_.userBranchId = res.data.data.branch.id;
        	}
    	});
	},
	computed: {
		filterConfigRows() {
			return this.config.rows.filter(row => row.work_order !== null);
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
				.post(`${api.report}/unit-service/export/`, {

					vehicle_number: _.config.search.vehicle_number,
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Vehicle History Report ( ${_.config.search.vehicle_number} ).xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		async showServiceReport(id) {
        	const _ = this;
        	try {
            	const res = await _.$axios.get(`${api.wo}/${id}`);
            	_.models = res.data.data;
            	_.$bvModal.show('ServiceReport');
        	} catch (e) {
            	_.$refs.response.setResponse('Failed to load Work Order data', 'danger');
        	}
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
		closeModal() {
			const _ = this;
			_.$bvModal.hide('ServiceReport');
		},
		reset() {
			const _ = this;
			_.config.search.vehicle_number = "";
			_.get();
		}
	},
	watch: {
        vehicleNumber: {
            immediate: true,
            handler(val) {
                if (val) {
                    this.config.search.vehicle_number = val;
                    this.get();
                }
            }
        }
    },
}
</script>