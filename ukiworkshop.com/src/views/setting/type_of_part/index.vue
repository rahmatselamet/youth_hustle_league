<template>
    <div class="animated fadeIn">
        <b-card>
            <div class="display-table full-width mb-2">
                <strong class="card-title">{{$route.meta.label}}</strong>
            </div>
            <ResponseAlert ref="response" />
            <b-row>
                <div class="col-sm-12 mb-3">
                    <b-row>
                        <div class="col-sm-4">
                            <div class="input-group group-transparent">
                                <input type="text" placeholder="Search by name..." v-model="config.search.key" v-on:keyup.enter="get()"
                                    class="form-control form-control-sm" />
                                <div class="input-group-prepend">
                                    <div class="input-group-text" v-on:click="get()">
                                        <i class="fa fa-search"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <router-link v-if="$store.state.permission.create" :to="'/'+config.uri+'/add'" 
                                class="btn btn-success pull-right w-sm-100">
                                <i class="fa fa-plus mr-2"/>
                                Type of Part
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
                                    <tr v-for="(row, key) in config.rows" :key="key">
                                        <td>
                                            {{row.division ? row.division.name : "-"}}
                                        </td>
                                        <td>
                                            {{row.name}}
                                        </td>
                                        <td>
                                            {{row.other_name || '-'}}
                                        </td>
                                        <td>
                                            <span :class="'badge badge-' + getClassStatus(row.status)">
                                                {{row.status}}
                                            </span>
                                        </td>
                                        <td align="center">
                                            <router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${row.id}`' title="Edit"
                                                class="btn-action text-brown">
                                                <i class="fa fa-pencil"></i>
                                            </router-link>
                                            <button @click="destroy(row.id)" v-if="$store.state.permission.delete"  title="Delete" class="btn-action text-danger">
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
                <b-col sm="12" class="mt-5">
                    <div class="display-table full-width mb-2">
                        <strong class="card-title">Tyre Size</strong>
                    </div>
                    <b-row class="mb-3">
                        <b-col sm="4">
                            <div class="input-group group-transparent">
                                <input type="text" placeholder="Search by name..." v-model="tyreSize.search.key" @keyup.enter="getTyreSize"
                                    class="form-control form-control-sm" />
                                <div class="input-group-prepend">
                                    <div class="input-group-text" @click="getTyreSize">
                                        <i class="fa fa-search"></i>
                                    </div>
                                </div>
                            </div>
                        </b-col>
                        <b-col sm="8">
                            <button class="btn btn-success pull-right w-sm-100" @click="openAddTyreSize">
                                <i class="fa fa-plus mr-2"/>
                                Tyre Size
                            </button>
                        </b-col>
                    </b-row>
                    <div class="table-responsive table-brown">
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        <tbody>
                            <tr v-for="(row, key) in tyreSize.rows" :key="key">
                                <td>{{ row.name }}</td>
                                    <td>
                                        <button @click="editTyreSize(row)" class="btn-action text-brown"><i class="fa fa-pencil"></i></button>
                                        <button @click="deleteTyreSize(row.id)" class="btn-action text-danger"><i class="fa fa-trash"></i></button>
                                    </td>
                            </tr>
                            <tr v-if="!tyreSize.rows.length">
                                <td colspan="2" align="center">No available data.</td>
                            </tr>
                        </tbody>
                            <tfoot v-if="tyreSize.total_data">
                                <tr>
                                    <td colspan="2">
                                        <div class="pull-left table-information mt-25">
                                            <p>Showing page {{tyreSize.page}} of {{tyreSize.total_page}}</p>
                                        </div>
                                        <div class="pull-right pagination mt-25">
                                            <b-pagination @change="gotoPageTyreSize"
                                                :total-rows="tyreSize.total_data"
                                                    v-model="tyreSize.page"
                                                :per-page="tyreSize.per_page">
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
        <b-modal v-model="showAddTyreSize" title="Add/Edit Tyre Size">
            <div>
                <input v-model="tyreSizeForm.name" class="form-control" placeholder="Name" />
                <select v-model="tyreSizeForm.status" class="form-control mt-2">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <template #modal-footer>
                <button class="btn-action text-muted" @click="showAddTyreSize = false">
                    Cancel
                </button>
                <button class="btn btn-primary" @click="saveTyreSize">
                    <i class="fa fa-save mr-2"/>
                    Save
                </button>
            </template>
        </b-modal>
    </div>
</template>
<script>
    import table from '@/utils/table.js'
    import api from '@/utils/api.js'
    import ResponseAlert from '@/components/response_alert';
    import { getClassStatus } from '@/utils/helpers'
    export default {
        name: 'ListTypeOfPart',
        components: {
            ResponseAlert,
        },
        data() {
            return {
                config: {
                    uri: this.$route.meta.permission.link,
                    api: api.type_of_part,
                    rows: [],
                    total_data: 0,
                    total_page: 0,
                    per_page: 5,
                    page: 1,
                    orderby: "id",
                    sort: "desc",
                    search: {
                        key: ""
                    },
                    headers: [{
                        title: "Sub Division",
                        value: "division_id",
                        align: "text-left",
                        width: "20%",
                    }, {
                        title: "Name",
                        value: "name",
                        align: "text-left",
                        width: "30%",
                    }, {
                        title: "Other Name",
                        value: "other_name",
                        align: "text-left",
                        width: "30%",
                    }, {
                        title: "Status",
                        value: "status",
                        align: "text-left",
                        width: "10%",
                    }, {
                        title: "Action",
                        value: false,
                        class: "text-center",
                        width: "15%",
                    }],
                },
                tyreSize: {
                    rows: [],
                    total_data: 0,
                    total_page: 0,
                    per_page: 5,
                    page: 1,
                    orderby: "id",
                    sort: "desc",
                    search: {
                        key: ""
                    },
                },
                showAddTyreSize: false,
                tyreSizeForm: {
                    id: null,
                    name: '',
                    status: 'active',
                },
            }
        },
        created() {
            const _ = this;
            _.get();
            this.getTyreSize();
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
            destroy(id) {
                const _ = this;
                _.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>type of part ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Type of Part',
                        html: true
                    })
                    .then(() => {
                        _.$axios.delete(`${api.type_of_part}/${id}`)
                        .then(res => {
                            _.$refs.response.setResponse(res.data.message, 'success');
                            _.get()
                        })
                    }).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
            },
            getTyreSize() {
                const params = {
                    per_page: this.tyreSize.per_page,
                    page: this.tyreSize.page,
                    orderby: this.tyreSize.orderby,
                    sort: this.tyreSize.sort,
                    key: this.tyreSize.search.key,
                };
                this.$axios.get('tyre_size', { params }).then(res => {
                    const { total, data, last_page } = res.data.data;
                    this.tyreSize.rows = data;
                    this.tyreSize.total_data = total;
                    this.tyreSize.total_page = last_page;
                });
            },
            openAddTyreSize() {
                this.tyreSizeForm = { id: null, name: '', status: 'active' };
                this.showAddTyreSize = true;
            },
            saveTyreSize() {
                const form = this.tyreSizeForm;
                if (form.id) {
                    this.$axios.put(`tyre_size/${form.id}`, form).then(() => {
                        this.getTyreSize();
                        this.showAddTyreSize = false;
                        this.tyreSizeForm = { id: null, name: '', status: 'active' };
                    });
                } else {
                    this.$axios.post('tyre_size', form).then(() => {
                        this.getTyreSize();
                        this.showAddTyreSize = false;
                        this.tyreSizeForm = { id: null, name: '', status: 'active' };
                    });
                }
            },
            editTyreSize(row) {
                this.tyreSizeForm = { ...row };
                this.showAddTyreSize = true;
            },
            deleteTyreSize(id) {
                const _ = this;
                _.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                        <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>tyre size?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Tyre Size',
                        html: true
                    }
                ).then(() => {
                    _.$axios.delete(`tyre_size/${id}`).then(() => {
                        _.getTyreSize();
                    });
                });
            },
            gotoPageTyreSize(page) {
                this.tyreSize.page = page;
                this.getTyreSize();
            },
        },
    }
</script>