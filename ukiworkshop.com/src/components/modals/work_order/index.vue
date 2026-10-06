<template>
    <b-modal id="WorkOrderList" size="l" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Work Order</h5>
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
                                            <td>
                                                {{row.no}} <br>
                                                {{row.type}} <br>
                                                {{row.status_display}}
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
    import ResponseAlert from '@/components/response_alert';
    export default {
        name: 'WorkOrderModal',
        components: {
            ResponseAlert,
        },
        data() {
            return {
                config: {
					uri: this.$route.meta.permission.link,
					api: api.wo,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						key: "",
					},
					headers: [{
						title: "Data Work Order",
						value: false,
						align: "text-left",
						width: "85%",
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
                models: {}
            }
        },
        methods: {
            show(target,status='sss') {
                const _ = this;
                _.vars.target = target;
                _.vars.page = 'list';
                _.config.status_charge_part = status;
                _.$bvModal.show('WorkOrderList');
                _.get();
            },
            hide() {
                this.$bvModal.hide('WorkOrderList');
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            choose(row){
                this.$emit('selectWorkOrder', this.vars.target, row);
                this.hide();
            }
        },
    }
</script>