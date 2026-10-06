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
								<div class="input-group group-transparent w-75">
									<input type="text" placeholder="Search work order / vehicle no..." v-model="config.search.key" v-on:keyup.enter="get()"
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
								Work Order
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
										<td>
											<span v-if="row.customer_detail">
												{{ row.customer_detail.name }}<br>
												{{ row.customer_detail.phone }}
											</span>
										</td>
										<td>
											<template v-if="row.vehicle_detail">
												<p class="m-0">{{row.vehicle_detail.vehicle_number}}</p>
												<p v-if="row.vehicle_detail.brand_detail" class="m-0">{{row.vehicle_detail.brand_detail.name}} {{row.vehicle_detail.type_detail.name}} - {{row.vehicle_detail.model_detail.model}}</p>
												<p v-if="row.vehicle_detail.color_detail" class="m-0">{{row.vehicle_detail.color_detail.name}}</p>
												<p class="text-muted m-0" style="font-size:10px">ODOMETER : {{row.odometer_in | currency}}</p>
											</template>
										</td>
										<td>{{row.grand_total | currency}}</td>
										<td>{{row.created_by ? row.created_by.name : "-"}}</td>
										<td>{{row.karu_detail ? row.karu_detail.name : "-"}}</td>
										<td>
											<span :class="'badge badge-' + getClassStatus(row.status)">
												{{row.status_display}}
											</span>
										</td>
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
                    <h5 class="mb-4">Search Work Order</h5>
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
							<b-form-group label="Work Order / Vehicle No">
								<b-form-input v-model="config.search.key">
								</b-form-input>
							</b-form-group>
							<b-form-group label="Service Advisor">
								<b-form-input v-model="config.search.created_by">
								</b-form-input>
							</b-form-group>
							<b-form-group label="Foreman">
								<b-form-input v-model="config.search.foreman">
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer">
								<div class="form-group-border p-2">
									<div class="text-center">
										<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.customer_modal.show('customer_id')">
											<i class="fa fa-search mr-2" /> Search Customer
										</a>
									</div>
									<b-form-group class="mt-2" v-if="config.search.customer.id">
										Name : {{ config.search.customer.name }} <br>
										<p class="m-0" v-if="config.search.customer">Address : 
											{{ config.search.customer.address }}<br>
											<template v-if="config.search.customer.city && config.search.customer.province">
												{{ config.search.customer.city.name }} {{ config.search.customer.province.name }}
											</template>
										</p>
										<p class="m-0" v-if="config.search.customer">Phone : {{ config.search.customer.phone }}</p>
									</b-form-group>
								</div>
							</b-form-group>
							<b-form-group label="Vehicle">
								<div class="form-group-border p-2">
									<div class="text-center">
										<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.vehicle_modal.show('vehicle_id')">
											<i class="fa fa-search mr-2" /> Search Vehicle
										</a>
									</div>
									<b-form-group class="mt-2" v-if="config.search.vehicle.id">
										Vehicle Number : {{ config.search.vehicle.vehicle_number }} <br>
										<p class="m-0" v-if="config.search.vehicle.brand_detail">Car Manufacture : {{ config.search.vehicle.brand_detail.name }}</p>
										<p class="m-0" v-if="config.search.vehicle.type_detail">Type : {{ config.search.vehicle.type_detail.name }}</p>
										<p class="m-0" v-if="config.search.vehicle.model_detail">Model : {{ config.search.vehicle.model_detail.model }}</p>
									</b-form-group>
								</div>
							</b-form-group>
							<b-form-group label="Status Progress">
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
		
		<VehicleModal ref="vehicle_modal" @selectVehicle="selectVehicle"/>
		<CustomerModal ref="customer_modal" @selectCustomer="selectCustomer"/>
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	import VehicleModal from '@/components/modals/vehicle';
	import CustomerModal from '@/components/modals/customer';
	import moment from 'moment';
	export default {
		name: 'ListEstimation',
		components: {
			ResponseAlert,
			VehicleModal,
			CustomerModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.wo,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "date",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						status: 'not_estimation',
						start_date: moment().subtract(3, 'months').format('YYYY-MM-DD'),
						end_date: moment().format('YYYY-MM-DD'),
						created_by: "",
						foreman: "",
						customer_id: "",
						customer: {},
						vehicle_id: "",
						vehicle: {},
						key: "",
					},
					headers: [{
						title: "No",
						value: "no",
						align: "text-left",
						width: "10%",
					}, {
						title: "WO Date",
						value: "date",
						align: "text-left",
						width: "10%",
					}, {
						title: "Customer",
						value: "customer_id",
						align: "text-left",
						width: "15%",
					}, {
						title: "Vehicle",
						value: "vehicle_id",
						align: "text-left",
						width: "15%",
					}, {
						title: "Grand Total",
						value: "grand_total",
						align: "text-left",
						width: "12%",
					}, {
						title: "SA",
						value: "created_by_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Foreman",
						value: "karu_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Status Progress",
						value: "status",
						align: "text-left",
						width: "12%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "10%",
					}],
				},
				master: {
					status: [
						{
							"id": "not_estimation",
							"name": "All",
						},
						{
							"id": "pending",
							"name": "Pending",
						},
						{
							"id": "on_progress",
							"name": "On Progress",
						},
						{
							"id": "checking_karu",
							"name": "Checking by Foreman",
						},
						{
							"id": "checking_sa",
							"name": "Checking by SA",
						},
						{
							"id": "close",
							"name": "Close",
						},
						{
							"id": "cancel",
							"name": "Cancel",
						}
					]
				}
			}
		},
		created() {
			const _ = this;
			if(_.$store.state.permission.validate){
				_.config.search.available_for_sa = true;
			}

			if(_.$store.state.permission.check){
				_.config.search.available_for_foreman = true;
			}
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
			getClassStatus(status) {
				return getClassStatus(status);
			},
			search(){
				const _ = this;
				_.get();
				_.$bvModal.hide('searchModal');
			},
			selectVehicle(target, row){
				const _ = this;
				_.config.search.vehicle_id = row.id;
				_.config.search.vehicle = row;
			},
			selectCustomer(target, row){
				const _ = this;
				_.config.search.customer_id = row.id;
				_.config.search.customer = row;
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
					status: 'not_estimation',
					start_date: "",
					end_date: "",
					created_by: "",
					foreman: "",
					customer_id: "",
					customer: {},
					vehicle_id: "",
					vehicle: {},
					key: ""
				};
				if(_.$store.state.permission.check){
					_.config.search.available_for_foreman = true;
				}
				if(_.$store.state.permission.validate){
					_.config.search.available_for_sa = true;
				}
				_.get();
				_.$bvModal.hide('searchModal');
			}

		},
	}
</script>
