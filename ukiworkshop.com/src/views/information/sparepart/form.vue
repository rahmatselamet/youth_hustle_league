<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{ $route.meta.label }}</strong>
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
					<b-col md="6" class="mb-2">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Branch')}" label="Branch">
    						<multiselect
        						v-model="models.branch_ids"
        						:options="masters.branchOptions"
        						:multiple="true"
        						:close-on-select="false"
        						:clear-on-select="false"
        						:preserve-search="true"
        						placeholder="Select Branch"
        						label="name"
        						track-by="id"
        						:preselect-first="false"
								:disabled="isBranchReadonly"
    						>
        						<template #option="{ option }">
            						<span>{{ option.name }}</span>
        						</template>
    						</multiselect>
    						<div v-if="errors.has('Branch')">
        						<p class="text-danger">{{ errors.first('Branch') }}</p>
    						</div>
    						<b-button size="sm" variant="link" @click="selectAllBranches" :disabled="isBranchReadonly">Select All Branches</b-button>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Barcode')}" label="Barcode">
							<b-form-input v-model="models.barcode" v-validate="'required'" data-vv-name="Barcode" :readonly="isFromUniquePart || !!uniquePart">
							</b-form-input>
							<div v-if="errors.has('Barcode')">
								<p class="text-danger">{{ errors.first('Barcode') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Part Name')}" label="Part Name">
  							<div class="d-flex align-items-center">
    							<b-form-input
      								v-model="models.part_name"
      								v-validate="'required'"
      								data-vv-name="Part Name"
      								:readonly="isPartNameLocked"
    							></b-form-input>
    							<b-form-checkbox
      								v-if="showEditNameToggle"
      								v-model="editNameToggle"
      								class="ml-3"
      								switch
      								size="sm"
      								@change="onToggleEditName"
    							>
      								Edit
    							</b-form-checkbox>
  							</div>
  							<small v-if="models.division_id == 9" style="font-size: 13px;">
    							Recommendation sample input : <strong>GT CHAMPIRO ECOTEC 185/70 R14</strong><br>
    							Brand : <strong>GT</strong><br>
    							Type : <strong>CHAMPIRO ECOTEC</strong><br>
    							Size : <strong>185/70 R14</strong>
  							</small>
  							<small v-else-if="models.sub_division_id == 304" style="font-size: 13px;">
    							Recommendation sample input : <strong>BATTERY ACCU GS MF NS40ZL 36B20L</strong><br>
    							Brand : <strong>GS</strong><br>
    							Type : <strong>MF NS40ZL</strong><br>
    							Size : <strong>36B20L</strong>
  							</small>
  							<small v-else-if="typeOfPartOtherName" style="font-size: 13px;">
    							Recommendation : <strong>{{ typeOfPartName }}</strong>
  							</small>
  							<div v-if="errors.has('Part Name')">
    							<p class="text-danger">{{ errors.first('Part Name') }}</p>
  							</div>
  							<div v-if="editNameToggle && isPartNameLocked" class="mt-2">
    							<b-input-group>
      								<b-form-input
										class="rounded"
        								v-model="editNamePassword"
        								type="password"
        								placeholder="Enter Verification Password"
        								@keyup.enter="verifyEditNamePassword"
										@keydown.enter.prevent
      								/>
      								<b-input-group-append class="ml-3">
        								<b-button
											class="rounded"
          									size="sm"
          									variant="primary"
          									:disabled="editNameVerifying"
          									@click="verifyEditNamePassword"
        								>Verification</b-button>
      								</b-input-group-append>
    							</b-input-group>
    							<div v-if="editNameVerifyError" class="text-danger mt-1">{{ editNameVerifyError }}</div>
    							<div v-if="editNameVerified" class="text-success mt-2">
      								Password is correct, you can edit Part Name and Other Name.
    							</div>
  							</div>
						</b-form-group>
						<b-form-group v-if="isFromUniquePart || uniquePart"
  							v-bind:class="{ 'is-invalid': errors.has('Other Name')}" label="Other Name">
  								<b-form-input
    								v-model="models.other_name"
    								:placeholder="otherNamePlaceholder"
    								v-validate="isFromUniquePart ? 'required' : ''"
    								data-vv-name="Other Name"
    								:readonly="isPartNameLocked"
  								></b-form-input>
  							<div v-if="errors.has('Other Name')">
    							<p class="text-danger">{{ errors.first('Other Name') }}</p>
  							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Code')}" label="Code">
							<b-form-input v-model="models.code" v-validate="'required'" data-vv-name="Code" :readonly="isFromUniquePart || !!uniquePart">
							</b-form-input>
							<div v-if="errors.has('Code')">
								<p class="text-danger">{{ errors.first('Code') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Merk')}" label="Merk">
							<b-form-input v-model="models.merk" v-validate="''" data-vv-name="Merk">
							</b-form-input>
							<div v-if="errors.has('Merk')">
								<p class="text-danger">{{ errors.first('Merk') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Division')}" label="Division">
							<select v-model="models.division_id" @change="getSubDivisions(true)" v-validate="'required'" data-vv-name="Division" class="form-control">
								<option value="">Select Division</option>
								<option v-for="(v,i) in masters.divisions" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Division')">
								<p class="text-danger">{{ errors.first('Division') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Sub Division">
							<select v-model="models.sub_division_id" class="form-control">
								<option :value="0">Select Sub Division</option>
								<option v-for="(v,i) in masters.subdivisions" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Grade')}" label="Grade">
							<select v-model="models.grade" v-validate="'required'" data-vv-name="Grade" class="form-control">
								<option value="">Select Grade</option>
								<option v-for="(v,i) in masters.grades" :value="v.value" :key="i">
									{{v.text}}
								</option>
							</select>
							<div v-if="errors.has('Grade')">
								<p class="text-danger">{{ errors.first('Grade') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Base Price')}" label="Base Price">
							<label class="radio-inline no-padding mr-3">
  								<input type="radio" v-model="selectedCategory" value="">
  								<span>Default</span>
							</label>
							<label class="radio-inline no-padding mr-1">
  								<input type="radio" v-model="selectedCategory" value="battery">
  								<span>Battery (11%)</span>
							</label>
							<label class="radio-inline">
  								<input type="radio" v-model="selectedCategory" value="tire">
  								<span>Oil & Tire (15%)</span>
  							</label>
							<money v-model="models.hpp" class="form-control" @blur.native="changePrice"></money>
							<input type="hidden" v-model="models.hpp" v-validate="'required'" data-vv-name="Base Price"/>
							<div v-if="errors.has('Base Price')">
								<p class="text-danger">{{ errors.first('Base Price') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Sell Price')}" label="Sell Price">
							<money v-model="models.price" class="form-control"></money>
							<small v-if="sellPriceFromDb" style="font-size: 13px;">
        						Database : <strong>{{ formatNumber(sellPriceFromDb) }}</strong>
    						</small>
							<input type="hidden" v-model="models.price" v-validate="'required'" data-vv-name="Sell Price"/>
							<div v-if="errors.has('Sell Price')">
								<p class="text-danger">{{ errors.first('Sell Price') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Partshop Price">
    						<money v-model="models.price_partshop" class="form-control"></money>
    						<small v-if="recommendedPartshopPrice" style="font-size: 13px">
        						Recommendation : <strong>{{ formatNumber(recommendedPartshopPrice) }}</strong>
    						</small>
						</b-form-group>
						<b-form-group label="Workshop Price">
    						<money v-model="models.price_workshop" class="form-control"></money>
    						<small v-if="recommendedWorkshopPrice" style="font-size: 13px">
        						Recommendation : <strong>{{ formatNumber(recommendedWorkshopPrice) }}</strong>
    						</small>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Tracking Stock and Discount</h5>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Max Discount')}" label="Max Discount">
							<b-input-group>
								<template #append>
									<b-input-group-text><strong>%</strong></b-input-group-text>
								</template>
								<b-form-input v-model="models.maximum_discount" v-validate="'required|max_value:100'" data-vv-name="Max Discount" type="number" step="0.01">
								</b-form-input>
							</b-input-group>
							<div v-if="errors.has('Max Discount')">
								<p class="text-danger">{{ errors.first('Max Discount') }}</p>
							</div>
							<small v-if="recommendedMaxDiscount !== null" style="font-size: 13px;">
        						Recommendation : <strong>{{ recommendedMaxDiscount }}%</strong>
    						</small>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Suitable For</h5>

						<div v-for="(v,k) in models.brands" :key="k" class="mb-3 p-3" style="border:1px dashed #bbb;">
							<b-form-group label="Brand">
								<select v-model="v.brand_id" @change="setModels(v)" class="form-control">
									<option :value="0">Select Brand</option>
									<option v-for="(v,i) in masters.brands" :value="v.id" :key="i">
										{{v.name}}
									</option>
								</select>
							</b-form-group>
							<b-form-group v-if="v.brand_id" label="Model">
								<multiselect v-model="v.models" :options="v.master_models" :multiple="true" :close-on-select="false" :clear-on-select="false"
									:preserve-search="true" placeholder="Select Model" 
									label="model" track-by="key" :custom-label="customLabel" :show-labels="false" :preselect-first="true">
									<template #option="{ option }">
										<div>
											{{option.id}} - {{option.brand ? option.brand.name : ''}} {{option.type ? option.type.name : ''}} {{option.model}} {{option.engine_name}} {{option.cc}} CC {{option.cylinder}} CYL {{option.year}} - {{option.year_end}}
										</div>
									</template>
								</multiselect>
							</b-form-group>
							<b-button type="button" @click="models.brands.splice(k, 1)" class="mb-2 btn-sm" variant="danger">
								<i class="fa fa-trash"></i>
							</b-button>
						</div>
						<b-button type="button" variant="success" @click="addBrand">
							<i class="fa fa-plus mr-2"></i>
							Brand
						</b-button>
						<h5 class="my-4 form-subtitle">Size Information</h5>
						
						<div class="row">
							<div class="col-md-4">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Length')}" label="Length (cm)">
									<b-form-input v-model="models.length" v-validate="'required'" data-vv-name="Length"  type="number" step="any">
									</b-form-input>
									<div v-if="errors.has('Length')">
										<p class="text-danger">{{ errors.first('Length') }}</p>
									</div>
								</b-form-group>
							</div>
							<div class="col-md-4">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Width')}" label="Width (cm)">
									<b-form-input v-model="models.width" v-validate="'required'" data-vv-name="Width"  type="number" step="any">
									</b-form-input>
									<div v-if="errors.has('Width')">
										<p class="text-danger">{{ errors.first('Width') }}</p>
									</div>
								</b-form-group>
							</div>
							<div class="col-md-4">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Height')}" label="Height (cm)">
									<b-form-input v-model="models.height" v-validate="'required'" data-vv-name="Height"  type="number" step="any">
									</b-form-input>
									<div v-if="errors.has('Height')">
										<p class="text-danger">{{ errors.first('Height') }}</p>
									</div>
								</b-form-group>
							</div>
						</div>
						<div class="row">
							
							<div class="col-md-12">
								<b-form-group v-bind:class="{ 'is-invalid': errors.has('Weight')}" label="Weight (Gram)" >
									<b-form-input v-model="models.weight" v-validate="'required'"
										data-vv-name="Weight"  type="number" step="any">
									</b-form-input>
									<div v-if="errors.has('Weight')">
										<p class="text-danger">{{ errors.first('Weight') }}</p>
									</div>
								</b-form-group>
							</div>
						</div>

							<b-form-group v-bind:class="{ 'is-invalid': errors.has('Unit')}" label="Unit">
								<select v-model="models.unit" v-validate="'required'" data-vv-name="Unit" class="form-control">
									<option value="">Select Unit</option>
									<option v-for="(v,i) in masters.units" :value="v.name" :key="i">
										{{v.name}}
									</option>
								</select>
								<div v-if="errors.has('Unit')">
									<p class="text-danger">{{ errors.first('Unit') }}</p>
								</div>
							</b-form-group>
						<h5 class="my-4 form-subtitle">Location Information</h5>
						<b-form-group label="Location 1">
							<b-form-input v-model="models.location1">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Location 2">
							<b-form-input v-model="models.location2">
							</b-form-input>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Other Information</h5>
						<b-form-group label="On Hand">
							<b-form-input readonly v-model="models.on_hand">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Type Order">
							<b-form-input v-model="models.type_order">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Remark">
							<b-form-input v-model="models.remark">
							</b-form-input>
						</b-form-group>
						<b-form-group label="Cheaper">
							<b-form-input v-model="models.cheaper">
							</b-form-input>
						</b-form-group>
						<h5 class="my-4 form-subtitle">Follow Up Customer</h5>
						<b-form-group label="Follow Up">
    						<b-form-checkbox
        						v-model="models.follow_up"
        						switch
        						:true-value="true"
        						:false-value="false"
    						>
        						Active Follow Up
    						</b-form-checkbox>
						</b-form-group>
						<b-form-group label="Follow Up After (Days)" v-if="models.follow_up">
    						<b-form-input
        						type="number"
        						min="0"
        						v-model="models.follow_up_after"
        						placeholder="Input total days"
    						/>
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
			<b-modal id="verifyChangeModal" size="md" hide-footer hide-header no-close-on-backdrop no-close-on-esc>
    			<b-card>
        			<i class="fa fa-close btn-close-modal" @click="closeVerifyChangeModal"></i>
        			<h5 class="mb-4">Verification Required</h5>
        			<div class="text-danger mb-2">
            			Be careful !!! <br><br>Previous data and history will be changed.<br>Please contact your manager.
        			</div>
        			<b-form-group label="Verify Password">
            			<b-input-group>
                			<b-form-input
                    			v-model="verifyModal.password"
                    			type="password"
                    			placeholder="Enter Verification Password"
                    			@keyup.enter="verifyChangePassword"
								@keydown.enter.prevent
                			/>
                			<b-input-group-append>
                    			<b-button
                        			variant="primary"
                        			:disabled="verifyModal.verifying"
                        			@click="verifyChangePassword"
                    			>Verify</b-button>
                			</b-input-group-append>
            			</b-input-group>
            			<div v-if="verifyModal.verifyError" class="text-danger mt-1">{{ verifyModal.verifyError }}</div>
            			<div v-if="verifyModal.isVerified" class="text-success mt-2">
                			Password is correct, you can save this part.
            			</div>
        			</b-form-group>
        			<div class="d-flex justify-content-end mt-3">
            			<b-button
                			variant="primary"
                			:disabled="!verifyModal.isVerified"
                			@click="continueSave"
            				>Save</b-button>
            			<b-button variant="light" class="ml-2" @click="closeVerifyChangeModal">Cancel</b-button>
        			</div>
    			</b-card>
			</b-modal>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import { getUrlOfFile , sellPriceFormat} from '@/utils/helpers.js';
	import ResponseAlert from '@/components/response_alert';
	import Multiselect from 'vue-multiselect';

	export default {
		name: 'FormSparepart',
		components: {
			ResponseAlert,
			Multiselect
		},
		computed: {
        	recommendedPartshopPrice() {
            	const hpp = Number(this.models.hpp);
				const persen = Number(this.branchPercentages.partshop) / 100; // tambahan untuk mengambil persen dari branch
            	// if (!isNaN(hpp) && hpp > 0) {
                // 	return Math.round(hpp + (hpp * 0.075));
            	// }
				if (!isNaN(hpp) && hpp > 0 && persen > 0) {
    				return Math.round(hpp + (hpp * persen));
  				}
            	return null;
        	},
			recommendedWorkshopPrice() {
        		const partshop = this.recommendedPartshopPrice;
				const persen = Number(this.branchPercentages.workshop) / 100; // tambahan untuk mengambil persen dari branch
        		// if (partshop && partshop > 0) {
            	// 	return Math.round(partshop + (partshop * 0.025));
        		// }
				if (partshop && partshop > 0 && persen > 0) {
    				return Math.round(partshop + (partshop * persen));
  				}
        		return null;
    		},
			recommendedMaxDiscount() {
        		const sell = Number(this.models.price);
        		const partshop = Number(this.models.price_partshop);
        		const recommendedPartshop = this.recommendedPartshopPrice;
        		if (sell > 0) {
            		let b = partshop > 0 ? partshop : (recommendedPartshop > 0 ? recommendedPartshop : 0);
            		if (b > 0 && b < sell) {
                		const percent = ((sell - b) / sell) * 100;
                		return percent.toFixed(2).replace('.', ',');
            		}
        		}
        		return null;
    		},
			isBranchReadonly() {
    			return Number(this.$store.state.user.role_id) !== 1;
  			},
			isFromUniquePart() {
    			// Cek jika ada query unique code atau flag khusus
    			return !!this.$route.query.code;
  			},
			showEditNameToggle() {
    			// Hanya tampilkan toggle jika edit (ada params.id) dan unlock_name=1 di query
    			return !!this.$route.params.id && this.$route.query.unlock_name == 1;
  			},
  			isPartNameLocked() {
    			// Kunci jika edit, unlock_name=1, dan BELUM verifikasi
    			if (!this.$route.params.id) return false; // add new, tidak dikunci
    			if (!this.$route.query.unlock_name) return false; // bukan dari index pencil
    			return !this.editNameVerified; // Kunci sampai password benar
  			},
  			otherNamePlaceholder() {
    			// ...ambil dari placeholder existing...
    			return (
      			this.models.sub_division_id == 171
        			? ' please input Brand - Type - SAE - QTY : SHELL SPIRAX S2G 80W-90 1000ML'
        			: (this.models.sub_division_id == 304
          				? 'sample input : GS MF NS40ZL 36B20L'
          				: (this.models.division_id == 9
            				? ' please input type sample : ECOPIA 185/70 R14'
            				: this.typeOfPartOtherName
          				)
        			)
    			);
  			},
    	},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					barcode: "",
					division_id: "",
					sub_division_id: 0,
					part_name: "",
					merk: "",
					hpp:"",
					code:"",
					brands: [],
					grade: "",
					on_hand: '2',
					location1: "",
					location2: "",
					price: "",
					price_partshop: 0,
					price_workshop: 0,
					maximum_discount: "",
					minimum_stock: "",
					maximum_stock: "",
					unit: "",
					length:"",
					width:"",
					height:"",
					weight: "",
					photo: "",
					type_order: "",
					remark: "",
					cheaper: "",
					branch_id: this.$cookies.get('branchId'),
					branch_ids: [],
					type_of_part_id:"",
					other_name: "",
					follow_up: false,
					follow_up_after: null,
				},
				selectedCategory: '',
				masters: {
					branchOptions: [],
					divisions: [],
					subdivisions: [],
					brands: [],
					units: [],
					models: [],
					grades: [{
							value: 'Original',
							text: 'Original'
						},
						{
							value: 'Original - Domestic Grade',
							text: 'Original - Domestic Grade'
						},
						{
							value: 'After Market',
							text: 'After Market'
						},
						{
							value: "Refurbished",
							text: "Refurbished"
						}
					]
				},
				vars: {
					FormData: new FormData(),
					photo: ""
				},
				sellPriceFromDb: null,
				typeOfPartOtherName: '',
				verifyModal: {
            		show: false,
            		password: '',
            		verifying: false,
            		isVerified: false,
            		verifyError: '',
            		pendingSaveData: null,
        		},
				barcodeChanged: false,
				codeChanged: false,
				initialBarcode: '',
				initialCode: '',
				typeOfPartName: '',
				uniquePart: null,
				editNameToggle: false,
    			editNamePassword: '',
    			editNameVerifying: false,
    			editNameVerified: false,
    			editNameVerifyError: '',
				branchPercentages: {
					partshop: 0,
					workshop: 0,
				},
			}
		},
		created() {
			if (this.$route.query.barcode) {
    			this.models.barcode = this.$route.query.barcode;
    			this.models.code = this.$route.query.code;
    			this.models.division_id = this.$route.query.division_id;
    			this.getSubDivisions(false);

    			// Tunggu subdivisions sudah di-load, lalu set sub_division_id
    			if (this.$route.query.sub_division_id) {
      				const setSubDivision = () => {
        				if (this.masters.subdivisions.length) {
          				this.models.sub_division_id = this.$route.query.sub_division_id;
        				} else {
          					setTimeout(setSubDivision, 100);
        				}
      				};
      				setSubDivision();
    			}

    			// Suitable For (Brand & Model)
    			if (this.$route.query.brand_id && this.$route.query.car_id) {
      				// Tunggu data brands & models sudah di-load
      				const setSuitableFor = () => {
        				if (this.masters.brands.length && this.masters.models.length) {
          					const brandId = Number(this.$route.query.brand_id);
          					const carId = Number(this.$route.query.car_id);
          					const brand = this.masters.brands.find(b => b.id === brandId);
          					const model = this.masters.models.find(m => m.id === carId);
          					if (brand && model) {
            					this.models.brands = [{
              						brand_id: brandId,
              						models: [model],
              						master_models: this.masters.models.filter(m => m.brand_id === brandId)
            					}];
          					}
        				} else {
          					setTimeout(setSuitableFor, 100);
        				}
      				};
      				setSuitableFor();
    			}

				if (this.$route.query.type_of_part_id) {
  					this.models.type_of_part_id = this.$route.query.type_of_part_id;
					this.fetchTypeOfPartOtherName(this.models.type_of_part_id);
				}
				
  			}
			let _ = this
			_.getDivisions();
			_.getBrands();
			_.getModels();
			_.getUnits();
			_.getById();
			_.getBranches();

			// Tambahan: set branch_ids otomatis jika add new dan bukan super admin
    		if (!this.$route.params.id && Number(this.$store.state.user.role_id) !== 1) {
        		// Tunggu branchOptions sudah terisi
        		const setBranchIds = () => {
            		if (_.masters.branchOptions.length) {
                		const branchId = Number(this.$cookies.get('branchId'));
                		_.models.branch_ids = _.masters.branchOptions.filter(b => b.id === branchId);
            		} else {
                		setTimeout(setBranchIds, 100);
            		}
        		};
        		setBranchIds();
    		}

			if (this.models.type_of_part_id) {
				this.fetchTypeOfPartName(this.models.type_of_part_id); // <-- TAMBAH INI jika sudah ada id
			}

			this.fetchUniquePartIfAny();
			this.fetchBranchPercentages(); // tambahan untuk fetch persen dari branch
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.part}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;

							_.models.barcode = data.barcode
							_.models.branch_id = data.branch_id
							_.models.division_id = data.division_id
							_.models.sub_division_id = data.sub_division_id
							_.models.part_name = data.part_name
							_.models.merk = data.merk
							_.models.hpp = data.hpp
							_.models.length = data.length
							_.models.width = data.width
							_.models.height = data.height
							_.models.code = data.code
							_.models.grade = data.grade
							_.models.location1 = data.location1
							_.models.location2 = data.location2
							_.models.price = data.price
							_.sellPriceFromDb = data.price
							_.models.price_partshop = data.price_partshop
							_.models.price_workshop = data.price_workshop
							_.models.maximum_discount = data.maximum_discount
							_.models.minimum_stock = data.minimum_stock
							_.models.maximum_stock = data.maximum_stock
							_.models.unit = data.unit
							_.models.weight = data.weight
							_.models.type_order = data.type_order
							_.models.remark = data.remark
							_.models.cheaper = data.cheaper
							_.models.photo = data.photo;
							_.vars.photo = data.photo
							_.initialBarcode = data.barcode;
    						_.initialCode = data.code;
							_.models.follow_up = !!data.follow_up;
							_.models.follow_up_after = data.follow_up_after;
							
							let brands = [];
							let old_brand_id = 0;
							data.models.forEach((v) => {
								if(v.brand_id != old_brand_id){
									let models = [];
									brands.push({
										brand_id: v.brand_id,
										models: _.getArrayModels(data.models, v.brand_id),
										master_models: [],
									});
									models.push(v.model_detail);
								}
								old_brand_id = v.brand_id;
							});

							_.models.brands = brands;
							setTimeout(() => {
								_.models.brands.forEach((v) => {
									v.master_models = [];
									_.masters.models.forEach((m) => {
										if(v.brand_id == m.brand_id){
											v.master_models.push(m);
										}
									});
								});
							}, 500);
							_.getSubDivisions(false);

							// Tunggu branchOptions sudah ada
            				const setBranchIds = () => {
                        		if (_.masters.branchOptions.length) {
                            		// Jika data.branch_ids array, filter branchOptions yang id-nya ada di data.branch_ids
                            		if (Number(this.$store.state.user.role_id) === 1) {
                                		// Super admin: bisa multi branch
                                		_.models.branch_ids = _.masters.branchOptions.filter(opt => (data.branch_ids || []).includes(opt.id));
                            		} else {
                                		// Selain super admin: hanya branch user login
                                		const branchId = Number(_. $cookies.get('branchId'));
                                		_.models.branch_ids = _.masters.branchOptions.filter(b => b.id === branchId);
                            		}
                        		} else {
                            		setTimeout(setBranchIds, 100); // cek lagi 100ms kemudian
                        		}
                    		};
            				setBranchIds();

							// --- Tambahan: Override field dari query jika edit dari Unique Part ---
        					if (this.$route.query.code) {
          						_.models.barcode = this.$route.query.barcode;
          						_.models.code = this.$route.query.code;
          						_.models.division_id = this.$route.query.division_id;
								_.getSubDivisions(false);
          						
								// Tunggu subdivisions sudah di-load, lalu set sub_division_id dari query
  								if (this.$route.query.sub_division_id) {
    								const setSubDivision = () => {
      									if (_.masters.subdivisions.length) {
        									_.models.sub_division_id = this.$route.query.sub_division_id;
      									} else {
        									setTimeout(setSubDivision, 100);
      									}
    								};
    								setSubDivision();
  								}
          						_.models.type_of_part_id = this.$route.query.type_of_part_id;

          						// // Suitable For (Brand & Model) replace yang sebelumnya
          						// if (this.$route.query.brand_id && this.$route.query.car_id) {
            					// 	const setSuitableFor = () => {
              					// 		if (_.masters.brands.length && _.masters.models.length) {
                				// 			const brandId = Number(this.$route.query.brand_id);
                				// 			const carId = Number(this.$route.query.car_id);
                				// 			const brand = _.masters.brands.find(b => b.id === brandId);
                				// 			const model = _.masters.models.find(m => m.id === carId);
                				// 			if (brand && model) {
                  				// 				_.models.brands = [{
                    			// 					brand_id: brandId,
                    			// 					models: [model],
                    			// 					master_models: _.masters.models.filter(m => m.brand_id === brandId)
                  				// 				}];
                				// 			}
              					// 		} else {
                				// 			setTimeout(setSuitableFor, 100);
              					// 		}
            					// 	};
            					// 	setSuitableFor();
								
								// Suitable For (Brand & Model) - TAMBAHKAN, JANGAN REPLACE
    							if (this.$route.query.brand_id && this.$route.query.car_id) {
        							const addSuitableFor = () => {
            							if (_.masters.brands.length && _.masters.models.length) {
                							_.addSuitableForFromQuery();
            							} else {
                							setTimeout(addSuitableFor, 100);
            							}
        							};
        							addSuitableFor();
    
          						}
								// --- KOSONGKAN FIELD SESUAI PERMINTAAN --- dimatikan dulu untuk update
          						_.models.merk = '';
          						_.models.grade = '';
          						_.models.hpp = '';
          						_.models.price = '';
          						_.models.price_partshop = '';
          						_.models.price_workshop = '';
          						_.models.maximum_discount = '';
          						_.models.length = '';
          						_.models.width = '';
          						_.models.height = '';
          						_.models.weight = '';
          						_.models.location1 = '';
          						_.models.location2 = '';
          						_.models.type_order = '';
          						_.models.remark = '';
          						_.models.cheaper = '';
        					}

						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			formatNumber(val) {
            	if (!val) return '0';
            	return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        	},
			getDivisions() {
				const _ = this;
				_.$axios.get('division', {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status:'active',
						type: 'part',
						parent_id: 0,
						per_page: "All"
					}
				}).then(res => {
					const { data } = res.data;
					_.masters.divisions = data;
				});
			},
			getSubDivisions(setValue) {
				const _ = this;
				_.masters.subdivisions = [];
				_.$axios.get('division', {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status:'active',
						type: 'part',
						parent_id: _.models.division_id,
						per_page: "All"
					}
				}).then(res => {
					const { data } = res.data;
					_.masters.subdivisions = data;
					if(setValue){
						_.models.sub_division_id = 0;
					}
				});
			},
			getBrands() {
				const _ = this;
				_.$axios.get('brand',{
					params: {
						per_page: "All"
					}
				})
				.then(res => {
					const { data } = res.data;
					_.masters.brands = [];
					data.forEach((v) => {
						v.master_models = [];
						_.masters.brands.push(v);
					});
				});
			},
			getUnits() {
				const _ = this;
				_.$axios.get('satuan')
				.then(res => {
					const { data } = res.data.data;
					_.masters.units = data;
				});
			},
			getModels() {
				const _ = this;
				_.$axios.get('model',{
					params: {
						status:'active',
						per_page: "All"
					}
				}).then(res => {
					const { data } = res.data;
					_.masters.models = data;
				});
			},
			setModels(row){
				const _ = this;
				row.master_models = [];
				_.masters.models.forEach((v) => {
					if(v.brand_id == row.brand_id){
						row.master_models.push(v);
					}
				});
			},
			getArrayModels(array, brand_id){
				let models = [];
				array.forEach((v) => {
					if(v.brand_id == brand_id){
						models.push(v.model_detail);
					}
				});
				return models;
			},
			async fetchUniquePartIfAny() {
    			// Hanya untuk edit, bukan add
    			if (!this.$route.params.id) return;
    			// Jangan jalankan jika dari unique_part (karena sudah handle sendiri)
    			if (this.isFromUniquePart) return;
    			try {
        			const res = await this.$axios.get(`${api.unique_part}/by-part/${this.$route.params.id}`);
        			const found = res.data.data;
        			if (found) {
            			this.uniquePart = found;
            			this.models.other_name = found.other_name;
        			}
    			} catch (e) {
        			// ignore error
    			}
			},
			async save() {
				const _ = this;
				const isAdd = !this.$route.params.id;

				// Validasi: Partshop & Workshop Price tidak boleh lebih dari Sell Price
				const sell = Number(_.models.price);
				const partshop = Number(_.models.price_partshop);
				const workshop = Number(_.models.price_workshop);

				if ((partshop > sell) || (workshop > sell)) {
					_.$refs.response.setResponse(
						" Partshop or Workshop prices can't be higher than the sell price.",
						'danger'
					);
					window.scrollTo(0, 0);
					return;
				}

				// Konfirmasi jika nilai sell price berbeda dengan database
    			if (_.sellPriceFromDb !== null && Number(_.models.price) !== Number(_.sellPriceFromDb)) {
        			const next = window.confirm('Sell ​​Price value is different from database. Continue saving ?');
        			if (!next) {
            			return;
        			}
    			}

				// Tambahan: Paksa branch_ids hanya cabang user login jika bukan super admin ---
    			if (Number(this.$store.state.user.role_id) !== 1) {
        			const branchId = Number(this.$store.state.user.branch_id);
        			_.models.branch_ids = _.masters.branchOptions.filter(b => b.id === branchId);
    			}

				// --- Tambahan: Cek perubahan barcode/code dan data inventory ---
            	if ((this.barcodeChanged || this.codeChanged) && !isAdd) {
                	// Cek ke backend apakah part pernah dipakai di inventory
                	const res = await this.$axios.post(`${api.part}/check-inventory`, { part_id: this.$route.params.id });
                	if (res.data.exists) {
                    	// Simpan data form sementara
                    	this.verifyModal.pendingSaveData = { ..._.models };
                    	this.$bvModal.show('verifyChangeModal');
                    	return;
                	}
            	}

				// Langsung set type_of_part_id = 0 untuk division ban (id 9) dari Unique Part
				if (_.isFromUniquePart && Number(_.models.division_id) === 9) {
    				_.models.type_of_part_id = 1;
  				}

            	// Validasi form
            	_.$validator.validate().then(valid => {
                	if (valid) {
                    	_.doSave();
                	} else {
                    	window.scrollTo(0, 0);
                	}
            	});
        	},

        	async doSave() {
            	const _ = this;
            	const isAdd = !this.$route.params.id;

            	let formData = new FormData();
            	for (const i in _.models) {
                	if (i === 'brands') {
                    	formData.append('brands', JSON.stringify(_.models.brands));
                	} else if (i === 'branch_ids') {
                    	formData.append('branch_ids', JSON.stringify(_.models.branch_ids.map(b => b.id)));
					} else if (i === 'photo') {
            			// FIX: pastikan hanya path relatif yang dikirim
            			let photoVal = _.models.photo;
            			if (typeof photoVal === 'string' && photoVal.startsWith('http')) {
                			// Ambil path setelah '/storage/'
                			const match = photoVal.match(/\/storage\/(.+)$/);
                			photoVal = match ? match[1] : '';
			            }
            			if (photoVal) {
                			formData.append('photo', photoVal);
			            }
					} else if (i === 'follow_up') {
        				formData.append('follow_up', _.models.follow_up ? 1 : 0);
    				} else if (i === 'follow_up_after') {
        				if (_.models.follow_up) {
            				formData.append(
				                'follow_up_after',
                				_.models.follow_up_after !== null && _.models.follow_up_after !== ''
                    				? _.models.follow_up_after
                    				: ''
            				);
        				} else {
            				formData.append('follow_up_after', '');
        				}
                	} else {
                    	if (_.models[i]) {
                        	formData.append(i, _.models[i]);
                    	}
                	}
            	}

            	let request = "";
            	if (isAdd) {
                	request = _.$axios.post(api.part, formData);
            	} else {
                	request = _.$axios.post(`${api.part}/${_.$route.params.id}?_method=PATCH`, formData);
            	}
            	request
                	.then(async res => {
            			// --- Tambahan: update unique_part jika ada dan bukan dari unique part ---
            			if (_.uniquePart && !_.isFromUniquePart) {
                			try {
                    			const payload = {
            						division_id: _.uniquePart.division_id,
            						type_of_part_id: _.uniquePart.type_of_part_id,
            						part_id: _.uniquePart.part_id,
            						code: _.uniquePart.code,
            						name: _.models.part_name,         // dari form
            						other_name: _.models.other_name,  // dari form
            						on_hand: _.uniquePart.on_hand,
            						price: _.uniquePart.price,
            						branch_id: _.uniquePart.branch_id,
        						};
        						await _.$axios.post(
            						`${api.unique_part}/${_.uniquePart.id}`,
            						payload
        						);
                			} catch (e) {
                    			// Optional: tampilkan error update unique_part
                			}
            			}
						
                    	if (_.isFromUniquePart) {
                        	// Proses unique part
                        	const partData = res.data.data && res.data.data.part ? res.data.data.part : res.data.data || {};
                        	const uniquePartData = {
                            	division_id: _.models.division_id,
                            	type_of_part_id: _.models.type_of_part_id,
                            	part_id: partData.id || (_.models.id || _.$route.params.id),
                            	code: _.models.code,
                            	name: _.models.part_name,
                            	other_name: _.models.other_name,
                            	on_hand: _.models.on_hand,
                            	price: _.models.price,
                            	branch_id: _.models.branch_id,
                        	};
                        	_.$axios.get(`${api.unique_part}?code=${_.models.code}`)
                            	.then(resp => {
                                	const uniquePart = resp.data.data && resp.data.data[0];
                                	if (uniquePart) {
                                    	// Update
                                    	_.$axios.post(`${api.unique_part}/${uniquePart.id}?_method=PATCH`, uniquePartData)
                                        	.then(() => { _.$router.push({ name: 'unique-part' }); })
                                        	.catch(error => {
                                            	let msg = 'Failed to save unique part';
                                            	if (error.response && error.response.data && error.response.data.errors) {
                                                	msg = Object.values(error.response.data.errors).join(', ');
                                            	} else if (error.response && error.response.data && error.response.data.message) {
                                                	msg = error.response.data.message;
                                            	}
                                            	_.$refs.response.setResponse(msg, 'danger');
                                        	});
                                	} else {
                                    	// Insert
                                    	_.$axios.post(api.unique_part, uniquePartData)
                                        	.then(() => { _.$router.push({ name: 'unique-part' }); })
                                        	.catch(error => {
                                            	let msg = 'Failed to save unique part';
                                            	if (error.response && error.response.data && error.response.data.errors) {
                                                	msg = Object.values(error.response.data.errors).join(', ');
                                            	} else if (error.response && error.response.data && error.response.data.message) {
                                                	msg = error.response.data.message;
                                            	}
                                            _.$refs.response.setResponse(msg, 'danger');
                                        });
                                }
                            });
                    } else {
                        // Proses part biasa
                        _.$router.push({ name: _.config.uri });
                    }
                })
                .catch(error => {
                    let msg = 'Failed to save part';
                    if (error.response && error.response.data && error.response.data.errors) {
                        msg = Object.values(error.response.data.errors).join(', ');
                    } else if (error.response && error.response.data && error.response.data.message) {
                        msg = error.response.data.message;
                    }
                    _.$refs.response.setResponse(msg, 'danger');
                });
        	},

        	closeVerifyChangeModal() {
            	this.verifyModal.show = false;
            	this.verifyModal.password = '';
            	this.verifyModal.isVerified = false;
            	this.verifyModal.verifyError = '';
            	this.$bvModal.hide('verifyChangeModal');
        	},

        	async verifyChangePassword() {
            	this.verifyModal.verifying = true;
            	this.verifyModal.verifyError = '';
            	try {
                	const branchId = this.$cookies.get('branchId');
                	const res = await this.$axios.post('branch/verify-password', {
                    	branch_id: branchId,
                    	password: this.verifyModal.password,
                	});
                	if (res.data && res.data.success) {
                    	this.verifyModal.isVerified = true;
                    	this.verifyModal.verifyError = '';
                	} else {
                    	this.verifyModal.isVerified = false;
                    	this.verifyModal.verifyError = res.data.message || 'Please contact management';
                	}
            	} catch (e) {
                	this.verifyModal.isVerified = false;
                	this.verifyModal.verifyError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
            	}
            	this.verifyModal.verifying = false;
        	},

        	continueSave() {
            	this.closeVerifyChangeModal();
            	this.doSave();
        	},
			getUrlOfFile(file) {
				return getUrlOfFile(file);
			},
			// AddPhoto(event) {
			// 	this.models.photo = event.target.files[0];
			// 	this.vars.photo = event.target.files[0];
			// },
			AddPhoto(event) {
    			const file = event.target.files[0];
    			let oldFile = '';
    			if (typeof this.models.photo === 'string' && this.models.photo.startsWith('http')) {
        			// Ambil path relatif dari URL, termasuk folder
        			oldFile = this.models.photo.replace(/^.*\/storage\//, '');
    			}
    			const formData = new FormData();
    			formData.append('file', file);

    			formData.append('menu', 'part');

    			const branch_id = this.$cookies.get('branchId');
    			formData.append('branch_id', branch_id);

    			if (oldFile) {
        			formData.append('old_file', oldFile);
			    }
    			this.$axios.post('upload', formData)
        			.then(resp => {
            			this.models.photo = resp.data.data.file;
            			this.vars.photo = resp.data.data.file;
        			});
			},	
			changePrice() {
				let hpp = this.models.hpp
				let persen = 0;

  				// Cek jika user memilih kategori melalui radio button
  				if (this.selectedCategory === 'battery') {
    				persen = 0.11;  // Margin 11% untuk Battery
  				} else if (this.selectedCategory === 'tire') {
    				persen = 0.15;  // Margin 15% untuk Tire
  				} else {
    				// Kalau tidak ada pilihan, gunakan fungsi sebelumnya
    				persen = sellPriceFormat(hpp);
  				}
				this.models.price = hpp + (hpp * persen);
			},
			resetCategory() {
    			this.selectedCategory = '';  // Reset pilihan kategori
    			this.changePrice();  // Perbarui harga jual berdasarkan HPP
  			},
			customLabel ({brand, type, model, engine_name, cc, cylinder, year, year_end}) {
				return ( brand ? brand.name : '') + ' ' + (type ? type.name : '') +' '+ model + ' ' + engine_name +' ' + cc + ' CC ' + cylinder + ' CYL ' + year + '-' + year_end;
			},
			addBrand(){
				this.models.brands.push({
					brand_id: 0,
					models: []
				});
			},
			getBranches() {
        		const _ = this;
        		_.$axios.get('branch', {
            		params: {
                		status: 'active',
                		per_page: "All"
            		}
        		}).then(res => {
            		const branches = res.data.data || [];
            		_.masters.branchOptions = branches;
        		});
    		},
    		selectAllBranches() {
        		this.models.branch_ids = [...this.masters.branchOptions];
    		},
			fetchTypeOfPartName(typeOfPartId) {
    			if (!typeOfPartId) {
        			this.typeOfPartName = '';
        			return;
    			}
    			this.$axios.get(`${api.type_of_part}/${typeOfPartId}`)
        			.then(res => {
            			const data = res.data.data;
            			this.typeOfPartName = data && data.name ? data.name : '';
        			});
			},
			fetchTypeOfPartOtherName(typeOfPartId) {
        		if (!typeOfPartId) {
            		this.typeOfPartOtherName = '';
            		return;
        		}
        		this.$axios.get(`${api.type_of_part}/${typeOfPartId}`)
            		.then(res => {
                		const data = res.data.data;
                		this.typeOfPartOtherName = data && data.other_name ? data.other_name : '';
            		});
    		},
			addSuitableForFromQuery() {
        		const brandId = Number(this.$route.query.brand_id);
        		const carId = Number(this.$route.query.car_id);
        		if (!brandId || !carId) return;

        		// Cari brand di masters
        		const brand = this.masters.brands.find(b => b.id === brandId);
        		const model = this.masters.models.find(m => m.id === carId);

        		if (!brand || !model) return;

        		// Cek apakah sudah ada brand ini di models.brands
        		let brandObj = this.models.brands.find(b => b.brand_id === brandId);
        		if (!brandObj) {
            		// Jika belum ada, tambahkan
            		brandObj = {
                		brand_id: brandId,
                		models: [model],
                		master_models: this.masters.models.filter(m => m.brand_id === brandId)
            		};
            		this.models.brands.push(brandObj);
        		} else {
            		// Jika sudah ada, cek apakah model sudah ada
            		const exist = brandObj.models.some(m => m.id === carId);
            		if (!exist) {
                		brandObj.models.push(model);
            		}
        		}
    		},
			onToggleEditName() {
    			if (!this.editNameToggle) {
      				this.editNamePassword = '';
      				this.editNameVerified = false;
      				this.editNameVerifyError = '';
    			}
  			},
			async verifyEditNamePassword() {
    			this.editNameVerifying = true;
    			this.editNameVerifyError = '';
    			try {
      				const branchId = this.$cookies.get('branchId');
      				const res = await this.$axios.post('branch/verify-password', {
        				branch_id: branchId,
        				password: this.editNamePassword,
      				});
      				if (res.data && res.data.success) {
        				this.editNameVerified = true;
        				this.editNameVerifyError = '';
      				} else {
        				this.editNameVerified = false;
        				this.editNameVerifyError = res.data.message || 'Please contact management';
      				}
    			} catch (e) {
      				this.editNameVerified = false;
      				this.editNameVerifyError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
    			}
    			this.editNameVerifying = false;
  			},
			async fetchBranchPercentages() {
    			// Ganti dengan cara ambil branch aktif sesuai aplikasi kamu
    			const branchId = this.$store.state.user.branch_id;
    			const res = await this.$axios.get(`/branch/${branchId}`);
    			if (res.data && res.data.data) {
      				this.branchPercentages.partshop = Number(res.data.data.partshop_percentage) || 0;
      				this.branchPercentages.workshop = Number(res.data.data.workshop_percentage) || 0;
    			}
  			},
		},
		watch: {
			'models.type_of_part_id'(val) {
        		this.fetchTypeOfPartOtherName(val);
				this.fetchTypeOfPartName(val); // <-- TAMBAH INI
    		},
    		selectedCategory() {
      		this.changePrice();
			},
			'models.barcode'(val) {
				// console.log('Barcode changed:', val, this.initialBarcode);
        		this.barcodeChanged = val !== this.initialBarcode;
    		},
    		'models.code'(val) {
				// console.log('Code changed:', val, this.initialCode);
        		this.codeChanged = val !== this.initialCode;
    		},
			editNameToggle(val) {
    			if (!val) {
      				this.editNamePassword = '';
      				this.editNameVerified = false;
      				this.editNameVerifyError = '';
    			}
  			},
		},
	}
</script>