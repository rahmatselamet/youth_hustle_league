<template>
    <form class="form-horizontal" @submit.prevent="save">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </div>
                <ResponseAlert ref="response" />
                <!-- Employee Information -->
                <b-row class="row-section mx-0">
                    <b-col md="3" class="py-3 title-section">
                        Employee Information
                    </b-col>
                    <b-col md="9" class="py-3">
                        <div class="form-group-border p-2">
                            <div class="text-center">
                                <input type="hidden" v-model="models.employee_id" v-validate="'required'" data-vv-name="Employee">
                                <a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('employee_id')">
                                    <i class="fa fa-search mr-2" /> Search Employee
                                </a>
                            </div>
                            <b-form-group class="mt-2" v-if="models.employee.id">
                                <b>Name</b> : {{ models.employee.name }} <br>
                                <b>Address</b> : {{ models.employee.address }}<br>
                                <template v-if="models.employee.city && models.employee.province">
                                    {{ models.employee.city.name }} {{ models.employee.province.name }}<br>
                                </template>
                                <b>Phone</b> : {{ models.employee.phone || '-' }} <br>
                            </b-form-group>
                        </div>
                        <div v-if="errors.has('Employee')">
                            <p class="text-danger text-center">{{ errors.first('Employee') }}</p>
                        </div>
                    </b-col>
                </b-row>
                <!-- Warranty Claim Information -->
                <b-row class="row-section mx-0">
                    <b-col md="3" class="py-3 title-section">
                        Warranty Claim Information
                    </b-col>
                    <b-col md="9" class="py-3">
                        <b-form-group label="Purchase Order No" v-bind:class="{'is-invalid': errors.has('Purchase Order No')}">
                            <b-form-input v-model="models.purchase_order_no" @change="onChangePurchaseOrder" v-validate="'required'" data-vv-name="Purchase Order No"></b-form-input>
                            <div v-if="errors.has('Purchase Order No')">
                                <p class="text-danger">{{ errors.first('Purchase Order No') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group label="Supplier">
                            <b-form-input v-model="models.supplier_name" readonly></b-form-input>
                        </b-form-group>
                        <!-- Tabel Part -->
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
                                <template v-if="models.parts && models.parts.length > 0">
                                    <tr v-for="(v,k) in models.parts" :key="k">
                                        <td>
                                            <div class="form-group-border">
                                                <div v-if="!v.part.id" class="text-center">
                                                    <a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="showPartModal(k)">
                                                        <i class="fa fa-search mr-2" />Search Part
                                                    </a>
                                                </div>
                                                <div v-else class="my-1 cursor-pointer" @click="showPartModal(k)">
                                                    <p class="m-0 fw-700">{{ v.part.barcode }}</p>
                                                    <p class="m-0">{{ v.part.part_name }}</p>
                                                    <p class="m-0">Stock : {{ v.part.stock }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="number" min="0" step="0.001" class="form-control text-right" v-model="v.qty" />
                                        </td>
                                        <td align="right">
                                            <money v-model="v.price" required class="form-control text-right"/>
                                        </td>
                                        <td align="right">
                                            {{(v.price * v.qty) | currency}}
                                        </td>
                                        <td align="center">
                                            <a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                            <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="removePart(k)">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else>
                                    <td colspan="5" align="center">
                                        <a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm">
                                            <i class="fa fa-plus mr-2"/>
                                            Part
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <b-form-group label="Method" v-bind:class="{'is-invalid': errors.has('Method')}">
                            <select v-model="models.method" v-validate="'required'" data-vv-name="Method" class="form-control">
                                <option value="">Select Method</option>
                                <option value="exchange_goods">Exchange Goods</option>
                                <option value="money_back">Money Back</option>
                                <option value="cut_bills">Cut Bills</option>
                            </select>
                            <div v-if="errors.has('Method')">
                                <p class="text-danger">{{ errors.first('Method') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group label="Note">
                            <textarea rows="3" class="form-control" v-model="models.note"></textarea>
                        </b-form-group>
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
            <EmployeeModal ref="employee_modal" @selectEmployee="selectEmployee"/>
            <PartModal ref="part_modal" :fromWarrantyClaim="true" @selectPart="selectPart"/>
        </div>
    </form>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import EmployeeModal from '@/components/modals/employee';
import PartModal from '@/components/modals/part';
import moment from 'moment';

export default {
    name: 'FormPartWarrantyClaim',
    components: {
        ResponseAlert,
        EmployeeModal,
        PartModal,
    },
    data() {
        return {
            models: {
                employee_id: "",
                employee: {},
                purchase_order_no: "",
                purchase_order_id: "",
                supplier_id: "",
                supplier_name: "",
                method: "",
                note: "",
                parts: [],
            },
            poParts: [],
        }
    },
    created() {
        if (this.$route.params.id) {
            this.getById();
        }
    },
    methods: {
        async getById() {
            const id = this.$route.params.id;
            const res = await this.$axios.get(`${api.part_warranty_claim}/${id}`);
            const data = res.data.data;

            // Isi semua field dari data backend
            this.models.employee_id = data.employee_id;
            this.models.employee = data.employee || {};
            this.models.purchase_order_id = data.purchase_order_id;
            this.models.purchase_order_no = data.purchase_order ? data.purchase_order.no : '';
            this.models.supplier_id = data.supplier_id;
            this.models.supplier_name = data.supplier ? data.supplier.name : '';
            this.models.method = data.method;
            this.models.note = data.note;
            // Isi parts dari items relasi
            this.models.parts = (data.items || []).map(item => ({
                part_id: item.part_id,
                part: item.part || { barcode: item.barcode, part_name: item.part_name },
                price: item.price,
                qty: item.qty,
            }));

            // Ambil semua part PO untuk modal part
            if (data.purchase_order_id) {
                const poRes = await this.$axios.get(`${api.po}/${this.models.purchase_order_no}`);
                this.poParts = poRes.data.data.items || [];
            }
        },
        selectEmployee(target, row){
            this.models.employee_id = row.id;
            this.models.employee = row;
        },
        async onChangePurchaseOrder() {
            const poNo = this.models.purchase_order_no;
            if (!poNo) return;
            // Ambil PO detail dari API, hanya status received
            const res = await this.$axios.get(`${api.po}/${poNo}`);
            const po = res.data.data;
            if (!po || po.status !== 'received') {
                this.$refs.response.setResponse('PO not found or not received', 'danger');
                this.models.supplier_id = '';
                this.models.supplier_name = '';
                this.poParts = [];
                this.models.parts = [];
                return;
            }
            this.models.purchase_order_id = po.id;
            this.models.supplier_id = po.supplier_id;
            this.models.supplier_name = po.supplier ? po.supplier.name : '';
            this.poParts = po.items || [];
            this.models.parts = [];
        },
        showPartModal(idx) {
            // Ambil part_id dari poParts (hasil get PO)
            const allowedPartIds = this.poParts.map(p => p.part_id);
            this.$refs.part_modal.show(
                idx, '', '', false, '', false, this.models.parts.map(p => p.part_id), true, allowedPartIds
            );
        },
        addParts() {
            if (!this.poParts.length) {
                this.$refs.response.setResponse('Please select a valid PO first.', 'danger');
                return;
            }
            this.models.parts.push({
                part_id: 0,
                part: {},
                price: 0,
                qty: 1,
            });
        },
        removePart(idx) {
            this.models.parts.splice(idx, 1);
        },
        async selectPart(target, row) {
            // Validasi duplikat
            if (this.models.parts.some((p, i) => p.part_id === row.id && i !== target)) {
                this.$refs.response.setResponse('Part has been selected !', 'danger');
                return;
            }
            this.models.parts[target].part = row;
            this.models.parts[target].part_id = row.id;

            // Ambil price dari purchase_order_facture_items
            const poId = this.models.purchase_order_id;
            const partId = row.id;
            let price = null;
            try {
                const res = await this.$axios.get('/purchase-order-facture/items/last-price', {
                    params: { purchase_order_id: poId, part_id: partId }
                });
                price = res.data.price;
            } catch (e) {}
            // Fallback ke hpp jika price tidak ada
            this.models.parts[target].price = price !== null ? price : row.hpp;
        },
        save() {
            const _ = this;
            _.$validator.validate().then(valid => {
                if (valid) {
                    // Validasi part tidak duplikat
                    const partIds = _.models.parts.map(p => p.part_id);
                    const hasDuplicate = partIds.length !== new Set(partIds).size;
                    if (hasDuplicate) {
                        _.$refs.response.setResponse('Part cannot be duplicated!', 'danger');
                        return;
                    }
                    // Validasi minimal 1 part
                    if (!_.models.parts.length) {
                        _.$refs.response.setResponse('Please add at least 1 part.', 'danger');
                        return;
                    }
                    // Validasi qty dan price
                    for (let i = 0; i < _.models.parts.length; i++) {
                        const p = _.models.parts[i];
                        if (!p.part.id || !p.qty || !p.price) {
                            _.$refs.response.setResponse('Complete the part, qty, and price !', 'danger');
                            return;
                        }
                    }
                    // Submit ke API
                    let payload = {
                        branch_id: this.$cookies.get('branchId'),
                        employee_id: _.models.employee_id,
                        purchase_order_id: _.models.purchase_order_id,
                        supplier_id: _.models.supplier_id,
                        method: _.models.method,
                        note: _.models.note,
                        parts: _.models.parts.map(p => ({
                            part_id: p.part_id,
                            barcode: p.part.barcode,
                            part_name: p.part.part_name,
                            qty: p.qty,
                            price: p.price,
                        })),
                    };
                    
                    if (this.$route.params.id) {
                        // EDIT: UPDATE DATA
                        _.$axios.post(`${api.part_warranty_claim}/${this.$route.params.id}`, payload)
                            .then(resp => {
                                _.$router.push({
                                    name: "viewPartWarrantyClaim",
                                    params: { id: resp.data.data.id }
                                });
                            })
                            .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
                    } else {
                        // ADD: CREATE DATA BARU
                        _.$axios.post(api.part_warranty_claim, payload)
                            .then(resp => {
                                _.$router.push({
                                    name: "viewPartWarrantyClaim",
                                    params: { id: resp.data.data.id }
                                });
                            })
                            .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
                    }
                } else {
                    window.scrollTo(0, 0);
                }
            });
        },
    },
}
</script>