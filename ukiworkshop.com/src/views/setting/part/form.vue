<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{ $route.meta.label }}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="6" class="mb-2 mx-auto">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('barcode')}" label="Barcode">
							<b-form-input v-model="models.barcode" v-validate="'required'" data-vv-name="barcode">
							</b-form-input>
							<div v-if="errors.has('barcode')">
								<p class="text-danger">{{ errors.first('barcode') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('part_name')}" label="Name Part">
							<b-form-input v-model="models.part_name" v-validate="'required'" data-vv-name="part_name">
							</b-form-input>
							<div v-if="errors.has('part_name')">
								<p class="text-danger">{{ errors.first('part_name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('divisi')}" label="Divisi">
							<b-form-select class="form-control" v-model="models.divisions"
								:options="data.divisionOptions" v-validate="'required'" data-vv-name="divisi">
							</b-form-select>
							<div v-if="errors.has('divisi')">
								<p class="text-danger">{{ errors.first('divisi') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('brand_id')}" label="Brand">
							<b-form-select class="form-control" v-model="models.brand_id" :options="data.brandOptions">
							</b-form-select>
							<div v-if="errors.has('brand_id')">
								<p class="text-danger">{{ errors.first('brand_id') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('grade')}" label="Grade">
							<b-form-select class="form-control" v-model="models.grade" :options="data.gradeOptions">
							</b-form-select>
							<div v-if="errors.has('grade')">
								<p class="text-danger">{{ errors.first('grade') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('on_hand')}" label="On Hand">
							<b-form-input type="number" v-model="models.on_hand" v-validate="'required'"
								data-vv-name="on_hand">
							</b-form-input>
							<div v-if="errors.has('on_hand')">
								<p class="text-danger">{{ errors.first('on_hand') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('price')}" label="Harga Jual">
							<b-form-input type="number" v-model="models.price" v-validate="'required'"
								data-vv-name="price">
							</b-form-input>
							<div v-if="errors.has('price')">
								<p class="text-danger">{{ errors.first('price') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('maximum_discount')}" label="Max Diskon">
							<b-form-input type="number" v-model="models.maximum_discount" v-validate="'required'"
								data-vv-name="maximum_discount">
							</b-form-input>
							<div v-if="errors.has('maximum_discount')">
								<p class="text-danger">{{ errors.first('maximum_discount') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('minimum_stock')}" label="Minimal Stok">
							<b-form-input type="number" v-model="models.minimum_stock" v-validate="'required'"
								data-vv-name="minimum_stock">
							</b-form-input>
							<div v-if="errors.has('minimum_stock')">
								<p class="text-danger">{{ errors.first('minimum_stock') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('maximum_stock')}"
							label="Maximum Stok">
							<b-form-input type="number" v-model="models.maximum_stock" v-validate="'required'"
								data-vv-name="maximum_stock">
							</b-form-input>
							<div v-if="errors.has('maximum_stock')">
								<p class="text-danger">{{ errors.first('maximum_stock') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('unit')}" label="Satuan">
							<b-form-input v-model="models.unit" v-validate="'required'" data-vv-name="unit">
							</b-form-input>
							<div v-if="errors.has('unit')">
								<p class="text-danger">{{ errors.first('unit') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('dimension')}" label="Dimensi">
							<b-form-input v-model="models.dimension" v-validate="'required'" data-vv-name="dimension">
							</b-form-input>
							<div v-if="errors.has('dimension')">
								<p class="text-danger">{{ errors.first('dimension') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('weight')}" label="Berat">
							<b-form-input type="number" v-model="models.weight" v-validate="'required'"
								data-vv-name="weight">
							</b-form-input>
							<div v-if="errors.has('weight')">
								<p class="text-danger">{{ errors.first('weight') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('location1')}" label="Lokasi 1">
							<b-form-input v-model="models.location1" v-validate="'required'" data-vv-name="location1">
							</b-form-input>
							<div v-if="errors.has('location1')">
								<p class="text-danger">{{ errors.first('location1') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('location2')}" label="Lokasi 2">
							<b-form-input v-model="models.location2" v-validate="'required'" data-vv-name="location2">
							</b-form-input>
							<div v-if="errors.has('location2')">
								<p class="text-danger">{{ errors.first('location2') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('photo')}" label="Foto">
							<input id="file-input" type="file" accept="image/png, image/gif, image/jpeg, image/jpg"
								v-on:change="AddPhoto" />
							</b-form-input>
							<div v-if="errors.has('photo')">
								<p class="text-danger">{{ errors.first('photo') }}</p>
							</div>
						</b-form-group>
					</b-col>
				</b-row>
				<template #footer>
					<b-button type="submit" variant="primary" class="btn-min-width float-right">
						Save
					</b-button>
					<b-button type="button" variant="light" class="btn-min-width float-right" @click="$router.go(-1)">
						Back
					</b-button>
				</template>
			</b-card>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import { getUrlOfFile } from '@/utils/helpers.js';
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'FormPart',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					barcode: "",
					division_id: "",
					sub_division_id: "",
					part_name: "",
					brand_id: "",
					grade: "",
					on_hand: '2',
					location1: "",
					location2: "",
					price: "",
					maximum_discount: "",
					minimum_stock: "",
					maximum_stock: "",
					unit: "",
					dimension: "",
					weight: "",
					photo: "",
					divisions: "",
					branch_id: this.$cookies.get('branchId'),
				},
				data: {
					divisionOptions: [],
					brandOptions: [],
					satuanOptions: [],
					gradeOptions: [{
							value: 'Original',
							text: 'Original'
						},
						{
							value: 'Lokal',
							text: 'Lokal'
						},
						{
							value: 'Cabutan',
							text: 'Cabutan'
						},
					]
				},
				vars: {
					FormData: new FormData(),
					photo: ""
				}
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getDivisionStructure();
			_.getBrands();
			_.getSatuans();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.part}/${_.$route.params.id}`)
						.then(res => {
							const {
								data
							} = res.data;

							_.models.divisions = {
								'division_id': data.division_id,
								'sub_division_id': data.sub_division_id
							}

							_.models.code = data.code
							_.models.barcode = data.barcode
							_.models.branch_id = data.branch_id
							_.models.division_id = data.division_id
							_.models.sub_division_id = data.sub_division_id
							_.models.part_name = data.part_name
							_.models.brand_id = data.brand_id
							_.models.grade = data.grade
							_.models.on_hand = data.on_hand
							_.models.location1 = data.location1
							_.models.location2 = data.location2
							_.models.price = data.price
							_.models.maximum_discount = data.maximum_discount
							_.models.minimum_stock = data.minimum_stock
							_.models.maximum_stock = data.maximum_stock
							_.models.unit = data.unit
							_.models.dimension = data.dimension
							_.models.weight = data.weight
							_.models.supplier = data.supplier

						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getDivisionStructure() {
				const _ = this;
				_.$axios.get('division/structure/part')
					.then(res => {
						const {
							data
						} = res.data;
						_.data.divisionOptions = data.structures;
					}).catch((err) => {
						_.$router.push({
							name: 'page404'
						})
					});
			},
			getBrands() {
				const _ = this;
				_.$axios.get('brand')
					.then(res => {
						const {
							data
						} = res.data.data;
						let brands = [];

						data.forEach((val, key) => {
							brands.push({
								value: val.id,
								text: val.name
							});
						});

						_.data.brandOptions = brands;
					}).catch(() => _.$router.push({
						name: 'page404'
					}));
			},
			getSatuans() {
				const _ = this;
				_.$axios.get('satuan')
					.then(res => {
						const {
							data
						} = res.data.data;
						let satuans = [];

						data.forEach((val, key) => {
							satuans.push({
								value: val.id,
								text: val.name
							});
						});

						_.data.satuanOptions = satuans;
					}).catch(() => _.$router.push({
						name: 'page404'
					}));
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {

						let requestData = _.models;
						requestData.division_id = requestData.divisions.division_id;
						requestData.sub_division_id = requestData.divisions.sub_division_id;
						delete requestData.divisions;


						let formData = new FormData();
						for (const i in requestData) {
							if (_.models[i]) {
								formData.append(i, _.models[i]);
							}
						}

						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.part, formData);
						} else {
							request = _.$axios.post(`${api.part}/${_.$route.params.id}?_method=PATCH`, formData);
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
			getUrlOfFile(file) {
				return getUrlOfFile(file);
			},
			AddPhoto(event) {
				this.models.photo = event.target.files[0];
				this.vars.photo = event.target.files[0];
			},
		}
	}
</script>