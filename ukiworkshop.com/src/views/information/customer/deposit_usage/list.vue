<template>
		<div>
			<b-row>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="config.total_data">
								<tr>
									<th v-for="(row, key) in config.headers" :width="row.width" :key="key"
										:class="row.align">
										<a v-if="row.value" class="sort dark-font" v-on:click="sort(row.value)"
											href="javascript:void(0)">
											{{row.title}}
											<i :id="row.value" class="fa fa-sort"></i>
										</a>
										<a v-else class="sort dark-font" :id="row.value" href="javascript:void(0)">
											{{row.title}}
										</a>
									</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="config.total_data">
									<tr v-for="(row, key) in config.rows" :key="key">
										<td>
											{{row.date | formatDate}}
										</td>
										<td>
											<a href="javascript:void(0);" class="fw-700" @click="showDocument(row)">
												{{row.no}}
											</a>
										</td>
										<td>
											{{row.type}}
										</td>
										<td align="right">
											{{row.payment_amount | currency}}
										</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center" class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
							<tfoot v-if="config.total_data">
								<tr>
									<td :colspan="config.headers.length" class="no-padding">
										<div class="pull-left table-information mt-25">
											<p>Showing page {{config.page}} of {{config.total_page}}</p>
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
			<b-modal id="viewDocModal" size="xl" hide-footer hide-header>
				<iframe v-if="config.reference_link" :src="config.reference_link" width="100%" height="700"
					frameBorder="0"></iframe>
			</b-modal>
		</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	export default {
		name: 'DepositUsage',
		components: {
            
		},
		props: {
			customer_id: {
                type: Number,
            },
        },
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.customer + '/deposit-usage',
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 20,
					page: 1,
					orderby: "date",
					sort: "desc",
					search: {
						key: "",
						customer_id: this.customer_id
					},
					reference_link: "",
					headers: [{
						title: "Date",
						value: "date",
						align: "text-left",
						width: "15%",
					}, {
						title: "Transaction No",
						value: "no",
						align: "text-left",
						width: "20%",
					}, {
						title: "Type",
						value: "type",
						align: "text-left",
						width: "15%",
					}, {
						title: "Amount",
						value: "payment_amount",
						align: "text-right",
						width: "20%",
					}],
				},
			}
		},
		created() {
			const _ = this;
			_.get();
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
			showDocument(row) {
				const _ = this;
				_.config.reference_link = row.web_url;
				_.$bvModal.show('viewDocModal');
			}
		},
	}
</script>