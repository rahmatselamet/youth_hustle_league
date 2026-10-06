<template>
    <b-modal id="EmployeeList" size="l" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Employee</h5>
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
							<i class="fa fa-plus mr-2"/>
                            Employee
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
                                                {{row.phone}} <br>
                                                {{row.address}}
                                            </td>
                                            <td align="right" width="45%">
                                                <a href="javascript:void(0)" @click="view(row)"
                                                    class="mr-2 text-muted">
                                                    <i class="fa fa-eye mr-2"></i>
                                                </a>
                                                <a href="javascript:void(0)" @click="choose(row)" title="Edit"
                                                    class="badge badge-primary mt-1">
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
                    <h5 class="mb-4">{{vars.page  === 'store' ? 'Add New' : 'Edit'}} Employee</h5>
                    <ResponseAlert ref="response" />
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Name">
                                <b-form-input v-model="models.name" v-validate="'required'" data-vv-name="name">
                                </b-form-input>
                                <div v-if="errors.has('name')">
                                    <p class="text-danger">{{ errors.first('name') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Birth Place')}" label="Birth Place">
                                <b-form-input v-model="models.birth_place" v-validate="'required'" data-vv-name="Birth Place">
                                </b-form-input>
                                <div v-if="errors.has('Birth Place')">
                                    <p class="text-danger">{{ errors.first('Birth Place') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group label="Gender">
                                <div class="col-sm-12 no-padding">
                                    <label class="radio-inline no-padding">
                                        <input type="radio" v-model="models.gender" value="L">
                                        <span>Male</span>
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" v-model="models.gender" value="P">
                                        <span>Female</span>
                                    </label>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Date of Birth')}" label="Date of Birth">
                                <b-form-input type="date" v-model="models.dob" v-validate="'required'" data-vv-name="Date of Birth"></b-form-input>
                                <div v-if="errors.has('Date of Birth')">
                                    <p class="text-danger">{{ errors.first('Date of Birth') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Identity Card Number')}" label="Identity Card Number">
                                <b-form-input v-model="models.identity_card_number" v-validate="'required|numeric|min:16'" data-vv-name="Identity Card Number" type="number" min="16">
                                </b-form-input>
                                <div v-if="errors.has('Identity Card Number')">
                                    <p class="text-danger">{{ errors.first('Identity Card Number') }}</p>
                                </div>
                            </b-form-group>

                            <h5 class="my-4 form-subtitle">Contact Information</h5>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('phone')}" label="Phone">
                                <b-form-input type="text" v-model="models.phone" v-validate="'required'"
                                    data-vv-name="phone"></b-form-input>
                                <div v-if="errors.has('phone')">
                                    <p class="text-danger">{{ errors.first('phone') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group label="Email">
                                <b-form-input type="email" v-model="models.email"></b-form-input>
                            </b-form-group>

                            <h5 class="my-4 form-subtitle">Address Information</h5>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Address')}" label="Address">
                                <textarea class="form-control" rows="6" v-model="models.address" v-validate="'required'" data-vv-name="Address"/>
                                <div v-if="errors.has('Address')">
                                    <p class="text-danger">{{ errors.first('Address') }}</p>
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

                            <template v-if="models.auth_role_id == 1">
                                <h5 class="my-4 form-subtitle">Address Information</h5>
                                <b-form-group v-bind:class="{ 'is-invalid': errors.has('branch')}" label="Branch">
                                    <select v-model="models.branch_id" v-validate="'required'" data-vv-name="Branch"
                                        class="form-control">
                                        <option value="">Select Branch</option>
                                        <option v-for="(v,i) in masters.branchs" :value="v.id" :key="i">
                                            {{v.name}}
                                        </option>
                                    </select>
                                    <div v-if="errors.has('Branch')">
                                        <p class="text-danger">{{ errors.first('Branch') }}</p>
                                    </div>
                                </b-form-group>
                            </template>

                            <h5 class="my-4 form-subtitle">Administration Information</h5>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Status')}" label="Status">
                                <select v-model="models.status" v-validate="'required'" data-vv-name="Status" class="form-control">
                                    <option value="">Select Status</option>
                                    <option value="Permanent">Permanent</option>
                                    <option value="Contract">Contract</option>
                                    <option value="Internship">Internship</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                                <div v-if="errors.has('Status')">
                                    <p class="text-danger">{{ errors.first('Status') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Position')}" label="Position">
                                <select v-model="models.role_id" v-validate="'required'" data-vv-name="Position"
                                    class="form-control">
                                    <option value="">Select Position</option>
                                    <option v-for="(v,i) in masters.roles" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('Position')">
                                    <p class="text-danger">{{ errors.first('Position') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-if="models.role_id === 4" label="Stall">
                                <select v-model="models.stall_id" v-validate="'required'" data-vv-name="Stall"
                                    class="form-control">
                                    <option value="0">Select Stall</option>
                                    <option v-for="(v,i) in masters.stalls" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('Stall')">
                                    <p class="text-danger">{{ errors.first('Stall') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-if="models.role_id === 4" label="Foreman">
                                <select v-model="models.parent_user_id" v-validate="'required'" data-vv-name="Foreman"
                                    class="form-control">
                                    <option value="0">Select Foreman</option>
                                    <option v-for="(v,i) in masters.karu_users" :value="v.id" :key="i">
                                        {{v.nik}} - {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('Foreman')">
                                    <p class="text-danger">{{ errors.first('Foreman') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Date of Start Work')}" label="Date of Start Work">
                                <b-form-input type="date" v-model="models.start_work" v-validate="'required'" data-vv-name="Date of Start Work">
                                </b-form-input>
                                <div v-if="errors.has('Date of Start Work')">
                                    <p class="text-danger">{{ errors.first('Date of Start Work') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group label="Salary Group">
                                <b-form-input v-model="models.salary_group" data-vv-name="salary_group" type="text">
                                    </b-form-input>
                                    <div v-if="errors.has('salary_group')">
                                        <p class="text-danger">{{ errors.first('salary_group') }}</p>
                                    </div>
                                <div v-if="errors.has('salary_group')">
                                    <p class="text-danger">{{ errors.first('salary_group') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group label="Account Number">
                                <b-form-input type="text" v-model="models.account_number"></b-form-input>
                            </b-form-group>

                            <h5 class="my-4 form-subtitle">Login Information</h5>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('password')}" label="Password">
                                <b-form-input type="password" v-model="models.password" v-validate="vars.role_password"
                                    data-vv-name="password"></b-form-input>
                                <div v-if="errors.has('password')">
                                    <p class="text-danger">{{ errors.first('password') }}</p>
                                </div>
                            </b-form-group>

                            <h5 class="my-4 form-subtitle">Uniform Size Information </h5>
                            <b-form-group label="Clothes Size">
                                <b-form-input type="text" v-model="models.clothes_size"></b-form-input>
                            </b-form-group>
                            <b-form-group label="Trouser Size">
                                <b-form-input type="text" v-model="models.trouser_size"></b-form-input>
                            </b-form-group>
                            <b-form-group label="Shoe Size">
                                <b-form-input type="text" v-model="models.shoe_size"></b-form-input>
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
                    <h5 class="mb-4">Employee <span class="badge badge-primary"></span></h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Name">
									{{models.name}}
                            </b-form-group>
                            <b-form-group label="Gender">
                                {{models.gender === 'L' ? 'Male' : 'Female'}}
                            </b-form-group>
                            <b-form-group label="Birth Place">
                                {{models.birth_place}}
                            </b-form-group>
                            <b-form-group label="Date of Birth">
                                {{models.dob | formatDate}}
                            </b-form-group>

                            <h5 class="my-4 form-subtitle">Contact Information</h5>
                            <b-form-group label="Phone">
                                {{models.phone}}
                            </b-form-group>
                            <b-form-group label="Email">
                                {{models.email}}
                            </b-form-group>

                            <h5 class="my-4 form-subtitle">Address Information</h5>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Address')}" label="Address">
                                {{models.address}}
                            </b-form-group>
                            <b-form-group label="Province">
                                {{models.province.name}}
                            </b-form-group>
                            <b-form-group label="City">
                                {{models.city.name}}
                            </b-form-group>

						    <h5 class="my-4 form-subtitle">Administration Information</h5>
                            <b-form-group  label="Status">
                                {{models.status}}
                            </b-form-group>
                            <b-form-group label="Position">
                                {{models.role ? models.role.name : "-"}}
                            </b-form-group>
                            <template v-if="models.role">
                                <b-form-group v-if="models.role.name === 'Mechanic'" label="Stall">
                                    {{models.stall ? models.stall.name : "-"}}
                                </b-form-group>
                                <b-form-group v-if="models.role.name === 'Mechanic'" label="Foreman">
                                    {{models.karu ? models.karu.name : "-"}}
                                </b-form-group>
                            </template>
                            <b-form-group label="Date of Start Work">
                                {{models.start_work | formatDate}}
                            </b-form-group>
                            <b-form-group label="Salary Group">
                                {{models.salary_group}}
                            </b-form-group>
                            <b-form-group label="Account Number">
                                {{models.account_number}}
                            </b-form-group>

						    <h5 class="my-4 form-subtitle">Uniform Size Information</h5>
                            <b-form-group label="Clothes Size">
                                {{models.clothes_size}}
                            </b-form-group>
                            <b-form-group label="Trouser Size">
                                {{models.trouser_size}}
                            </b-form-group>
                            <b-form-group label="Shoe Size">
                                {{models.shoe_size}}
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
        name: 'EmployeeModal',
        components: {
            ResponseAlert,
        },
        data() {
            return {
                isPICAdmin: false,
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
                        field: "name",
                        status: "active",
						key: "",
                        branch_id: this.$cookies.get('branchId'),
					},
					headers: [{
						title: "Data Employee",
						value: false,
						align: "text-left",
						width: "85%",
					}, {
						title: "Aksi",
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
                    roles: [],
					provinces: [],
					cities: []
                },
                models: {
					branch_id: this.$cookies.get('branchId'),
					// customer_type_id: "",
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
        created() {
            let _ = this
            _.getRoles();
            _.getStalls();
			_.getKaruUsers();
			_.getBranchs();
        },
        methods: {
            getRoles() {
				const _ = this
				_.$axios.get(api.role, {
					params: {
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}

				}).then(res => _.masters.roles = res.data.data.data);
			},
            show(target) {
                const _ = this;
                _.vars.target = target;
                _.vars.page = 'list';
                _.$bvModal.show('EmployeeList');
                _.get();
            },
            hide() {
                this.$bvModal.hide('EmployeeList');
            },
            store(){
                const _ = this;
                _.vars.page = 'store';
                _.models = {
					branch_id: this.$cookies.get('branchId'),
					// customer_type_id: "",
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
					contract_number: "",
					member_expired_at: null,
					deposit: 0,
				};
                // _.getEmployeeTypes();
                _.getProvinces();
            },
            async edit(id){
                const _ = this;
                _.vars.page = 'edit';
                _.vars.selected_id = id;
                await _.getById();
                // _.getEmployeeTypes();
                _.getProvinces();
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
            async getById() {
				const _ = this;
				if (_.vars.selected_id) {
					await _.$axios.get(`${api.user}/${_.vars.selected_id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
							});
                            _.getCities(false);
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
                this.isPICAdmin = _.models.pic_admin !== null;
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
            getKaruUsers(){
				const _ = this;
				_.$axios
				.get(`${api.user}`, {
					params: {
						role_id: 3,
						branch_id: this.$cookies.get('branchId'),
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.karu_users = res.data.data.data);
			},
            getStalls(){
				const _ = this;
				_.$axios
				.get(`${api.stall}`, {
					params: {
						status: 'active',
						branch_id: this.$cookies.get('branchId'),
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.stalls = res.data.data.data);
			},
            getBranchs() {
				const _ = this
				_.$axios.get(api.branch, {
					params: {
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				}).then(res => _.masters.branchs = res.data.data.data);
			},
            save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (_.vars.selected_id === 0) {
							request = _.$axios.post(api.user, _.models);
						} else {
							request = _.$axios.post(`${api.user}/${_.vars.selected_id}`, _.models);
						}
						request
							.then((resp) => {
                                _.choose(resp.data.data);
                            })
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
            choose(row){
                this.$emit('selectEmployee', this.vars.target, row);
                this.hide();
            }
        },
    }
</script>