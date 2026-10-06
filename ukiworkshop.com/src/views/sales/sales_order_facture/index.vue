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
									<input type="text" placeholder="Search Facture Number or Customer ..." v-model="config.search.key" v-on:keyup.enter="get()"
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
								Facture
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
										<!-- <td><b>{{row.no}}</b></td> -->
										<td>
    										<b>{{ row.no }}</b>
    										<div v-if="row.sales_order && row.sales_order.consignment" class="small text-muted">
        										Consignment
    										</div>
										</td>
										<td>{{row.date | formatDate}}</td>
										<td>{{row.expired_at | formatDate}}</td>
										<td>{{row.sales_order ? row.sales_order.sales_number : ""}}</td>
										<td>
											<span v-if="row.customer_detail">
												{{ row.customer_detail.name }}<br>
												{{ row.customer_detail.phone }}
											</span>
										</td>
										<td>{{row.grand_total | currency}}</td>
										<td>{{row.sales_order ? row.sales_order.pickup_by : ""}}</td>
										<!-- <td><b :class="getStatusTextClass(row.status)">{{row.status_display}}</b></td> -->
										<td>
    										<b :class="getStatusTextClass(row.status)">{{ row.status_display }}</b>
    										<div v-if="row.sales_order && row.sales_order.delivery" class="small mt-1">
        										Shipment :
        										<span :class="getDeliveryStatusTextClass(row.sales_order.active_delivery_schedule, row.sales_order.latest_delivery_schedule)">
            										{{ getDeliveryStatusLabel(row.sales_order.active_delivery_schedule, row.sales_order.latest_delivery_schedule) }}
        										</span>
    										</div>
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
                    <h5 class="mb-4">Search Sales Order Facture</h5>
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
							<b-form-group label="Sales Order Facture No">
								<b-form-input v-model="config.search.sales_order_facture_no">
								</b-form-input>
							</b-form-group>
							<b-form-group label="Sales Order No">
								<b-form-input v-model="config.search.sales_order_no">
								</b-form-input>
							</b-form-group>

							<b-form-group label="Salesman">
								<b-form-input v-model="config.search.pickup_by">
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
										<template v-if="config.search.customer">
											{{ config.search.customer.name }} <br>
											<p class="m-0">Address : {{ config.search.customer.address }}</p>
											<p class="m-0">Phone : {{ config.search.customer.phone }}</p>
										</template>
									</b-form-group>
								</div>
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
		<CustomerModal ref="customer_modal" @selectCustomer="selectCustomer"/>
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	import CustomerModal from '@/components/modals/customer';
	export default {
		name: 'ListSalesOrderFacture',
		components: {
			ResponseAlert,
			CustomerModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.sales_order_facture,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						sales_order_no: "",
						sales_order_facture_no: "",
						start_date: "",
						expired_at: "",
						end_date: "",
						customer_id: "",
						customer: {},
						pickup_by: "",
						status: "",
						key: ""
					},
					headers: [
					{
						title: "No",
						value: "no",
						align: "text-left",
						width: "10%",
					}, {
						title: "Date",
						value: "date",
						align: "text-left",
						width: "12%",
					}, {
						title: "Due Date",
						value: "expired_at",
						align: "text-left",
						width: "12%",
					}, {
						title: "SO No",
						value: "sales_order_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Customer",
						value: "customer_id",
						align: "text-left",
						width: "15%",
					}, 
					{
						title: "Grand Total",
						value: "grand_total",
						align: "text-left",
						width: "15%",
					}, {
						title: "Salesman",
						value: "sales_order_id",
						align: "text-left",
						width: "12%",
					}, 
					{
						title: "Status",
						value: "status",
						align: "text-left",
						width: "15%",
					}, 
					{
						title: "Action",
						value: false,
						class: "text-center",
						width: "10%",
					}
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
					]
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
			getDeliveryStatusLabel(activeDeliverySchedule, latestDeliverySchedule) {
    			if (activeDeliverySchedule && activeDeliverySchedule.status_display) {
        			return activeDeliverySchedule.status_display;
    			}

    			if (latestDeliverySchedule && latestDeliverySchedule.status_display) {
        			return latestDeliverySchedule.status_display;
    			}

    			return 'Waiting Delivery';
			},
			getDeliveryStatusTextClass(activeDeliverySchedule, latestDeliverySchedule) {
    			const status =
        			(activeDeliverySchedule && activeDeliverySchedule.status) ||
        			(latestDeliverySchedule && latestDeliverySchedule.status) ||
        			'waiting_delivery';

    			switch ((status || '').toLowerCase()) {
        			case 'waiting_delivery':
            			return 'text-muted';
        			case 'on_delivery':
            			return 'text-tinfo';
        			case 'delivered':
            			return 'text-success';
        			case 'cancel':
            			return 'text-danger';
        			default:
            			return 'text-muted';
    			}
			},
			search(){
				const _ = this;
				_.get();
				_.$bvModal.hide('searchModal');
			},
			selectCustomer(target, row){
				const _ = this;
				_.config.search.customer_id = row.id;
				_.config.search.customer = row;
			},
			reset(){
				const _ = this;
				_.config.search = {
					branch_id: this.$cookies.get('branchId'),
					sales_order_no: "",
					sales_order_facture_no: "",
					start_date: "",
					end_date: "",
					expired_at: "",
					customer_id: "",
					customer: {},
					pickup_by: "",
					key: "",
					status: ""
				};
				_.get();
				_.$bvModal.hide('searchModal');
			},
			searchByStatus(status){
				const _ = this;
				_.config.search.status = status;
				_.get();
			},
		},
	}
</script>