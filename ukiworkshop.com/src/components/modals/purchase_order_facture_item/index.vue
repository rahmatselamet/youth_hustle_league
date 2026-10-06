<template>
  <div>
    <b-modal id="PurchaseOrderFactureItemModal" size="xl" hide-footer hide-header>
      <template>
        <b-card class="position-relative">
          <i class="fa fa-close btn-close-modal" @click="hide"></i>
          <h5 class="mb-3">Sparepart's Price History</h5>
          <div class="d-flex justify-content-end">
            <span v-if="correctionPrice" class="badge badge-info" style="font-size: 0.8rem;">
              Correction Price: {{ correctionPrice | currency }}
            </span>
          </div>
          <b-row class="mb-3">
            <b-col sm="12">
              <div class="table-responsive my-4">
                <table class="table b-table table-striped">
                  <thead>
                    <tr>
                      <th>Date</th>
                      <th>Facture Number</th>
                      <th>Supplier</th>
                      <th class="text-right">Base Price</th>
                    </tr>
                  </thead>
                  <tbody>
                    <template v-if="config.total_data">
                      <tr v-for="(row, key) in config.rows" :key="key">
                        <td>{{row.created_at | formatDate}}</td>
                        <td>
                          <button class="btn btn-link p-0" @click="showFacture(row)">
                            <strong>{{ row.po_facture.no }}</strong>
                          </button>
                        </td>
                        <td>{{row.po.supplier_detail.name}}</td>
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
      <h5 class="my-4 form-subtitle">Purchase Order Facture</h5>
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
					api: api.po_facture + '/items',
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
					},
                    headers: [{
                            title: "Date",
                        }, {
                            title: "Facture Number",
                        }, {
                            title: "Supplier",
                        }, {
                            title: "Base Price",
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
        computed: {
          correctionPrice() {
            // Ambil correction_price dari part pada baris pertama jika ada data
            if (this.config.rows.length && this.config.rows[0].part && this.config.rows[0].part.correction_price) {
              return this.config.rows[0].part.correction_price;
            }
            return null;
          }
        },
        methods: {
            show(part_id) {
                const _ = this;
                _.$bvModal.show('PurchaseOrderFactureItemModal');
                _.config.search.part_id = part_id;
                _.get();
            },
            hide() {
                this.$bvModal.hide('PurchaseOrderFactureItemModal');
            },
            get() {
                const _ = this;
                table.get(_.config)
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