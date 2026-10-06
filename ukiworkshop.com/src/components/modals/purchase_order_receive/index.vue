<template>
    <b-modal id="PurchaseOrderReceiveModal" size="lg" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Purchase Order Receive</h5>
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
                                            <td><b>{{row.no}}</b></td>
                                            <td>
                                                <template v-if="row.items && row.items.length">
                                                    <span v-for="(item, idx) in row.items" :key="idx" v-if="item.delivery_no">
                                                        <span v-if="idx > 0">, </span>
                                                        <span>{{ item.delivery_no }}</span>
                                                    </span>
                                                </template>
                                                <template v-else>-</template>
                                            </td>
                                            <td>{{row.date | formatDate}}</td>
                                            <td align="center">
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
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    export default {
        name: 'PurchaseOrderReceiveModal',
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.po_receive,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
                        purchase_order_id: "",
                        status: "",
                        key: "",
					},
                    headers: [
                        { title: "No" },
                        { title: "Delivery No" },
                        { title: "Date" },
                        { title: "Action" }
					],
				},
                vars: {
                    page: "list",
                    selected_id: 0,
                },
                masters: {
                    
                },
            }
        },
        created() {
            
        },
        methods: {
            show(options) {
                const _ = this;
                _.vars.page = 'list';
                _.$bvModal.show('PurchaseOrderReceiveModal');
                _.config.search.status = options.status;
                _.config.search.purchase_order_id = options.purchase_order_id;
                _.get();
            },
            hide() {
                this.$bvModal.hide('PurchaseOrderReceiveModal');
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            choose(row){
                this.$emit('selectPurchaseOrderReceive', row);
                this.hide();
            }
        },
    }
</script>