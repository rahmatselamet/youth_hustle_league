<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{$route.meta.label}}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<template v-for="(v,k) in master.status">
						<button :key="k" :class="'mb-2 btn btn-status' + (config.search.status == v.id ? ' active':'')" @click="searchByStatus(v.id)" type="button">{{v.name}}</button>
					</template>
				</div>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-8">
							<div class="d-flex justify-content-center align-items-center">
								<div class="input-group group-transparent w-75">
									<input type="text" placeholder="Search no" v-model="config.search.key" v-on:keyup.enter="get()"
										class="form-control form-control-sm" />
									<div class="input-group-prepend">
										<div class="input-group-text" v-on:click="get()">
											<i class="fa fa-search"></i>
										</div>
									</div>
								</div>
								<button class="btn btn-default w-50 ml-2" @click="$bvModal.show('searchModal')">Advance Search</button>
								<button class="btn btn-default w-50 ml-2" @click="reset">Reset Search</button>
							</div>
						</div>
						<div class="col-sm-4">
							<router-link v-if="$store.state.permission.create" :to="'/'+config.uri+'/add'" 
								class="btn btn-success pull-right w-sm-100">
								<i class="fa fa-plus mr-2"></i>
								Facrure
							</router-link>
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
									<tr
  										v-for="(row, key) in config.rows"
  										:key="key"
  										:class="{'row-reject-void': row.status === 'cancel'}"
									>
										<td><b>{{row.no}}</b></td>
										<td>{{row.date | formatDate}}</td>
										<td>{{row.expired_at | formatDate}}</td>
										<td>{{row.outcomes ? row.outcomes.no : ''}}</td>
										<td>
											<span v-if="row.employee_detail">
												{{ row.employee_detail.name }}<br>
												{{ row.employee_detail.phone }}
											</span>
										</td>
										<td>{{row.outcomes ? row.outcomes.note : ''}}</td>
										<td>
											{{row.outcomes.outcome_purpose ? row.outcomes.outcome_purpose.name : "-"}}
											<template v-if="row.supplier">
												<br> {{ row.supplier.name }}
											</template>
											<template v-if="row.vendor">
												<br> {{ row.vendor.name }}
											</template>
										</td>
										<td>{{row.request_amount | currency}}</td>
										<td><b :class="getStatusTextClass(row.status)">{{row.status_display }}</b></td>
										<td align="center">
											<router-link v-if="$store.state.permission.read" :to='`/${config.uri}/view/${row.id}`' title="View"
												class="btn-light btn btn-sm">
												View
											</router-link>
										</td>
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
		<b-modal id="searchModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="search">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('searchModal')"></i>
                    <h5 class="mb-4">Search Outcome</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-row>
								<b-form-group class="col-md-6" label="Start Date">
									<b-form-input type="date" v-model="config.search.start_date">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-6" label="End Date">
									<b-form-input type="date" v-model="config.search.end_date">
									</b-form-input>
								</b-form-group>
							</b-row>

							<b-form-group label="Due Date">
								<b-form-input type="date" v-model="config.search.expired_at">
								</b-form-input>
							</b-form-group>
							<b-form-group label="Outcome Facture No">
								<b-form-input v-model="config.search.key">
								</b-form-input>
							</b-form-group>
							<b-form-group label="Outcome No">
    							<b-form-input v-model="config.search.outcome_no" placeholder="" />
							</b-form-group>
							<b-form-group label="Employee">
								<div class="form-group-border p-2">
									<div class="text-center">
										<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('customer_id')">
											<i class="fa fa-search mr-2" /> Search Employee
										</a>
									</div>
									<b-form-group class="mt-2" v-if="config.search.employee.id">
										<template v-if="config.search.employee">
											{{ config.search.employee.name }} <br>
											<p class="m-0">Address : {{ config.search.employee.address }}</p>
											<p class="m-0">Phone : {{ config.search.employee.phone }}</p>
										</template>
									</b-form-group>
								</div>
							</b-form-group>
							<b-form-group label="Supplier">
								<select v-model="config.search.supplier_id" class="form-control">
									<option value="">Select Supplier</option>
									<option v-for="(v, index) in master.suppliers" :value="v.id" :key="index">
										{{ v.name }}
									</option>
								</select>
							</b-form-group>
							<b-form-group label="Outcome Purpose">
								<select v-model="config.search.outcome_purpose_id" class="form-control">
									<option value="">Select Purpose</option>
									<option v-for="(v, index) in master.purpose_outcomes" :value="v.id" :key="index">
										{{ v.name }}
									</option>
								</select>
							</b-form-group>
							<b-form-group label="Status">
								<select class="form-control" v-model="config.search.status">
									<option v-for="(v,k) in master.status" :key="k" :value="v.id">{{v.name}}</option>
								</select>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<button type="button" @click="reset" variant="default" class="btn-action text-muted">
									<i class="fa fa-refresh mr-2"></i>
									Reset
								</button>
								<b-button type="submit" variant="primary" class="btn-min-width float-right">
									<i class="fa fa-search mr-2"></i>
									Search
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<EmployeeModal ref="employee_modal" @selectEmployee="selectEmployee"/>
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	import EmployeeModal from '@/components/modals/employee';
	import moment from 'moment';
	export default {
		name: 'ListOutcomeFacture',
		components: {
			ResponseAlert,
			EmployeeModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.outcome_facture,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						outcome_id: "",
						outcome_no: "",
						start_date: moment().subtract(3, 'months').format('YYYY-MM-DD'),
						end_date: moment().format('YYYY-MM-DD'),
						expired_at: "",
						outcome_purpose_id: "",
						employee_id: "",
						employee: {},
						supplier_id: "",
						key: "",
						status : ""
					},
					headers: [{
						title: "No",
						value: "no",
						align: "text-left",
						width: "10%",
					}, {
						title: "Date",
						value: "date",
						align: "text-left",
						width: "8%",
					}, {
						title: "Due Date",
						value: "expired_at",
						align: "text-left",
						width: "8%",
					}, {
						title: "Outcome No",
						value: "outcome_id",
						align: "text-left",
						width: "10%",
					}, {
						title: "employee",
						value: "employee_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Description",
						value: false,
						align: "text-left",
						width: "12%",
					}, {
						title: "Purpose",
						value: false,
						align: "text-left",
						width: "17%",
					}, {
						title: "Request Amount",
						value: "request_amount",
						align: "text-left",
						width: "12%",
					}, {
						title: "Status",
						value: "status_display",
						align: "text-left",
						width: "15%",
					}, 
					{
						title: "Action",
						value: false,
						class: "text-center",
						width: "10%",
					},
					],
				},
				master: {
						status: [
							{
								"id": "",
								"name": "All",
							},
							{
								"id": "waiting_payment",
								"name": "Waiting Payment",
							},
							{
								"id": "partial_payment",
								"name": "Partial Payment",
							},
							{
								"id": "paid",
								"name": "Paid",
							},
							{
								"id": "cancel",
								"name": "Cancel",
							},
						],
						purpose_outcomes: [],
						suppliers: [],
				}
			}
		},
		created() {
			const _ = this;
			_.get();
			_.getPurposeOutcomes();
			_.getSuppliers();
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
			getClassStatus(status) {
				return getClassStatus(status);
			},
			getStatusTextClass(status) {
  				switch ((status || '').toLowerCase()) {
    				case 'waiting_payment':
						return 'badge badge-primary';
    				case 'partial_payment':
	  					return 'badge badge-warning';
					case 'paid':
	  					return 'badge badge-success';
    				case 'cancel':
      					return 'badge badge-danger';
    				default:
      					return '';
  				}
			},
			searchByStatus(status){
				const _ = this;
				_.config.search.status = status;
				_.get();
			},
			search(){
				const _ = this;
				_.get();
				_.$bvModal.hide('searchModal');
			},
			selectEmployee(target, row){
				const _ = this;
				_.config.search.employee_id = row.id;
				_.config.search.employee = row;
			},
			reset(){
				const _ = this;
				_.config.search = {
					branch_id: this.$cookies.get('branchId'),
					outcome_id: "",
					outcome_no: "",
					start_date: "",
					end_date: "",
					expired_at: "",
					outcome_purpose_id: "",
					employee_id: "",
					employee: {},
					supplier_id: "",
					key: "",
					status : ""
				};
				_.get();
				_.$bvModal.hide('searchModal');
			},
			getPurposeOutcomes() {
				const _ = this;
				_.$axios.get(api.purpose_outcomes, {
					params: {
						orderby: 'id',
						sort: 'asc',
						per_page: 'All',
					}
				}).then((res) => {
					// _.master.purpose_outcomes = res.data.data.data.map(item => {
					_.master.purpose_outcomes = res.data.data.map(item => {
						if (item.name) {
							item.name = item.name.charAt(0).toUpperCase() + item.name.slice(1);
						}
						return item;
					});
				});
			},
			getSuppliers(){
				const _ = this;
				_.$axios
				.get(`${api.supplier}`, {
					params: {
						per_page: "All",
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.master.suppliers = res.data.data);
			},
		},
	}
</script>