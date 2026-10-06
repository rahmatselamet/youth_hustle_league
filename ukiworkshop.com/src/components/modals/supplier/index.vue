<template>
    <b-modal id="SupplierList" size="l" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Supplier</h5>
                <b-row class="mb-3">
                    <b-col md="6">
                        <div class="input-group">
                            <input type="text" placeholder="Search..." v-model="config.search.key"
                                v-on:keyup.enter="get()" class="form-control form-control-sm" />
                            <div class="input-group-prepend">
                                <div class="input-group-text" v-on:click="get()">
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </b-col>
                    <b-col md="6">
						<a href="javascript:void(0)" @click="store" class="btn btn-success pull-right w-sm-100">
							<i class="fa fa-plus"/>
                            Supplier
						</a>
					</b-col>
                    <b-col sm="12">
                        <div class="table-responsive my-4">
                            <table class="table b-table table-striped">
                                <tbody>
                                    <template v-if="config.total_data">
                                        <tr v-for="(row, key) in config.rows" :key="key">
                                            <td>
                                                {{row.name}} <br>
                                                {{row.phone}}
                                            </td>
                                            <td align="right">
                                                <a href="javascript:void(0)" @click="view(row)"
                                                    class="mr-2 text-muted">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="javascript:void(0)" @click="choose(row)" title="Edit"
                                                    class="badge badge-primary">
                                                    <i class="fa fa-mouse-pointer mr-2"></i>
                                                    Select
                                                </a>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr v-if="!config.total_data">
                                        <td :colspan="config.headers.length" align="center" class="text-info-dark no-border"> Tidak ada data tersedia. </td>
                                    </tr>
                                </tbody>
                                <tfoot v-if="config.total_data">
                                    <tr>
                                        <td :colspan="config.headers.length" class="no-padding text-center">
                                            <div class="mx-auto d-inline-flex pagination mt-25">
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
        </template>
        <template v-if="vars.page === 'store' || vars.page === 'edit'">
            <form class="form-horizontal" @submit.prevent="save">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">{{vars.page  === 'store' ? 'Add New' : 'Edit'}} Supplier</h5>
                    <ResponseAlert ref="response" />
                    <b-row>
                    <b-col md="12" class="mb-2 mx-auto">
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('Supplier Type')}" label="Supplier Type">
							<select v-model="models.supplier_type" v-validate="'required'" data-vv-name="Supplier Type" class="form-control">
								<option value="">Select Supplier Type</option>
								<option value="Temporary Supplier">Temporary Supplier</option>
								<option value="Goods Direct Supplier">Goods Direct Supplier</option>
								<option value="Goods Supplier">Goods Supplier</option>
							</select>
                            <div v-if="errors.has('Supplier Type')">
								<p class="text-danger">{{ errors.first('Supplier Type') }}</p>
							</div>
						</b-form-group>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Name">
                            <b-form-input v-model="models.name" v-validate="'required'" data-vv-name="name">
                            </b-form-input>
                            <div v-if="errors.has('name')">
                                <p class="text-danger">{{ errors.first('name') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('address')}" label="Address">
                            <textarea class="form-control" rows="3" v-model="models.address" v-validate="'required'" data-vv-name="address"/>
                            <div v-if="errors.has('address')">
                                <p class="text-danger">{{ errors.first('address') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('phone')}" label="Phone">
                            <b-form-input v-model="models.phone" v-validate="'required'" data-vv-name="phone">
                            </b-form-input>
                            <div v-if="errors.has('phone')">
                                <p class="text-danger">{{ errors.first('phone') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group label="Email">
                            <b-form-input v-model="models.email">
                            </b-form-input>
                        </b-form-group>
                        <h5 class="my-4 form-subtitle">Sales Information</h5>
                        <b-form-group label="Name">
                            <b-form-input v-model="models.sales_name">
                            </b-form-input>
                        </b-form-group>
                        <b-form-group label="Phone">
                            <b-form-input v-model="models.sales_phone">
                            </b-form-input>
                        </b-form-group>
                        <b-form-group label="Email">
                            <b-form-input v-model="models.sales_email">
                            </b-form-input>
                        </b-form-group>
                        <h5 class="my-4 form-subtitle">PIC Admin Information</h5>
                        <b-form-group label="Name">
                            <b-form-input v-model="models.pic_admin_name">
                            </b-form-input>
                        </b-form-group>
                        <b-form-group label="Phone">
                            <b-form-input v-model="models.pic_admin_phone">
                            </b-form-input>
                        </b-form-group>
                        <b-form-group label="Email">
                            <b-form-input v-model="models.pic_admin_email">
                            </b-form-input>
                        </b-form-group>
                        <h5 class="my-4 form-subtitle">Limit Information</h5>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('top')}" label="Max Due Date">
                            <money v-model="models.top" class="form-control"></money>
                            <input type="hidden" v-model="models.top" v-validate="'required'" data-vv-name="top"/>
                            <div v-if="errors.has('top')">
                                <p class="text-danger">{{ errors.first('top') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('limit')}" label="Max Limit">
                            <money v-model="models.limit" class="form-control"></money>
                            <input type="hidden" v-model="models.limit" v-validate="'required'" data-vv-name="limit"/>
                            <div v-if="errors.has('limit')">
                                <p class="text-danger">{{ errors.first('limit') }}</p>
                            </div>
                        </b-form-group>
                        <h5 class="my-4 form-subtitle">Payment Information</h5>
                        <b-form-group label="Payment Method">
                            <b-form-input v-model="models.payment_method">
                            </b-form-input>
                        </b-form-group>
                        <b-form-group label="Account Number">
                            <b-form-input v-model="models.no_account">
                            </b-form-input>
                        </b-form-group>
                        <b-form-group label="Status">
                            <div class="col-sm-12 no-padding">
                                <label class="radio-inline no-padding">
                                    <input type="radio" v-model="models.status" value="active">
                                    <span class="badge badge-success">Active</span>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" v-model="models.status" value="inactive">
                                    <span class="badge badge-danger">Inactive</span>
                                </label>
                            </div>
                        </b-form-group>
                    </b-col>
                    </b-row>
                    <template #footer>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" variant="light" class="btn-action btn-min-width float-right text-muted" @click="vars.page = 'list'">
                                    <i class="fa fa-arrow-left mr-2"></i>
                                    Back
                                </button>
                            </div>
                            <div>
                                <b-button type="submit" variant="primary" class="btn-min-width float-right">
                                    <i class="fa fa-save mr-2"></i>
                                    Save
                                </b-button>
                            </div>
                        </div>
                    </template>
                </b-card>
            </form>
        </template>
        <template v-if="vars.page === 'view'">
            
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">Supplier <span class="badge badge-primary">{{models.code}}</span></h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Supplier Type">
                                {{models.supplier_type}}
                            </b-form-group>
                            <b-form-group label="Name">
                                {{models.name}}
                            </b-form-group>
                            <b-form-group label="Address">
                                {{ models.address }}
                            </b-form-group>
                            <b-form-group label="Phone">
                                {{models.phone}}
                            </b-form-group>
                            <b-form-group label="Email">
                                {{ models.email || '-'}}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">PIC Information</h5>
                            <b-form-group label="Name">
                                {{models.pic_name || '-'}}
                            </b-form-group>
                            <b-form-group label="Phone">
                                {{models.pic_phone || '-'}}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">PIC Admin Information</h5>
                            <b-form-group label="Name">
                                {{models.pic_admin || '-'}}
                            </b-form-group>
                            <b-form-group label="Phone">
                                {{models.pic_admin_phone || '-'}}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">Limit Information</h5>
                            <b-form-group label="Max Due Date">
                                {{ models.top }} days
                            </b-form-group>
                            <b-form-group label="Max Limit">
                                {{models.limit | currency}}
                            </b-form-group>
                        </b-col>
                    </b-row>
                    <template #footer>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" variant="light" class="btn-action text-muted" @click="vars.page = 'list'">
                                    <i class="fa fa-arrow-left mr-2"></i>
                                    Back
                                </button>
                            </div>
                            <div class="d-flex align-items-center">
                                <button type="button" @click="edit(models.id)" variant="primary" class="btn-action btn-min-width float-right">
                                    <i class="fa fa-pencil mr-2"></i>
                                    Edit
                                </button>
                                <b-button type="button" @click="choose(models)" variant="info" class="btn-min-width float-right">
                                    <i class="fa fa-mouse-pointer mr-2"></i>
                                    Select
                                </b-button>
                            </div>
                        </div>
                    </template>
                </b-card>
            
        </template>
    </b-modal>
</template>
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    import ResponseAlert from '@/components/response_alert';
    export default {
        name: 'SupplierModal',
        components: {
            ResponseAlert,
        },
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.supplier,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						key: "",
                        field: 'name',
                        supplier_type: ""
					},
					headers: [{
						title: "Data Supplier",
						value: false,
						align: "text-left",
						width: "85%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "15%",
					}],
				},
                vars: {
                    page: "list",
                    target: "",
                    selected_id: 0,
                },
                masters: {
                    
                },
                models: {
					branch_id: this.$cookies.get('branchId'),
                    supplier_type: "",
                    name: "",
                    phone: "",
                    email: "",
                    address: "",
                    payment_method: "",
                    no_account: "",
                    sales_name: "",
                    sales_phone: "",
                    sales_email: "",
                    pic_admin_name: "",
                    pic_admin_phone: "",
                    pic_admin_email: "",
                    top: 0,
                    limit: 0,
                    status: "active",
				}
            }
        },
        methods: {
            show(target, supplier_type = '') {
                const _ = this;
                _.vars.target = target;
                _.config.search.supplier_type = supplier_type;
                _.vars.page = 'list';
                _.$bvModal.show('SupplierList');
                _.get();
            },
            hide() {
                this.$bvModal.hide('SupplierList');
            },
            store(){
                const _ = this;
                _.vars.page = 'store';
            },
            edit(id){
                const _ = this;
                _.vars.page = 'edit';
                _.vars.selected_id = id;
                _.getById();
            },
            view(row){
                const _ = this;
                _.vars.page = 'view';
                _.models = row;
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            getById() {
				const _ = this;
				if (_.vars.selected_id) {
					_.$axios.get(`${api.supplier}/${_.vars.selected_id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
            save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (_.vars.selected_id === 0) {
							request = _.$axios.post(api.supplier, _.models);
						} else {
							request = _.$axios.post(`${api.supplier}/${_.vars.selected_id}`, _.models);
						}
						request
							.then((resp) => {
                                _.choose(resp.data.data.supplier);
                            })
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
            choose(row){
                this.$emit('selectSupplier', this.vars.target, row);
                this.hide();
            }
        },
    }
</script>