<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="6" class="mb-2 mx-auto">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Manufacturer')}" label="Manufacturer">
							<select v-model="models.brand_id" @change="getTypes(true)" v-validate="'required'" data-vv-name="Manufacturer" class="form-control">
								<option value="">Select Manufacturer</option>
								<option v-for="(v,i) in masters.brands" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Manufacturer')">
								<p class="text-danger">{{ errors.first('Manufacturer') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Type')}" label="Type">
							<select v-model="models.type_id" v-validate="'required'" data-vv-name="Type" class="form-control">
								<option value="">Select Type</option>
								<option v-for="(v,i) in masters.types" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Type')">
								<p class="text-danger">{{ errors.first('Type') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('model')}" label="Model">
							<b-form-input v-model="models.model" v-validate="'required'" data-vv-name="model">
							</b-form-input>
							<div v-if="errors.has('model')">
								<p class="text-danger">{{ errors.first('model') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('engine_name')}" label="Engine Name">
							<b-form-input v-model="models.engine_name" v-validate="'required'" data-vv-name="engine_name">
							</b-form-input>
							<div v-if="errors.has('engine_name')">
								<p class="text-danger">{{ errors.first('engine_name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('cc')}" label="Volume of cylindrical chamber">
							<b-form-input type="number" v-model="models.cc" v-validate="'required'" data-vv-name="cc">
							</b-form-input>
							<div v-if="errors.has('cc')">
								<p class="text-danger">{{ errors.first('cc') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Cylinder')}" label="Number of cylinder">
							<b-form-input type="number" v-model="models.cylinder" v-validate="'required'" data-vv-name="Cylinder">
							</b-form-input>
							<div v-if="errors.has('Cylinder')">
								<p class="text-danger">{{ errors.first('Cylinder') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Year')}" label="Year">
							<div class='row'>
								<div class='col-md-5'>
									<b-form-input type="number" v-model="models.year" v-validate="'required'" data-vv-name="Year">
									</b-form-input>
								</div>
								<div class='col-md-2 pt-2'>
									<span class='mt-4'>until</span>
								</div>
								<div class='col-md-5'>
									<b-form-input type="number" v-model="models.year_end" v-validate="'required'" data-vv-name="Year End">
									</b-form-input>
								</div>
							</div>
							<div v-if="errors.has('Year')">
								<p class="text-danger">{{ errors.first('Year') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Upload Image">
							<input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" v-on:change="uploadFile($event)"/>
							<p v-if="models.image" class="help-text">
								<!-- <a :href="models.image" target="_blank">View Image</a> -->
								<a :href="getUrlOfFile(models.image)" target="_blank">View Image</a>
							</p>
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
	import ResponseAlert from '@/components/response_alert';
	import { getUrlOfFile } from '@/utils/helpers.js' // Tambahkan ini

	export default {
		name: 'FormCar',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					branch_id: this.$cookies.get('branchId'),
					brand_id: "",
					type_id: "",
					model: "",
					cc: "",
					engine_name: "",
					cylinder: "",
					year: "",
					year_end: "",
					status: "active",
					image: "",
				},
				masters: {
					brands: [],
					types: [],
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getBrands();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.model}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
							});
							_.models.type_id = data.type_id;
							_.getTypes(false);
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getBrands(){
				const _ = this;
				_.$axios
				.get(`${api.brand}`, {
					params: {
						status: 'active',
						orderby: 'name',
						sort: 'asc',
						per_page: 'All',
					}
				})
				.then(res => _.masters.brands = res.data.data);
			},
			getTypes(setValue){
				const _ = this;
				_.masters.types = [];
				_.$axios
				.get(`${api.types}`, {
					params: {
						brand_id: _.models.brand_id,
						status: 'active',
						orderby: 'name',
						sort: 'asc',
						per_page: 'All',
					}
				})
				.then(res => {
					if(setValue){
						_.models.type_id = '';
					}
					_.masters.types = res.data.data
				});
			},
			// uploadFile(event) {
			// 	const _ = this;
            //     const file = event.target.files[0];
			// 	_.FormData = new FormData();
			// 	_.FormData.append('file', file);
			// 	if (_.models.image) {
        	// 		// Kirim nama file lama (bukan URL, hanya nama file)
        	// 		const oldFileName = _.models.image.split('/').pop();
        	// 		_.FormData.append('old_file', oldFileName);
    		// 	}
			// 	_.$axios.post(`upload`, _.FormData)
			// 	.then((resp) => {
			// 		_.models.image = resp.data.data.file;
			// 	});
            // },
			uploadFile(event) {
    			const _ = this;
    			const file = event.target.files[0];
    			_.FormData = new FormData();
    			_.FormData.append('file', file);

    			const menu = _.config.uri || 'model';
    			_.FormData.append('menu', menu);

    			const branch_id = _.models.branch_id;
    			_.FormData.append('branch_id', branch_id);

    			// Ambil path relatif file lama dari URL
			    if (_.models.image) {
        			const oldFilePath = _.models.image.replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFilePath);
			    }
    			_.$axios.post(`upload`, _.FormData)
    			.then((resp) => {
        			_.models.image = resp.data.data.file;
    			});
			},
			getUrlOfFile(file) {
				return getUrlOfFile(file);
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.model, _.models);
						} else {
							request = _.$axios.post(`${api.model}/${_.$route.params.id}`, _.models);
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
		}
	}
</script>