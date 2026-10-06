<template>
    <form class="form-horizontal" @submit.prevent="save">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </div>
                <ResponseAlert ref="response" />
                <b-row>
                    <b-col md="12" class="mb-4">
                        <div class="d-flex align-items-center">
                            <div class="input-group align-items-center">
                                <div class="group-item">
                                    <p class="input-title">Recap Date</p>
                                    <input type="date" v-model="models.date" @change="setExpiredAt" v-validate="'required'" data-vv-name="Recap Date"/>
                                </div>
                                <div class="separator">
                                    /
                                </div>
                                <div class="group-item">
                                    <p class="input-title">Expired Date</p>
                                    <input type="date" v-model="models.expired_date" v-validate="'required'" data-vv-name="Expired Date"/>
                                </div>
                            </div>
                        </div>
                    </b-col>
                </b-row>
                <b-row class="row-section mx-0">
                    <b-col md="2" class="py-3 title-section">
                        Supplier Information
                    </b-col>
                    <b-col md="10" class="py-3">
                        <input type="hidden" v-validate="'required'" v-model="models.supplier_id" data-vv-name="supplier">
                        <div class="text-center">
                            <a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.supplier.show('supplier')">
                                <i class="fa fa-search mr-2" />Search Supplier
                            </a>
                        </div>
                        <b-row v-if="models.supplier_id">
                            <b-col md="6">
                                <b-form-group label="Name">
                                    <b-form-input v-model="models.name" required class="form-control"></b-form-input>
                                </b-form-group>
                                <b-form-group label="Address">
                                    <textarea class="form-control" v-model="models.address" required></textarea>
                                </b-form-group>
                                <b-form-group label="Phone">
                                    <b-form-input v-model="models.phone" required class="form-control"></b-form-input>
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="PIC Name">
                                    <b-form-input v-model="models.pic_name" class="form-control"></b-form-input>
                                </b-form-group>
                                <b-form-group label="PIC Phone">
                                    <b-form-input v-model="models.pic_phone" class="form-control"></b-form-input>
                                </b-form-group>
                            </b-col>
                        </b-row>
                        <div v-if="errors.has('supplier')">
                            <p class="text-danger text-center">{{ errors.first('supplier') }}</p>
                        </div>
                    </b-col>
                </b-row>
                <b-row class="row-section mx-0">
                    <b-col md="2" class="py-3 title-section">
                        Payment Information
                    </b-col>
                    <b-col md="10" class="py-3">
                        <b-row>
                            <b-col md="6">
                                <b-form-group  label="Payment Method">
                                    <select v-model="models.payment_method_id" @change="setPaymentMethod" v-validate="'required'" data-vv-name="Payment Method" class="form-control">
                                        <option value="">Select Payment Method</option>
                                        <template v-for="(v,i) in masters.payment_methods" >
                                            <option v-if="v.code != '05' && v.code != '06'" :value="v.id" :key="i">
                                                {{v.name}}
                                            </option>
                                        </template>
                                    </select>
                                    <div v-if="errors.has('Payment Method')">
                                        <p class="text-danger mt-2">{{ errors.first('Payment Method') }}</p>
                                    </div>
                                </b-form-group>
                                <!-- Bank Transfer -->
                                <template v-if="models.payment_method.code === '02'">
									<b-form-group label="Bank Name">
										<input
											type="text"
											v-model="models.payment_detail.bank_name"
											class="form-control"
											required
										/>
									</b-form-group>
								</template>
							</b-col>
							<b-col md="6">
								<!-- Bank Transfer -->
								<template v-if="models.payment_method.code === '02'">
									<b-form-group label="Account Number">
										<input
        									type="text"
        									v-model="models.payment_detail.account_number"
        									class="form-control"
        									required
    									/>
									</b-form-group>
									<b-form-group label="Account Name">
										<input
											type="text"
											v-model="models.payment_detail.account_name"
											class="form-control"
											required
										/>
									</b-form-group>
                                </template>
                                <template v-if="models.payment_method.code === '03' || models.payment_method.code === '04'">
                                    <b-form-group label="Card Number">
                                        <input type="text" v-model="models.payment_detail.card_number" class="form-control" required/>
                                    </b-form-group>
                                </template>
                            </b-col>
                        </b-row>
                    </b-col>
                </b-row>
                <b-row class="row-section mx-0">
                    <b-col md="2" class="py-3 title-section">
                        Facture Information
                    </b-col>
                    <b-col md="10" class="py-3">
                        <b-row>
                            <b-col md="3">
                                <b-form-group label="Start Date">
                                    <input type="date" v-model="models.start_date" class="form-control" required/>
                                </b-form-group>
                            </b-col>
                            <b-col md="3">
                                <b-form-group label="End Date">
                                    <input type="date" v-model="models.end_date" class="form-control" required/>
                                </b-form-group>
                            </b-col>
                        </b-row>
                        <b-row>
                            <b-col sm="12">
                                <div class="table-responsive">
                                    <table class="table b-table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Date</th>
                                                <th class="text-right">Facture Amount</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="models.items.length">
                                                <template v-for="(row, key) in models.items">
                                                    <tr v-if="row.outcome_facture" :key="key">
                                                        <td><b>{{row.outcome_facture.no}}</b></td>
                                                        <td>{{row.outcome_facture.date | formatDate}}</td>
                                                        <td align="right">{{row.outcome_facture.payment_remaining | currency}}</td>
                                                        <td align="right">
                                                            <b-button
                                                                v-if="key === models.items.length - 1"
                                                                type="button"
                                                                variant="success"
                                                                class="btn-sm ml-1"
                                                                @click="openOutcomeFactureModal()"
                                                            >
                                                                <i class="fa fa-plus"></i>
                                                            </b-button>
                                                            <b-button type="button" variant="info" class="btn-sm" @click="openOutcomeFactureModal(key)">
                                                                <i class="fa fa-exchange"></i>
                                                            </b-button>
                                                            <b-button type="button" variant="danger" class="btn-sm" @click="models.items.splice(key, 1); calculate();">
                                                                <i class="fa fa-trash"></i>
                                                            </b-button>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </template>
                                            <tr v-if="!models.items.length">
                                                <td colspan="4" align="center" class="text-info-dark no-border"> No available data. </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" align="right" class="fw-700">Total: </td>
                                                <td align="right"  class="fw-700">{{models.total | currency}}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <input type="hidden" v-validate="'required'" v-model="models.items" data-vv-name="Facture">
                                <div v-if="errors.has('Facture')">
                                    <p class="text-danger text-center">{{ errors.first('Facture') }}</p>
                                </div>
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
                        <div>
                            <b-button type="submit" variant="primary" class="btn-min-width float-right">
                                <i class="fa fa-save mr-2"></i>
                                Save
                            </b-button>
                        </div>
                    </div>
                </template>
            </b-card>
            <SupplierModal ref="supplier" @selectSupplier="selectSupplier"/>
            <b-modal v-model="showOutcomeFactureModal" size="lg" title="Outcome Facture" hide-header hide-footer>
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="showOutcomeFactureModal = false"></i>
                    <h5 class="mb-4">Outcome Facture</h5>
                <div class="table-responsive">
                    <table class="table b-table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th class="text-right">Facture Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(of, idx) in availableOutcomeFactures" :key="of.id">
                                <td><b>{{ of.no }}</b></td>
                                <td>{{ of.date }}</td>
                                <td align="right">{{ of.payment_remaining | currency }}</td>
                                <td align="right">
                                    <button class="badge badge-primary" @click="selectOutcomeFactureFromModal(of)">
                                        <i class="fa fa-mouse-pointer mr-2"></i>
										Select
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!availableOutcomeFactures.length">
                                <td colspan="4" align="center" class="text-info-dark no-border">No available data.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                </b-card>
            </b-modal>
        </div>
    </form>
</template>
<script>
    import api from '@/utils/api.js'
    import ResponseAlert from '@/components/response_alert';
    import SupplierModal from '@/components/modals/supplier';
    import moment from 'moment';

    export default {
        name: 'FormOutcomeFactureRecap',
        components: {
            ResponseAlert,
            SupplierModal,
        },
        data() {
            return {
                config: {
                    uri: this.$route.meta.permission.link,
                },
                models: {
                    date: moment().format('YYYY-MM-DD'),
                    expired_date: moment().add(30, 'days').format('YYYY-MM-DD'),
                    supplier_id: "",
                    name: "",
                    address: "",
                    phone: "",
                    pic_name: "",
                    pic_phone: "",
                    payment_method_id: "",
                    payment_method: {},
                    payment_detail: {},
                    total: "",
                    items: [],
                },
                masters: {
                    payment_methods: [],
                },
                showOutcomeFactureModal: false,
                outcomeFactureModalIndex: null,
                availableOutcomeFactures: [],
            }
        },
        created() {
            let _ = this
            _.getById();
            _.getPaymentMethods();
            _.getFactures();
        },
        methods: {
            getById() {
                const _ = this;
                if (_.$route.params.id) {
                    _.$axios.get(`${api.outcome_facture_recap}/${_.$route.params.id}`)
                        .then(res => {
                            const { data } = res.data;
                            _.models.date = data.date;
                            _.models.expired_date = data.expired_date;
                            _.models.supplier_id = data.supplier_id;
                            _.models.name = data.name;
                            _.models.address = data.address;
                            _.models.phone = data.phone;
                            _.models.pic_name = data.pic_name;
                            _.models.pic_phone = data.pic_phone;
                            _.models.payment_method_id = data.payment_method_id;
                            _.models.payment_method = data.payment_method_detail;
                            _.models.payment_detail = data.payment_detail;
                            _.models.total = data.total;
                            _.models.items = data.items;
                            _.models.start_date = data.start_date;
                            _.models.end_date = data.end_date;
                        }).catch(() => _.$router.push({
                            name: 'page404'
                        }));
                }
            },
            selectSupplier(target, row){
                const _ = this;
                _.models.supplier_id = row.id;
                _.models.name = row.name;
                _.models.address = row.address;
                _.models.phone = row.phone;
                _.models.pic_name = row.pic_admin_name || "-";
                _.models.pic_phone = row.pic_admin_phone || "-";
                _.models.payment_detail = {
        			bank_name: row.bank_name || "",
        			account_number: row.no_account || "",
        			account_name: row.account_name || ""
    			};
                _.getFactures();
            },
            getPaymentMethods(){
                const _ = this;
                _.$axios
                .get(`${api.payment_method}`, {
                    params: {
                        status: 'active',
                        orderby: 'code',
                        sort: 'asc',
                    }
                })
                .then(res => _.masters.payment_methods = res.data.data.data);
            },
            setPaymentMethod(){
                const _ = this;
                _.masters.payment_methods.forEach((v) => {
                    if(v.id == _.models.payment_method_id){
                        _.models.payment_method = v;
                    }
                });
            },
            getFactures(){
                const _ = this;
                if(_.models.supplier_id){
                    _.$axios
                    .get(`${api.outcome_facture}`, {
                        params: {
                            supplier_id: _.models.supplier_id,
                            branch_id: _.$store.state.user.branch_id,
                            status: 'unpaid',
                            orderby: 'date',
                            sort: 'asc',
                            per_page: 'All'
                        }
                    })
                    .then(res => {
                        _.models.items = [];
                        res.data.data.forEach((v) => {
                            _.models.items.push({
                                id: 0,
                                outcome_facture: v,
                                note: ''
                            });
                        });
                        _.calculate();
                    });
                }
            },
            calculate(){
                const _ = this;
                _.models.total = 0;
                _.models.items.forEach((v) => {
                    _.models.total += Number(v.outcome_facture.payment_remaining);
                });
            },
            setExpiredAt(){
                const _ = this;
                _.models.expired_at = moment(_.models.date).add(30, 'days').format('YYYY-MM-DD');
            },
            save() {
                const _ = this;
                _.$validator.validate().then(valid => {
                    if (valid) {
                        let request = "";
                        if (!_.$route.params.id) {
                            request = _.$axios.post(api.outcome_facture_recap, _.models);
                        } else {
                            request = _.$axios.post(`${api.outcome_facture_recap}/${_.$route.params.id}`, _.models);
                        }
                        request
                            .then((resp) => {
                                _.$router.push({
                                    name: "viewOutcomeFactureRecap",
                                    params: {
                                        id: resp.data.data.outcome_facture_recap.id
                                    }
                                })
                            })
                            .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
                    } else {
                        window.scrollTo(0, 0);
                    }
                });
            },
            openOutcomeFactureModal(index = null) {
                const _ = this;
                _.outcomeFactureModalIndex = index;
                if (_.models.supplier_id) {
                    _.$axios.get(`${api.outcome_facture}`, {
                        params: {
                            supplier_id: _.models.supplier_id,
                            branch_id: _.$store.state.user.branch_id,
                            status: 'unpaid',
                            orderby: 'date',
                            sort: 'asc',
                            per_page: 'All'
                        }
                    }).then(res => {
                        const selectedIds = _.models.items.map(i => i.outcome_facture.id);
                        let currentId = null;
                        if (
                            index !== null &&
                            _.models.items[index] &&
                            _.models.items[index].outcome_facture &&
                            _.models.items[index].outcome_facture.id
                        ) {
                            currentId = _.models.items[index].outcome_facture.id;
                        }
                        _.availableOutcomeFactures = res.data.data.filter(v => {
                            if (index === null) {
                                return !selectedIds.includes(v.id);
                            } else {
                                if (v.id === currentId) return true;
                                return !selectedIds.includes(v.id);
                            }
                        });
                        if (index !== null && currentId) {
                            const exists = _.availableOutcomeFactures.some(v => v.id === currentId);
                            if (!exists) {
                                _.availableOutcomeFactures.push(_.models.items[index].outcome_facture);
                            }
                        }
                        _.showOutcomeFactureModal = true;
                    });
                }
            },
            selectOutcomeFactureFromModal(of) {
                const _ = this;
                if (_.outcomeFactureModalIndex === null) {
                    _.models.items.push({
                        id: 0,
                        outcome_facture: of,
                        note: ''
                    });
                } else {
                    _.models.items[_.outcomeFactureModalIndex].outcome_facture = of;
                    _.models.items[_.outcomeFactureModalIndex].note = '';
                }
                _.calculate();
                _.showOutcomeFactureModal = false;
            },
        },
    }
</script>