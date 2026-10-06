<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{$route.meta.label}}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-md-12 mb-3">
					<b-row>
						<b-col md="4" class="my-2">
							<b-form-group label="Wallet">
								<select v-model="config.search.wallet_id" @change="get" class="form-control">
									<option value="">Select Wallet</option>
									<option v-for="(v,i) in masters.wallets" :value="v.id" :key="i">
										{{v.name}}
                                        - Balance {{v.balance | currency}}
										{{v.type === 'cashless' ? ` - ${v.bank_name} ${v.account_number} a/n ${v.account_name}` : ""}}
									</option>
								</select>
							</b-form-group>
						</b-col>
						<template v-if="config.search.wallet_id">
							<b-col md="2" class="my-2">
								<b-form-group label="Start Date">
									<input type="date" v-model="config.search.start_date" @change="get"
										class="form-control" />
								</b-form-group>
							</b-col>
							<b-col md="2" class="my-2">
								<b-form-group label="End Date">
									<input type="date" v-model="config.search.end_date" @change="get"
										class="form-control" />
								</b-form-group>
							</b-col>
						</template>
					</b-row>
				</div>
				<b-col v-if="config.total_data" sm="12">
					<p class="text-right">Starting Balance : <b>{{config.beginning_balance | currency}}</b></p>
				</b-col>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="config.total_data">
								<tr>
									<th v-for="(row, key) in config.headers" :width="row.width" :key="key"
										:class="row.class">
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
									<tr
                                        v-for="(row, key) in config.rows"
                                        :key="key"
                                        :class="{'row-reject-void': (row.reference_module && row.reference_module.toLowerCase().includes('void'))}"
                                    >
										<td>{{row.created_at | formatDate}}</td>
										<td><b><a href="javascript:void(0);" @click="showDocument(row)">{{row.reference_number}}</a></b></td>
                                        <td>{{row.reference_module_display}}</td>
                                        <td>{{row.subject}}</td>
										<td>{{(row.type == 'D' ? row.amount : 0) | currency}}</td>
										<td>{{(row.type == 'K' ? row.amount : 0) | currency}}</td>
										<td>{{row.balance | currency}}</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center"
										class="text-info-dark no-border"> No available data. </td>
								</tr>
							</tbody>
						</table>
					</div>
				</b-col>
				<b-col v-if="config.total_data" sm="12">
					<p class="text-right">Final Balance : <b>{{config.final_balance | currency}}</b></p>
				</b-col>
			</b-row>
		</b-card>
		<b-modal id="viewDocModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('viewDocModal')"></i>
			<iframe v-if="config.reference_link" :src="config.reference_link" width="100%" height="700"
				frameBorder="0"></iframe>
            </b-card>
		</b-modal>
	</div>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import moment from 'moment';
export default {
    name: 'ListCashFlow',
    components: {
        ResponseAlert,
    },
    data() {
        return {
            config: {
                uri: this.$route.meta.permission.link,
                api: api.cashflow,
                beginning_balance: 0,
                rows: [],
                total_data: 0,
                per_page: "All",
                orderby: "created_at",
                sort: "asc",
                search: {
                    branch_id: this.$cookies.get('branchId'),
                    start_date: moment().format('YYYY-MM-DD'),
                    end_date: moment().format('YYYY-MM-DD'),
                    wallet_id: "",
                },
                headers: [{
                    title: "Date",
                    value: false,
                    class: "text-left",
                    width: "10%",
                }, {
                    title: "Document Code",
                    value: false,
                    class: "text-left",
                    width: "15%",
                }, {
                    title: "Type",
                    value: false,
                    class: "text-left",
                    width: "15%",
                }, {
                    title: "Subject",
                    value: false,
                    class: "text-left",
                    width: "30%",
                }, {
                    title: "In",
                    value: false,
                    class: "text-right",
                    width: "15%",
                }, {
                    title: "Out",
                    value: false,
                    class: "text-right",
                    width: "15%",
                }, {
                    title: "Balance",
                    value: false,
                    class: "text-right",
                    width: "15%",
                }],
                reference_link: ""
            },
            masters: {
                wallets: []
            },
        }
    },
    created() {
        const _ = this;
        _.getWallets();
    },
    methods: {
        get() {
            const _ = this;
            // if (moment(_.config.search.end_date).diff(moment(_.config.search.start_date), "month") === 0) {
            if (moment(_.config.search.end_date).diff(moment(_.config.search.start_date), "months") < 6) {
                const params = {
                    per_page: _.config.per_page,
                    orderby: _.config.orderby,
                    sort: _.config.sort,
                };

                const search = _.config.search
                _.$axios.get(_.config.api, {
                    params: Object.assign(params, search)
                }).then(res => {
                    const {
                        data
                    } = res.data;
                    _.config.rows = data.result;
                    _.config.total_data = data.result.length;
                    _.config.beginning_balance = data.beginning_balance;
                    _.config.final_balance = data.final_balance;

                    _.config.rows.map((v, k) => {
                        if (k === 0) {
                            v.balance = (v.type === 'K') ? _.config.beginning_balance - v.amount : _.config.beginning_balance + v.amount;
                        } else {
                            v.balance = (v.type === 'K') ? _.config.rows[k - 1].balance - v.amount : _.config.rows[k - 1].balance + v.amount;
                        }
                    });
                }).catch((error) => console.log(error));
            } else {
                alert("You can not get data more than 6 month between start date and date")
            }
        },
        getWallets() {
            const _ = this;
            _.$axios
                .get(`${api.wallet}`, {
                    params: {
                        branch_id: this.$cookies.get('branchId'),
                        orderby: 'id',
                        sort: 'asc',
                    }
                }).then(res => {
                    _.masters.wallets = res.data.data.data;
                });
        },
        showDocument(row) {
            const _ = this;
            _.config.reference_link = row.reference_link;
            _.$bvModal.show('viewDocModal');
        }
    },
} 
</script>