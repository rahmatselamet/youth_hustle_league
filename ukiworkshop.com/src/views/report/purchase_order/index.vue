<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{ $route.meta.label }}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-12">
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-2" label="Start Date">
									<b-form-input type="date" v-model="config.search.start_date" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="End Date">
									<b-form-input type="date" v-model="config.search.end_date" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-2" label="Part Code">
									<b-form-input type="text" v-model="config.search.part_code" @change="get">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-3" label="Part Name">
									<b-form-input type="text" v-model="config.search.part_name" @change="get">
									</b-form-input>
								</b-form-group>
							</div>
						</div>
						<div class="col-sm-12">
							<div class="d-flex align-items-end">
								<b-form-group class="col-md-3" label="Supplier">
									<b-form-select v-model="config.search.supplier_id" @change="get">
										<option :value="null" selected>Select Supplier</option>
										<option v-for="supplier in master.suppliers" :key="supplier.id"
											:value="supplier.id">
											{{ supplier.name }}
										</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Status Received">
									<b-form-select v-model="config.search.status_receive" @change="get">
										<option :value="null" selected>Select Status Received</option>
										<option value="waiting_delivery">Waiting Delivery</option>
										<option value="partially_received">Partially Received</option>
										<option value="received">Received</option>
										<option value="received_by_force">Received by Force</option>
									</b-form-select>
								</b-form-group>
								<b-form-group class="col-md-2" label="Status Payment">
									<b-form-select v-model="config.search.status_payment" @change="get">
										<option :value="null" selected>Select Status Payment</option>
										<option value="-">-</option>
										<option value="waiting_facture">Waiting Facture</option>
										<option value="waiting_payment">Waiting Payment</option>
										<option value="partial_payment">Partial Payment</option>
										<option value="paid">Paid</option>
									</b-form-select>
								</b-form-group>
								<button @click="reset" class="btn-action text-muted mb-3">
									<i class="fa fa-refresh mr-2"></i>
									Reset
								</button>
								<button @click="downloadUnreceivedParts" class="btn-action text-danger mb-3">
									<i class="fa fa-exclamation-triangle mr-1"></i>
									Unreceived Parts
								</button>
								<button @click="exportExcel" class="btn-action text-success mb-3">
									<i class="fa fa-download mr-2"></i>
									Download Excel
								</button>
							</div>
						</div>
					</b-row>
				</div>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="config.total_data">
								<tr>
									<th v-for="(row, key) in config.headers" :width="row.width" :key="key"
										:class="row.class">
										<a v-if="row.value" class="sort dark-font" v-on:click="sort(row.value)"
											href="javascript:void(0)">
											{{ row.title }}
											<i :id="row.value" class="fa fa-sort"></i>
										</a>
										<a v-else class="sort dark-font" :id="row.value" href="javascript:void(0)">
											{{ row.title }}
										</a>
									</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="config.total_data">
									<tr v-for="(row, key) in config.rows" :key="key">
										<td>{{ row.purchase_order_date | formatDate }}</td>
										<td><button @click="showPOReport(row)" class="btn btn-primary btn-sm">{{
											row.purchase_order_no }}</button></td>
										<td>{{ row.part_code || '-' }}</td>
										<td>{{ row.part_name || '-' }}</td>
										<td>
  											<div>
    											<strong>Purchase:</strong> {{ row.purchase_qty || '-' }}<br>
    											<strong>Received:</strong> {{ row.received_qty || '-' }}<br>
    											<strong>Facture:</strong> {{ row.facture_qty || '-' }}
  											</div>
										</td>
										<td class="text-center">{{ row.price_buy | currency }}</td>
										<td class="text-center">{{ row.total | currency }}</td>
										<td>{{ row.supplier || '-' }}</td>
										<td class="text-center">{{ row.price_sell | currency }}</td>
										<td><button @click="historyPartReceived(row)" class="btn btn-primary btn-sm">
											{{ row.is_done_delivery ? 'received by force' : row.status_received }}</button></td>
										<td><button @click="historyPartFacture(row)" class="btn btn-primary btn-sm">{{
											row.status_payment }}</button></td>
										<td v-if="$store.state.permission.read_checkbox" class="text-center">
											<input type="checkbox" v-model="row.is_checked" @change="changeChecked(row)"
												:disabled="!$store.state.permission.update_checkbox">
										</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td colspan="4">Total :</td>
									<td>{{ totalQty }}</td>
									<td class="text-center"> {{ totalPrice | currency }}</td>
									<td class="text-center"> {{ totalSubtotal | currency }}</td>
									<td></td>
									<td class="text-center"> {{ totalGrossProfit | currency }}</td>
									<td colspan="2"></td>
								</tr>
								<tr>
									<td colspan="4">
										Total All :
									</td>
									<td> {{ config.total_all.qty | currency }}</td>
									<td class="text-center"> {{ config.total_all.buy_price | currency }}</td>
									<td class="text-center"> {{ config.total_all.total | currency }}</td>
									<td></td>
									<td class="text-center"> {{ config.total_all.sell_price | currency }}</td>
									<td colspan="2"></td>
								</tr>
								<tr>
									<td :colspan="config.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{ config.page }} of {{ config.total_page }}</p>
										</div>
										<div class="pull-right pagination mt-25">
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

		<b-modal id="POReport" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('POReport')"></i>
			<h5 class="my-4 form-subtitle">Purchase Order Report</h5>
			<iframe v-if="po_link" :src="po_link" width="100%" height="700" frameBorder="0"></iframe>

			<!-- <b-modal-footer>
				<b-button variant="secondary" @click="closeModal">Close</b-button>
			</b-modal-footer> -->
			</b-card>
		</b-modal>
		<HistoryPartReceivedModal ref="history_part_received" />
		<HistoryPartFactureModal ref="history_part_facture" />
	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import HistoryPartReceivedModal from '@/components/modals/report/purchase_order/history_part_received';
import HistoryPartFactureModal from '@/components/modals/report/purchase_order/history_part_facture';
import moment from 'moment';
import axios from 'axios';

export default {
	name: 'ReportPurchaseOrder',
	components: {
		ResponseAlert,
		HistoryPartReceivedModal,
		HistoryPartFactureModal,
	},
	data() {
		return {
			po_link: '',
			config: {
				uri: this.$route.meta.permission.link,
				api: api.report + '/purchase-order',
				rows: [],
				total_data: 0,
				total_page: 0,
				total_all: {
					qty: 0,
        			buy_price: 0,
        			total: 0,
        			sell_price: 0	
				},
				per_page: 10,
				page: 1,
				orderby: "created_at",
				sort: "asc",
				search: {
					branch_id: this.$cookies.get('branchId'),
					start_date: moment().format('YYYY-MM-DD'),
					end_date: moment().format('YYYY-MM-DD'),
					part_code: null,
					part_name: null,
					supplier_id: null,
					status_receive: null,
					status_payment: null
				},
				headers: [{
					title: "Date",
					value: false,
					class: "text-center",
				}, {
					title: "Document Code",
					value: false,
					class: "text-left",
				}, {
					title: "Part Code",
					value: false,
					class: "text-left",
				}, {
					title: "Part Name",
					value: false,
					class: "text-left",
					width: "13%",
				}, {
					title: "Qty",
					value: false,
					class: "text-left",
					width: "7%",
				}, {
					title: "Price Buy",
					value: false,
					class: "text-center",
				}, {
					title: "Total",
					value: false,
					class: "text-center",
				}, {
					title: "Supplier",
					value: false,
					class: "text-left",
					width: "10%",
				}, {
					title: "Price Sell",
					value: false,
					class: "text-center",
				}, {
					title: "Status Received",
					value: false,
					class: "text-left",
				}, {
					title: "Status Payment",
					value: false,
					class: "text-left",
				}
				],
			},
			master: {
				suppliers: []
			},
			models: null
		}
	},
	created() {
		const _ = this;
		_.get();
		_.getSupplier();

		if (_.$store.state.permission.read_checkbox) {
			_.config.headers.push({
				title: "Checked",
				value: false,
				align: "text-right",
			})
		}
	},
	computed: {
		totalQty() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.facture_qty) || 0), 0);
		},
		totalPrice() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.price_buy) || 0), 0);
		},
		totalSubtotal() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.facture_qty * row.price_buy) || 0), 0);
		},
		totalGrossProfit() {
			return this.config.rows.reduce((total, row) => total + (parseFloat(row.price_sell) || 0), 0);
		},
	},
	methods: {
		get() {
			table.get(this.config)
		},
		sort(orderby) {
			table.sort(this.config, orderby)
		},
		gotoPage(page) {
			table.gotoPage(this.config, page)
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/purchase-order/export/`, {
					branch_id: _.config.search.branch_id,
					start_date: _.config.search.start_date,
					end_date: _.config.search.end_date,
					supplier_id: _.config.search.supplier_id,
					status_receive: _.config.search.status_receive,
					status_payment: _.config.search.status_payment,
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Purchase Order Report ${moment(_.config.search.start_date).format('DDMMYYYY')} - ${moment(_.config.search.end_date).format('DDMMYYYY')}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		downloadUnreceivedParts() {
    		const _ = this;
    		_. $axios.defaults.responseType = 'blob';
    		_. $axios
        		.post(`${api.report}/purchase-order/unreceived-parts/export/`, {
            		branch_id: _.config.search.branch_id,
            		start_date: _.config.search.start_date,
            		end_date: _.config.search.end_date,
            		supplier_id: _.config.search.supplier_id,
            		status_receive: _.config.search.status_receive,
            		status_payment: _.config.search.status_payment,
        		})
        		.then((res) => {
            		const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
            		const link = document.createElement('a');
            		link.href = url;
            		link.setAttribute('download', `Unreceived Parts Report ${moment().format('DDMMYYYY')}.xlsx`);
            		document.body.appendChild(link);
            		link.click();
            		_. $axios.defaults.responseType = 'json';
        		});
		},
		
		getSupplier() {
			const _ = this;
			_.$axios.get(`${api.supplier}?status=active&per_page=All&branch_id=${_.config.search.branch_id}`).then((res) => {
				_.master.suppliers = res.data.data;
			});
		},
		showPOReport(row) {
			const _ = this;
			 _.po_link = `${process.env.VUE_APP_URL}/#/purchase-order/view/${row.purchase_order_id}?format=lite`;
    		_.$bvModal.show('POReport');
			// const statusReceived = row.status_received ? row.status_received.toLowerCase() : '-';
			// const statusPayment = row.status_payment ? row.status_payment.toLowerCase() : '-';

			// if (statusPayment !== '-' && statusPayment !== 'waiting facture') {
			// 	// Tampilkan faktur jika sudah ada
			// 	_.po_link = `${process.env.VUE_APP_URL}/#/purchase-order-facture/view/${row.facture_id}?format=lite`;
			// 	_.$bvModal.show('POReport');
			// } else if (statusReceived === 'waiting delivery') {
			// 	// Tampilkan PO jika belum diterima
			// 	_.po_link = `${process.env.VUE_APP_URL}/#/purchase-order/view/${row.purchase_order_id}?format=lite`;
			// 	_.$bvModal.show('POReport');
			// } else if (statusReceived !== '-' && statusReceived !== 'waiting delivery') {
			// 	// Tampilkan PO receive jika sudah diterima sebagian/penuh
			// 	_.po_link = `${process.env.VUE_APP_URL}/#/purchase-order-receive/view/${row.purchase_order_receive_id}?format=lite`;
			// 	_.$bvModal.show('POReport');
			// }
		},
		historyPartReceived(row) {
        	this.$refs.history_part_received.show(row.part_id, row.purchase_order_id);
		},
		historyPartFacture(row) {
			this.$refs.history_part_facture.show(row.part_id, row.purchase_order_id);
		},
		closeModal() {
			const _ = this;
			_.$bvModal.hide('POReport');
		},
		reset() {
			const _ = this;
			_.config.search.start_date = "";
			_.config.search.end_date = "";
			_.config.search.part_code = null;
			_.config.search.part_name = null;
			_.config.search.supplier_id = null;
			_.config.search.status_receive = null;
			_.config.search.status_payment = null;
			_.get();
		},
		changeChecked(row) {
			const _ = this;
			const is_checked = row.is_checked ? 1 : 0;
			axios.post(`${api.part}/checked-purchase-order/`, {
				part_id: row.part_id,
				is_checked: is_checked,
				date: row.purchase_order_date,
				purchase_order_id: row.purchase_order_id
			}).then((res) => {
				console.log(res);
			});
		}
	},
}
</script>