<template>
    <b-modal id="WalletList" size="l" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Wallet</h5>
                <b-row class="mb-3">
                    <b-col md="12">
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
                                            <td>
                                                {{ row.name || "-" }}
                                                <template v-if="row.type === 'cashless'">
                                                    <br> {{row.bank_name}} {{row.account_number}} a/n {{row.account_name}}
                                                </template>
                                            </td>
                                            <td align="right">
                                                <a href="javascript:void(0)" @click="choose(row)" title="Edit"
                                                    class="badge badge-success mr-2">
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
        name: 'WalletModal',
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.wallet,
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
						title: "Data",
					}, {
						title: "Action",
					}],
				},
                vars: {
                    page: "list",
                    target: "",
                    selected_id: 0,
                },
                models: {}
            }
        },
        methods: {
            show(target) {
                const _ = this;
                _.vars.target = target;
                _.vars.page = 'list';
                _.$bvModal.show('WalletList');
                _.get();
            },
            hide() {
                this.$bvModal.hide('WalletList');
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            choose(row){
                this.$emit('selectWallet', this.vars.target, row);
                this.hide();
            }
        },
    }
</script>