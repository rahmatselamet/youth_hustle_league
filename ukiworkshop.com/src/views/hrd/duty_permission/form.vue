<template>
    <form class="form-horizontal" @submit.prevent="save">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </div>
                <ResponseAlert ref="response" />
                <b-row>
                    <b-col md="6">
                        <b-form-group label="Employee">
                            <div class="form-group-border p-2">
                                <div class="text-center">
                                    <input type="hidden" v-validate="'required'" v-model="models.employee_id" data-vv-name="Employee">
                                    <a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('employee_id')">
                                        <i class="fa fa-search mr-2" /> Search Employee
                                    </a>
                                </div>
                                <b-form-group class="mt-2" v-if="models.employee.id">
                                    Name : {{ models.employee.name }} <br>
                                    <p class="m-0" v-if="models.employee">
                                        Address : {{ models.employee.address }}<br>
                                        <template v-if="models.employee.city && models.employee.province">
                                            {{ models.employee.city.name }} {{ models.employee.province.name }}
                                        </template>
                                    </p>
                                    <p class="m-0" v-if="models.employee">Phone : {{ models.employee.phone }}</p>
                                </b-form-group>
                            </div>
                        </b-form-group>
                    </b-col>
                    <b-col md="6">
                        <b-form-group label="Branch">
                            <input type="text" class="form-control" v-model="models.branch_name" readonly>
                        </b-form-group>
                    </b-col>
                </b-row>
                <b-row>
                    <b-col md="6">
                        <b-form-group label="Start Date">
                            <input type="date" class="form-control" v-model="models.start_date" v-validate="'required'" data-vv-name="Start Date"/>
                        </b-form-group>
                    </b-col>
                    <b-col md="6">
                        <b-form-group label="End Date">
                            <input type="date" class="form-control" v-model="models.end_date" v-validate="'required'" data-vv-name="End Date"/>
                        </b-form-group>
                    </b-col>
                </b-row>
                <b-row>
                    <b-col md="12">
                        <b-form-group label="Note">
                            <textarea class="form-control" v-model="models.note"></textarea>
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
        </div>
    </form>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
import EmployeeModal from '@/components/modals/employee'
import moment from 'moment'
export default {
    name: 'FormDutyPermission',
    components: { ResponseAlert, EmployeeModal },
    data() {
        return {
            config: { uri: this.$route.meta.permission.link },
            models: {
                branch_id: this.$cookies.get('branchId'),
                branch_name: this.$cookies.get('branchName'),
                employee_id: "",
                employee: {},
                start_date: moment().format('YYYY-MM-DD'),
                end_date: moment().format('YYYY-MM-DD'),
                note: "",
            }
        }
    },
    created() {
        this.getById();
    },
    methods: {
        selectEmployee(target, row) {
            this.models.employee_id = row.id;
            this.models.employee = row;
        },
        getById() {
            if (this.$route.params.id) {
                this.$axios.get(`${api.duty_permission}/${this.$route.params.id}`)
                    .then(res => {
                        const { data } = res.data;
                        this.models = {
                            ...this.models,
                            ...data,
                            employee: data.employee || {},
                            branch_name: data.branch ? data.branch.name : this.models.branch_name,
                        }
                    });
            }
        },
        save() {
            this.$validator.validate().then(valid => {
                if (valid) {
                    let request = "";
                    if (!this.$route.params.id) {
                        request = this.$axios.post(api.duty_permission, this.models);
                    } else {
                        request = this.$axios.post(`${api.duty_permission}/${this.$route.params.id}`, this.models);
                    }
                    request
                        .then(() => this.$router.push('/duty-permission'))
                        .catch(error => this.$refs.response.setResponse(error.response.data.message, 'danger'));
                } else {
                    window.scrollTo(0, 0);
                }
            });
        }
    }
}
</script>