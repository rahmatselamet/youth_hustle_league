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
						<h5 class="my-4 form-subtitle">Branch Information</h5>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name') }" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Address') }" label="Address">
							<textarea class="form-control" rows="3" v-model="models.address" v-validate="'required'"
								data-vv-name="Address" />
							<div v-if="errors.has('Address')">
								<p class="text-danger">{{ errors.first('Address') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Province') }" label="Province">
							<select v-model="models.province_id" @change="getCities(true)" v-validate="'required'"
								data-vv-name="Province" class="form-control">
								<option value="">Select Province</option>
								<option v-for="(v, i) in masters.provinces" :value="v.id" :key="i">
									{{ v.name }}
								</option>
							</select>
							<div v-if="errors.has('Province')">
								<p class="text-danger">{{ errors.first('Province') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('City') }" label="City">
							<select v-model="models.city_id" v-validate="'required'" data-vv-name="City"
								class="form-control">
								<option value="">Select City</option>
								<option v-for="(v, i) in masters.cities" :value="v.id" :key="i">
									{{ v.name }}
								</option>
							</select>
							<div v-if="errors.has('City')">
								<p class="text-danger">{{ errors.first('City') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Map Point">
    						<div class="input-group group-transparent">
        						<b-form-input
            						v-model="models.map_point"
            						type="url"
            						placeholder="https://www.google.com/maps/place/. . ."
        						></b-form-input>
        						<div class="input-group-append">
            						<button
                						class="input-group-text"
                						type="button"
                						@click="openMapsPopup(models.map_point)"
                						title="Open Maps"
            						>
                						<i class="fa fa-map-marker text-danger"></i>
            						</button>
	        					</div>
								<div class="input-group-append">
									<button
                						class="input-group-text"
                						type="button"
                						:disabled="extractingCoordinates"
                						@click="extractCoordinatesFromMapPoint"
            						>
                						<i class="fa fa-crosshairs text-success"></i>
                						<!-- {{ extractingCoordinates ? 'Loading...' : 'Get Coordinates' }} -->
										<a class="text-success ml-2">Get Coordinates</a>
            						</button>
								</div>
    						</div>
    						<small class="text-muted">
        						"View on Maps", copy the url, and click "Get Coordinates" for latitude and longitude values.
    						</small>
						</b-form-group>
						<b-row>
    						<b-col md="6">
        						<b-form-group label="Latitude">
            						<b-form-input
                						v-model="models.latitude"
                						type="number"
                						step="any"
                						placeholder="-6.2000000"
            						/>
        						</b-form-group>
    						</b-col>
    						<b-col md="6">
        						<b-form-group label="Longitude">
            						<b-form-input
                						v-model="models.longitude"
                							type="number"
                							step="any"
                							placeholder="106.8166667"
            						/>
        						</b-form-group>
    						</b-col>
						</b-row>
						<b-form-group label="Total Land Area">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>m<sup>2</sup></strong></b-input-group-text>
								</template>
								<b-form-input v-model="models.total_land_area" type="number" step="any">
								</b-form-input>
							</b-input-group>
						</b-form-group>
						<b-form-group label="Main Voltage">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>VA</strong></b-input-group-text>
								</template>
								<money class="form-control" v-model="models.main_voltage">
								</money>
							</b-input-group>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Contact Information</h5>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Phone') }" label="Phone">
							<b-form-input v-model="models.phone" v-validate="'required'" data-vv-name="Phone">
							</b-form-input>
							<div v-if="errors.has('Phone')">
								<p class="text-danger">{{ errors.first('Phone') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Whatsapp">
    						<b-form-input v-model="models.whatsapp" placeholder=""></b-form-input>
						</b-form-group>
						<b-form-group label="Facebook">
    						<b-form-input v-model="models.facebook" placeholder=""></b-form-input>
						</b-form-group>
						<b-form-group label="Instagram">
							<b-form-input v-model="models.instagram" placeholder=""></b-form-input>
						</b-form-group>
						<b-form-group label="Tiktok">
							<b-form-input v-model="models.tiktok" placeholder=""></b-form-input>
						</b-form-group>
						<b-form-group label="Email">
							<b-form-input type="email" v-model="models.email">
							</b-form-input>
						</b-form-group>
						<!-- <b-form-group label="Work Start Time">
							<b-form-input v-model="models.clock_in" required>
							</b-form-input>
						</b-form-group>
						<b-form-group label="Work End Time">
							<b-form-input v-model="models.clock_out" required>
							</b-form-input>
						</b-form-group> -->
						<h5 class="my-4 form-subtitle">Work Hours Information</h5>
						<b-form-group label="Shift Hours">
    						<b-button variant="success" size="sm" class="p-1 px-2 mb-2" @click="addShift">
								<i class="fa fa-plus"></i>
							</b-button>
    							<div v-for="(shift, idx) in models.shifts" :key="idx" class="mb-2">
        							<b-row>
            							<b-col md="4">
                							<b-form-input v-model="shift.name" placeholder="Shift Name" required />
            							</b-col>
            							<b-col md="3">
                							<b-form-input v-model="shift.clock_in" placeholder="Clock In (HH:mm)" required />
            							</b-col>
            							<b-col md="3">
                							<b-form-input v-model="shift.clock_out" placeholder="Clock Out (HH:mm)" required />
            							</b-col>
            							<b-col md="2" class="d-flex align-items-center justify-content-center">
                							<b-button variant="danger" @click="removeShift(idx)">
												<i class="fa fa-trash"></i>
											</b-button>
            							</b-col>
        							</b-row>
    							</div>
						</b-form-group>
						<b-form-group label="Daily Work Hours">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>Hours</strong></b-input-group-text>
								</template>
								<input type="number" required class="form-control" v-model="models.daily_work_hour"/>
							</b-input-group>
							<small class="text-muted" style="font-size: 13px">Sample : 08.00 - 16.00<br>You must input 8 Hours</small>
						</b-form-group>
						<b-form-group label="Weekly Work Days">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>Days</strong></b-input-group-text>
								</template>
								<input type="number" required class="form-control" v-model="models.weekly_work_day"/>
							</b-input-group>
						</b-form-group>
						<b-form-group label="Monthly Work Days">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>Days</strong></b-input-group-text>
								</template>
								<input type="number" required class="form-control" v-model="models.montly_work_day"/>
							</b-input-group>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Employee Value Information</h5>
						<b-form-group label="Number Of Employees">
							<b-form-input :value="models.number_of_employees" readonly></b-form-input>
						</b-form-group>
						<b-form-group label="Minimum Wage Regional">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money v-model="models.minimum_wage" required class="form-control"/>
							</b-input-group>
						</b-form-group>
						<b-form-group label="Weekly Bonus">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money v-model="models.weekly_bonus" required class="form-control"/>
							</b-input-group>
						</b-form-group>
						<b-form-group label="Meal Allowance">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money v-model="models.meal_allowance" required class="form-control"/>
							</b-input-group>
						</b-form-group>
						<b-form-group label="Transportation Allowance / day">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money v-model="models.transportation_allowance" required class="form-control"/>
							</b-input-group>
						</b-form-group>
						<b-form-group label="Healthy Allowance">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money v-model="models.healthy_allowance" required class="form-control"/>
							</b-input-group>
						</b-form-group>
						<b-form-group label="Bonus Percentage">
							<b-input-group class="mt-3">
								<input type="number" step="any" v-model="models.bonus_percentage" required class="form-control"/>
								<template #append>
									<b-input-group-text><strong>%</strong></b-input-group-text>
								</template>
							</b-input-group>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Branch Value Information</h5>
						<b-form-group label="Flat Rate">
							<money class="form-control" v-model="models.flat_rate" />
						</b-form-group>
						<b-form-group label="Tax (%)">
    						<b-input-group>
        						<b-form-input type="number" step="0.01" min="0" max="100" v-model="models.tax" />
        						<template #append>
            						<b-input-group-text><strong>%</strong></b-input-group-text>
        						</template>
    						</b-input-group>
						</b-form-group>
						<b-form-group label="Scale Up Target Unit">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>%</strong></b-input-group-text>
								</template>
								<input type="text" class="form-control" v-model="models.scale_up_target_unit">
							</b-input-group>
						</b-form-group>
						<b-form-group label="Service Discount (%)">
    						<b-input-group>
        						<b-form-input type="number" step="0.01" min="0" max="100" v-model="models.service_discount_percentage" />
        						<template #append>
        		    				<b-input-group-text><strong>%</strong></b-input-group-text>
        						</template>
    						</b-input-group>
						</b-form-group>
						<b-form-group label="Service Discount Note">
    						<textarea class="form-control" rows="2" v-model="models.service_note" />
						</b-form-group>
						<b-form-group label="Member Point Percentage">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong>%</strong></b-input-group-text>
								</template>
								<input type="number" step="any" class="form-control"
									v-model="models.point_percentage" />
							</b-input-group>
						</b-form-group>
						<!-- <b-form-group v-if="true" label="Verification Password"> -->
						<b-form-group v-if="$store.state.user.role_id === 1" label="Verification Password">
    						<b-form-input
        						type="password"
        						v-model="models.verification_password"
        						placeholder="Set / Change Verification Password"
        						autocomplete="new-password"
    						></b-form-input>
    						<small class="form-text text-muted">
        						Only Super Admin can set or change this password.
    						</small>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Stooring Value Information</h5>
						<b-form-group label="Fuel Costs">
  							<b-input-group class="mt-3">
    							<template #append>
      								<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
    							</template>
    							<money class="form-control" v-model="models.fuel_costs"></money>
  							</b-input-group>
  							<!-- <small style="font-size: 0.8rem;">
    							Default: <strong>10000</strong>
  							</small> -->
						</b-form-group>
						<b-form-group label="Fee / Distance (Motorcycle)">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money class="form-control" v-model="models.fee_per_distance"></money>
							</b-input-group>
							<small style="font-size: 0.8rem;">
        						Recommendation : <strong>{{ formatNumber(recommendedFeeMotorcycle) }}</strong>
    						</small>
						</b-form-group>
						<b-form-group label="Fee / Distance (Car)">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money class="form-control" v-model="models.fee_by_car"></money>
							</b-input-group>
							<small style="font-size: 0.8rem;">
        						Recommendation : <strong>{{ formatNumber(recommendedFeeCar) }}</strong>
    						</small>
						</b-form-group>
						<b-form-group label="Fee / Distance (Towing)">
							<b-input-group class="mt-3">
								<template #append>
									<b-input-group-text><strong class="fa fa-money"></strong></b-input-group-text>
								</template>
								<money class="form-control" v-model="models.fee_by_towing"></money>
							</b-input-group>
							<small style="font-size: 0.8rem;">
        						Recommendation : <strong>{{ formatNumber(recommendedFeeTowing) }}</strong>
    						</small>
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
						<h5 class="my-4 form-subtitle">Parts Value Information</h5>
						<b-form-group label="Partshop Percentage">
    						<b-input-group>
        						<b-form-input type="number" step="0.01" min="0" max="100" v-model="models.partshop_percentage" />
        						<template #append>
        		    				<b-input-group-text><strong>%</strong></b-input-group-text>
        						</template>
    						</b-input-group>
							<small style="font-size: 0.8rem;">
    							Partshop Price : <strong>Base Price + Partshop Percentage</strong>
  							</small>
						</b-form-group>
						<b-form-group label="Workshop Percentage">
    						<b-input-group>
        						<b-form-input type="number" step="0.01" min="0" max="100" v-model="models.workshop_percentage" />
        						<template #append>
        		    				<b-input-group-text><strong>%</strong></b-input-group-text>
        						</template>
    						</b-input-group>
							<small style="font-size: 0.8rem;">
    							Workshop Price : <strong>Partshop Price + Workshop Percentage</strong>
  							</small>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Background</h5>
						<b-form-group label="Sidebar Logo">
							<div v-if="models.sidebar_logo_preview">
    							<img :src="models.sidebar_logo_preview" alt="Sidebar Logo Preview" style="max-width: 150px; margin-top: 10px;">
  							</div>
  							<div v-else-if="models.sidebar_logo">
    							<img :src="getLogoUrl(models.sidebar_logo)" alt="Sidebar Logo" style="max-width: 150px; margin-top: 10px;">
  							</div>
  							<input type="file" @change="onLogoChange" accept="image/*" class="form-control" />
						</b-form-group>
						<b-form-group label="Main Background">
							<UkiBackgroundEditor
								:type="models.background_type"
								:value="models.background_value"
								:image-path="models.background_image"
								:blur="models.background_blur"
								:overlay="models.background_overlay"
								:allow-branch="false"
								:branch-label="''"
								@change="onBackgroundChange"
							/>
							<small class="text-muted d-block mt-2">
								This background becomes the default for all users at this branch.<br>
								Users can still override it themselves in Edit Profile.<br><br>Refresh the page to see the changes.
							</small>
						</b-form-group>
					</b-col>
				</b-row>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"/>
								Back
							</button>
						</div>
						<div>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"/>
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
import UkiBackgroundEditor from '@/components/uki_background_editor';
import { backgroundImageUrl, refreshBackground, cacheBackground } from '@/utils/theme.js';

export default {
	name: 'FormBranch',
	components: {
		ResponseAlert,
		UkiBackgroundEditor,
	},
	data() {
		return {
			extractingCoordinates: false,
			config: {
				uri: this.$route.meta.permission.link,
			},
			models: {
				sidebar_logo: "",
  				sidebar_logo_preview: null,
				name: "",
				address: "",
				phone: "",
				whatsapp: "",
    			facebook: "",
    			instagram: "",
    			tiktok: "",
				email: "",
				province_id: "",
				city_id: "",
				flat_rate: 0,
				tax: 0,
				quartal_sales_target: "",
				monthly_sales_target: "",
				service_target: "",
				unit_target: "",
				mechanic_unit_target: "",
				mechanic_sales_target: "",
				karu_unit_target: "",
				karu_sales_target: "",
				status: "active",
				number_of_employees: "",
				map_point: "",
				total_land_area: "",
				main_voltage: "",
				point_percentage: 0,
				fee_per_distance: 0,
				fee_by_car: 0,
				fee_by_towing: 0,
				fuel_costs: 0,
				scale_up_target_unit: "",
				minimum_wage: 0,
				clock_in: "",
				clock_out: "",
				daily_work_hour: 0,
				weekly_work_day: 0,
				montly_work_day: 0,
				weekly_bonus: 0,
				meal_allowance: 0,
				transportation_allowance: 0,
				healthy_allowance: 0,
				overtime_fee: 0,
				bonus_percentage: 0,
				verification_password: "",
				shifts: [],
				service_discount_percentage: 0,
            	service_note: "",
				partshop_percentage: 0,
				workshop_percentage: 0,
				latitude: "",
				longitude: "",
				background_type: null,
				background_value: "",
				background_image: "",
				background_blur: false,
				background_overlay: 0,
				background_image_file: null,
				background_image_preview: null,
			},
			backgroundPreviewUrl: '',
			masters: {
				provinces: [],
				cities: []
			},
			flat_rate_lama: 0,
		}
	},
	created() {
		let _ = this
		_.getById();
		_.getProvinces();
	},
	computed: {
	    recommendedFeeMotorcycle() {
	        const rate = Number(this.models.flat_rate) || 0;
	        return Math.round(rate * 0.0428);
	    },
	    recommendedFeeCar() {
	        const rate = Number(this.models.flat_rate) || 0;
	        return Math.round(rate * 0.0535);
	    },
	    recommendedFeeTowing() {
	        const rate = Number(this.models.flat_rate) || 0;
	        return Math.round(rate * 0.0714);
	    }
	},
	beforeDestroy() {
		const _ = this;
		// Kembalikan background ke konfigurasi asli user jika keluar halaman tanpa simpan
		if (_.$store.state.user && _.$store.state.user.id) {
			refreshBackground(_.$store.state.user, _.$store.state.user.branch, _.$store.state.user.theme);
		}
	},
	methods: {
		getById() {
			const _ = this;
			if (_.$route.params.id) {
				_.$axios.get(`${api.branch}/${_.$route.params.id}`)
					.then(res => {
						const { data } = res.data;
						Object.keys(_.models).forEach(v => {
							if (v !== 'shifts') {
        						_.models[v] = data[v];
    						}
						});
						// Load shifts dari API shift
                		_.$axios.get(api.shift, { params: { branch_id: data.id } })
                    		.then(res2 => {
                        		_.models.shifts = res2.data.data;
                    		});
						_.models.verification_password = "";
						_.getCities(false);
						_.flat_rate_lama = data.flat_rate || 0;
					}).catch(() => _.$router.push({
						name: 'page404'
					}));
			}
		},
		getProvinces() {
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
		getCities(setCityValue) {
			const _ = this;
			_.$axios
				.get(`${api.city}`, {
					params: {
						province_id: _.models.province_id,
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => {
					if (setCityValue) {
						_.models.city_id = '';
					}
					_.masters.cities = res.data.data
				});
		},
		onBackgroundChange(payload) {
			const _ = this;
			_.models.background_type = payload.type;
			_.models.background_value = payload.value || '';
			_.models.background_blur = !!payload.blur;
			_.models.background_overlay = Number(payload.overlay) || 0;

			if (payload.file) {
				_.models.background_image_file = payload.file;
				_.models.background_image_preview = URL.createObjectURL(payload.file);
				
				// Baca file untuk live preview seketika di layar
				const reader = new FileReader();
				reader.onload = () => {
					_.backgroundPreviewUrl = reader.result;
					_.predictBackground();
				};
				reader.readAsDataURL(payload.file);
			} else {
				_.models.background_image_file = null;
				_.models.background_image_preview = null;
				if (payload.removed) {
					_.models.background_image = '';
				}
				_.backgroundPreviewUrl = '';
				_.predictBackground();
			}
		},
		predictBackground() {
			const _ = this;
			// Simulasi branch config dari form yang sedang diedit
			const branchConfig = {
				background_type: _.models.background_type,
				background_value: _.models.background_value,
				background_image: _.backgroundPreviewUrl ? '' : _.models.background_image,
				background_blur: _.models.background_blur,
				background_overlay: _.models.background_overlay
			};
			const themeVal = (_.$store.state.user && _.$store.state.user.theme) ? _.$store.state.user.theme : 'default';
			// Force render preview branch di layar
			refreshBackground({ background_inherit: true }, branchConfig, themeVal, _.backgroundPreviewUrl);
		},
		syncBackgroundAfterSave(branchId) {
			const _ = this;
			if (!branchId) return; // branch baru: tidak ada background user terkait

			_.$axios.get('/auth/me')
				.then(resUser => {
					const data = resUser.data.data;
					// update store + cache + tampilan
					_.$store.dispatch('setUser', data);
					cacheBackground(data, data.branch);
					refreshBackground(data, data.branch, data.theme);
				})
				.catch(() => {
					// fallback: pakai state yang ada supaya tidak error
					const u = _.$store.state.user;
					if (u && u.id) {
						refreshBackground(u, u.branch, u.theme);
					}
				});
		},
		getBackgroundUrl(path) {
			return backgroundImageUrl(path);
		},
		onLogoChange(e) {
  			const file = e.target.files[0];
  			if (file) {
    			this.models.sidebar_logo_file = file;
    			this.models.sidebar_logo_preview = URL.createObjectURL(file);
  			}
		},
		getLogoUrl(filename) {
  			if (!filename) return '';
  			let baseUrl = process.env.VUE_APP_API || '';
  			baseUrl = baseUrl.replace(/\/api\/v1\/?$/, ''); // hapus /api/v1 di akhir
  			return `${baseUrl}/img/sidebar_logo/${filename}`;
		},
		save() {
    		const _ = this;
    		_.$validator.validate().then(valid => {
        		if (valid) {
            		// Cek apakah flat_rate berubah
            		// if (_.models.flat_rate != _.flat_rate_lama) {
					if (_.$route.params.id && _.models.flat_rate != _.flat_rate_lama) {
                		_.$bvModal.msgBoxConfirm('Flatrate has been changed. Do you want to update the service price now ?', {
                    		title: 'Confirmation',
                    		okTitle: 'Yes, Update Now',
                    		cancelTitle: 'Next time on "VIEW" branch',
                    		centered: true
                		}).then(result => {
                    		if (result) {
                        		// Jika Yes, simpan branch lalu update harga jasa
                        		_.saveBranch(true);
                    		} else {
                        		// Jika Next time, simpan branch saja
                        		_.saveBranch(false);
                    		}
                		});
            		} else {
                		// Jika flat_rate tidak berubah, simpan branch saja
                		_.saveBranch(false);
            		}
        		} else {
            		window.scrollTo(0, 0);
        		}
    		});
		},
		saveBranch(updateHarga) {
		    const _ = this;
		    let request = "";
		    let formData = new FormData();

		    // Masukkan semua field ke FormData
		    // Object.keys(_.models).forEach(key => {
		    //     if (key !== 'sidebar_logo_preview' && key !== 'sidebar_logo_file') {
		    //         formData.append(key, _.models[key]);
		    //     }
		    // });

			// Masukkan semua field ke FormData (kecuali field teknis & file)
		    Object.keys(_.models).forEach(key => {
		        if (key === 'sidebar_logo_preview' || key === 'sidebar_logo_file') return;
				if (key === 'background_image_file' || key === 'background_image_preview') return;
				if (key === 'background_type' && !_.models[key]) return;   // null -> jangan dikirim
				if (key === 'background_blur') {                            // boolean -> kirim 0/1
					formData.append(key, _.models[key] ? 1 : 0);
					return;
				}
				if (key === 'background_overlay') {
					formData.append(key, _.models[key] || 0);
					return;
				}
				formData.append(key, _.models[key]);
		    });

			// file background (kalau ada upload baru)
			if (_.models.background_image_file) {
				formData.append('background_image', _.models.background_image_file);
			}

			// Tambahkan shifts ke FormData
    		formData.append('shifts', JSON.stringify(this.models.shifts));

		    // Jika ada file logo, tambahkan ke FormData
		    if (_.models.sidebar_logo_file) {
		        formData.append('sidebar_logo', _.models.sidebar_logo_file);
		    }

		    if (!_.$route.params.id) {
		        request = _.$axios.post(api.branch, formData, { headers: { 'Content-Type': 'multipart/form-data' } });
		    } else {
		        request = _.$axios.post(`${api.branch}/${_.$route.params.id}`, formData, { headers: { 'Content-Type': 'multipart/form-data' } });
		    }

		    request
		        // .then(() => {
				.then(res => {
					// Ambil branch_id dari response atau dari $route.params.id
            		const branchId = _.$route.params.id || (res.data && res.data.data && res.data.data.id);
					_.syncBackgroundAfterSave(branchId);

            		// Simpan shifts ke tabel shifts jika ada
            		if (_.models.shifts.length > 0 && branchId) {
            			// 1. Ambil shift lama dari database
            			_.$axios.get(api.shift, { params: { branch_id: branchId } })
                			.then(resShift => {
                    			const oldShifts = resShift.data.data;

                    			// 2. Loop shift di form
                    			const updatePromises = [];
                    			const newShifts = [];

                    			_.models.shifts.forEach(shift => {
                        			// Cari shift lama berdasarkan id
                        			const old = oldShifts.find(s => s.id === shift.id);
                        			if (old && shift.id) {
                            			// Jika shift lama, update
                            			updatePromises.push(
                                			_.$axios.post(`${api.shift}/${shift.id}`, {
                                    			name: shift.name,
                                    			clock_in: shift.clock_in,
                                    			clock_out: shift.clock_out
                                			})
                            			);
                        			} else {
                            			// Jika shift baru, insert
                            			newShifts.push({
                                			name: shift.name,
                                			clock_in: shift.clock_in,
                                			clock_out: shift.clock_out
                            			});
                        			}
                    			});

                    			// 3. Jalankan update dan insert
                    			Promise.all(updatePromises).then(() => {
                        			if (newShifts.length > 0) {
                            			_.$axios.post(api.shift, {
                                			branch_id: branchId,
                                			shifts: newShifts
                            			}).then(() => {
                                			// Optional: toast sukses
                            			}).catch(err => {
                                			// Optional: toast error
                            			});
                        			}
                    			});
                			});
        			}

		            // Jika perlu update harga jasa
		            if (updateHarga) {
		                _.$axios.post(`${api.branch}/update-service-prices/${_.$route.params.id}`)
		                    .then(() => {
		                        // Set oldFlatRate di localStorage agar tombol update tidak muncul di view.vue
		                        localStorage.setItem('oldFlatRate_' + _.$route.params.id, _.models.flat_rate);
		                        _.$bvToast.toast('Branch & service prices updated successfully!', {
		                            title: 'Success',
		                            variant: 'success',
		                        });
		                        setTimeout(() => {
		                            _.$router.push({ name: _.config.uri });
		                        }, 2500); // beri jeda agar toast sempat tampil
		                    })
		                    .catch(error => {
		                        _.$bvToast.toast(
    								(error.response && error.response.data && error.response.data.message) ? error.response.data.message : 'Failed to update service prices',
    								{
        								title: 'Error',
        								variant: 'danger',
    								}
								);
		                        setTimeout(() => {
		                            _.$router.push({ name: _.config.uri });
		                        }, 2500);
		                    });
		            } else {
		                _.$bvToast.toast('Branch have been successfully updated.', {
		                    title: 'Success',
		                    variant: 'success',
		                });
		                setTimeout(() => {
		                    _.$router.push({ name: _.config.uri });
		                }, 2500);
		            }
		        })
		        .catch(error => {
		            _.$bvToast.toast(
						(error.response && error.response.data && error.response.data.message) ? error.response.data.message : 'Failed to save branch',
    					{
		                	title: 'Error',
		                	variant: 'danger',
		            });
		            if (_.$refs.response) {
                        _.$refs.response.setResponse(error.response.data.message, 'danger');
                    }
		        });
		},
		formatCurrency(key) {

			// Pastikan key ada di dalam models sebelum melanjutkan
			if (this.models.hasOwnProperty(key)) {
				let value = this.models[key].replace(/[^0-9]/g, '');  // Menggunakan key di sini

				// Gunakan NumberFormat untuk memformat nilai
				value = new Intl.NumberFormat('id-ID').format(value);

				// Atur nilai yang diformat ke dalam models dengan key yang sesuai
				this.models[key] = value;
			} else {
				console.error(`Key "${key}" tidak ditemukan dalam objek models.`);
			}
		},
		formatNumber(value) {
	        return value.toLocaleString('id-ID');
	    },
		addShift() {
        	this.models.shifts.push({ name: '', clock_in: '', clock_out: '' });
    	},
    	removeShift(idx) {
        	this.models.shifts.splice(idx, 1);
    	},
		openMapsPopup(rawUrl) {
    		const urlValue = (rawUrl || '').trim();
    		const url = urlValue
        		? (/^https?:\/\//i.test(urlValue) ? urlValue : `https://${urlValue}`)
        		: 'https://www.google.com/maps';

    		const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(
        		navigator.userAgent
    		);

    		if (isMobile) {
        		window.location.href = url;
        		return;
    		}

    		const width = 1000;
    		const height = 600;
    		const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
    		const top = window.screenY + Math.max(0, (window.outerHeight - height) / 2);

    		window.open(
        		url,
        		'BranchMapsPopup',
        		`width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
    		);
		},
		async extractCoordinatesFromMapPoint() {
    		const _ = this;
    		const rawUrl = (_.models.map_point || '').trim();

    		if (!rawUrl) {
        		if (_.$refs.response) {
            		_.$refs.response.setResponse('Please fill Map Point URL first.', 'danger');
        		}
        		return;
		    }

    		_.extractingCoordinates = true;

    		try {
        		const res = await _.$axios.post(`${api.maps}/extract-coordinate`, {
            		url: rawUrl,
        		});

        		const data = res.data.data || {};

        		_.models.map_point = data.resolved_url || _.models.map_point;
        		_.models.latitude = data.latitude;
        		_.models.longitude = data.longitude;

        		_.$bvToast.toast('Branch coordinates loaded successfully.', {
            		title: 'Success',
            		variant: 'success',
        		});
    		} catch (error) {
        		const message = error && error.response && error.response.data && error.response.data.message
            		? error.response.data.message
            		: 'Failed to extract coordinates.';
        		if (_.$refs.response) {
            		_.$refs.response.setResponse(message, 'danger');
        		}
    		} finally {
        		_.extractingCoordinates = false;
    		}
		},
	}
}
</script>