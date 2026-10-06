<template>
    <div>
        <b-modal id="SalesOrderFactureItemModal" size="xl" hide-footer hide-header>
            <template>
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-3">Sparepart's Price History</h5>
                    <b-row class="mb-3">
                        <b-col md="4">
                            <div class="input-group">
                                <input
                                    type="text"
                                    placeholder="Search customer name..."
                                    v-model="config.search.customer"
                                    v-on:keyup.enter="searchCustomer"
                                    class="form-control form-control-sm"
                                />
                                <div class="input-group-prepend">
                                    <div class="input-group-text" v-on:click="searchCustomer">
                                        <i class="fa fa-search"></i>
                                    </div>
                                </div>
                            </div>
                        </b-col>
                    </b-row>
                    <b-row class="mb-3">
                        <b-col sm="12">
                            <div class="table-responsive my-4">
                                <table class="table b-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <!-- <th>Sales No</th> -->
                                            <th>Facture No</th>
                                            <th>Type</th>
                                            <th>Customer</th>
                                            <th class="text-right">Sell Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="config.total_data">
                                            <tr v-for="(row, key) in config.rows" :key="key">
                                                <td>{{row.created_at | formatDate}}</td>
                                                <!-- <td>{{row.so_facture.sales_order.sales_number}}</td> -->
                                                <td>
                                                    <button class="btn btn-link p-0" @click="showFacture(row)">
                                                        <strong>{{ row.so_facture.no }}</strong>
                                                    </button>
                                                </td>
                                                <td>{{row.so_facture.sales_order.customer_detail.customer_type.code}} | {{row.so_facture.sales_order.customer_detail.customer_type.name}}</td>
                                                <td>{{row.so_facture.customer_detail.name}}</td>
                                                <td align="right">{{row.price | currency}}</td>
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
        <b-modal id="FactureDetailModal" size="xl" hide-footer hide-header v-model="showFactureModal">
            <h5 class="my-4 form-subtitle">Sales Order Facture</h5>
            <iframe v-if="factureLink" :src="factureLink" width="100%" height="700" frameBorder="0"></iframe>
            <b-modal-footer>
                <b-button variant="secondary" @click="showFactureModal = false">Close</b-button>
            </b-modal-footer>
        </b-modal>
    </div>
</template>
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    export default {
        name: 'PurchaseOrderFactureItemModal',
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.sales_order_facture + '/items',
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
                        part_id: '',
                        customer: '',
					},
                    headers: [{
                            title: "Date",
                        }, {
                        //     title: "Sales No",
                        // }, {
                             title: "Facture No",
                        }, {
                             title: "Type",
                        }, {
                            title: "Customer",
                        }, {
                            title: "Sell Price",
                        }, 
					],
				},
                vars: {
                    
                },
                masters: {
                    
                },
                showFactureModal: false,
                factureLink: '',
            }
        },
        created() {
            
        },
        methods: {
            // show(part_id) {
            //     const _ = this;
            //     _.$bvModal.show('SalesOrderFactureItemModal');
            //     _.config.search.part_id = part_id;
            //     _.get();
            // },
            show(part_id, customerName = '') {
                this.$bvModal.show('SalesOrderFactureItemModal');
                this.config.page = 1;
                this.config.search.part_id = part_id;
                this.config.search.customer = customerName || '';
                this.get();
            },
            hide() {
                this.$bvModal.hide('SalesOrderFactureItemModal');
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            searchCustomer() {
                this.config.page = 1;
                this.get();
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            showFacture(row) {
                // Ganti sesuai route detail facture kamu
                this.factureLink = `${process.env.VUE_APP_URL}/#/sales-order-facture/view/${row.sales_order_facture_id}?format=lite`;
                this.showFactureModal = true;
            },
        },
    }
</script>