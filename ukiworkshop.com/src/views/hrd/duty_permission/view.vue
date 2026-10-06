<template>
    <div class="form-horizontal">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </div>
                <ResponseAlert ref="response" />
                <b-row>
                    <b-col md="6">
                        <b-form-group label="Employee">
                            {{ models.employee ? models.employee.nik + ' - ' + models.employee.name : '-' }}
                        </b-form-group>
                    </b-col>
                    <b-col md="6">
                        <b-form-group label="Branch">
                            {{ models.branch ? models.branch.name : '-' }}
                        </b-form-group>
                    </b-col>
                </b-row>
                <b-row>
                    <b-col md="6">
                        <b-form-group label="Start Date">
                            {{ models.start_date | formatDate }}
                        </b-form-group>
                    </b-col>
                    <b-col md="6">
                        <b-form-group label="End Date">
                            {{ models.end_date | formatDate }}
                        </b-form-group>
                    </b-col>
                </b-row>
                <b-row>
                    <b-col md="6">
                        <b-form-group label="Note">
                            {{ models.note }}
                        </b-form-group>
                    </b-col>
                    <b-col md="6">
                        <b-form-group label="Status">
                            <span :class="'badge badge-' + getStatusClass(models.status)">
                                {{ models.status }}
                            </span>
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
                        <div class="d-flex align-items-center">
                            <button v-if="$store.state.permission.delete && models.status=='pending'" type="button" @click="destroy" variant="danger" class="btn-action text-danger">
                                <i class="fa fa-trash mr-1"></i>
                                Delete
                            </button>
                            <button v-if="$store.state.permission.approval && models.status=='pending'" type="button" @click="reject" variant="danger" class="btn-action text-danger mr-2">
                                <i class="fa fa-hand-paper-o mr-1"></i>
                                Reject
                            </button>
                            <router-link v-if="$store.state.permission.update && models.status=='pending'" :to='`/${config.uri}/edit/${models.id}`' class="btn float-right btn-primary">
                                <i class="fa fa-pencil mr-2"></i>
                                Edit
                            </router-link>
                            <b-button v-if="$store.state.permission.approval && models.status=='pending'" type="button" @click="approve" variant="success" class="btn-min-width float-right">
                                <i class="fa fa-check mr-2"></i>
                                Approve
                            </b-button>
                        </div>
                    </div>
                </template>
            </b-card>
        </div>
    </div>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
export default {
    name: 'ViewDutyPermission',
    components: { ResponseAlert },
    data() {
        return {
            config: { uri: this.$route.meta.permission.link },
            models: { employee: {}, branch: {} }
        }
    },
    created() {
        this.getById();
    },
    methods: {
        getById() {
            if (this.$route.params.id) {
                this.$axios.get(`${api.duty_permission}/${this.$route.params.id}`)
                    .then(res => {
                        this.models = res.data.data;
                    });
            }
        },
        destroy() {
            const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this duty permission ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Duty Permission',
                        html: true
                    })
					.then(() => {
                    this.$axios.delete(`${api.duty_permission}/${this.models.id}`)
                        .then(() => this.$router.push({ name: this.config.uri }));
                });
        },
        approve() {
        const _ = this;
        _.$dialog.confirm(
            `
                <div class="delete-dialog-custom text-center">
                    <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                    <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this duty permission ?</div>
                </div>
            `,
            {
                okText: '<i class="fa fa-check mr-1"></i>Yes, Approve',
                okClass: 'btn btn-success btn-delete-dialog',
                cancelText: 'Cancel',
                html: true
            }
        ).then(() => {
            _.$axios.post(`${api.duty_permission}/approve/${_.models.id}`)
                .then(() => {
                    _.getById();
                    _.$router.push('/duty-permission');
                });
        });
    },
    reject() {
        const _ = this;
        _.$dialog.confirm(
            `
                <div class="delete-dialog-custom text-center">
                    <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                    <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to reject this duty permission ?</div>
                </div>
            `,
            {
                okText: '<i class="fa fa-hand-paper-o mr-1"></i>Yes, Reject',
                okClass: 'btn btn-danger btn-delete-dialog',
                cancelText: 'Cancel',
                html: true
            }
        ).then(() => {
            _.$axios.post(`${api.duty_permission}/reject/${_.models.id}`)
                .then(() => {
                    _.getById();
                    _.$router.push('/duty-permission');
                });
        });
    },
        getStatusClass(status) {
            if (status === 'approved') return 'success';
            if (status === 'pending') return 'warning';
            if (status === 'rejected') return 'danger';
            return 'secondary';
        }
    }
}
</script>