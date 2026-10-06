<template>
   <b-modal id="SalesOrderModal" size="xl" hide-footer hide-header>
       <template v-if="vars.page === 'list'">
           <b-card class="position-relative">
               <i class="fa fa-close btn-close-modal" @click="hide"></i>
               <h5 class="mb-3">Sales Order</h5>
               <b-row class="mb-3">
                   <b-col md="6">
                       <div class="input-group">
                           <input type="text" placeholder="Sales Order or Customer ..." v-model="config.search.key"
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
                                                <b>{{row.sales_number}}</b>
                                                <div v-if="row.consignment" class="small text-muted">
        										    Consignment
    										    </div>
                                           </td>
                                           <td>{{row.date | formatDate}}</td>
                                           <td>
                                                <span v-if="row.customer_detail">
                                                    {{ row.customer_detail.name }}
                                                </span><br>
                                                {{ row.customer_detail.phone }}
                                            </td>
                                           <td>{{row.grand_total | currency}}</td>
                                           <td class="text-center">
                                                <b>{{ row.status_display }}</b>
                                                <div v-if="row.delivery" class="small mt-1">
        										    Shipment :
        										    <span :class="getDeliveryStatusTextClass(row.active_delivery_schedule, row.latest_delivery_schedule)">
            										    {{ getDeliveryStatusLabel(row.active_delivery_schedule, row.latest_delivery_schedule) }}
        										    </span>
    										    </div>
                                           </td>
                                           <td align="center">
                                               <a href="javascript:void(0)" @click="choose(row)" title="Edit"
                                                   class="badge badge-primary mr-2">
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
       name: 'SalesOrderModal',
       data() {
           return {
               config: {
                    uri: this.$route.meta.permission.link,
                    api: api.sales_order,
                    rows: [],
                    total_data: 0,
                    total_page: 0,
                    per_page: 10,
                    page: 1,
                    orderby: "id",
                    sort: "desc",
              search: {
                 branch_id: this.$cookies.get('branchId'),
                       status: "waiting_facture",
                 key: "",
              },
              headers: [{
						title: "No",
						value: "no",
						align: "text-left",
						width: "15%",
					}, {
						title: "Date",
						value: "date",
						align: "text-left",
						width: "15%",
					}, {
						title: "Customer",
						value: "customer_id",
						align: "text-left",
						width: "15%",
					}, {
						title: "Grand Total",
						value: "grand_total",
						align: "text-left",
						width: "15%",
					}, {
						title: "Status",
						value: false,
						class: "text-center",
						width: "15%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "10%",
					}],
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
           let _ = this
       },
       methods: {
           show() {
               const _ = this;
               _.vars.page = 'list';
               _.$bvModal.show('SalesOrderModal');
               _.get();
           },
           hide() {
               this.$bvModal.hide('SalesOrderModal');
           },
           get() {
               const _ = this;
               table.get(_.config)
           },
           gotoPage(page) {
               table.gotoPage(this.config, page);
           },
           choose(row){
               this.$emit('selectSalesOrder', row);
               this.hide();
           },
           getDeliveryStatusLabel(activeDeliverySchedule, latestDeliverySchedule) {
    			if (activeDeliverySchedule && activeDeliverySchedule.status_display) {
        			return activeDeliverySchedule.status_display;
			    }

    			if (latestDeliverySchedule && latestDeliverySchedule.status_display) {
        			return latestDeliverySchedule.status_display;
    			}

    			return 'Waiting Delivery';
			},
			getDeliveryStatusTextClass(activeDeliverySchedule, latestDeliverySchedule) {
    			const status =
        			(activeDeliverySchedule && activeDeliverySchedule.status) ||
        			(latestDeliverySchedule && latestDeliverySchedule.status) ||
        			'waiting_delivery';

    			switch ((status || '').toLowerCase()) {
        			case 'waiting_delivery':
            			return 'text-muted';
        			case 'on_delivery':
            			return 'text-tinfo';
        			case 'delivered':
            			return 'text-success';
        			case 'cancel':
            			return 'text-danger';
        			default:
            			return 'text-muted';
    			}
			},
       },
   }
</script>