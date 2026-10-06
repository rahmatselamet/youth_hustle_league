<template>
    <b-modal id="PartList" size="lg" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Part</h5>
                <b-row class="mb-3">
                    <b-col md="6">
                        <div class="input-group">
                            <input type="text" placeholder="Search..." v-model="config.search.key"
                                v-on:keyup.enter="get()" class="form-control" />
                            <div class="input-group-prepend">
                                <div class="input-group-text" v-on:click="get()">
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </b-col>
                    <b-col md="6">
                        <select v-model="config.search.brand_id" class="form-control" @change="getModels">
							<option value="">All Brand</option>
							<option v-for="(v,i) in masters.brands" :value="v.id" :key="i">
								{{v.name}}
							</option>
						</select>
                    </b-col>
                    <b-col md="12" class="mt-3">
                        <b-form-group v-if="config.search.brand_id">
							<multiselect v-model="config.search.model" 
									:options="masters.models" 
									:preserve-search="true" 
									placeholder="All Model" 
									label="model" 
									track-by="key" 
									:custom-label="customLabel" 
									:show-labels="false"
									@input="modelChanged">
								<template #option="{ option }">
									<div>
										{{option.brand ? option.brand.name : ''}} {{option.type ? option.type.name : ''}} {{option.model}} {{option.engine_name}} {{option.cc}} CC {{option.cylinder}} CYL {{option.year}} - {{option.year_end}}
									</div>
								</template>
							</multiselect>
						</b-form-group>
                    </b-col>
                    <b-col sm="12">
                        <div class="table-responsive my-4">
                            <table class="table b-table table-striped">
                                <tbody>
                                    <template v-if="config.total_data">
                                        <template v-for="(row, key) in config.rows">
                                            <tr :key="key">
                                                <td align="center" class="p-0">
                                                    <div v-if="config.model_id" :class="getStatusColor(row)"></div>
                                                </td>
                                                <td>
                                                    <b>{{row.barcode}}</b> <br>
                                                    Name : {{row.part_name}}<br>
                                                    <div v-if="row.unique_parts && row.unique_parts.length && row.unique_parts[0].other_name"
                                                        style="font-size:10px;color:#888;">
                                                        {{ row.unique_parts[0].other_name }}
                                                    </div>
                                                    Sell Price : {{row.price | currency}}
                                                    <a href="javascript:void(0)" @click="openPriceHistory(row.id)"
                                                        class="ml-2 text-success" title="price history">
                                                        <i class="fa fa-tags"></i>
                                                        <small class="ml-1">History</small>
                                                    </a><br>
                                                    <template v-if="config.show_all_price">
                                                        Base Price : {{row.hpp | currency}} <br>
                                                        Partshop Price : {{row.price_partshop | currency}} <br>
                                                        Workshop Price : {{row.price_workshop | currency}} <br>
                                                    </template>
                                                    Stock : {{row.stock | decimalCurrency}} <br>
                                                    <small v-if="config.show_all_price" class="text-danger m-0" style="font-size: 12px;">Min Stock : {{row.minimum_stock | decimalCurrency}}</small>
                                                    <div v-if="fromPurchaseOrder && isRecommended(row)" class="mt-2" style="font-size: 10px;">
                                                        <i class="fa fa-check-circle text-success"></i>
                                                        <span class="ml-1 text-danger" style="font-size: 12px;">This part is recommended to be ordered</span><br>
                                                        <span class="ml-3 text-muted">Moving analysis : {{ row.moving_analysis }}</span><br>
                                                        <span class="ml-3 text-muted">Max Stock : {{row.maximum_stock | decimalCurrency}} | Reorder Point : {{ row.reorder_point }}</span><br>
                                                        <span class="ml-3 text-muted">Qty : {{ row.abc_quantity }} | Revenue : {{ row.abc_revenue }}</span><br>
                                                    </div>
                                                </td>
                                                <td align="right" width="150">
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
        <template v-if="vars.page === 'view'">
            
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">Sparepart <span class="badge badge-primary">{{models.barcode}}</span></h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Part Name">
                                {{ models.part_name }}
                            </b-form-group>
                            <b-form-group label="Division">
                                {{ models.division ? models.division.name : "-" }}
                            </b-form-group>
                            <b-form-group label="Sub Division">
                                {{ models.sub_division ? models.sub_division.name : "-" }}
                            </b-form-group>
                            <b-form-group label="Grade">
                                {{ models.grade }}
                            </b-form-group>
                            <b-form-group label="Base Price">
                                {{ models.hpp | currency }}
                            </b-form-group>
                            <b-form-group label="Sell Price">
                                {{ models.price | currency }}
                            </b-form-group>
                            <b-form-group label="Partshop Price">
                                {{ models.price_partshop | currency }}
                            </b-form-group>
                            <b-form-group label="Workshop Price">
                                {{ models.price_workshop | currency }}
                            </b-form-group>
                            <h5 class="my-4 form-subtitle">Tracking Stock and Discount</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <b-form-group label="Minimal Stock">
                                       {{models.minimum_stock | currency}}
                                    </b-form-group>
                                </div>
                                <div class="col-md-6">
                                    <b-form-group label="Max Stock">
                                        {{models.maximum_stock | currency}}
                                    </b-form-group>
                                </div>
                                <div class="col-md-6">
                                    
                                    <b-form-group label="On Hand">
                                        {{models.stock | currency}}
                                    </b-form-group>
                                </div>
                                <div class="col-md-6">
                                    
                                    <b-form-group label="Max Discount">
                                        {{models.maximum_discount | currency}}
                                    </b-form-group>
                                </div>
                            </div>
                            <h5 class="my-4 form-subtitle">Brand and Model</h5>
                            <div v-for="(v,k) in models.models" :key="k">
                                <div class="form-group row mb-1">
                                    <label class="col-md-2 col-form-label">Model {{k + 1}}</label>
                                    <div class="col-md-10">
                                        {{v.brand ? v.brand.name : ''}} {{v.model_detail.type ? v.model_detail.type.name : ''}} {{v.model_detail.model}} {{v.model_detail.engine_name}} {{v.model_detail.cc}} CC {{v.model_detail.cylinder}} CYL {{v.model_detail.year}} - {{v.model_detail.year_end}}
                                    </div>
                                </div>
                            </div>
                            <h5 class="my-4 form-subtitle">Size Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <b-form-group label="Length (cm)">
                                       {{models.length | currency}}
                                    </b-form-group>
                                </div>
                                <div class="col-md-6">
                                    <b-form-group label="Width (cm)">
                                        {{models.width | currency}}
                                    </b-form-group>
                                </div>
                                <div class="col-md-6">
                                    
                                    <b-form-group label="Weight (Gram)">
                                        {{models.weight | currency}}
                                    </b-form-group>
                                </div>
                                <div class="col-md-6">
                                    
                                    <b-form-group label="Unit">
                                        {{models.unit || '-'}}
                                    </b-form-group>
                                </div>
                            </div>
                            <h5 class="my-4 form-subtitle">Location Information</h5>
                            <b-form-group label="Location 1">
                                {{models.location1 || "-"}}
                            </b-form-group>
                            <b-form-group label="Location 2">
                               {{models.location2 || "-"}}
                            </b-form-group>

                            <h5 class="my-4 form-subtitle">Other Information</h5>
                            <b-form-group label="Type Order">
                                {{models.type_order || "-"}}
                            </b-form-group>
                            <b-form-group label="Remark">
                               {{models.remark || "-"}}
                            </b-form-group>
                            <b-form-group label="Cheaper">
                               {{models.cheaper || "-"}}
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
                            <div>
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
<style>
.circle{
    width: 35px;
    height: 35px;
    border-radius: 50px;
}
.circle.green{
    background: #05ae3a;
}
.circle.yellow{
    background: #e8e003;
}
.circle.grey{
    background: #aeaeae;
}
.multiselect{
    padding:0;
}
</style>
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
	import { getUrlOfFile, sellPriceFormat } from '@/utils/helpers.js';
	import Multiselect from 'vue-multiselect';

    export default {
        name: 'PartModal',
        components: {
            Multiselect
        },
        props: {
            fromPurchaseOrder: {
                type: Boolean,
                default: false
            },
            fromWarrantyClaim: {
                type: Boolean,
                default: false
            }
        },
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.part,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						key: "",
                        brand_id: "",
						model: "",
						model_id: "",
					},
					headers: [{
						title: "Status",
					},{
						title: "Data Part",
					}, {
						title: "Action",
					}],
                    model_id: '',
                    show_all_price: true
				},
                vars: {
                    page: "list",
                    target: "",
                    photo: "",
                    selected_id: 0,
                    selectedPartIds: [],
                },
                masters: {
                    brands: [],
					models: [],
                },
                models: {
                    models: []
                }
            }
        },
        created() {
            // Set branch_id dari cookie saat komponen dibuat
            this.config.search.branch_id = this.$cookies.get('branchId');
        },
        methods: {
            show(
                target,
                model_id = '',
                brand_id = '',
                show_all_price = true,
                defaultSearch = '',
                isFromUniquePart = false,
                selectedPartIds = [],
                fromPurchaseOrder = false,
                allowedPartIds = [],
                extraSearch = {}
            ) {
                const _ = this;
                _.config.search.branch_id = this.$cookies.get('branchId');
                _.vars.target = target;
                _.vars.page = 'list';
                _.$bvModal.show('PartList');
                _.config.model_id = model_id;
                _.config.show_all_price = show_all_price;
                _.vars.isFromUniquePart = isFromUniquePart; // dari unique part
                _.vars.selectedPartIds = selectedPartIds || [];
                _.vars.allowedPartIds = allowedPartIds || [];
                this.fromPurchaseOrder = fromPurchaseOrder;

                // Set default search jika ada
                if (defaultSearch) {
                    _.config.search.key = defaultSearch;
                } else {
                    _.config.search.key = '';
                }

                if (extraSearch && typeof extraSearch === 'object') {
                    Object.assign(_.config.search, extraSearch);
                }

                // Selalu ambil list brand
                _.getBrands();

                if (brand_id) {
                    _.config.search.brand_id = brand_id;
                    // Ambil list model sesuai brand
                    _.$axios.get('model', {
                        params: {
                            per_page: "All",
                            brand_id: brand_id
                        }
                    }).then(res => {
                        const { data } = res.data;
                        _.masters.models = data;
                        // Set default model jika model_id ada
                        if (model_id) {
                            const foundModel = data.find(m => m.id == model_id);
                            if (foundModel) {
                                _.config.search.model = foundModel;
                                _.config.search.model_id = foundModel.id;
                            }
                        }
                        _.get();
                    });
                } else {
                    _.get();
                }
            },
            hide() {
                this.$bvModal.hide('PartList');
            },
            view(row){
                const _ = this;
                _.vars.page = 'view';
                _.models = row;
            },
            // get() {
            //     const _ = this;
            //     table.get(_.config)
            // },
            get() {
                const _ = this;
                // Tambahkan allowed_part_ids ke search jika ada
                if (_.vars.allowedPartIds && _.vars.allowedPartIds.length) {
                    _.config.search.allowed_part_ids = _.vars.allowedPartIds;
                } else {
                    delete _.config.search.allowed_part_ids;
                }
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            getStatusColor(part){
                let model_id = this.config.model_id;
                let check_model = false;
                let check_stock = false;
                part.models.forEach( v => {
                    if(Array.isArray(model_id)){
                        if(model_id.includes(v.model_id)){
                            check_model = true;
                        }
                        } else {
                        if(v.model_id == model_id){
                            check_model = true;
                        }
                    }
                });
                if(part.stock > 0){
                    check_stock = true;
                }

                let color = 'circle grey';
                if(check_model && check_stock){
                    color = 'circle green';
                } else if(check_model && !check_stock){
                    color = 'circle yellow';
                }
                return color;
            },
            getById() {
				const _ = this;
				if (_.vars.selected_id) {
					_.$axios.get(`${api.part}/${_.vars.selected_id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
                                _.vars.photo = data.photo
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
            getUrlOfFile(file) {
				return getUrlOfFile(file);
			},
            async choose(row) {
                const _ = this;

                // Khusus warranty claim: tidak boleh pilih part stock 0
                if (_.fromWarrantyClaim && Number(row.stock) === 0) {
                    _.$bvToast.toast(`Part "${row.part_name}" stock is 0 and cannot be selected.`, {
                        title: 'Warning',
                        variant: 'danger',
                        solid: true,
                        autoHideDelay: 4000
                    });
                    return;
                }

                // Cek duplikasi part
                if (_.vars.selectedPartIds && _.vars.selectedPartIds.includes(row.id)) {
                    _.$bvToast.toast(`Part "${row.part_name}" | ${row.code} has been selected.`, {
                        title: 'Warning',
                        variant: 'danger',
                        solid: true,
                        autoHideDelay: 4000
                    });
                    return;
                }

                // Hanya validasi jika dari unique_part (flag isFromUniquePart)
                if (_.vars.isFromUniquePart) {
                    // 1. Cek apakah sudah ada di unique_parts
                    try {
                        const resUnique = await _.$axios.get(`${api.unique_part}/by-part/${row.id}`);
                        if (resUnique.data && resUnique.data.success && resUnique.data.data) {
                            _.$bvToast.toast("This part is already registered as a Unique Part.", {
                                title: 'Warning',
                                variant: 'danger',
                                solid: true,
                                autoHideDelay: 4000
                            });
                            return;
                        }
                    } catch (e) {
                        // Jika error 404, berarti belum ada, lanjut cek inventory
                    }
                    // 2. Cek apakah sudah pernah dipakai di inventory
                    try {
                        const resInventory = await _.$axios.post(`${api.part}/check-inventory`, { part_id: row.id });
                        if (resInventory.data.exists) {
                            _.$bvToast.toast("This part can't be changed because it already has a history.", {
                                title: 'Warning',
                                variant: 'danger',
                                solid: true,
                                autoHideDelay: 4000
                            });
                            return;
                        }
                    } catch (e) {
                        // Optional: handle error
                    }
                    // Jika lolos semua, lanjutkan proses select
                    _.$emit('selectPart', _.vars.target, row);
                    _.hide();
                } else {
                    // Untuk menu lain, langsung pilih
                    _.$emit('selectPart', _.vars.target, row);
                    _.hide();
                }
            },
            openPriceHistory(part_id){
                this.$emit('openPriceHistory',part_id);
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
					_.masters.brands = data;
				});
			},
			getModels(){
				const _ = this;
				_.config.search.model = "";
				_.config.search.model_id = "";
				_.$axios.get('model',{
					params: {
						per_page: "All",
						brand_id: _.config.search.brand_id
					}
				})
				.then(res => {
					const { data } = res.data;
					_.masters.models = data;
				});
				_.get();
			},
			customLabel ({brand, type, model, engine_name, cc, cylinder, year, year_end}) {
				return ( brand ? brand.name : '') + ' ' + (type ? type.name : '') +' '+ model + ' ' + engine_name +' ' + cc + ' CC ' + cylinder + ' CYL ' + year + '-' + year_end;
			},
			modelChanged(){
				this.config.search.model_id = this.config.search.model ? this.config.search.model.id : "";
				this.get();
			},
            isRecommended(row) {
                // Logic sesuai backend
                const moving = (row.moving_analysis || '').toLowerCase();
                const minStock = Number(row.minimum_stock);
                const stock = Number(row.stock);
                if (moving === 'death stock') {
                    return minStock > 1 && minStock >= stock;
                } else {
                    return minStock > 0 && minStock >= stock;
                }
            },
        },
    }
</script>