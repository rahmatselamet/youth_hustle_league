<template>
    <div class="form-horizontal">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}
                        <span class="badge badge-primary">{{models.no}}</span>
                    </strong>
                </div>
                <ResponseAlert ref="response" />
                <!-- Employee Information -->
                <b-row class="row-section mx-0">
                    <b-col md="3" class="py-3 title-section">
                        Employee Information
                    </b-col>
                    <b-col md="9" class="py-3">
                        <b-row v-if="models.employee">
                            <b-col md="6">
                                <b-form-group label="Employee Name">
                                    {{ models.employee.nik }} - {{ models.employee.name }}
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Email">
                                    {{ models.employee.email || '-' }}
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Phone">
                                    {{ models.employee.phone || '-' }}
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Address">
                                    {{ models.employee.address }}<br>
                                        <template v-if="models.employee.city && models.employee.province">
                                            {{ models.employee.city.name }} {{ models.employee.province.name }}
                                        </template>
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-col>
                </b-row>
                <!-- Warranty Claim Information -->
                <b-row class="row-section mx-0">
                    <b-col md="3" class="py-3 title-section">
                        Warranty Claim Information
                    </b-col>
                    <b-col md="9" class="py-3">
                        <b-row>
                            <b-col md="6">
                                <b-form-group label="Purchase Order No">
                                    <span v-if="models.purchase_order">
                                        <button class="btn btn-primary btn-sm" @click="showPOReport(models.purchase_order.id)">
                                            {{ models.purchase_order.no }}
                                        </button>
                                    </span>
                                    <span v-else>-</span>
                                </b-form-group>
                                <b-form-group label="Supplier">
                                    <span>{{models.supplier ? models.supplier.name : '-'}}</span>
                                </b-form-group>
                                <b-form-group label="Method">
                                    <span>{{methodDisplay(models.method)}}</span>
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Status">
                                    <span>{{statusDisplay(models.status)}}</span>
                                    <span v-if="models.status == 'cancel' && models.cancel_reason"> - {{models.cancel_reason}}</span>
                                </b-form-group>
                                <b-form-group label="Note">
                                    <span>{{models.note || '-'}}</span>
                                </b-form-group>
                            </b-col>
                        </b-row>
                        <!-- Tabel Part -->
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th>Barcode</th>
                                    <th>Part Name</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right">Price</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(v, k) in models.items" :key="k">
                                    <td>{{v.barcode}}</td>
                                    <td>{{v.part_name}}</td>
                                    <td align="right">{{v.qty}}</td>
                                    <td align="right">{{v.price | currency}}</td>
                                    <td align="right">{{v.amount | currency}}</td>
                                </tr>
                                <tr v-if="!models.items || !models.items.length">
                                    <td colspan="5" align="center">No part data</td>
                                </tr>
                            </tbody>
                            <tfoot v-if="models.items && models.items.length">
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Total Amount</strong></td>
                                    <td class="text-right"><strong>{{totalAmount | currency}}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </b-col>
                </b-row>
                <!-- Exchange Goods -->
                <b-row v-if="showExchangeGoods" class="row-section mx-0">
                    <b-col md="3" class="py-3 title-section">
                        Exchange Goods Information
                    </b-col>
                    <b-col md="9" class="py-3">
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th width="30%">Part</th>
                                    <th class="text-right" width="15%">Qty</th>
                                    <th class="text-right" width="15%">Price</th>
                                    <th class="text-right" width="15%">Total</th>
                                    <th class="text-center" width="15%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="exchangeGoodsParts && exchangeGoodsParts.length > 0">
                                    <tr v-for="(v,k) in exchangeGoodsParts" :key="k">
                                        <td>
                                            <div class="form-group-border">
                                                <div v-if="!v.part.id && !exchangeGoodsReadonly" class="text-center">
                                                    <a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="showPartModalExchange(k)">
                                                        <i class="fa fa-search mr-2" />Search Part
                                                    </a>
                                                </div>
                                                <div v-else class="my-1 cursor-pointer" :class="{ 'disabled': exchangeGoodsReadonly }" @click="!exchangeGoodsReadonly && showPartModalExchange(k)">
                                                    <p class="m-0 fw-700">{{ v.part.barcode }}</p>
                                                    <p class="m-0">{{ v.part.part_name }}</p>
                                                    <p class="m-0">Stock : {{ v.part.stock }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="number" min="0" step="0.001" class="form-control text-right" v-model="v.qty" :readonly="exchangeGoodsReadonly" />
                                        </td>
                                        <td align="right">
                                            <money v-model="v.price" required class="form-control text-right" :readonly="exchangeGoodsReadonly"/>
                                        </td>
                                        <td align="right">
                                            {{(v.price * v.qty) | currency}}
                                        </td>
                                        <td align="center">
                                            <a v-if="!exchangeGoodsReadonly && (k+1) == exchangeGoodsParts.length" class="btn btn-success btn-sm my-1" href="javascript:void(0)" @click="addExchangeGoodsPart">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                            <a v-if="!exchangeGoodsReadonly" class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="removeExchangeGoodsPart(k)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else>
                                    <td colspan="5" align="center">
                                        <a href="javascript:void(0);" @click="addExchangeGoodsPart" class="btn btn-success btn-sm">
                                            <i class="fa fa-plus mr-2"/>
                                            Part
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot v-if="exchangeGoodsParts && exchangeGoodsParts.length">
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total Amount</strong></td>
                                    <td class="text-right"><strong>{{exchangeGoodsTotalAmount | currency}}</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="btn-min-width float-right">
                            <b-button v-if="!exchangeGoodsReadonly" variant="primary" @click="saveExchangeGoods">
                                <i class="fa fa-save mr-2"></i>
                                Save
                            </b-button>
                            <b-button v-else
                                v-if="models.status !== 'done' && models.status !== 'cancel'"
                                variant="default"
                                @click="exchangeGoodsReadonly = false">
                                <i class="fa fa-pencil mr-2"></i>
                                Edit
                            </b-button>
                        </div>
                    </b-col>
                </b-row>
                <!-- Money Back Information -->
                <b-row v-if="models.method == 'money_back' && moneyBackInfo" class="row-section mx-0">
                    <b-col md="3" class="py-3 title-section">
                        Money Back Information
                    </b-col>
                    <b-col md="9" class="py-3">
                        <b-row>
                            <b-col md="6">
                                <b-form-group label="Wallet Transaction No">
                                    <span v-if="moneyBackInfo.no">
                                        <button class="btn btn-primary btn-sm" @click="showWalletTransactionModal(moneyBackInfo.no)">
                                            {{ moneyBackInfo.no }}
                                        </button>
                                    </span>
                                    <span v-else>-</span>
                                </b-form-group>
                                <b-form-group label="Type">
                                    <span>{{moneyBackInfo.type_display}}</span>
                                </b-form-group>
                                <b-form-group label="Amount">
                                    <span>{{moneyBackInfo.amount | currency}}</span>
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Note">
                                    <span>{{moneyBackInfo.note}}</span>
                                </b-form-group>
                                <b-form-group label="Status">
                                    <span>{{moneyBackInfo.status_display}}</span>
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-col>
                </b-row>
                <!-- Cut Bills Information -->
                <b-row v-if="cutBillsInfo" class="row-section mx-0">
                    <b-col md="3" class="py-3 title-section">
                        Cut Bills Information
                    </b-col>
                    <b-col md="9" class="py-3">
                        <b-row>
                            <b-col md="6">
                                <b-form-group label="Note">
                                    <span>{{cutBillsInfo.note || '-'}}</span>
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Evidence from Supplier">
                                    <span v-if="cutBillsInfo.file">
                                        <a :href="cutBillsInfo.file" target="_blank" class="help-text m-0">
                                            View File
                                        </a>
                                    </span>
                                    <span v-else>-</span>
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-col>
                </b-row>
                <template #footer>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
                                <i class="fa fa-arrow-left mr-2"></i>
                                Back
                            </button>
                        </div>
                        <div class="d-flex align-items-center">
                           <button
                                v-if="(
                                    (models.status === 'done' && $store.state.permission.approval) ||
                                    (['pending','waiting_approval','waiting_supplier'].includes(models.status) && $store.state.permission.create)
                                )"
                                type="button"
                                @click="checkCancelPWC"
                                class="btn-action text-danger"
                            >
                                <i class="fa fa-ban mr-2"></i>
                                Cancel
                            </button>
                            <button v-if="$store.state.permission.delete && models.status == 'pending'" type="button" @click="destroy" variant="danger" class="btn-action text-danger">
                                <i class="fa fa-trash mr-2"></i>
                                Delete
                            </button>
                            <button v-if="$store.state.permission.approval && models.status == 'waiting_approval'" @click="changeStatus('reject')"  class="btn-action text-danger mr-2">
                                <i class="fa fa-hand-paper-o mr-2"></i>
                                Reject
                            </button>
                            <b-button v-if="$store.state.permission.approval && models.status == 'waiting_approval'" type="button" @click="changeStatus('approve')"  variant="success" class="btn-min-width float-right">
                                <i class="fa fa-check mr-2"></i>
                                Approve
                            </b-button>
                            <router-link v-if="$store.state.permission.update && ['pending','waiting_approval'].includes(models.status)" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
                                <i class="fa fa-pencil mr-2"></i>
                                Edit
                            </router-link>
                            <b-button
                                v-if="$store.state.permission.create
                                    && models.status == 'waiting_supplier' 
                                    && models.method == 'cut_bills' 
                                    && !cutBillsInfo"
                                variant="success"
                                class="btn-min-width float-right"
                                @click="showCutBillsModal = true"
                            >
                                <i class="fa fa-check mr-2"></i>
                                Supplier Approval
                            </b-button>   
                            <b-button
                                v-if="$store.state.permission.create && models.status == 'waiting_supplier' && models.method == 'exchange_goods' && exchangeGoodsParts.length === 0"
                                @click="showExchangeGoods = true"
                                variant="info"
                                class="btn-min-width float-right"
                            >
                                <i class="fa fa-exchange mr-2"></i>
                                Exchange Goods
                            </b-button>
                            <b-button
                                v-if="$store.state.permission.approval && models.status == 'waiting_supplier' && models.method == 'exchange_goods' && exchangeGoodsParts.length > 0"
                                variant="success"
                                class="btn-min-width float-right"
                                @click="generateExchangeGoods"
                            >
                                <i class="fa fa-cogs mr-2"></i>
                                Generate
                            </b-button>
                            <b-button
                                v-if="$store.state.permission.approval 
                                    && models.status == 'waiting_supplier' 
                                    && models.method == 'money_back' 
                                    && !moneyBackInfo"
                                variant="success"
                                class="btn-min-width float-right"
                                @click="showMoneyBackModal = true"
                            >
                                <i class="fa fa-money mr-2"></i>
                                Money Back
                            </b-button>
                            <b-button v-if="$store.state.permission.create && models.status == 'pending'" type="button" @click="sendToWh" variant="success" class="btn-min-width float-right">
								<i class="fa fa-paper-plane mr-2"></i>
								Workshop Head
							</b-button>
                        </div>
                    </div>
                </template>
            </b-card>
        </div>
        <b-modal id="cancelModal" size="md" hide-footer hide-header>
            <form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this claim?</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Reason">
                                <textarea required="required" class="form-control" rows="4" v-model="models.cancel_reason"></textarea>
                            </b-form-group>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="button" @click="$bvModal.hide('cancelModal')" variant="default" class="btn-action text-muted">
                                        <i class="fa fa-arrow-left mr-2"></i>
                                        Back
                                    </button>
                                </div>
                                <div>
                                    <b-button type="submit" variant="primary" class="btn-min-width float-right">
                                        <i class="fa fa-save mr-2"></i>
                                        Save
                                    </b-button>
                                </div>
                            </div>
                        </b-col>
                    </b-row>
                </b-card>
            </form>
        </b-modal>
        <b-modal id="POReport" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
            <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('POReport')"></i>
            <h5 class="my-4 form-subtitle">Purchase Order</h5>
            <iframe v-if="po_link" :src="po_link" width="100%" height="700" frameBorder="0"></iframe>
            </b-card>
        </b-modal>
        <b-modal id="walletTransactionModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
            <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('walletTransactionModal')"></i>
            <h5 class="my-4 form-subtitle">Wallet Transaction</h5>
            <iframe v-if="walletTransactionLink" :src="walletTransactionLink" width="100%" height="700" frameBorder="0"></iframe>
            </b-card>
        </b-modal>
        <PartModal ref="part_modal_exchange" @selectPart="selectPartExchange"/>
        <b-modal id="moneyBackModal" v-model="showMoneyBackModal" size="md" hide-header hide-footer>
            <b-card>
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('moneyBackModal')"></i>
                <h5 class="mb-3">Money Back Transaction</h5>
                <ResponseAlert ref="responseMoneyBack" />
                <b-form-group label="Wallet">
                    <select v-model="moneyBack.wallet_id" class="form-control">
                        <option value="">Select Wallet</option>
                        <option v-for="w in walletOptions" :value="w.id" :key="w.id">
                            {{w.name}}
                        </option>
                    </select>
                </b-form-group>
                <b-form-group label="Amount">
                    <money v-model="moneyBack.amount" class="form-control" :readonly="true"/>
                </b-form-group>
                <b-form-group label="Note">
                    <textarea rows="4" class="form-control" v-model="moneyBack.note"></textarea>
                </b-form-group>
                <b-form-group label="Upload Receipt">
                    <input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" @change="uploadMoneyBackReceipt"/>
                    <p v-if="moneyBack.file_url" class="help-text">
                        <a :href="moneyBack.file_url" target="_blank">View Receipt</a>
                    </p>
                </b-form-group>
                <div class="d-flex justify-content-end">
                    <b-button variant="primary" @click="submitMoneyBack" :disabled="!moneyBack.wallet_id || !moneyBack.file">
                        <i class="fa fa-save mr-2"></i> Save
                    </b-button>
                </div>
            </b-card>
        </b-modal>
        <b-modal id="cutBillsModal" v-model="showCutBillsModal" size="md" hide-header hide-footer>
            <b-card>
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cutBillsModal')"></i>
                <h5 class="mb-3">Supplier Approval (Cut Bills)</h5>
                <ResponseAlert ref="responseCutBills" />
                <b-form-group label="Note">
                    <textarea rows="4" class="form-control" v-model="cutBills.note"></textarea>
                </b-form-group>
                <b-form-group label="Evidence from Supplier">
                    <input ref="cutBillsFileInput" type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" @change="uploadCutBillsFile"/>
                    <p v-if="cutBills.file_url" class="help-text">
                        <a :href="cutBills.file_url" target="_blank">View File</a>
                    </p>
                </b-form-group>
                <div class="d-flex justify-content-end">
                    <b-button variant="primary" @click="submitCutBills" :disabled="!cutBills.file">
                        <i class="fa fa-save mr-2"></i> Save
                    </b-button>
                </div>
            </b-card>
        </b-modal>  
    </div>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import PartModal from '@/components/modals/part';

export default {
    name: 'ViewPartWarrantyClaim',
    components: {
        ResponseAlert,
        PartModal,
    },
    data() {
        return {
            config: {
                uri: this.$route.meta.permission.link,
            },
            models: {
                employee: {},
                supplier: {},
                purchase_order: {},
                items: [],
            },
            po_link: '',
            showExchangeGoods: false,
            exchangeGoodsParts: [],
            exchangeGoodsReadonly: false,
            showMoneyBackModal: false,
            walletOptions: [],
            moneyBack: {
                wallet_id: '',
                amount: 0,
                note: '',
                file: '',
                file_url: '',
            },
            moneyBackInfo: null,
            walletTransactionLink: '',
            showCutBillsModal: false,
            cutBills: {
                note: '',
                file: '',
                file_url: '',
            },
            cutBillsInfo: null,
        }
    },
    watch: {
        showMoneyBackModal(val) {
            if (val) this.prepareMoneyBack();
        },
        showCutBillsModal(val) {
            if (val) this.prepareCutBills();
        }
    },
    created() {
        this.getById();
    },
    computed: {
        totalAmount() {
            if (!this.models.items) return 0;
            return this.models.items.reduce((sum, row) => sum + (parseFloat(row.amount) || 0), 0);
        },
        exchangeGoodsTotalAmount() {
            if (!this.exchangeGoodsParts) return 0;
            return this.exchangeGoodsParts.reduce((sum, row) => sum + ((parseFloat(row.price) || 0) * (parseFloat(row.qty) || 0)), 0);
        }
    },
    methods: {
        // getById() {
        //     if (this.$route.params.id) {
        //         this.$axios.get(`${api.part_warranty_claim}/${this.$route.params.id}`)
        //             .then(res => {
        //                 this.models = res.data.data
        //             }).catch(() => this.$router.push({
        //                 name: 'page404'
        //             }));
        //     }
        // },
        async getById() {
            if (this.$route.params.id) {
                const res = await this.$axios.get(`${api.part_warranty_claim}/${this.$route.params.id}`);
                this.models = res.data.data;
                // Ambil exchange goods
                if (this.models.method == 'exchange_goods') {
                    const exRes = await this.$axios.get(`${api.part_warranty_claim}/exchange-goods/${this.models.id}`);
                    this.exchangeGoodsParts = (exRes.data.data || []).map(item => ({
                        ...item,
                        part: item.part || {},
                    }));
                    this.exchangeGoodsReadonly = !!this.exchangeGoodsParts.length;
                    // Section langsung terbuka jika sudah ada data
                    if (this.exchangeGoodsParts.length > 0) {
                        this.showExchangeGoods = true;
                    }
                }
                // Ambil wallet transaction jika method money_back
                if (this.models.method == 'money_back') {
                    const wtRes = await this.$axios.get(`${api.wallet_transaction}`, {
                        params: {
                            part_warranty_claim_id: this.models.id,
                            status_exclude: ['reject', 'void']
                        }
                    });
                    const list = wtRes.data.data.data || [];
                    this.moneyBackInfo = list.length ? list[0] : null;
                } else {
                    this.moneyBackInfo = null;
                }

                // Ambil cut bills jika method cut_bills
                if (this.models.method == 'cut_bills') {
                    const cbRes = await this.$axios.get(`${api.cut_bills}`, {
                        params: { part_warranty_claim_id: this.models.id }
                    });
                    const list = cbRes.data.data.data || [];
                    this.cutBillsInfo = list.length ? list[0] : null;
                } else {
                    this.cutBillsInfo = null;
                }
            }
        },
        showPartModalExchange(idx) {
            this.$refs.part_modal_exchange.show(
                idx, '', '', true, '', false, this.exchangeGoodsParts.map(p => p.part_id)
            );
        },
        addExchangeGoodsPart() {
            this.exchangeGoodsParts.push({
                part_id: 0,
                part: {},
                price: 0,
                qty: 1,
            });
        },
        removeExchangeGoodsPart(idx) {
            this.exchangeGoodsParts.splice(idx, 1);
        },
        selectPartExchange(target, row) {
            // Validasi duplikat
            if (this.exchangeGoodsParts.some((p, i) => p.part_id === row.id && i !== target)) {
                this.$refs.response.setResponse('Part has been selected !', 'danger');
                return;
            }
            this.exchangeGoodsParts[target].part = row;
            this.exchangeGoodsParts[target].part_id = row.id;
            this.exchangeGoodsParts[target].barcode = row.barcode;
            this.exchangeGoodsParts[target].part_name = row.part_name;
            this.exchangeGoodsParts[target].price = Number(row.hpp) || 0;
        },
        async saveExchangeGoods() {
            // Validasi minimal 1 part
            // if (!this.exchangeGoodsParts.length) {
            //     this.$refs.response.setResponse('Please add at least 1 part.', 'danger');
            //     return;
            // }
            // Validasi qty dan price
            for (let i = 0; i < this.exchangeGoodsParts.length; i++) {
                const p = this.exchangeGoodsParts[i];
                if (!p.part.id || !p.qty || !p.price) {
                    this.$refs.response.setResponse('Complete the part, qty, and price !', 'danger');
                    return;
                }
            }
            // Validasi total amount
            if (this.exchangeGoodsTotalAmount !== this.totalAmount) {
                try {
                    await this.$dialog.confirm(
                        `<div class="text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-2 mt-2 font-weight-bold">
                                Total amount of Exchange Goods<br><b class="text-danger">is not the same as</b><br>the Warranty Claim.<br><br>
                                Next process ?
                            </div>
                        </div>`,
                        {
                            okText: '<i class="fa fa-check"></i> Yes, Process',
                            okClass: 'btn btn-success',
                            cancelText: 'Cancel',
                            html: true
                        }
                    );
                } catch {
                    // Jika batal, return dan jangan lanjut proses
                    return;
                }
            }
            // Submit ke API
            await this.$axios.post(`${api.part_warranty_claim}/exchange-goods/${this.models.id}`, {
                items: this.exchangeGoodsParts.map(p => ({
                    part_id: p.part_id,
                    barcode: p.barcode,
                    part_name: p.part_name,
                    qty: p.qty,
                    price: p.price,
                })),
            });
            this.$refs.response.setResponse('Successfully saved exchange goods', 'success');
            this.exchangeGoodsReadonly = true;
            this.getById();
        },
        destroy() {
            this.$dialog.confirm(
                `
                    <div class="delete-dialog-custom text-center">
                        <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this claim?</div>
                    </div>
                `,
                {
                    okText: '<i class="fa fa-trash"></i> Delete',
                    okClass: 'btn btn-danger btn-delete-dialog',
                    cancelText: 'Keep Claim',
                    html: true
                })
                .then(() => {
                    this.$axios.delete(`${api.part_warranty_claim}/${this.models.id}`)
                        .then(() => this.$router.push({
                            name: this.config.uri
                        }))
                }).catch((error) => this.$refs.response.setResponse(error.response.data.message, 'danger'));
        },
        changeStatus(status) {
            let dialogContent = '';
            let okText = 'Yes';
            let okClass = 'btn btn-primary';

            if (status === 'approve') {
                dialogContent = `
                    <div class="delete-dialog-custom text-center">
                        <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this claim?</div>
                    </div>
                `;
                okText = '<i class="fa fa-check"></i> Yes, Approve';
                okClass = 'btn btn-success';
            } else {
                dialogContent = `
                    <div class="delete-dialog-custom text-center">
                        <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to ${status} this claim?</div>
                    </div>
                `;
                okText = status === 'reject'
                    ? '<i class="fa fa-hand-paper-o"></i> Yes, Reject'
                    : '<i class="fa fa-hand-paper-o"></i> Yes, Void';
                okClass = 'btn btn-danger';
            }

            this.$dialog.confirm(dialogContent, {
                okText: okText,
                okClass: okClass,
                cancelText: 'Cancel',
                html: true
            })
                .then(() => {
                    if (status === 'approve') {
                        this.$axios.post(`${api.part_warranty_claim}/approve/${this.models.id}`)
                            .then(() => this.getById());
                    } else if (status === 'reject') {
                        this.$axios.post(`${api.part_warranty_claim}/reject/${this.models.id}`, {
                            note: this.models.cancel_reason
                        }).then(() => this.getById());
                    }
                }).catch((error) => this.$refs.response.setResponse(error.response.data.message, 'danger'));
        },
        cancel() {
            this.$axios.post(`${api.part_warranty_claim}/cancel/${this.models.id}`, {
                cancel_reason: this.models.cancel_reason
            }).then(() => {
                this.getById();
                this.$bvModal.hide('cancelModal');
            });
        },
        methodDisplay(val) {
            switch (val) {
                case 'exchange_goods': return 'Exchange Goods';
                case 'money_back': return 'Money Back';
                case 'cut_bills': return 'Cut Bills';
                default: return '-';
            }
        },
        statusDisplay(val) {
            switch (val) {
                case 'pending': return 'Pending';
                case 'waiting_approval': return 'Waiting Approval';
                case 'rejected': return 'Rejected';
                case 'waiting_supplier': return 'Waiting Response Supplier';
                case 'done': return 'Done';
                case 'cancel': return 'Cancel';
                default: return val;
            }
        },
        sendToWh() {
            this.$dialog.confirm(
                `
                    <div class="delete-dialog-custom text-center">
                        <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send this claim<br>to Workshop Head?</div>
                    </div>
                `,
                {
                    okText: '<i class="fa fa-paper-plane mr-1"></i>Workshop Head',
                    okClass: 'btn btn-success btn-delete-dialog',
                    cancelText: 'Cancel',
                    html: true
                }
            ).then(() => {
                this.$axios.post(`${api.part_warranty_claim}/send-to-wh/${this.models.id}`)
                    .then(() => this.getById())
                    .catch(error => this.$refs.response.setResponse(error.response.data.message, 'danger'));
            });
        },
        showPOReport(poId) {
            this.po_link = `${process.env.VUE_APP_URL}/#/purchase-order/view/${poId}?format=lite`;
            this.$bvModal.show('POReport');
        },
        showWalletTransactionModal(no) {
            this.walletTransactionLink = `${process.env.VUE_APP_URL}/#/wallet-transaction/view/${no}?format=lite`;
            this.$bvModal.show('walletTransactionModal');
        },
        async generateExchangeGoods() {
            this.$dialog.confirm(
                `
                    <div class="delete-dialog-custom text-center">
                        <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to generate exchange goods and update stock?</div>
                    </div>
                `,
                {
                    okText: '<i class="fa fa-cogs mr-1"></i>Generate',
                    okClass: 'btn btn-success btn-delete-dialog',
                    cancelText: 'Cancel',
                    html: true
                }
            ).then(async () => {
                await this.$axios.post(`${api.part_warranty_claim}/generate/${this.models.id}`)
                    .then(() => {
                        this.$refs.response.setResponse('Successfully generated and updated stock', 'success');
                        this.getById();
                    })
                    .catch(error => this.$refs.response.setResponse(error.response.data.message, 'danger'));
            });
        },
        async prepareMoneyBack() {
            // Ambil wallet branch user yang aktif
            const res = await this.$axios.get(`${api.wallet}`, {
                params: {
                    branch_id: this.models.branch_id,
                    status: 'active'
                }
            });
            this.walletOptions = res.data.data.data || [];
            // Amount fix dari totalAmount
            this.moneyBack.amount = this.totalAmount;
            // Note format
            let note = `MONEY BACK\n${this.models.no}\n`;
            if (this.models.items && this.models.items.length) {
                this.models.items.forEach(item => {
                    note += `${item.barcode} | ${item.part_name} | ${item.qty}\n`;
                });
            }
            this.moneyBack.note = note.trim();
            this.moneyBack.file = '';
            this.moneyBack.file_url = '';
        },
        async uploadMoneyBackReceipt(event) {
            const file = event.target.files[0];
            let formData = new FormData();
            formData.append('file', file);
            formData.append('menu', 'wallet_transaction');
            formData.append('branch_id', this.models.branch_id);
            const resp = await this.$axios.post(`upload`, formData);
            this.moneyBack.file = resp.data.data.file;
            this.moneyBack.file_url = resp.data.data.url;
        },
        async submitMoneyBack() {
            if (!this.moneyBack.wallet_id || !this.moneyBack.file) {
                this.$refs.responseMoneyBack.setResponse('Wallet and receipt are required!', 'danger');
                return;
            }
            // Kirim ke API wallet transaction
            await this.$axios.post(`${api.wallet_transaction}`, {
                type: 'D',
                date: new Date().toISOString().slice(0,10),
                wallet_id: this.moneyBack.wallet_id,
                amount: this.moneyBack.amount,
                note: this.moneyBack.note,
                file: this.moneyBack.file,
                part_warranty_claim_id: this.models.id,
            }).then(() => {
                this.$refs.response.setResponse('Money Back transaction created!', 'success');
                this.showMoneyBackModal = false;
                this.getById();
            }).catch(error => {
                this.$refs.responseMoneyBack.setResponse(error.response.data.message, 'danger');
            });
        },
        async prepareCutBills() {
            this.cutBills.note = '';
            this.cutBills.file = '';
            this.cutBills.file_url = '';
        },
        async uploadCutBillsFile(event) {
            const file = event.target.files[0];
            let formData = new FormData();
            formData.append('file', file);
            formData.append('menu', 'cut_bills');
            formData.append('branch_id', this.models.branch_id);
            const resp = await this.$axios.post(`upload`, formData);
            this.cutBills.file = resp.data.data.file;
            this.cutBills.file_url = resp.data.data.url;
        },
        async submitCutBills() {
            if (!this.cutBills.file) {
                this.$refs.responseCutBills.setResponse('File is required!', 'danger');
                return;
            }
            let formData = new FormData();
            formData.append('note', this.cutBills.note);
            formData.append('file', this.$refs.cutBillsFileInput.files[0]);
            await this.$axios.post(`${api.part_warranty_claim}/cut-bills/${this.models.id}`, formData)
                .then(() => {
                    this.$refs.response.setResponse('Supplier approval (cut bills) created!', 'success');
                    this.showCutBillsModal = false;
                    this.getById();
                }).catch(error => {
                    this.$refs.responseCutBills.setResponse(error.response.data.message, 'danger');
                });
        },
        async checkCancelPWC() {
            try {
                await this.$axios.post(`${api.part_warranty_claim}/cancel/${this.models.id}`, {
                    cancel_reason: 'check_only'
                });
                // Jika lolos, tampilkan modal cancel
                this.$bvModal.show('cancelModal');
            } catch (err) {
                let msg = err.response && err.response.data && err.response.data.message
                    ? err.response.data.message
                    : 'Cannot cancel this claim.';
                this.$refs.response.setResponse(msg, 'danger');
            }
        },
    },
}
</script>