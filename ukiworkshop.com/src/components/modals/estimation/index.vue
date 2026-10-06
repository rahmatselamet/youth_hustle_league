<template>
    <b-modal id="EstimationModal" size="xl" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Master Estimation</h5>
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
                    <b-col sm="12">
                        <div class="table-responsive my-4">
                            <table class="table b-table table-striped">
                                <tbody>
                                    <template v-if="config.total_data">
                                        <tr v-for="(row, key) in config.rows" :key="key">
                                            <td align="center" class="p-0" width="10%">
                                                <div :class="getStatusColor(row)"></div>
                                            </td>
                                            <td  width="70%">{{row.name}}</td>
                                            <td align="center">
                                                <a href="javascript:void(0)" @click="view(row)" title="View"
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
         <template v-if="vars.page === 'view'">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">View Estimation</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Name">
                                {{ models.name }}
                            </b-form-group>
                            <b-form-group label="Models">
                               <p v-for="(v,k) in models.models" :key="k">
                                    <template v-if="v.model_detail">
                                        {{v.model_detail.brand ? v.model_detail.brand.name : ''}} {{v.model_detail.type ? v.model_detail.type.name : ''}} {{v.model_detail.model}} {{v.model_detail.engine_name}}{{v.model_detail.cc}} CC {{v.model_detail.cylinder}} CYL {{v.model_detail.year}} - {{v.model_detail.year_end}} 
                                    </template>
                                </p>
                            </b-form-group>
                            <b-form-group label="Service" class="mb-3">
                               <template v-for="(v,k) in models.services">
                                    <div class="form-group-border" :key="k">
                                        <div class="my-1 cursor-pointer">
                                            <p class="m-0 fw-700">{{v.service.service_name}}</p>
                                            <template v-if="v.service.id">
                                                Time Service: <b>{{v.service.service_time}} Hours</b><br>
                                                Price: <b>{{v.service.price | currency}}</b>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </b-form-group>
                            <b-form-group label="Part">
                               <table class="table">
                                    <thead>
                                        <tr>
                                            <th width="35%">Part Detail</th>
                                            <th class="text-right" width="15%">Qty</th>
                                            <th class="text-right" width="15%">Price</th>
                                            <th class="text-right" width="15%">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="models.parts.length > 0">
                                            <tr v-for="(v,k) in models.parts" :key="k">
                                                <td>
                                                    <div class="form-group-border">
                                                        <div class="my-1 cursor-pointer" @click="$refs.part.show(k, masters.modelIds)">
                                                            <p class="m-0 fw-700">{{v.part.barcode}}</p>
                                                            <p class="m-0">{{v.part.part_name}}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td align="right">
                                                    {{v.qty}}
                                                </td>
                                                <td align="right">
                                                    <template v-if="v.part">
                                                        {{v.part.price | currency}}
                                                    </template>
                                                </td>
                                                <td align="right">
                                                    <template v-if="v.part">
                                                        {{(v.qty * v.part.price) | currency}}
                                                    </template>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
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
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    import _ from 'lodash'; // tambahan untuk optimasi
    export default {
        name: 'EstimationModal',
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.estimation,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
                        key: "",
					},
					headers: [{
						title: "Status",
					},{
						title: "Name",
					}, {
						title: "Action",
					}],
                    model_id: ""
				},
                vars: {
                    page: "list",
                    selected_id: 0,
                },
                masters: {
                    
                },
                models: {}
            }
        },
        created() {
            // Inisialisasi debounce method
            this.debouncedGet = _.debounce(this.getEstimation, 400); // tambahan optimasi, sebelumya tidak ada
        },
        methods: {
            show(model_id = '') {
                const _ = this;
                _.vars.page = 'list';
                _.$bvModal.show('EstimationModal');
                _.config.model_id = model_id;
                _.get();
            },
            hide() {
                this.$bvModal.hide('EstimationModal');
            },
            // Method asli untuk request data estimation. ini tambahan untuk optimasi, sebelumnya tidak ada
            getEstimation() {
                const _ = this;
                _.config.search.model_id = _.config.model_id;
                table.get(_.config)
            },
            get() {
                this.debouncedGet(); // perubahan untuk optimasi. sebelumnya tidak ada
            },
            // get() {
            //     const _ = this;
            //     _.config.search.model_id = _.config.model_id;
            //     table.get(_.config)
            // },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            async choose(row){
                // Ambil detail estimation by id
                const res = await this.$axios.get(`/estimation/${row.id}`);
                const detail = res.data.data;
                this.$emit('selectEstimation', detail);
                this.hide();
            },
            getStatusColor(part){
                let model_id = this.config.model_id;
                let check_model = false;
                if(!part.models.length){
                    check_model = true;
                } else {
                    part.models.forEach( v => {
                        if(v.model_id == model_id){
                            check_model = true;
                        }
                    });
                }

                let color = 'circle grey';
                if(check_model){
                    color = 'circle green';
                }
                return color;
            },
            // view(row){
            //     const _ = this;
            //     _.vars.page = 'view';
            //     _.models = row;
            // },
            view(row) {
                const _ = this;
                _.$axios.get(`/estimation/${row.id}`).then(res => {
                    _.models = res.data.data;
                    _.vars.page = 'view';
                });
            },
        },
    }
</script>