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
                                    <input type="text" placeholder="Search No. Claim / Part" v-model="config.search.key" v-on:keyup.enter="get()"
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
                                Part Warranty Claim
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
  										:class="{'row-reject-void': row.status === 'rejected' || row.status === 'cancel'}"
									>
                                        <td><b>{{row.no}}</b></td>
                                        <td>{{row.created_at | formatDate}}</td>
                                        <td>
                                            <span v-if="row.employee">
                                                {{ row.employee.name }}<br>
                                                {{ row.employee.phone }}
                                            </span>
                                        </td>
                                        <td>{{row.purchase_order ? row.purchase_order.no : '-'}}</td>
                                        <td>
                                            <span v-if="row.items && row.items.length">
                                                <span v-for="(i, idx) in row.items" :key="idx">
                                                    {{ i.barcode }} | {{ i.part_name }}<span v-if="idx < row.items.length - 1"><br></span>
                                                </span>
                                            </span>
                                        </td>
                                        <td>{{row.supplier ? row.supplier.name : '-'}}</td>
                                        <td>
                                            {{ row.items ? row.items.reduce((sum, i) => sum + Number(i.amount), 0) : 0 | currency }}
                                        </td>
                                        <td>{{ row.method ? row.method.replace('_', ' ') : '-' }}</td>
                                        <td><b :class="getStatusTextClass(row.status)">{{statusDisplay(row.status)}}</b></td>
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
                    <h5 class="mb-4">Search Part Warranty Claim</h5>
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
                            <b-form-group label="No. Claim / Part">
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
                                        <p class="m-0" v-if="config.search.employee">Phone : {{ config.search.employee.phone }}</p>
                                    </b-form-group>
                                </div>
                            </b-form-group>
                            <b-form-group label="Supplier">
                                <div class="form-group-border p-2">
                                    <div class="text-center">
                                        <a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.supplier_modal.show('supplier_id')">
                                            <i class="fa fa-search mr-2" /> Search Supplier
                                        </a>
                                    </div>
                                    <b-form-group class="mt-2" v-if="config.search.supplier.id">
                                        <template v-if="config.search.supplier">
                                            {{ config.search.supplier.name }} <br>
                                            <p class="m-0">Address : {{ config.search.supplier.address }}</p>
                                            <p class="m-0">Phone : {{ config.search.supplier.phone }}</p>
                                        </template>
                                    </b-form-group>
                                </div>
                            </b-form-group>
                            <b-form-group label="Method">
                                <select class="form-control" v-model="config.search.method">
                                    <option v-for="(v,k) in master.methods" :key="k" :value="v.id">{{v.name}}</option>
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
        <SupplierModal ref="supplier_modal" @selectSupplier="selectSupplier"/>
    </div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import EmployeeModal from '@/components/modals/employee';
import SupplierModal from '@/components/modals/supplier';
import moment from 'moment';

export default {
    name: 'ListPartWarrantyClaim',
    components: {
        ResponseAlert,
        EmployeeModal,
        SupplierModal,
    },
    data() {
        return {
            config: {
                uri: this.$route.meta.permission.link,
                api: api.part_warranty_claim,
                rows: [],
                total_data: 0,
                total_page: 0,
                per_page: 10,
                page: 1,
                orderby: "id",
                sort: "desc",
                search: {
                    branch_id: this.$cookies.get('branchId'),
                    status: null,
                    start_date: moment().subtract(3, 'months').format('YYYY-MM-DD'),
                    end_date: moment().format('YYYY-MM-DD'),
                    employee_id: "",
                    employee: {},
                    supplier_id: "",
                    supplier: {},
                    method: "",
                    key: ""
                },
                headers: [{
                    title: "No",
                    value: "no",
                    align: "text-left",
                    width: "10%",
                }, {
                    title: "Date",
                    value: "created_at",
                    align: "text-left",
                    width: "8%",
                }, {
                    title: "Employee",
                    value: "employee_id",
                    align: "text-left",
                    width: "12%",
                }, {
                    title: "No PO.",
                    value: "purchase_order_id",
                    align: "text-left",
                    width: "10%",
                }, {
                    title: "Part",
                    value: false,
                    align: "text-left",
                    width: "12%",
                }, {
                    title: "Supplier",
                    value: "supplier_id",
                    align: "text-left",
                    width: "15%",
                }, {
                    title: "Amount",
                    value: false,
                    align: "text-right",
                    width: "8%",
                }, {
                    title: "Method",
                    value: "method",
                    align: "text-left",
                    width: "10%",
                }, {
                    title: "Status",
                    value: "status",
                    align: "text-center",
                    width: "10%",
                },{
                    title: "Action",
                    value: false,
                    class: "text-center",
                    width: "10%",
                }],
            },
            master: {	
                status: [
                    { id: "", name: "All" },
                    { id: "pending", name: "Pending" },
                    { id: "waiting_approval", name: "Waiting Approval" },
                    { id: "rejected", name: "Rejected" },
                    { id: "waiting_supplier", name: "Supplier Response" },
                    { id: "done", name: "Done" },
                    { id: "cancel", name: "Cancel" },
                ],
                methods: [
                    { id: "", name: "All" },
                    { id: "exchange_goods", name: "Exchange Goods" },
                    { id: "money_back", name: "Money Back" },
                    { id: "cut_bills", name: "Cut Bills" },
                ]
            },
        }
    },
    created() {
        this.get();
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
        search(){
            this.get();
            this.$bvModal.hide('searchModal');
        },
        selectEmployee(target, row){
            this.config.search.employee_id = row.id;
            this.config.search.employee = row;
        },
        selectSupplier(target, row){
            this.config.search.supplier_id = row.id;
            this.config.search.supplier = row;
        },
        searchByStatus(status){
            this.config.search.status = status;
            this.get();
        },
        reset(){
            this.config.search = {
                branch_id: this.$cookies.get('branchId'),
                status: null,
                start_date: "",
                end_date: "",
                employee_id: "",
                employee: {},
                supplier_id: "",
                supplier: {},
                method: "",
                key: ""
            };
            this.get();
            this.$bvModal.hide('searchModal');
        },
        statusDisplay(status) {
            const found = this.master.status.find(s => s.id === status);
            return found ? found.name : status;
        },
        getStatusTextClass(status) {
  			switch ((status || '').toLowerCase()) {
                case 'pending':
    				return 'badge badge-warning';
				case 'waiting_approval':
        	    	return 'badge badge-primary';
    			case 'waiting_supplier':
      				return 'badge badge-brown';
                case 'done':
                    return 'badge badge-success';
    			case 'rejected':
    			case 'cancel':
      				return 'badge badge-danger';
    			default:
      				return '';
  			}
		},
    },
}
</script>