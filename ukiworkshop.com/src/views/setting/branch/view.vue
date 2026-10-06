<template>
    <form class="form-horizontal">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">
                        {{ $route.meta.label }}
                        <span class="badge badge-primary">{{ models.code }}</span>
                    </strong>
                </div>
                <ResponseAlert ref="response" />
                <b-row>
                    <b-col md="12" class="mb-2 mx-auto">
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Branch Name</label>
                            <div class="col-md-10">
                                {{ models.name }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Address</label>
                            <div class="col-md-10">
                                {{ models.address }} , {{ models.city ? models.city.name : "-" }} {{ models.province ?
                                    models.province.name : "-" }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Map Point</label>
                            <div class="col-md-10">
                                <template v-if="models.map_point">
                                    <a href="javascript:void(0);" @click="openMapsPopup(models.map_point)">
                                        <i class="fa fa-map-marker text-danger mr-2"></i>Open Maps
                                    </a>
                                </template>
                                <template v-else>-</template>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Latitude</label>
                            <div class="col-md-10">
                                {{ models.latitude || '-' }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Longitude</label>
                            <div class="col-md-10">
                                {{ models.longitude || '-' }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Phone</label>
                            <div class="col-md-10">
                                {{ models.phone }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Email</label>
                            <div class="col-md-10">
                                {{ models.email }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Number Of Employees</label>
                            <div class="col-md-10">
                                {{ models.number_of_employees || '-' }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Total Land Area</label>
                            <div class="col-md-10">
                                {{ models.total_land_area || '-' }} <strong>m<sup>2</sup></strong>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Main Voltage</label>
                            <div class="col-md-10">
                                {{ models.main_voltage || '-' }} VA
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Point Persentage</label>
                            <div class="col-md-10">
                                {{ models.point_percentage }}%
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Flat Rate</label>
                            <div class="col-md-10">
                                {{ models.flat_rate || '-' }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Total Employee</label>
                            <div class="col-md-10">
                                {{ models.count_employee || '-' }}
                            </div>
                        </div>

                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Scale Up Target Unit</label>
                            <div class="col-md-10">
                                {{ models.scale_up_target_unit || '-' }}%
                            </div>
                        </div>

                        <h5 class="my-4 form-subtitle">Work Hours Component</h5>
                        <!-- <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Work Start Time</label>
                            <div class="col-md-10">
                                {{ models.clock_in }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Work End Time</label>
                            <div class="col-md-10">
                                {{ models.clock_out }}
                            </div>
                        </div> -->
                        <div class="form-group row mb-1" v-if="shifts.length">
                            <label class="col-md-2 col-form-label">Shift Name</label>
                            <label class="col-md-3 col-form-label">Clock In</label>
                            <label class="col-md-3 col-form-label">Clock Out</label>
                        </div>
                        <div class="form-group row mb-1" v-for="(shift, idx) in shifts" :key="shift.id">
                            <div class="col-md-2">{{ shift.name }}</div>
                            <div class="col-md-3">{{ shift.clock_in }}</div>
                            <div class="col-md-3">{{ shift.clock_out }}</div>
                        </div>
                        <div v-if="!shifts.length" class="form-group row mb-1">
                            <div class="col-md-12 text-muted">No shift data available.</div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Daily Work Hours</label>
                            <div class="col-md-10">
                                {{ models.daily_work_hour }} Hours
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Weekly Work Days</label>
                            <div class="col-md-10">
                                {{ models.weekly_work_day }} Days
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Monthly Work Days</label>
                            <div class="col-md-10">
                                {{ models.montly_work_day }} Days
                            </div>
                        </div>
                        <h5 class="my-4 form-subtitle">Salary Component</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Weekly Bonnus</label>
                            <div class="col-md-10">
                                {{ models.weekly_bonus | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Meal Allowance</label>
                            <div class="col-md-10">
                                {{ models.meal_allowance | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Transportation Allowance / day</label>
                            <div class="col-md-10">
                                {{ models.transportation_allowance | currency }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Healthy Allowance</label>
                            <div class="col-md-10">
                                {{ models.healthy_allowance | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Overtime Fee / Hour</label>
                            <div class="col-md-10">
                                {{ models.overtime_fee | currency}}
                            </div>
                        </div>

                        <!-- Employe -->
                        <h5 class="my-4 form-subtitle" v-if="models.employee.length > 0">Employee Information</h5>
                        <div v-for="(v, i) in models.employee" :key="i">
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Name</label>
                                <div class="col-md-10">
                                    {{ v.name || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Gender</label>
                                <div class="col-md-10">
                                    {{ v.gender === 'L' ? 'Male' : 'Female' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Identity Card Number</label>
                                <div class="col-md-10">
                                    {{ v.identity_card_number || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Birth Place</label>
                                <div class="col-md-10">
                                    {{ v.birth_place || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Date of Birth</label>
                                <div class="col-md-10">
                                    {{ v.dob | formatDate }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Phone</label>
                                <div class="col-md-10">
                                    {{ v.phone || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Email</label>
                                <div class="col-md-10">
                                    {{ v.email || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Status</label>
                                <div class="col-md-10">
                                    {{ v.status || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Position</label>
                                <div class="col-md-10">
                                    Kabeng
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Date of Start Work</label>
                                <div class="col-md-10">
                                    {{ v.start_work | formatDate }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Salary Group</label>
                                <div class="col-md-10">
                                    {{ v.salary_group || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Account Number</label>
                                <div class="col-md-10">
                                    {{ v.account_number || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Clothes Size</label>
                                <div class="col-md-10">
                                    {{ v.clothes_size || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Trouser Size</label>
                                <div class="col-md-10">
                                    {{ v.trouser_size || '-' }}
                                </div>
                            </div>
                            <div class="form-group row mb-1">
                                <label class="col-md-2 col-form-label">Shoe Size</label>
                                <div class="col-md-10">
                                    {{ v.shoe_size || '-' }}
                                </div>
                            </div>
                        </div>

                        <!-- Target -->
                        <h5 class="my-4 form-subtitle">Target Information</h5>
                            <div class="form-group row mb-1">
                                <div class="col-md-2">
                                    <select v-model="selectedYear" class="form-control">
                                        <option value=null>Select Year</option>
                                        <option v-for="opt in yearOptions" :key="opt.value" :value="opt.value">{{ opt.text }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3 align-items-center d-flex">
                                    <b-button type="button" variant="default" @click="submitYear">
                                        <i class="fa fa-arrow-down mr-2"></i>
                                        Submit
                                    </b-button>
                                    <button type="button" variant="success" @click="generateTarget"
                                        v-if="$store.state.permission.generate" class="btn-action text-success">
                                        <i class="fa fa-cogs mr-2"></i>
                                        Generate
                                    </button>
                                </div>
                            </div>

                        <!-- <h5 class="my-4 form-subtitle">Target Information</h5>
                        <div class="form-group row mb-1">
                            <div class="col-md-6">
                                <select v-model="selectedYear" class="form-control">
                                    <option value=null>Select Year</option>
                                    <option value="2023"> 2023</option>
                                    <option value="2024"> 2024</option>
                                    <option value="2025"> 2025</option>
                                    <option value="2026"> 2026</option>
                                    <option value="2027"> 2027</option>
                                    <option value="2028"> 2028</option>
                                    <option value="2029"> 2029</option>
                                </select>
                            </div>
                            <div class="col-md-1 mr-2">
                                <b-button type="button" variant="primary" @click="submitYear">Submit</b-button>
                            </div>
                            <div class="col-md-2">
                                <b-button type="button" variant="success" @click="generateTarget"
                                    v-if="$store.state.permission.generate">Generate</b-button>
                            </div>
                        </div> -->


                        <!-- <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Revenue</h4>
                                </div>

                                <div v-if="models.budget_prediction.revenue">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalRevenue | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1" v-for="(v, i) in models.budget_prediction.revenue"
                                        :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Sales Order </h4>
                                </div>

                                <div v-if="models.budget_prediction.sales_order">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalSalesOrder | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1"
                                        v-for="(v, i) in models.budget_prediction.sales_order" :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Unit</h4>
                                </div>

                                <div v-if="models.budget_prediction.unit">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalUnit | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1" v-for="(v, i) in models.budget_prediction.unit"
                                        :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Purchase Order</h4>
                                </div>

                                <div v-if="models.budget_prediction.purchase_order">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalPurchaseOrder | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1"
                                        v-for="(v, i) in models.budget_prediction.purchase_order" :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Service</h4>
                                </div>

                                <div v-if="models.budget_prediction.service">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalService | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1" v-for="(v, i) in models.budget_prediction.service"
                                        :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Outcome</h4>
                                </div>

                                <div v-if="models.budget_prediction.outcome">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalOutcome | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1" v-for="(v, i) in models.budget_prediction.outcome"
                                        :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Parts</h4>
                                </div>

                                <div v-if="models.budget_prediction.part">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalPart | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1" v-for="(v, i) in models.budget_prediction.part"
                                        :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group row mb-1">
                                    <h4 class="col-md-12 mt-3">Nett </h4>
                                </div>

                                <div v-if="models.budget_prediction.nett">
                                    <div class="form-group row mb-1">
                                        <label class="col-md-3">{{ totalNett | currency }}</label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Year</label>
                                        </div>
                                    </div>
                                    <div class="form-group row mb-1" v-for="(v, i) in models.budget_prediction.nett"
                                        :key="i">
                                        <label class="col-md-3">{{ v.amount | currency }} </label>
                                        <div class="col-md-9">
                                            <label for="outcome"> / Quarter {{ v.quarter }}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                        <table class="table mt-3">
                            <thead>
                                <tr>
                                    <th>Year / Quarter</th>
                                    <th>Revenue</th>
                                    <th>Nett</th>
                                    <th>Unit</th>
                                    <th>Service</th>
                                    <th>Part</th>
                                    <th>Sales Order</th>
                                    <th>Purchase Order</th>
                                    <th>Outcome</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ selectedYear }}</td>
                                    <td>{{ totalRevenue | currency }}</td>
                                    <td>{{ totalNett | currency }}</td>
                                    <td>{{ totalUnit | currency }}</td>
                                    <td>{{ totalService | currency }}</td>
                                    <td>{{ totalPart | currency }}</td>
                                    <td>{{ totalSalesOrder | currency }}</td>
                                    <td>{{ totalPurchaseOrder | currency }}</td>
                                    <td>{{ totalOutcome | currency }}</td>
                                </tr>
                                <tr v-for="q in [1,2,3,4]" :key="q">
                                    <td>Quarter {{ q }}</td>
                                    <td>{{ models.budget_prediction.revenue && models.budget_prediction.revenue[q-1] ? formatCurrency(models.budget_prediction.revenue[q-1].amount) : '-' }}</td>
                                    <td>{{ models.budget_prediction.nett && models.budget_prediction.nett[q-1] ? formatCurrency(models.budget_prediction.nett[q-1].amount) : '-' }}</td>
                                    <td>{{ models.budget_prediction.unit && models.budget_prediction.unit[q-1] ? formatCurrency(models.budget_prediction.unit[q-1].amount) : '-' }}</td>
                                    <td>{{ models.budget_prediction.service && models.budget_prediction.service[q-1] ? formatCurrency(models.budget_prediction.service[q-1].amount) : '-' }}</td>
                                    <td>{{ models.budget_prediction.part && models.budget_prediction.part[q-1] ? formatCurrency(models.budget_prediction.part[q-1].amount) : '-' }}</td>
                                    <td>{{ models.budget_prediction.sales_order && models.budget_prediction.sales_order[q-1] ? formatCurrency(models.budget_prediction.sales_order[q-1].amount) : '-' }}</td>
                                    <td>{{ models.budget_prediction.purchase_order && models.budget_prediction.purchase_order[q-1] ? formatCurrency(models.budget_prediction.purchase_order[q-1].amount) : '-' }}</td>
                                    <td>{{ models.budget_prediction.outcome && models.budget_prediction.outcome[q-1] ? formatCurrency(models.budget_prediction.outcome[q-1].amount) : '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </b-col>
                </b-row>
                <template #footer>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="button" variant="light" class="btn-action text-muted"
                                @click="$router.go(-1)">
                                <i class="fa fa-arrow-left mr-2"></i>
                                Back
                            </button>
                        </div>
                        <div class="d-flex align-items-center">
                            <button v-if="$store.state.permission.delete" type="button" @click="destroy()" title="Delete"
                                class="btn-action text-danger">
                                <i class="fa fa-trash mr-1"></i>
                                Delete
                            </button>
                            <button
                                v-if="showUpdatePriceButton && $store.state.user.role_id === 1"
                                variant="tinfo"
                                class="btn-action text-tinfo mr-2"
                                @click="updateAllServicePrices"
                            >
                                <i class="fa fa-refresh mr-1"></i>
                                Update All Service Prices
                            </button>
                            <router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`'
                                title="Edit" class="btn btn-primary">
                                <i class="fa fa-pencil mr-2"></i>
                                Edit
                            </router-link>
                        </div>
                    </div>
                </template>
            </b-card>
        </div>
    </form>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';

export default {
    name: 'ViewBranch',
    components: {
        ResponseAlert,
    },
    data() {
        return {
            config: {
                uri: this.$route.meta.permission.link,
            },
            models: {},
            yearOptions: [],
            selectedYear: 2024,
            showUpdatePriceButton: false,
            oldFlatRate: 0,
            shifts: [],
        }
    },
    created() {
        let _ = this
        _.getById();
        _.getYearOptions();
    },
    computed: {
        totalOutcome() {
            const _ = this;
            if (_.models.budget_prediction.outcome) {
                return _.models.budget_prediction.outcome.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        },
        totalPurchaseOrder() {
            const _ = this;
            if (_.models.budget_prediction.purchase_order) {
                return _.models.budget_prediction.purchase_order.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        },
        totalUnit() {
            const _ = this;
            if (_.models.budget_prediction.unit) {
                return _.models.budget_prediction.unit.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        },
        totalRevenue() {
            const _ = this;
            if (_.models.budget_prediction.revenue) {
                return _.models.budget_prediction.revenue.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        },
        totalService() {
            const _ = this;
            if (_.models.budget_prediction.service) {
                return _.models.budget_prediction.service.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        },
        totalPart() {
            const _ = this;
            if (_.models.budget_prediction.part) {
                return _.models.budget_prediction.part.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        },
        totalSalesOrder() {
            const _ = this;
            if (_.models.budget_prediction.sales_order) {
                return _.models.budget_prediction.sales_order.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        },
        totalNett() {
            const _ = this;
            if (_.models.budget_prediction.nett) {
                return _.models.budget_prediction.nett.reduce((acc, curr) => acc + curr.amount, 0);
            }
            return 0;
        }
    },
    methods: {
        generateTarget() {
            const _ = this;
            _.$axios.post(`${api.budget}/generate`, {
                branch_id: _.models.id,
                year: _.selectedYear
            })
                .then(res => {
                    this.$bvToast.toast('Generate Target Success', {
                        title: 'Success',
                        variant: 'success',
                    });
                }).catch(() => _.$router.push({
                    name: 'page404'
                }));
        },
        submitYear() {
            const _ = this;
            //console.log(_);
        },
        getById() {
            const _ = this;
            if (_.$route.params.id) {
                _.$axios.get(`${api.branch}/${_.$route.params.id}`, {
                    params: {
                        year: _.selectedYear
                    }
                })
                .then(res => {
                    const { data } = res.data;
                    _.models = data;

                    // Ambil shift untuk branch ini
                    _.$axios.get(`${api.shift}`, { params: { branch_id: data.id } })
                        .then(res2 => {
                            _.shifts = res2.data.data || [];
                        });

                    // Ambil oldFlatRate dari localStorage (flat_rate sebelum diubah)
                    const oldFlatRate = localStorage.getItem('oldFlatRate_' + _.models.id);
                    if (oldFlatRate !== null) {
                        _.oldFlatRate = parseInt(oldFlatRate);
                    } else {
                        // Jika belum ada di localStorage, set oldFlatRate ke flat_rate sekarang
                        _.oldFlatRate = data.flat_rate;
                        localStorage.setItem('oldFlatRate_' + _.models.id, data.flat_rate);
                    }
                }).catch(() => _.$router.push({
                    name: 'page404'
                }));
            }
        },
        submitYear() {
            const _ = this;
            this.getById();
        },
        destroy() {
            const _ = this;
            _.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this branch ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Branch',
                        html: true
                    })
                .then(() => {
                    _.$axios.delete(`${api.branch}/${_.models.id}`)
                        .then(res => {
                            _.$refs.response.setResponse(res.data.message, 'success');
                            _.$router.push({
                                name: _.config.uri
                            })
                        })
                }).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
        },
        getYearOptions() {
            const _ = this;
            _.yearOptions = [];
            for (let year = 2020; year <= 2029; year++) {
                _.yearOptions.push({ value: year, text: year.toString() });
            }
        },
        updateAllServicePrices() {
            const _ = this;
            _.$bvModal.msgBoxConfirm('Update all service prices in this branch ?', {
                title: 'Confirmation',
                okTitle: 'Yes, Update Now',
                cancelTitle: 'Next time',
                centered: true
            }).then(result => {
                if (result) {
                    _.$axios.post(`${api.branch}/update-service-prices/${_.models.id}`)
                        .then(res => {
                            _.$bvToast.toast(res.data.message, {
                                title: 'Success',
                                variant: 'success',
                            });
                            _.showUpdatePriceButton = false;
                            // Setelah update harga, set oldFlatRate ke flat_rate terbaru
                            localStorage.setItem('oldFlatRate_' + _.models.id, _.models.flat_rate);
                            _.oldFlatRate = _.models.flat_rate;
                        })
                        .catch(error => {
                            _.$bvToast.toast(error.response.data.message || 'Failed to update service price', {
                                title: 'Error',
                                variant: 'danger',
                            });
                        });
                }
            });
        },
        formatCurrency(value) {
            // kalau null/undefined tetap tampil '-'
            if (value === null || value === undefined) return '-';
            // jika filter 'currency' ter-registrasi, pakai itu
            if (this.$options && this.$options.filters && typeof this.$options.filters.currency === 'function') {
                return this.$options.filters.currency(value);
            }
            // fallback: format id-ID tanpa desimal
            const num = Number(value);
            if (isNaN(num)) return value;
            return num.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        },
        openMapsPopup(rawUrl) {
            const urlValue = (rawUrl || '').trim();
            const url = urlValue
                ? (/^https?:\/\//i.test(urlValue) ? urlValue : `https://${urlValue}`)
                : 'https://www.google.com/maps';

            const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(
                navigator.userAgent
            );

            if (isMobile) {
                window.location.href = url;
                return;
            }

            const width = 1000;
            const height = 600;
            const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
            const top = window.screenY + Math.max(0, (window.outerHeight - height) / 2);

            window.open(
                url,
                'BranchMapsPopup',
                `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
            );
        },
    },
    watch: {
        'models.flat_rate'(val) {
            // console.log('flat_rate:', val, 'oldFlatRate:', this.oldFlatRate);
            this.showUpdatePriceButton = val != this.oldFlatRate;
        }
    }
}
</script>