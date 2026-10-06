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
                        <b-form-group class="col-md-3" label="Type">
                            <b-form-select v-model="config.search.type" @change="onTypeChange">
                                <option :value="null">Select Type</option>
                                <option value="SO">Sales Order</option>
                                <option value="WO">Work Order</option>
                            </b-form-select>
                        </b-form-group>

                        <b-form-group
                            v-if="config.search.type"
                            class="col-md-3"
                            label="Follow Up Date"
                        >
                            <b-form-input
                                type="date"
                                v-model="config.search.follow_up_date"
                                @change="get"
                            />
                        </b-form-group>

                        <b-form-group
                            v-if="config.search.type === 'SO'"
                            class="col-md-3"
                            label="No Transaction After"
                        >
                            <b-form-select v-model="config.search.no_transaction_after" @change="get">
                                <option :value="null">Select Period</option>
                                <option value="1">1 Month</option>
                                <option value="3">3 Months</option>
                                <option value="6">6 Months</option>
                                <option value="12">1 Year</option>
                            </b-form-select>
                        </b-form-group>

                        <template v-if="config.search.type === 'SO' && !config.search.no_transaction_after">
                            <b-form-group class="col-md-4" label="Part">
                                <div class="input-group">
                                    <input
                                        type="text"
                                        class="form-control"
                                        :value="selectedPartLabel"
                                        readonly
                                        placeholder="Select part"
                                    />
                                    <div class="input-group-prepend">
                                        <div class="input-group-text cursor-pointer" @click="openPartModal">
                                            <i class="fa fa-search"></i>
                                        </div>
                                    </div>
                                </div>
                            </b-form-group>
                        </template>

                        <div class="col-md-2 d-flex align-items-end mb-3">
                            <button @click="reset" class="btn-action text-muted">
                                <i class="fa fa-refresh mr-2"></i>
                                Reset
                            </button>
                        </div>
                    </b-row>
                </div>

                <b-col sm="12">
                    <div class="table-responsive table-brown">
                        <table class="table b-table table-striped">
                            <thead v-if="config.rows.length">
                                <tr>
                                    <th>No. Document</th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Last Transaction</th>
                                    <th v-if="config.search.type === 'SO'">Order Cycle</th>
                                    <th v-if="$store.state.permission.read_checkbox" class="text-center">Done</th>
                                    <th v-if="$store.state.permission.read_checkbox">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="config.rows.length">
                                    <tr v-for="(row, index) in config.rows" :key="row.id">
                                        <td>
                                            <b>
                                                <a href="javascript:void(0);" @click="showDocument(row)">
                                                    {{ row.no }}
                                                </a>
                                            </b>
                                        </td>
                                        <td>{{ row.date | formatDate }}</td>
                                        <td>
                                            <b>{{ row.name }}</b><br>
                                            <template v-if="config.search.type === 'WO'">
                                                <span class="text-muted">
                                                    {{ row.vehicle_number || '-' }}
                                                    <a
                                                        v-if="row.vehicle_number && row.vehicle_number !== '-'"
                                                        href="javascript:void(0);"
                                                        class="ml-1"
                                                        title="Vehicle History"
                                                        @click="openVehicleHistory(row.vehicle_number)"
                                                    >
                                                        <i class="fa fa-history text-success"></i>
                                                    </a>
                                                </span><br>
                                            </template>
                                            <span class="text-muted">
                                                {{ row.customer_detail.address }}
                                            </span>
                                        </td>
                                        <td>{{ row.phone }}</td>
                                        <td>
                                            <template v-if="row.last_transaction">
                                                {{ row.last_transaction | formatDate }}<br>
                                                <span class="text-muted">{{ getFollowUpStatus(row) }}</span>
                                                <br v-if="shouldFollowUpNow(row)">
                                                <span v-if="shouldFollowUpNow(row)" class="text-danger">Follow Up Now</span>
                                            </template>
                                        </td>
                                        <td v-if="config.search.type === 'SO'">
                                            <template v-if="row.order_cycle !== null && row.order_cycle !== undefined">
                                                {{ row.order_cycle }} Days
                                            </template>
                                            <template v-else>-</template>
                                        </td>
                                        <td v-if="$store.state.permission.read_checkbox" class="text-center">
                                            <input
                                                type="checkbox"
                                                :checked="row.is_done"
                                                @change="toggleDone(row, $event.target.checked)"
                                                :disabled="!$store.state.permission.update_checkbox"
                                            />
                                        </td>
                                        <td v-if="$store.state.permission.read_checkbox">
                                            <input
                                                type="text"
                                                class="form-control form-control-sm"
                                                v-model="row.note"
                                                @blur="saveNote(row)"
                                                placeholder="Input note"
                                                :readonly="!$store.state.permission.update_checkbox"
                                            />
                                        </td>
                                    </tr>
                                </template>

                                <tr v-if="!config.rows.length">
                                    <td :colspan="colspan" align="center" class="text-info-dark no-border">
                                        No available data.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </b-col>
            </b-row>
        </b-card>
        <PartModal ref="partModal" @selectPart="selectPart" />
        <b-modal id="viewDocModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('viewDocModal')"></i>
                <iframe
                    v-if="config.reference_link"
                    :src="config.reference_link"
                    width="100%"
                    height="700"
                    frameBorder="0"
                ></iframe>
            </b-card>
        </b-modal>
        <b-modal id="followUpVehicleHistoryModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('followUpVehicleHistoryModal')"></i>
                <h5 class="my-4 form-subtitle">Vehicle History</h5>
                <ReportUnitService
                    :vehicleNumber="vehicleHistoryNumber"
                    :fromViewWo="true"
                    @close="closeVehicleHistory"
                />
            </b-card>
        </b-modal>
    </div>
</template>

<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
import PartModal from '@/components/modals/part'
import ReportUnitService from '@/views/report/unit_service/index.vue'
import moment from 'moment'

export default {
    name: 'ReportFollowUp',
    components: {
        ResponseAlert,
        PartModal,
        ReportUnitService,
    },
    data() {
        return {
            config: {
                api: api.follow_up_report,
                rows: [],
                reference_link: "",
                search: {
                    branch_id: this.$cookies.get('branchId'),
                    type: null,
                    follow_up_date: moment().format('YYYY-MM-DD'),
                    part_id: null,
                    no_transaction_after: null,
                },
            },
            selectedPart: null,
            vehicleHistoryNumber: null,
        }
    },
    computed: {
        selectedPartLabel() {
            if (!this.selectedPart) return ''
            return this.selectedPart.code + ' - ' + this.selectedPart.part_name
        },
        colspan() {
            // No. Document, Date, Name, Phone, Last Transaction = 5
            let col = 5
            if (this.$store.state.permission.read_checkbox) {
                col += 2 // Done + Note
            }
            if (this.config.search.type === 'SO') {
                col += 1 // Order Cycle
            }
            return col
        },
    },
    methods: {
        onTypeChange() {
            this.config.rows = []
            this.selectedPart = null
            this.config.search.part_id = null
            this.config.search.no_transaction_after = null
            this.get()
        },
        openPartModal() {
            this.$refs.partModal.show(
                'followUpPart',
                '',
                '',
                true,
                '',
                false,
                [],
                false,
                [],
                { follow_up: true }
            )
        },
        selectPart(target, row) {
            this.selectedPart = row
            this.config.search.part_id = row.id
            this.get()
        },
        showDocument(row) {
            this.config.reference_link = row.reference_link
            this.$bvModal.show('viewDocModal')
        },
        async get() {
            if (!this.config.search.type) {
                this.config.rows = []
                return
            }

            if (!this.config.search.follow_up_date) {
                this.config.rows = []
                return
            }

            if (this.config.search.type === 'SO' && !this.config.search.no_transaction_after && !this.config.search.part_id) {
                this.config.rows = []
                return
            }

            try {
                const res = await this.$axios.get(this.config.api, {
                    params: this.config.search
                })

                this.config.rows = res.data.data || []
            } catch (error) {
                this.config.rows = []
                this.$refs.response.setResponse(
                    (error && error.response && error.response.data && error.response.data.message)
                        ? error.response.data.message
                        : 'Failed to load follow up data',
                    'danger'
                )
            }
        },
        async toggleDone(row, checked) {
            if (!this.$store.state.permission.update_checkbox) {
                return
            }

            const moduleType = this.config.search.type
            // const partId = moduleType === 'SO' ? this.config.search.part_id : null
            const partId = moduleType === 'SO' && !this.config.search.no_transaction_after ? this.config.search.part_id : null

            try {
                if (checked) {
                    await this.$axios.post(api.report + '/follow-up/checklist', {
                        module_type: moduleType,
                        module_id: row.id,
                        part_id: partId,
                        follow_up_date: this.config.search.follow_up_date,
                        customer_detail: row.customer_detail,
                        note: row.note || '',
                    })
                    row.is_done = true
                } else {
                    await this.$axios.delete(api.report + '/follow-up/checklist', {
                        data: {
                            module_type: moduleType,
                            module_id: row.id,
                            part_id: partId,
                            follow_up_date: this.config.search.follow_up_date,
                        }
                    })
                    row.is_done = false
                }
            } catch (error) {
                this.$refs.response.setResponse(
                    (error && error.response && error.response.data && error.response.data.message)
                        ? error.response.data.message
                        : 'Failed to update checklist',
                    'danger'
                )
                this.get()
            }
        },
        async saveNote(row) {
            if (!this.$store.state.permission.update_checkbox) {
                return
            }

            if (!row.is_done) {
                return
            }

            const moduleType = this.config.search.type
            // const partId = moduleType === 'SO' ? this.config.search.part_id : null
            const partId = moduleType === 'SO' && !this.config.search.no_transaction_after ? this.config.search.part_id : null

            try {
                await this.$axios.post(api.report + '/follow-up/checklist', {
                    module_type: moduleType,
                    module_id: row.id,
                    part_id: partId,
                    follow_up_date: this.config.search.follow_up_date,
                    customer_detail: row.customer_detail,
                    note: row.note || '',
                })
            } catch (error) {
                this.$refs.response.setResponse(
                    (error && error.response && error.response.data && error.response.data.message)
                        ? error.response.data.message
                        : 'Failed to save note',
                    'danger'
                )
            }
        },
        getFollowUpStatus(row) {
            if (!row.date || !row.last_transaction) {
                return ''
            }

            const date = moment(String(row.date)).startOf('day')
            const lastTransaction = moment(String(row.last_transaction)).startOf('day')

            // Jika date >= last_transaction -> sudah saatnya follow up
            if (date >= lastTransaction) {
                return 'Follow Up'
            }

            // Jika date < last_transaction -> hitung selisih hari ini - last_transaction
            const daysAgo = moment().startOf('day').diff(lastTransaction, 'days')

            // Kalau last_transaction hari ini juga, tampilkan Today (hindari "0 days ago")
            if (daysAgo < 1) {
                return 'Today'
            }

            return daysAgo + ' days ago'
        },
        shouldFollowUpNow(row) {
            if (!row.last_transaction) {
                return false
            }

            // Hanya berlaku jika order cycle tersedia (type SO)
            // Untuk tipe WO, order_cycle tidak ada -> selalu false
            if (row.order_cycle === null || row.order_cycle === undefined) {
                return false
            }

            const lastTransaction = moment(String(row.last_transaction)).startOf('day')
            const daysAgo = moment().startOf('day').diff(lastTransaction, 'days')

            // Tampilkan "Follow Up Now" jika sudah lewat / sama dengan order cycle
            return daysAgo >= row.order_cycle
        },
        reset() {
            this.config.rows = []
            this.selectedPart = null
            this.config.search.type = null
            this.config.search.follow_up_date = moment().format('YYYY-MM-DD')
            this.config.search.part_id = null
            this.config.search.no_transaction_after = null
        },
        openVehicleHistory(vehicleNumber) {
            this.vehicleHistoryNumber = vehicleNumber
            this.$bvModal.show('followUpVehicleHistoryModal')
        },
        closeVehicleHistory() {
            this.$bvModal.hide('followUpVehicleHistoryModal')
        },
    },
}
</script>