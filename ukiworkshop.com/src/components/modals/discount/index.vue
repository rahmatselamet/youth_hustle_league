<template>
    <b-modal id="DiscountList" size="lg" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Discount</h5>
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
                                            <td align="center" class="p-0">
                                                <div :class="getStatusColor(row)"></div>
                                            </td>
                                            <td>
                                                {{row.name}}<br>
                                                <small v-if="row.terms_cond" class="text-muted">
                                                    <b>Terms :</b> {{row.terms_cond}}
                                                </small>
                                            </td>
                                             <td>
                                                <span v-if="row.discount_type === 'nominal'">
                                                    <i class="fa fa-money"></i>
                                                </span>
                                                {{ row.value | currency }}
                                                <span v-if="row.discount_type === 'percent'">
                                                    <i class="fa fa-percent"></i>
                                                </span>
                                            </td>
                                            <td align="right">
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
    </b-modal>
</template>
<style>
.circle{
    width: 20px;
    height: 20px;
    border-radius: 50px;
    display: inline-block;
}
.circle.green{
    background: #05ae3a;
}
.circle.grey{
    background: #aeaeae;
}
</style>
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    export default {
        name: 'DiscountModal',
        props: ['customer_type_id', 'selectedServiceId', 'selectedPartId', 'selectedServiceIds'],
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.discount,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						key: "",
						type: "Part",
                        customer_type_id: this.customer_type_id,
                        active_period: true
					},
					headers: [{
                        title: "",
                        value: false,
                        align: "text-center",
                        width: "5%",
                    },{
                        title: "Name",
                        value: false,
                        align: "text-left",
                        width: "30%",
                    }, {
						title: "Value",
						value: false,
						align: "text-left",
						width: "20%",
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
                models: {},
                selectedServiceIds: [],
                selectedServiceId: null,
                selectedPartId: null,
            }
        },
        watch: {
            customer_type_id(newVal) {
                this.config.search.customer_type_id = newVal;
            },
        },
        methods: {
            show(target, condition = {}) {
                const _ = this;
                _.vars.target = target;
                _.vars.page = 'list';
                _.selectedServiceId = condition.selectedServiceId || null;
                _.selectedPartId = condition.selectedPartId || null;
                _.selectedServiceIds = condition.selectedServiceIds || [];
                _.$bvModal.show('DiscountList');
                _.config.search = {..._.config.search, ...condition};
                _.get();
            },
            hide() {
                this.$bvModal.hide('DiscountList');
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            choose(row){
                this.$emit('selectDiscount', this.vars.target, row);
                this.hide();
            },
            getStatusColor(row){
                // Untuk coupon, cek array service
                if(row.type === 'Coupon' && this.selectedServiceIds && this.selectedServiceIds.length && row.services){
                    const found = row.services.find(s => this.selectedServiceIds.includes(s.service_id));
                    return found ? 'circle green' : 'circle grey';
                }
                // Untuk service
                if(this.selectedServiceId && row.services){
                    const found = row.services.find(s => s.service_id == this.selectedServiceId);
                    return found ? 'circle green' : 'circle grey';
                }
                // Untuk part
                if(this.selectedPartId && row.parts){
                    const found = row.parts.find(p => p.part_id == this.selectedPartId);
                    return found ? 'circle green' : 'circle grey';
                }
                return 'circle grey';
            }
        },
    }
</script>