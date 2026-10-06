<template>
    <div>
        <b-modal id="HistoryPartFactureModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">History Facture</h5>
                <b-row class="mb-3">
                    <b-col sm="12">
                        <div class="table-responsive my-4">
                            <table class="table b-table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>PO Facture No</th>
                                        <th>Qty</th>
                                        <th>Price Buy</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="config.total_data">
                                        <tr v-for="(row, key) in config.rows" :key="key">
                                            <td>{{ row.facture_date | formatDate }}</td>
                                            <td>
                                              <button class="btn btn-link p-0" @click="showFacture(row)">
                                                <strong>{{ row.facture_no }}</strong>
                                              </button>
                                            </td>
                                            <td>{{ row.qty }}</td>
                                            <td>{{row.price | currency}}</td>
                                            <td align="right">{{row.total | currency}}</td>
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
        </b-modal>

        <b-modal id="FactureDetailModal" size="xl" hide-footer hide-header v-model="showFactureModal">
            <h5 class="my-4 form-subtitle">Facture Detail</h5>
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
    name: 'HistoryPartFactureModal',
    data() {
        return {
            config: {
                api: api.report + '/purchase-order/facture-history',
                rows: [],
                total_data: 0,
                total_page: 0,
                per_page: 10,
                page: 1,
                orderby: "facture_date",
                sort: "desc",
                search: {
                    part_id: '',
                    purchase_order_id: '',
                },
                headers: [
                    { title: "Date" },
                    { title: "PO Facture No" },
                    { title: "Qty" },
                    { title: "Price Buy" },
                    { title: "Total" }
                ],
            },
            showFactureModal: false,
            factureLink: '',
        }
    },
    methods: {
        show(part_id, purchase_order_id) {
            this.config.search.part_id = part_id;
            this.config.search.purchase_order_id = purchase_order_id;
            this.get();
            this.$bvModal.show('HistoryPartFactureModal');
        },
        hide() {
            this.$bvModal.hide('HistoryPartFactureModal');
        },
        get() {
            table.get(this.config)
        },
        gotoPage(page) {
            table.gotoPage(this.config, page);
        },
        showFacture(row) {
            // Ganti sesuai route detail facture kamu
            this.factureLink = `${process.env.VUE_APP_URL}/#/purchase-order-facture/view/${row.purchase_order_facture_id}?format=lite`;
            this.showFactureModal = true;
        },
    },
}
</script>