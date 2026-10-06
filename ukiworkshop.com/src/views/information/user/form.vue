<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="2" class="mb-2">
						<div class="image-input">
							<b-img :src="getUrlOfFile(vars.photo)" class="mb-2" />
							<label for="file-input">
								<input id="file-input" type="file" accept="image/png, image/gif, image/jpeg, image/jpg"
									v-on:change="AddPhoto" hidden />
								<i class="fa fa-plus"></i> Upload
							</label>
						</div>
					</b-col>
					<b-col md="10" class="mb-2">
						<b-row>
							<b-col md="6" class="mb-2">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
									<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
									</b-form-input>
									<div v-if="errors.has('Name')">
										<p class="text-danger">{{ errors.first('Name') }}</p>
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
							</b-col>
							<b-col md="6" class="mb-2">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Birth Place')}" label="Birth Place">
									<b-form-input v-model="models.birth_place" v-validate="'required'" data-vv-name="Birth Place">
									</b-form-input>
									<div v-if="errors.has('Birth Place')">
										<p class="text-danger">{{ errors.first('Birth Place') }}</p>
									</div>
								</b-form-group>
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Date of Birth')}" label="Date of Birth">
									<b-form-input type="date" v-model="models.dob" v-validate="'required'" data-vv-name="Date of Birth"></b-form-input>
									<div v-if="errors.has('Date of Birth')">
										<p class="text-danger">{{ errors.first('Date of Birth') }}</p>
									</div>
								</b-form-group>
							</b-col>
							<b-col md="12" class="mb-2">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Identity Card Number')}" label="Identity Card Number">
									<b-form-input v-model="models.identity_card_number" v-validate="'required|numeric|min:16'" data-vv-name="Identity Card Number" type="number" min="16">
									</b-form-input>
									<div v-if="errors.has('Identity Card Number')">
										<p class="text-danger">{{ errors.first('Identity Card Number') }}</p>
									</div>
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Contact Information</h5>
						<b-row>
							<b-col md="6" class="mb-2">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('phone')}" label="Phone">
									<b-form-input type="text" v-model="models.phone" v-validate="'required'"
										data-vv-name="phone"></b-form-input>
									<div v-if="errors.has('phone')">
										<p class="text-danger">{{ errors.first('phone') }}</p>
									</div>
								</b-form-group>
							</b-col>
							<b-col md="6" class="mb-2">
								<b-form-group label="Email">
									<b-form-input type="email" v-model="models.email"></b-form-input>
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Address Information</h5>
						<b-row>
							<b-col md="6">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Address')}" label="Address">
									<textarea class="form-control" rows="6" v-model="models.address" v-validate="'required'" data-vv-name="Address"/>
									<div v-if="errors.has('Address')">
										<p class="text-danger">{{ errors.first('Address') }}</p>
									</div>
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Province')}" label="Province">
									<select v-model="models.province_id" @change="getCities(true)" v-validate="'required'" data-vv-name="Province"
										class="form-control">
										<option value="">Select Province</option>
										<option v-for="(v,i) in masters.provinces" :value="v.id" :key="i">
											{{v.name}}
										</option>
									</select>
									<div v-if="errors.has('Province')">
										<p class="text-danger">{{ errors.first('Province') }}</p>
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
							</b-col>
						</b-row>
						<template v-if="models.auth_role_id == 1">
							<h5 class="my-4 form-subtitle">Branch Information</h5>
							<b-row>
								<b-col md="12" class="mb-2">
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
									<b-form-group label="Shift">
    									<select v-model="models.shift_id" v-validate="'required'" data-vv-name="Shift" class="form-control">
        									<option value="">Select Shift</option>
        									<option v-for="(v,i) in masters.shifts" :value="v.id" :key="i">
            									{{v.name}} ({{v.clock_in}} - {{v.clock_out}})
        									</option>
    									</select>
    									<div v-if="errors.has('Shift')">
        									<p class="text-danger">{{ errors.first('Shift') }}</p>
    									</div>
									</b-form-group>
								</b-col>
							</b-row>
						</template>
						<h5 class="my-4 form-subtitle">Administration Information</h5>
						<b-row>
							<b-col md="6">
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
								<b-form-group v-if="models.role_id === 7" label="Stall">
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
								<b-form-group v-if="models.role_id === 7" label="Foreman">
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
								<b-form-group label="Bank Name">
									<b-form-input type="text" v-model="models.bank_name"></b-form-input>
								</b-form-group>
								<b-form-group label="Account Number">
									<b-form-input type="text" v-model="models.account_number"></b-form-input>
								</b-form-group>
							</b-col>
							<b-col md="6">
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
								</b-form-group>
								<!-- <b-form-group label="Grade">
									<select v-model="models.employee_grade_id" @change="getEmployeeLevels(true)" v-validate="'required'" data-vv-name="Grade" class="form-control">
										<option value="">Select Grade</option>
										<option v-for="(v,i) in masters.employee_grades" :value="v.id" :key="i">
											{{v.name}}
										</option>
									</select>
									<div v-if="errors.has('Grade')">
										<p class="text-danger">{{ errors.first('Grade') }}</p>
									</div>
								</b-form-group> -->
								<b-form-group label="Grade">
    								<select
        								v-model="models.employee_grade_id"
        								@change="getEmployeeLevels(true)"
        								v-validate="Number(models.role_id) === 1 ? '' : 'required'"
        								data-vv-name="Grade"
        								class="form-control"
    								>
        								<option value="">Select Grade</option>
        								<option v-for="(v,i) in masters.employee_grades" :value="v.id" :key="i">
            								{{v.name}}
        								</option>
    								</select>
    								<div v-if="Number(models.role_id) !== 1 && errors.has('Grade')">
        								<p class="text-danger">{{ errors.first('Grade') }}</p>
    								</div>
								</b-form-group>
								<!-- <b-form-group label="Level">
									<select v-model="models.employee_level_id" v-validate="'required'" data-vv-name="Level" class="form-control">
										<option value="">Select Level</option>
										<option v-for="(v,i) in masters.employee_levels" :value="v.id" :key="i">
											{{v.name}}
										</option>
									</select>
									<div v-if="errors.has('Level')">
										<p class="text-danger">{{ errors.first('Level') }}</p>
									</div>
								</b-form-group> -->
								<b-form-group label="Level">
    								<select
        								v-model="models.employee_level_id"
        								v-validate="Number(models.role_id) === 1 ? '' : 'required'"
					        			data-vv-name="Level"
        								class="form-control"
    								>
        								<option value="">Select Level</option>
        								<option v-for="(v,i) in masters.employee_levels" :value="v.id" :key="i">
            								{{v.name}} | {{v.basic_salary | decimalCurrency}}
        								</option>
    								</select>
    								<div v-if="Number(models.role_id) !== 1 && errors.has('Level')">
        								<p class="text-danger">{{ errors.first('Level') }}</p>
    								</div>
								</b-form-group>
								
							</b-col>
						</b-row>

						<h5 class="my-4 form-subtitle">Allowance</h5>
						<b-row>
							<b-col md="12">
								<b-form-group>
									<label class="checkbox-inline no-padding">
										<input type="checkbox" v-model="models.fl_weekly_bonus" :true-value="true" :false-value="false">
										Weekly Bonus
									</label>
								</b-form-group>
								<b-form-group>
    								<label class="checkbox-inline no-padding">
        								<input type="checkbox" v-model="models.fl_meal_allowance" :true-value="true" :false-value="false">
        								Meal Allowance
    								</label>
								</b-form-group>
								<b-form-group>
									<label class="checkbox-inline no-padding">
										<input type="checkbox" v-model="models.fl_transportation_allowance" :true-value="true" :false-value="false">
										Transportation Allowance
									</label>
								</b-form-group>
								<b-form-group>
									<label class="checkbox-inline no-padding">
										<input type="checkbox" v-model="models.fl_montly_bonus" :true-value="true" :false-value="false">
										Monthly Bonus
									</label>
								</b-form-group>
							</b-col>
						</b-row>

						<h5 class="my-4 form-subtitle">Login Information</h5>
						<b-row>
							<b-col md="6">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('password')}" label="Password">
									<b-form-input type="password" v-model="models.password" v-validate="vars.role_password"
										data-vv-name="password"></b-form-input>
									<div v-if="errors.has('password')">
										<p class="text-danger">{{ errors.first('password') }}</p>
									</div>
								</b-form-group>
							</b-col>
						</b-row>
						<h5 class="my-4 form-subtitle">Uniform Size Information </h5>
						<b-row>
							<b-col md="6">
								<b-form-group label="Clothes Size">
									<b-form-input type="text" v-model="models.clothes_size"></b-form-input>
								</b-form-group>
								<b-form-group label="Trouser Size">
									<b-form-input type="text" v-model="models.trouser_size"></b-form-input>
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Shoe Size">
									<b-form-input type="text" v-model="models.shoe_size"></b-form-input>
								</b-form-group>
							</b-col>
						</b-row>
						
					</b-col>
				</b-row>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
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
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import { getUrlOfFile } from '@/utils/helpers.js';
	import ResponseAlert from '@/components/response_alert';
	import moment from 'moment';

	export default {
		name: 'FormUser',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					name: "",
					birth_place: "",
					dob: "",
					gender: "L",
					email: "",
					phone: "",
					role_id: "",
					no_stall: "",
					start_work: "",
					salary_group: "",
					bank_name: "",
					account_number: "",
					photo: "",
					status: "",
					address: "",
					province_id: "",
					city_id: "",
					clothes_size: "",
					trouser_size: "",
					shoe_size: "",
					parent_user_id: 0,
					stall_id: 0,
					identity_card_number: "",
					branch_id: "",
					auth_role_id: "",
					employee_grade_id: "",
					employee_level_id: "",
					fl_weekly_bonus: 0,
					fl_transportation_allowance: 0,
					fl_montly_bonus: 0,
					shift_id: "",
				},
				masters: {
					roles: [],
					provinces: [],
					cities: [],
					stalls: [],
					karu_users: [],
					branchs: [],
					employee_grades: [],
					employee_levels:  [],
					shifts: [],
				},
				vars: {
					FormData: new FormData(),
					role_password: 'required|min:6',
					photo: "",
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getRoles();
			_.getProvinces();
			_.getStalls();
			_.getKaruUsers();
			_.getBranchs();
			_.getUser();
			_.getEmployeeGrades();
		},
		watch: {
			'models.branch_id'(val) {
				if(val) this.getEmployeeGrades();
				this.getShifts();
			},
			'models.role_id'(val) {
        		if (Number(val) === 1) {
            		this.models.employee_grade_id = "";
            		this.models.employee_level_id = "";
            		this.errors.remove('Grade');
            		this.errors.remove('Level');
        		}
    		},
		},
		methods: {
			getUser() {
				const _ = this;
				_.$axios.get('/auth/me')
					.then(res => {
						const { data } = res.data;
						_.models.auth_role_id = data.role_id
						if (data.role_id != 1) {
							_.models.branch_id = data.branch_id
						}
					});
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.vars.role_password = ''
					_.$axios.get(`${api.user}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								// Konversi khusus untuk checkbox boolean
                                if (v === 'fl_meal_allowance' || v === 'fl_weekly_bonus' || v === 'fl_transportation_allowance' || v === 'fl_montly_bonus') {
                                    _.models[v] = data[v] === true || data[v] === 1 || data[v] === "1";
                                } else {
                                    _.models[v] = data[v];
                                }
							});
							_.vars.photo = data.photo;
							_.getCities();
							_.getEmployeeLevels(false);
							_.getShifts();
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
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
			getEmployeeGrades() {
				const _ = this
				_.$axios.get(api.employee_grade, {
					params: {
						status: 'active',
						branch_id: _.models.branch_id,
						orderby: 'name',
						sort: 'asc',
					}
				}).then(res => _.masters.employee_grades = res.data.data.data);
			},
			getEmployeeLevels(reset) {
				const _ = this
				_.$axios.get(`${api.employee_level}`, {
					params: {
						employee_grade_id: _.models.employee_grade_id,
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				}).then(res => {
					if(reset ==  true){
						_.models.employee_level_id  = "";
					}
					_.masters.employee_levels = res.data.data.data;
				});
			},
			// AddPhoto(event) {
			// 	this.models.photo = event.target.files[0];
			// 	this.vars.photo = event.target.files[0];
			// },
			AddPhoto(event) {
			    const file = event.target.files[0];
    			let oldFile = '';
    			// Ambil nama file lama dari URL jika ada
    			if (typeof this.vars.photo === 'string' && this.vars.photo.startsWith('http')) {
        			oldFile = this.vars.photo.replace(/^.*\/storage\//, '');
			    }
    			const formData = new FormData();
    			formData.append('file', file);

				// Tambahkan menu dan branch_id
    			formData.append('menu', 'user');
    			formData.append('branch_id', this.models.branch_id);

    			if (oldFile) {
        			formData.append('old_file', oldFile);
			    }

    			this.$axios.post('upload', formData)
        			.then(resp => {
            			this.models.photo = resp.data.data.file;
            			this.vars.photo = resp.data.data.file;
        			});
			},
			getUrlOfFile(file) {
				return getUrlOfFile(file);
			},
			save() {
				const _ = this;
				_.vars.FormData = new FormData();
				for (const i in _.models) {
					if(_.models[i]){
						_.vars.FormData.append(i, _.models[i]);
					}
				}
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.user, _.vars.FormData);
						} else {
							request = _.$axios.post(`${api.user}/${_.$route.params.id}`, _.vars.FormData);
						}
						request
							.then(() => _.$router.push({
								name: _.config.uri
							}))
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			getShifts() {
        		const _ = this;
        		_.$axios.get(api.shift, {
            		params: {
                		branch_id: _.models.branch_id
            		}
        		}).then(res => _.masters.shifts = res.data.data);
    		},
		}
	}
</script>