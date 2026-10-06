<template>
	<form class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">
                        {{$route.meta.label}}
                        <span class="badge badge-primary">{{models.code}}</span>
                    </strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
                    <b-col md="2" class="mb-2 text-center">
						<b-img :src="models.photo" thumbnail />
					</b-col>
					<b-col md="10" class="mb-2 mx-auto">
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Barcode</label>
                            <div class="col-md-10">
                                {{models.barcode  || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Part Name</label>
                            <div class="col-md-10">
                                {{models.part_name  || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Merk</label>
                            <div class="col-md-10">
                                {{models.merk  || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Division</label>
                            <div class="col-md-10">
                                {{(models.division) ? models.division.name : '-'}}
                            </div>
                        </div>
                         <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Sub Division</label>
                            <div class="col-md-10">
                                {{(models.sub_division) ? models.sub_division.name : '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Grade</label>
                            <div class="col-md-10">
                                {{models.grade  || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1" v-if="[1,3,4,6].includes(config.role_id)">
                            <label class="col-md-2 col-form-label">Base Price</label>
                            <div class="col-md-10">
                                {{models.hpp | currency}}
                                <button v-if="[1,3,4,6].includes(config.role_id)" type="button" @click="openPriceHistory" title="Supplier Information" class="btn-action text-success">
                            <i class="fa fa-tags"></i>
                            <small class="ml-1">History</small>
                        </button>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Sell Price</label>
                            <div class="col-md-10">
                                {{models.price | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1" v-if="[1,3,4,6].includes(config.role_id)">
                            <label class="col-md-2 col-form-label">Partshop Price</label>
                            <div class="col-md-10">
                                {{models.price_partshop | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1" v-if="[1,3,4,6].includes(config.role_id)">
                            <label class="col-md-2 col-form-label">Workshop Price</label>
                            <div class="col-md-10">
                                {{models.price_workshop | currency}}
                            </div>
                        </div>


                        <h5 class="my-4 form-subtitle">Brand and Model</h5>
                        <div v-for="(v,k) in models.models" :key="k">
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Model {{k + 1}}</label>
                                <div class="col-md-10">
                                    {{v.brand ? v.brand.name : ''}} {{v.model_detail.type ? v.model_detail.type.name : ''}} {{v.model_detail.model}} {{v.model_detail.engine_name}}  {{v.model_detail.cc}} CC {{v.model_detail.cylinder}} CYL {{v.model_detail.year}} - {{v.model_detail.year_end}}
                                </div>
                            </div>
                        </div>

                        <h5 class="my-4 form-subtitle">Tracking Stock and Discount</h5>
                        <div class="form-group row mb-1" v-if="[1,3,4,6].includes(config.role_id)">
                            <label class="col-md-2 col-form-label">Max Discount</label>
                            <div class="col-md-10">
                                {{models.maximum_discount}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">On Hand</label>
                            <div class="col-md-10">
                                {{models.stock | decimalCurrency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Other Branch</label>
                            <div class="col-md-10">
                                <div v-if="stockLoading" class="text-muted ml-2"><i class="fa fa-spinner fa-spin"></i> Loading stock cabang...</div>
                                <div v-else>
                                    <div v-for="(item, idx) in stockBranches.filter(sb => sb.branch_id !== config.branch_id)" :key="idx">
                                        {{ item.branch_name }} : {{ item.stock | decimalCurrency }}
                                    </div>
                                </div>
                            </div>
                        </div>



                        <!-- Employe -->
                        <h5 class="my-4 form-subtitle">Size Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Length (cm)</label>
                            <div class="col-md-10">
                                {{models.length || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Width (cm)</label>
                            <div class="col-md-10">
                                {{models.width || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Height (cm)</label>
                            <div class="col-md-10">
                                {{models.height || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Weight (Gram)</label>
                            <div class="col-md-10">
                                {{models.weight || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Unit</label>
                            <div class="col-md-10">
                                {{models.unit || '-'}}
                            </div>
                        </div>

                        <h5 class="my-4 form-subtitle">Location Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Location 1</label>
                            <div class="col-md-10">
                                {{models.location1 || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Location 2</label>
                            <div class="col-md-10">
                                {{models.location2 || '-'}}
                            </div>
                        </div>
                        <h5 class="my-4 form-subtitle">Other Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Type Order</label>
                            <div class="col-md-10">
                                {{models.type_order || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Remark</label>
                            <div class="col-md-10">
                                {{models.remark || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Cheaper</label>
                            <div class="col-md-10">
                                {{models.cheaper || '-'}}
                            </div>
                        </div>
                        <!-- Target -->

                        <h5 class="my-4 form-subtitle">Target Information</h5>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Safety Stock</label>
                            <div class="col-md-10">
                                {{models.getSafetyStock || 0}} Pc
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Max Stock</label>
                            <div class="col-md-10">
                                {{models.getMax || 0}} Pc
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Reorder Point</label>
                            <div class="col-md-10">
                                {{models.getROP || 0}} Pc
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Frequency Order</label>
                            <div class="col-md-10">
                                {{models.f_order || 0}} Kali / tahun
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Stock Level</label>
                            <div class="col-md-10">
                                {{models.stock_levels || 0}} Pc
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">ABC analysis - revenue</label>
                            <div class="col-md-10">
                                {{models.partData || '-'}}
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">ABC analysis - quantity</label>
                            <div class="col-md-10">
                                {{models.partDataQuantity || '-'}}
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Moving Analysis</label>
                            <div class="col-md-10">
                                {{models.movingAnalys || '-'}}
                            </div>
                        </div>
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
                        <button v-if="$store.state.permission.delete" type="button" @click="destroy(models.id)" title="Delete" class="btn-action mr-2 text-danger">
                            <i class="fa fa-trash mr-2"></i>
                            Delete
                        </button>
                        <router-link
                            v-if="$store.state.permission.update"
                            :to="{ path: `/${config.uri}/edit/${models.id}`, query: { unlock_name: 1 } }"
                            title="Edit"
                            class="btn btn-primary"
                        >
                            <i class="fa fa-pencil mr-2"></i>
                            Edit
                        </router-link>
                        </div>
                    </div>
				</template>
			</b-card>
			<PurchaseOrderFactureItemModal ref="po_facture_item"/>
            <b-modal id="deleteConfirmModal" size="md" hide-footer hide-header>
    		    <b-card>
        		    <i class="fa fa-close btn-close-modal" @click="closeDeleteModal"></i>
        		    <h5 class="mb-4 text-center text-danger">Delete Confirmation</h5>
        		    <div v-if="deleteModal.inventoryExists">
            		    <div class="text-danger mb-4 text-center">
						    <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i><br>
                		    Be careful !!! <br><br>Previous data and history will be lost.<br>Please contact your manager.
            		    </div>
            		    <b-form-group label="Verify Password">
                		    <b-input-group>
                    		    <b-form-input
                        		    v-model="deleteModal.password"
                            		type="password"
                            		placeholder="Enter Verification Password"
                            		@keyup.enter="verifyDeletePassword"
                                    @keydown.enter.prevent
                        		/>
                        		<b-input-group-append>
                            		<b-button
                                		variant="primary"
                                		:disabled="deleteModal.verifying"
                            	    	@click="verifyDeletePassword"
                        		    >Verify</b-button>
                    		    </b-input-group-append>
                		    </b-input-group>
                		    <div v-if="deleteModal.verifyError" class="text-danger mt-1">{{ deleteModal.verifyError }}</div>
                		    <div v-if="deleteModal.isVerified" class="text-success mt-2">
                    		    Password is correct, you can delete this part.
                		    </div>
            		    </b-form-group>
            		        <div class="d-flex justify-content-between align-items-center mt-4">
						    <button variant="light" class="btn-action text-muted" @click="closeDeleteModal">Cancel</button>
                		    <b-button
                    	    	variant="danger"
                    		    :disabled="!deleteModal.isVerified"
                    		    @click="confirmDeletePart"
                    		>
	    						<i class="fa fa-trash mr-2"></i>
		    					Delete
			    			</b-button>
            	    	</div>
        		    </div>
        		    <div v-else class="text-center">
					    <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i><br>
            		    <div class="text-danger mb-5">Are you sure want to delete this part ?</div>
            		    <div class="d-flex justify-content-between align-items-center">
					    	<button variant="light" class="btn-action text-muted" @click="closeDeleteModal">Cancel</button>
                		    <b-button variant="danger" @click="confirmDeletePart">
							    <i class="fa fa-trash mr-2"></i>
    							Delete
	    					</b-button>
                		</div>
        	    	</div>
    		    </b-card>
		    </b-modal>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
    import PurchaseOrderFactureItemModal from '@/components/modals/purchase_order_facture_item';

	export default {
		name: 'ViewBranch',
		components: {
			ResponseAlert,
            PurchaseOrderFactureItemModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
                    role: "",
                    role_id: null,
                    branch_id: null,
				},
                selectedYear: 2024,
				models: {},
                deleteModal: {
					partId: null,
					inventoryExists: false,
					password: '',
					verifying: false,
					isVerified: false,
					verifyError: '',
				},
                stockBranches: [],
                stockLoading: false,
			}
		},
		created() {
			let _ = this
			_.getById();
            _.getUser();
		},
		methods: {
            submitYear(){
                this.getById();
            },
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.part}/${_.$route.params.id}?year=${_.selectedYear}`)
			// 			.then(res => {
			// 				const { data } = res.data;
			// 				_.models = data;
			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
            async getById() {
                const _ = this;
                if (_.$route.params.id) {
                    _.stockLoading = true;
                    const res = await _.$axios.get(`${api.part}/${_.$route.params.id}?year=${_.selectedYear}`);
                    _.models = res.data.data;
                    try {
                        const stockRes = await _.$axios.get(`${api.part}/${_.$route.params.id}/stock-by-branch`);
                        _.stockBranches = stockRes.data.data;
                    } catch (e) {
                        _.stockBranches = [];
                    }
                    _.stockLoading = false;
                }
            },
            // destroy() {
			// 	const _ = this;
			// 	_.$dialog.confirm(
            //         `
            //             <div class="delete-dialog-custom text-center">
            //                 <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
            //                 <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this part ?</div>
            //             </div>
            //         `,
            //         {
            //             okText: '<i class="fa fa-trash"></i> Delete',
            //             okClass: 'btn btn-danger btn-delete-dialog',
            //             cancelText: 'Keep Part',
            //             html: true
            //         })
			// 		.then(() => {
			// 			_.$axios.delete(`${api.part}/${_.models.id}`)
			// 			.then(res => {
			// 				_.$refs.response.setResponse(res.data.message, 'success');
			// 				_.$router.push({
			// 					name: _.config.uri
			// 				})
			// 			})
			// 		}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			// },
            async destroy(id) {
                // Ambil data part dari models
                const part = this.models;
                if (part && part.stock !== 0) {
                    this.$bvToast.toast('Stock is still available. Data cannot be deleted.', {
                        title: 'Delete Failed',
                        variant: 'danger',
                        solid: true,
                        autoHideDelay: 4000
                    });
                    return;
                }
                // Cek dulu ke backend apakah part pernah dipakai di inventory
                const res = await this.$axios.post(`${api.part}/check-inventory`, { part_id: id });
                this.deleteModal.partId = id;
                this.deleteModal.inventoryExists = res.data.exists;
                this.deleteModal.password = '';
                this.deleteModal.isVerified = false;
                this.deleteModal.verifyError = '';
                this.$bvModal.show('deleteConfirmModal');
            },
			closeDeleteModal() {
				this.deleteModal.partId = null;
				this.deleteModal.inventoryExists = false;
				this.deleteModal.password = '';
				this.deleteModal.isVerified = false;
				this.deleteModal.verifyError = '';
				this.$bvModal.hide('deleteConfirmModal');
			},
			async verifyDeletePassword() {
				this.deleteModal.verifying = true;
				this.deleteModal.verifyError = '';
				try {
					// Ganti branch_id sesuai kebutuhan, misal dari cookies atau user
					const branchId = this.$cookies.get('branchId');
					const res = await this.$axios.post('branch/verify-password', {
						branch_id: branchId,
						password: this.deleteModal.password,
					});
					if (res.data && res.data.success) {
						this.deleteModal.isVerified = true;
						this.deleteModal.verifyError = '';
					} else {
						this.deleteModal.isVerified = false;
						this.deleteModal.verifyError = res.data.message || 'Please contact management';
					}
				} catch (e) {
					this.deleteModal.isVerified = false;
					this.deleteModal.verifyError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
				}
				this.deleteModal.verifying = false;
			},
			async confirmDeletePart() {
				const _ = this;
				_.$axios.delete(`${api.part}/${_.deleteModal.partId}`)
					.then(res => {
						_.$refs.response.setResponse(res.data.message, 'success');
						_.get();
						_.closeDeleteModal();
					})
					.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
            openPriceHistory(){
				const _ = this;
				_.$refs.po_facture_item.show(_.$route.params.id);
			},
            getUser() {
				const _ = this;
				_.$axios.get('/auth/me')
				.then(res => {
					const { data } = res.data;
					_.config.role = data.role.name;
                    _.config.role_id = data.role.id; //tambahan untuk akses role_id
                    _.config.branch_id = data.branch_id;
				});
			},
		}
	}
</script>