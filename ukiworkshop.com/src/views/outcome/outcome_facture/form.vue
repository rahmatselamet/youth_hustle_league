<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Date</p>
									<input type="date" v-model="models.date" @change="setExpiredAt" required data-vv-name="Date"/>
								</div>
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Expire Date</p>
									<input type="date" v-model="models.expired_at" required data-vv-name="Expired Date"/>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>

				<b-row class="row-section mx-0" v-if="models.employee_detail.id">
					<b-col md="2" class="py-3 title-section">
						Employee Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.employee_detail.nik }} - {{ models.employee_detail.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.employee_detail.address }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.employee_detail.phone }}
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Employee')">
							<p class="text-danger text-center">{{ errors.first('Employee') }}</p>
						</div>
					</b-col>
				</b-row>
				
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Outcome Information
					</b-col>
					<b-col md="10" class="py-3">
						<input type="hidden" v-validate="'required'" v-model="models.outcome_id" data-vv-name="Outcome"/>
						<div v-if="!$route.params.id" class="text-center">
							<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.outcome.show('outcome_facture')">
								<i class="fa fa-search mr-2" />Search Outcome
							</a>
						</div>
						<b-row v-if="models.outcome_detail.id">
							<b-col md="6">
								<b-form-group label="Outcome No">
									{{ models.outcome_detail.no }}
								</b-form-group>
								<b-form-group label="Date Created">
									{{ models.outcome_detail.created_at | formatDate }}
								</b-form-group>
								<b-form-group label="Outcome Purpose">
									{{ models.outcome_detail.outcome_purpose.name || '-'}}
								</b-form-group>
								<b-form-group label="WO Number" v-if="[11,12,13].includes(models.outcome_detail.outcome_purpose_id)">
									{{ models.outcome_detail.wo_number }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="PO Number" v-if="[12,13].includes(models.outcome_detail.outcome_purpose_id) && models.outcome_detail.po_number">
									{{ models.outcome_detail.po_number }}
								</b-form-group>
								<b-form-group label="Note">
									{{ models.outcome_detail.note}}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.outcome_detail.status_display}}
								</b-form-group>
								<b-form-group label="Request Amount">
    								<money
        								v-model="models.request_amount"
        								class="form-control"
        								required
        								:readonly="isRequestAmountLocked"
    								/>
    								<b-form-checkbox
        								v-model="editRequestAmount"
        								class="mt-2"
        								switch
        								size="sm"
        								@change="onToggleEditRequestAmount"
    									>
        								Edit Request Amount
    								</b-form-checkbox>
    								<div v-if="editRequestAmount && !isVerified" class="mt-2">
    									<b-input-group>
    										<b-form-input
												class="rounded"
        										v-model="verificationPassword"
        										type="password"
												placeholder="Enter Verification Password"
												@keyup.enter="verifyPassword"
												@keydown.enter.prevent
											/>
											<b-input-group-append class="ml-3">
												<b-button
													class="rounded"
            										size="sm"
            										variant="primary"
            										:disabled="verifying"
            										@click="verifyPassword"
        										>Verification</b-button>
    										</b-input-group-append>
										</b-input-group>
    									<div v-if="verifyError" class="text-danger mt-1">{{ verifyError }}</div>
									</div>
    								<div v-if="isVerified" class="text-success mt-2">
        								Password is correct, please edit Request Amount.
    								</div>
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Outcome')">
							<p class="text-danger text-center">{{ errors.first('Outcome') }}</p>
						</div>
					</b-col>
				</b-row>
				
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Facture Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="12">
								<b-form-group label="Supplier or Vendor">
									<div class="col-sm-12 no-padding">
										<label class="radio-inline no-padding">
											<input type="radio" @click="resetVendorSupplier" v-model="models.supplier_vendor" value="supplier">
											<span>Supplier</span>
										</label>
										<label class="radio-inline">
											<input type="radio" @click="resetVendorSupplier" v-model="models.supplier_vendor" value="vendor">
											<span>Vendor</span>
										</label>
									</div>
								</b-form-group>
								<b-form-group v-if="models.supplier_vendor == 'supplier'" label="Supplier">
									<multiselect v-model="models.supplier_id" 
										:options="masters.suppliers.map(i => i.id)"
										:custom-label="getLabelSupplier"
										@select="setExpiredAt"
										placeholder="Select Supplier" 
										class="p-0">
									</multiselect>
								</b-form-group>
								<b-form-group v-if="models.supplier_vendor == 'vendor'" label="Vendor">
									<multiselect v-model="models.vendor_id" 
										:options="masters.vendors.map(i => i.id)"
										:custom-label="getLabelVendor"
										placeholder="Select Vendor" 
										@select="setExpiredAt"
										class="p-0">
									</multiselect>
								</b-form-group>
								<b-form-group v-if="showUploadToggle" label="Upload File">
    								<b-form-checkbox v-model="showUploadFile" switch>
        								click if you want to upload file
    								</b-form-checkbox>
								</b-form-group>
								<b-form-group
    								v-if="showUploadFile || !showUploadToggle"
    								v-bind:class="{ 'is-invalid': errors.has('File')}"
    								label="Upload File"
								>
    								<input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" v-on:change="uploadFile($event)"/>
    								<p v-if="models.file_url || models.file" class="help-text">
        								<a :href="models.file_url || models.file" target="_blank">View File</a>
    								</p>
    								<input type="hidden" v-model="models.file" v-validate="fileRequiredRule" data-vv-name="File"/>
    								<div v-if="errors.has('File')">
        								<p class="text-danger text-center">{{ errors.first('File') }}</p>
    								</div>
								</b-form-group>
								<b-form-group label="Note">
									<textarea rows="3" class="form-control" v-model="models.note"></textarea>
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
			<OutcomeModal ref="outcome" @selectOutcome="selectOutcome"/>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import OutcomeModal from '@/components/modals/outcome';
	import moment from 'moment';
	import Multiselect from 'vue-multiselect';

	export default {
		name: 'FormOutcomeFacture',
		components: {
			ResponseAlert,
			OutcomeModal,
			Multiselect
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					outcome_id: "",
					outcome_detail: {},
					employee_id: "",
					employee_detail: {},
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().format('YYYY-MM-DD'),
					note: "",
					request_amount: "",
					supplier_vendor: "supplier",
					supplier_id: 0,
					vendor_id: 0,
					file: "",
					status: 'waiting_payment',
				},
				masters: {
					suppliers: [],
					vendors: [],
				},
				editRequestAmount: false,
        		isVerified: false,
        		verificationPassword: '',
        		verifyError: '',
        		verifying: false,
				showUploadFile: false,
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getSuppliers();
			_.getVendors();
		},
		computed: {
    		isRequestAmountLocked() {
        		// Request Amount readonly jika toggle belum ON atau belum verifikasi password
        		return !this.editRequestAmount || !this.isVerified;
    		},
    		branchId() {
        		// Ambil branch_id dari outcome_detail
        		return this.models.outcome_detail.branch_id;
    		},
			showUploadToggle() {
        		// True jika purpose id termasuk list pengecualian
        		const exceptIds = [1,5,7,9,11,14,15,20];
        		const purposeId = this.models.outcome_detail.outcome_purpose_id;
        		return exceptIds.includes(purposeId);
    		},
    		fileRequiredRule() {
        		const exceptIds = [5,7,9,11,14,15,20];
        		const purposeId = this.models.outcome_detail.outcome_purpose_id;
        		// Required hanya jika toggle aktif atau bukan purpose pengecualian
        		if (exceptIds.includes(purposeId)) {
            		return this.showUploadFile ? 'required' : '';
        		}
        		return 'required';
    		},
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.outcome_facture}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.outcome_id = data.outcome_id;
							_.models.outcome_detail = data.outcomes;
							_.models.date = data.date;
							_.models.expired_at = data.expired_at;
							_.models.employee_id = data.employee_id;
							_.models.employee_detail = data.employee_detail;
							_.models.note = data.note;
							_.models.file = data.file;
							_.models.supplier_vendor = data.supplier ? 'supplier' : 'vendor';
							_.models.supplier_id = data.supplier_id;
							_.models.vendor_id = data.vendor_id;
							_.models.request_amount = data.request_amount;
							_.models.status = data.status;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			selectOutcome(row){
				const _ = this;
				_.models.outcome_id = row.id;
				_.models.outcome_detail = row;
				_.models.request_amount = row.request_amount;
				_.models.employee_id = row.employee_id;
				_.models.employee_detail = row.employee_detail;
			},
			uploadFile(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);
				// if (_.models.file) {
        		// 	// Kirim nama file lama (hanya nama file, bukan URL)
        		// 	const oldFileName = _.models.file.split('/').pop();
        		// 	_.FormData.append('old_file', oldFileName);
    			// }

				// Tambahkan menu dan branch_id
    			_.FormData.append('menu', 'outcome_facture');
    			// Ambil branch_id dari outcome_detail (pastikan sudah ada)
    			_.FormData.append('branch_id', _.models.outcome_detail.branch_id);

    			// Path file lama jika ada
    			if (_.models.file) {
        			const oldFileName = _.models.file.replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
			    }

				_.$axios.post(`upload`, _.FormData)
				.then((resp) => {
					_.models.file = resp.data.data.file;
					_.models.file_url = resp.data.data.url;
				});
            },
			resetVendorSupplier(){
				this.models.supplier_id = 0;
				this.models.vendor_id = 0;
			},
			getSuppliers(){
				const _ = this;
				_.$axios
				.get(`${api.supplier}`, {
					params: {
						per_page: "All",
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.suppliers = res.data.data);
			},
			getLabelSupplier(id){
				const label = this.masters.suppliers.find(e => e.id == id);
				if(label) return label.name;
			},
			getVendors(){
				const _ = this;
				_.$axios
				.get(`${api.vendor}`, {
					params: {
						per_page: "All",
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.masters.vendors = res.data.data);
			},
			getLabelVendor(id){
				const label = this.masters.vendors.find(e => e.id == id);
				if(label) return label.name;
			},
			setExpiredAt(){
				const _ = this;
				let top = 0;
				if(_.models.supplier_vendor == 'supplier'){
					for(let i = 0; i < _.masters.suppliers.length; i++){
						if(_.models.supplier_id == _.masters.suppliers[i].id){
							top = _.masters.suppliers[i].top;
							break;
						}
					}
				}
				if(_.models.supplier_vendor == 'vendor'){
					for(let i = 0; i < _.masters.vendors.length; i++){
						if(_.models.vendor_id == _.masters.vendors[i].id){
							top = _.masters.vendors[i].top;
							break;
						}
					}
				}
				_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
			},
			async verifyPassword() {
        		this.verifying = true;
        		this.verifyError = '';
        		try {
            		const res = await this.$axios.post('branch/verify-password', {
                		branch_id: this.branchId,
                		password: this.verificationPassword,
            		});
            		if (res.data && res.data.success) {
                		this.isVerified = true;
                		this.verifyError = '';
            		} else {
                		this.isVerified = false;
                		this.verifyError = res.data.message || 'Please contact management';
            		}
        		} catch (e) {
            		this.isVerified = false;
            		this.verifyError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
        		}
        		this.verifying = false;
    		},
    		onToggleEditRequestAmount() {
        		if (!this.editRequestAmount) {
            		// Reset jika toggle dimatikan
            		this.isVerified = false;
            		this.verificationPassword = '';
            		this.verifyError = '';
        		}
    		},
			save() {
				const _ = this;

				// Validasi custom untuk supplier/vendor
				if(
					(_.models.supplier_vendor === 'supplier' && !_.models.supplier_id) ||
					(_.models.supplier_vendor === 'vendor' && !_.models.vendor_id)
				) {
					let msg = _.models.supplier_vendor === 'supplier'
						? 'Supplier / Vendor is required.'
						: 'Supplier / Vendor is required.';

					_.$refs.response.setResponse(msg, 'danger');
					window.scrollTo(0, 0);
					return;
				}
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.outcome_facture, _.models);
						} else {
							request = _.$axios.post(`${api.outcome_facture}/${_.$route.params.id}`, _.models);
						}
						request
							.then((resp) => {
								_.$router.push({
									name: "viewkasirOutcomeFacture",
									params: {
										id: resp.data.data.id
									}
								})
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
		},
		watch: {
    		// Reset file & toggle saat ganti outcome purpose
    		'models.outcome_detail.outcome_purpose_id'(val) {
        		this.showUploadFile = false;
        		if (!this.$route.params.id) {
            		this.models.file = '';
        		}
    		}
		},
	}
</script>
