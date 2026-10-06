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
						<button :key="k" :class="'btn btn-status' + (config.search.status == v.id ? ' active':'')" @click="searchByStatus(v.id)" type="button">{{v.name}}</button>
					</template>
				</div>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-8">
							<div class="d-flex justify-content-center align-items-center">
								<div class="input-group group-transparent">	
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
								<i class="fa fa-plus mr-2"/>
								Consumable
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
  										:class="{'row-reject-void': row.status === 'reject' || row.status === 'void'}"
									>
										<td><b>{{row.no}}</b></td>
										<td>{{row.date | formatDate}}</td>
										<td>
											<span v-if="row.employee_detail">
												{{ row.employee_detail.name }}<br>
												{{ row.employee_detail.phone }}
											</span>
										</td>
										<td>{{row.purpose_consumable ? row.purpose_consumable.name : "-"}}</td>
										<td>{{row.grand_total | currency}}</td>
										<td><b :class="getStatusTextClass(row.status)">{{row.status_display}}</b></td>
										<td align="center">
											<div class="btn-group" role="group">
												<router-link v-if="$store.state.permission.read" :to='`/${config.uri}/view/${row.id}`' title="View" class="btn-light btn btn-sm">
													View
												</router-link>
											</div>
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
                    <h5 class="mb-4">Search Consumable</h5>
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
							<b-form-group label="Consumable No">
								<b-form-input v-model="config.search.key">
								</b-form-input>
							</b-form-group>
							<b-form-group label="Employee">
								<div class="form-group-border p-2">
									<div class="text-center">
										<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('employee_id')">
											<i class="fa fa-search mr-2" /> Search Employee
										</a>
									</div>
									<b-form-group class="mt-2" v-if="config.search.employee_id">
										Name : {{ config.search.employee.name }} <br>
										<p class="m-0" v-if="config.search.employee">Address : 
											{{ config.search.employee.address }}<br>
											<template v-if="config.search.employee.city && config.search.employee.province">
												{{ config.search.employee.city.name }} {{ config.search.employee.province.name }}
											</template>
										</p>
										<p class="m-0" v-if="config.search.employee">Phone : {{ config.search.employee.phone }}</p>
									</b-form-group>
								</div>
							</b-form-group>
							<b-form-group label="Purpose">
								<select v-model="config.search.purpose_consumable_id" class="form-control">
									<option value="">Select Purpose</option>
									<option v-for="(v,i) in master.purpose_consumables" :value="v.id" :key="i">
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
	export default {
		name: 'ListConsumable',
		components: {
			ResponseAlert,
			EmployeeModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.consumable,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						status: '',
						start_date: "",
						end_date: "",
						employee_id: "",
						employee: {},
						purpose_consumable_id: "",
						key: ""
					},
					headers: [{
						title: "No",
						value: "no",
						align: "text-left",
						width: "12%",
					}, {
						title: "Date",
						value: "date",
						align: "text-left",
						width: "12%",
					}, {
						title: "Employee",
						value: "employe_id",
						align: "text-left",
						width: "15%",
					}, {
						title: "Purpose",
						value: "purpose_consumable_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Grand Total",
						value: "grand_total",
						align: "text-left",
						width: "15%",
					}, {
						title: "Status",
						value: "status",
						align: "text-center",
						width: "15%",
					},{
						title: "Action",
						value: false,
						class: "text-center",
						width: "10%",
					}],
				},
				master: {	
					status: [
						{
							"id": "",
							"name": "All",
						},
						{
							"id": "review_kabeng",
							"name": "Review Kabeng",
						},
						{
							"id": "approve",
							"name": "Approve",
						},
						{
							"id": "reject",
							"name": "Reject",
						},
						{
							"id": "void",
							"name": "Void",
						},
					],
					purpose_consumables: []
				},
			}
		},
		created() {
			const _ = this;
			_.get();
			_.getPurposeConsumable();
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
    				case 'review_kabeng':
				    	return 'badge badge-primary';
    				case 'approve':
      					return 'badge badge-success';
    				case 'reject':
    				case 'void':
      					return 'badge badge-danger';
    				default:
      					return '';
  				}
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
			searchByStatus(status){
				const _ = this;
				_.config.search.status = status;
				_.get();
			},
			reset(){
				const _ = this;
				_.config.search = {
					branch_id: this.$cookies.get('branchId'),
					status: '',
					start_date: "",
					end_date: "",
					employee_id: "",
					employee: {},
					purpose_consumable_id: "",
					key: ""
				};
				_.get();
				_.$bvModal.hide('searchModal');
			},
			getPurposeConsumable() {
				const _ = this
				_.$axios.get(api.purpose_consumable, {
					params: {
						orderby: 'id',
						sort: 'asc',
					}
				}).then(res => _.master.purpose_consumables = res.data.data);
			},
		},
	}
</script>