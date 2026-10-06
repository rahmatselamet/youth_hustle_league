<template>
    <b-modal id="HistoryPartReceivedModal" size="xl" hide-footer hide-header>
        <b-card class="position-relative">
            <i class="fa fa-close btn-close-modal" @click="hide"></i>
            <h5 class="mb-3">History Received</h5>
            <b-row class="mb-3">
                <b-col sm="12">
                    <div class="table-responsive my-4">
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>PO Receive No</th>
                                    <th class="text-right">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="config.total_data">
                                    <tr v-for="(row, key) in config.rows" :key="key">
                                        <td>{{ row.receive_date | formatDate }}</td>
                                        <td>
                                            <button class="btn btn-link p-0" @click="showReceive(row)">
                                                <strong>{{ row.receive_no }}</strong>
                                            </button>
                                        </td>
                                        <td align="right">{{ row.qty }}</td>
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
        <!-- Modal untuk detail receive -->
        <b-modal id="ReceiveDetailModal" size="xl" hide-footer hide-header v-model="showReceiveModal">
            <h5 class="my-4 form-subtitle">PO Receive Detail</h5>
            <iframe v-if="receiveLink" :src="receiveLink" width="100%" height="700" frameBorder="0"></iframe>
            <b-modal-footer>
                <b-button variant="secondary" @click="showReceiveModal = false">Close</b-button>
            </b-modal-footer>
        </b-modal>
    </b-modal>
</template>
<script>
import api from '@/utils/api.js';
import table from '@/utils/table.js';
export default {
    name: 'HistoryPartReceivedModal',
    data() {
        return {
            config: {
                api: api.report + '/purchase-order/received-history',
                rows: [],
                total_data: 0,
                total_page: 0,
                per_page: 10,
                page: 1,
                orderby: "receive_date",
                sort: "desc",
                search: {
                    part_id: '',
                    purchase_order_id: '',
                },
                headers: [
                    { title: "Date" },
                    { title: "PO Receive No" },
                    { title: "Qty" }
                ],
            },
            showReceiveModal: false,
            receiveLink: '',
        }
    },
    methods: {
        show(part_id, purchase_order_id) {
            this.config.search.part_id = part_id;
            this.config.search.purchase_order_id = purchase_order_id;
            this.$bvModal.show('HistoryPartReceivedModal');
            this.get();
        },
        hide() {
            this.$bvModal.hide('HistoryPartReceivedModal');
        },
        get() {
            table.get(this.config)
        },
        gotoPage(page) {
            table.gotoPage(this.config, page);
        },
        showReceive(row) {
            // Ganti sesuai route detail receive kamu
            this.receiveLink = `${process.env.VUE_APP_URL}/#/purchase-order-receive/view/${row.purchase_order_receive_id}?format=lite`;
            this.showReceiveModal = true;
        },
    },
}
</script>