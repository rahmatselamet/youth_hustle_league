<template>
    <div class="animated fadeIn">
        <b-card>
            <div class="display-table full-width mb-2">
                <strong class="card-title">{{$route.meta.label}}</strong>
            </div>
            <ResponseAlert ref="response" />
            <b-row>
                <div class="col-sm-12 mb-3">
                    <div class="d-flex align-items-center">
        				<div style="min-width: 220px; margin-right: 12px;">
                            <b-form-group label="Search">
                                <select class="form-control form-control-sm" v-model="config.search.field">
                                    <option value="name">Name</option>
                                    <option value="nik">ID Employee</option>
                                    <option value="phone">Phone</option>
                                    <option value="role_id">Position</option>
                                    <option value="status">Status</option>
                                    <option value="branch_id">Branch</option>
                                </select>
                            </b-form-group>
                        </div>
                        <div style="min-width: 220px; margin-right: 12px;">
                            <b-form-group>
                                <label>&nbsp;</label>
                                <div class="input-group group-transparent">
                                    <select v-if="config.search.field === 'branch_id'" v-model="config.search.key" class="form-control form-control-sm" @change="get()">
                                        <option value="">-- Select Branch --</option>
                                        <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                                    </select>
                                    <input v-else type="text" placeholder="Search.." v-model="config.search.key" v-on:keyup.enter="get()"
                                        class="form-control form-control-sm" />
                                    <div class="input-group-prepend" v-if="config.search.field !== 'branch_id'">
                                        <div class="input-group-text" v-on:click="get()">
                                            <i class="fa fa-search"></i>
                                        </div>
                                    </div>
                                </div>
                            </b-form-group>
                        </div>
                        <div class="flex-grow-1"></div>
                        <div class="mt-3">
                            <router-link :to="'/'+config.uri+'/add'" v-if="$store.state.permission.create"
                                class="btn btn-success pull-right w-sm-100">
                                <i class="fa fa-plus"/>
                                Employee
                            </router-link>
                        </div>
                    </div>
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
                                    <tr v-for="(row, key) in config.rows" :key="key">
                                        <td><b>{{row.nik}}</b></td>
                                        <td>
                                            {{row.name}}
                                        </td>
                                        <td>{{row.phone}}</td>
                                        <td>
                                            <span v-if="row.role">
                                                {{row.role.name}}
                                            </span>
                                        </td>
                                        <td>{{row.branch ? row.branch.name : "-"}}</td>
                                        <td>
                                            <span :class="'badge badge-' + getClassStatus(row.status)">
                                                {{row.status}}
                                            </span>
                                        </td>
                                        <td align="center">
                                            <router-link :to='`/${config.uri}/view/${row.id}`' title="View" v-if="$store.state.permission.read"
                                                class="btn-action text-muted">
                                                <i class="fa fa-eye"></i>
                                            </router-link>
                                            <router-link :to='`/${config.uri}/edit/${row.id}`' title="Edit" v-if="$store.state.permission.update"
                                                class="btn-action text-brown">
                                                <i class="fa fa-pencil"></i>
                                            </router-link>
                                            <button @click="destroy(row.id)" v-if="$store.state.permission.delete"  title="Delete"
                                                class="btn-action text-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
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
    </div>
</template>
<script>
    import table from '@/utils/table.js'
    import api from '@/utils/api.js'
    import ResponseAlert from '@/components/response_alert';
    import { getClassStatus } from '@/utils/helpers';
    export default {
        name: 'ListUser',
        components: {
            ResponseAlert,
        },
        data() {
            return {
                config: {
                    uri: this.$route.meta.permission.link,
                    api: api.user,
                    rows: [],
                    total_data: 0,
                    total_page: 0,
                    per_page: 10,
                    page: 1,
                    orderby: "id",
                    sort: "desc",
                    search: {
                        branch_id: this.$cookies.get('branchId'),
                        field: "name",
                        key: ""
                    },
                    headers: [{
                        title: "ID Employee",
                        value: "nik",
                        align: "text-left",
                        width: "10%",
                    }, {
                        title: "Name",
                        value: "name",
                        align: "text-left",
                        width: "20%",
                    }, {
                        title: "Phone",
                        value: "phone",
                        align: "text-left",
                        width: "12%",
                    }, {
                        title: "Position",
                        value: "role_id",
                        align: "text-left",
                        width: "12%",
                    }, {
                        title: "Branch",
                        value: "branch_id",
                        align: "text-left",
                        width: "20%",
                    }, {
                        title: "Status",
                        value: "status",
                        align: "text-left",
                        width: "12%",
                    }, {
                        title: "Action",
                        value: false,
                        class: "text-center",
                        width: "20%",
                    }],
                },
                user: {},
                branches: [],
            }
        },
        created() {
            this.getBranches();
            this.getUser();
        },
        mounted(){
            this.get();
        },
        methods: {
            get() {
                this.config.search.branch_id = this.user.role_id !== 1 ? this.user.branch_id : '';
                table.get(this.config)
            },
            getBranches() {
                this.$axios.get('branch?per_page=All').then(res => {
                    this.branches = res.data.data.data || res.data.data; // tergantung response API
                });
            },
            sort(orderby) {
                table.sort(this.config, orderby)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page)
            },
            getClassStatus(status) {
                switch ((status || '').toLowerCase()) {
                    case 'permanent':
                        return 'success'; // hijau
                    case 'contract':
                        return 'info'; // biru
                    case 'internship':
                        return 'warning'; // kuning
                    case 'inactive':
                        return 'danger'; // merah
                    default:
                        return 'success'; // default hijau
                }
            },
            destroy(id) {
                const _ = this;
                _.$dialog.confirm('Are you sure want to delete this data?', {
                        "okText": "Yes",
                        "cancelText": "No"
                    })
                    .then(() => {
                        _.$axios.delete(`${api.user}/${id}`)
                        .then(res => {
                            _.$refs.response.setResponse(res.data.message, 'success');
                            _.get()
                        })
                    }).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
            },
            getUser() {
                const _ = this;
                _.$axios.get('/auth/me')
                    .then(res => {
                        const { data } = res.data;
                        _.user = data;
                        _.get();
                    });
            },
        },
    }
</script>