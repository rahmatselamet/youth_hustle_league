<template>
    <b-modal id="CustomerList" size="lg" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Customer</h5>
                <b-row class="mb-3">
                    <b-col md="4">
                        <div class="input-group">
                            <input type="text" placeholder="Customer or Vehicle . . ." v-model="config.search.key"
                                v-on:keyup.enter="get()" class="form-control form-control-sm" />
                            <div class="input-group-prepend">
                                <div class="input-group-text" v-on:click="get()">
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </b-col>
                    <b-col md="4">
                        <select v-model="config.search.customer_type_id" @change="get" class="form-control form-control-sm">
                            <option value="">All Customer Type</option>
                            <option v-for="(v,i) in masters.customer_types" :value="v.id" :key="i">
                                {{v.name}}
                            </option>
                        </select>
                    </b-col>
                    <b-col md="4">
						<a href="javascript:void(0)" @click="store" class="btn btn-success pull-right w-sm-100">
							<i class="fa fa-plus mr-2"/>Customer
						</a>
					</b-col>
                    <b-col sm="12">
                        <div class="table-responsive my-4">
                            <table class="table b-table table-striped">
                                <tbody>
                                    <template v-if="config.total_data">
                                        <tr v-for="(row, key) in config.rows" :key="key">
                                            <td width="65%">
                                                {{row.name}} - {{row.customer_type.name}} ({{row.customer_type.code}})<br>
                                                {{row.phone}} <br>
                                                {{row.address}}<br>
                                                
                                            </td>
                                            <td align="right" width="35%">
                                                <a href="javascript:void(0)" @click="view(row)"
                                                    class="mr-2 text-muted">
                                                    <i class="fa fa-eye mr-2"></i>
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
                                        <td :colspan="config.headers.length" align="center" class="text-info-dark no-border"> No data available. </td>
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
                    <h5 class="mb-4">{{vars.page  === 'store' ? 'Add New' : 'Edit'}} Customer</h5>
                    <ResponseAlert ref="response" />
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group>
                                <b-form-checkbox v-model="models.is_new_customer">Is New Customer?</b-form-checkbox>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('customer type')}" label="Customer Type">
                                <select v-model="models.customer_type_id" @change="getLimitTop" v-validate="'required'" data-vv-name="customer type" class="form-control">
                                    <option value="">Select Customer Type</option>
                                    <option v-for="(v,i) in masters.customer_types" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('customer type')">
                                    <p class="text-danger">{{ errors.first('customer type') }}</p>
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
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('province')}" label="Province">
                                <select v-model="models.province_id" @change="getCities(true)" v-validate="'required'" data-vv-name="province"
                                    class="form-control">
                                    <option value="">Select Province</option>
                                    <option v-for="(v,i) in masters.provinces" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('province')">
                                    <p class="text-danger">{{ errors.first('province') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('City')}" label="City">
                                <select v-model="models.city_id" v-validate="'required'" data-vv-name="City"
                                    class="form-control">
                                    <option value="">Select City</option>
                                    <option v-for="(v,i) in masters.cities" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('City')">
                                    <p class="text-danger">{{ errors.first('City') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Phone')}" label="Phone">
                                <b-form-input v-model="models.phone" v-validate="'required'" data-vv-name="Phone">
                                </b-form-input>
                                <div v-if="errors.has('Phone')">
                                    <p class="text-danger">{{ errors.first('Phone') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Phone Alternative')}" label="Phone Alternative" >
                                <b-form-input v-model="models.phone_alternative"  v-validate="'min:10'" data-vv-name="Phone Alternative" type='number'>
                                </b-form-input>
                                <div v-if="errors.has('Phone Alternative')">
                                    <p class="text-danger">{{ errors.first('Phone Alternative') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group label="Email">
                                <b-form-input type="email" v-model="models.email">
                                </b-form-input>
                            </b-form-group>
                            <b-form-group>
                                <b-form-checkbox v-model="isPICAdmin">Is PIC Admin?</b-form-checkbox>
                            </b-form-group>
                            <div v-if="isPICAdmin || models.pic_admin !== null">
                                <h5 class="my-4 form-subtitle">PIC Admin Information</h5>
                                <b-form-group label="Name">
                                    <b-form-input v-model="models.pic_admin"></b-form-input>
                                </b-form-group>
                                <b-form-group label="Phone">
                                    <b-form-input v-model="models.pic_admin_phone"></b-form-input>
                                </b-form-group>
                            </div>

                            <h5 class="my-4 form-subtitle">PIC Information</h5>
                            <b-form-group label="Name">
                                <b-form-input v-model="models.pic_name">
                                </b-form-input>
                            </b-form-group>
                            <b-form-group label="Phone">
                                <b-form-input v-model="models.pic_phone">
                                </b-form-input>
                            </b-form-group>
                            <b-form-group label="Notes">
                                <b-form-input v-model="models.pic_notes">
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
                            <b-form-group label="Contract Number" v-if="models.need_contract == 1">
                                <b-form-input v-model="models.contract_number">
                                </b-form-input>
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">Member Information</h5>
                            <b-form-group label="Is Member?">
                                <div class="col-sm-12 no-padding">
                                    <label class="radio-inline no-padding">
                                        <input type="radio" v-model="models.is_member" :value="1">
                                        <span class="badge badge-success">Yes</span>
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" v-model="models.is_member" :value="0">
                                        <span class="badge badge-danger">No</span>
                                    </label>
                                </div>
                            </b-form-group>
                            <b-form-group v-if="models.is_member === 1" label="Member Valid Until">
                                <b-form-input type="date" v-model="models.member_expired_at">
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
                    <h5 class="mb-4">Customer <span class="badge badge-primary">{{models.code}}</span></h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Is New Customer">
                                {{models.is_new_customer == 1 ? 'Yes' : 'No'}}
                            </b-form-group>
                            <b-form-group label="Customer Type">
                                {{models.customer_type.name}}
                            </b-form-group>
                            <b-form-group label="Name">
                                {{ models.name }}
                            </b-form-group>
                            <b-form-group label="Address">
                                {{ models.address }} <br> {{ models.city.name }} {{ models.province.name }}
                            </b-form-group>
                            <b-form-group label="Phone">
                                {{models.phone}}
                            </b-form-group>
                            <b-form-group label="Email">
                                {{ models.email || '-'}}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">PIC Information</h5>
                            <b-form-group label="Nama">
                                {{models.pic_name || '-'}}
                            </b-form-group>
                            <b-form-group label="Telepon">
                                {{models.pic_phone || '-'}}
                            </b-form-group>
                            <b-form-group label="Notes">
                                {{models.pic_notes || '-'}}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">PIC Admin Information</h5>
                            <b-form-group label="Nama">
                                {{models.pic_admin || '-'}}
                            </b-form-group>
                            <b-form-group label="Telepon">
                                {{models.pic_admin_phone || '-'}}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">Limit Information</h5>
                            <b-form-group label="Max Due Date">
                                {{ models.top }} Day
                            </b-form-group>
                            <b-form-group label="Max Limit">
                                {{models.limit | currency}}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">Member Information</h5>
                            <b-form-group label="Is Member">
                                {{models.is_member == 1 ? 'Yes' : 'No'}}
                            </b-form-group>
                            <b-form-group label="Member Valid Until">
                                {{models.member_expired_at | formatDate}}
                            </b-form-group>
                            <b-form-group label="Used Deposit">
                                {{models.used_deposit | currency}}
                            </b-form-group>
                            <b-form-group label="Remaining Deposit">
                                {{models.total_deposit | currency}}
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
        name: 'CustomerModal',
        components: {
            ResponseAlert,
        },
        data() {
            return {
                isPICAdmin: false,
                config: {
					uri: this.$route.meta.permission.link,
					api: api.customer,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
                        field: "name",
						key: "",
                        customer_type_id: ""
					},
					headers: [{
						title: "Data Customer",
						value: false,
						align: "text-left",
						width: "75%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "25%",
					}],
				},
                vars: {
                    page: "list",
                    target: "",
                    selected_id: 0,
                },
                masters: {
                    customer_types: [],
					provinces: [],
					cities: []
                },
                models: {
					branch_id: this.$cookies.get('branchId'),
					customer_type_id: "",
					name: "",
					phone: "",
					email: "",
					address: "",
					province_id: "",
					city_id: "",
					pic_name: "",
					pic_phone: "",
					pic_admin: "",
					pic_admin_phone: "",
					top: 0,
					limit: 0,
					status: "active",
					is_member:0,
					need_contract: 0,
					contract_number: "",
					member_expired_at: null,
					deposit: 0,
                    pic_notes:""
				}
            }
        },
        watch: {
			isPICAdmin(newValue) {
				if (!newValue) {
					// If isPICAdmin is unchecked, set the values to null
					this.models.pic_admin = null;
					this.models.pic_admin_phone = null;
				}
			}
		},
        methods: {
            show(target) {
                const _ = this;
                _.vars.target = target;
                _.vars.page = 'list';
                _.$bvModal.show('CustomerList');
                _.get();
                _.getCustomerTypes();
            },
            hide() {
                this.$bvModal.hide('CustomerList');
            },
            store(){
                const _ = this;
                _.vars.page = 'store';
                _.models = {
					branch_id: this.$cookies.get('branchId'),
					customer_type_id: "",
					name: "",
					phone: "",
					email: "",
					address: "",
					province_id: "",
					city_id: "",
					pic_name: "",
					pic_phone: "",
					pic_notes: "",
					pic_admin: null,
					pic_admin_phone: "",
					top: 0,
					limit: 0,
					status: "active",
					is_member:0,
                    is_new_customer: true,
					contract_number: "",
					member_expired_at: null,
					deposit: 0,
				};
                _.getProvinces();
            },
            async edit(id){
                const _ = this;
                _.vars.page = 'edit';
                _.vars.selected_id = id;
                await _.getById();
                _.getProvinces();
            },
            view(row){
                const _ = this;
                _.vars.page = 'view';
                _.models = row;
            },
            get() {
                const _ = this;
                delete _.config.search.field;
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            async getById() {
				const _ = this;
				if (_.vars.selected_id) {
					await _.$axios.get(`${api.customer}/${_.vars.selected_id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
							});
							_.models.need_contract = _.models.contract_number ? 1 : 0;
                            _.getCities(false);
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
                this.isPICAdmin = _.models.pic_admin !== null;
			},
            getCustomerTypes(){
				const _ = this;
				_.$axios
				.get(`${api.customer_type}`, {
					params: {
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.customer_types = res.data.data.data);
			},
			getLimitTop(){
				const _ = this;
				_.masters.customer_types.forEach((v) => {
					if(v.id == _.models.customer_type_id){
						_.models.limit = v.limit;
						_.models.top = v.top;
						_.models.need_contract = v.need_contract;
					}
				});
			},
			getProvinces(){
				const _ = this;
				_.$axios
				.get(`${api.province}`, {
					params: {
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.provinces = res.data.data);
			},
			getCities(setCityValue){
				const _ = this;
				_.$axios
				.get(`${api.city}`, {
					params: {
						province_id: _.models.province_id,
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res =>{
					if(setCityValue){
						_.models.city_id = '';
					}
					_.masters.cities = res.data.data
				});
			},
            save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (_.vars.selected_id === 0) {
							request = _.$axios.post(api.customer, _.models);
						} else {
							request = _.$axios.post(`${api.customer}/${_.vars.selected_id}`, _.models);
						}
						request
							.then((resp) => {
                                _.choose(resp.data.data.customer);
                            })
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
            choose(row){
                this.$emit('selectCustomer', this.vars.target, row);
                this.hide();
            }
        },
    }
</script>