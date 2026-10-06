<template>
    <div class="animated fadeIn">
        <b-card>
            <b-row class="mb-2">
                <b-col>
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </b-col>
                <b-col class="text-right">
                    <router-link
                        v-if="$store.state.permission.create"
                        :to="'/'+config.uri+'/add'"
                        class="btn btn-success"
                    >
                        <i class="fa fa-plus mr-2"></i>
                        Dutty Permission
                    </router-link>
                </b-col>
            </b-row>
            <ResponseAlert ref="response" />
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Employee</th>
                            <th>Note</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="row in config.rows" :key="row.id">
                            <td>{{ row.start_date | formatDate }} - {{ row.end_date | formatDate }}</td>
                            <td>{{ row.employee ? row.employee.name : '-' }}</td>
                            <td>{{ row.note }}</td>
                            <td align="center">
                                <span :class="'badge badge-' + getStatusClass(row.status)">
                                    {{ row.status }}
                                </span>
                            </td>
                            <td align="center">
                                <router-link :to="'/'+config.uri+'/view/'+row.id" class="btn-action text-muted" title="View">
                                    <i class="fa fa-eye"></i>
                                </router-link>
                                <router-link v-if="$store.state.permission.update && row.status=='pending'" :to="'/'+config.uri+'/edit/'+row.id" class="btn-action text-brown" title="Edit">
                                    <i class="fa fa-pencil"></i>
                                </router-link>
                                <button v-if="$store.state.permission.delete && row.status=='pending'" @click="destroy(row.id)" class="btn-action text-danger" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr v-if="!config.rows.length">
                            <td colspan="5" class="text-center">No data available.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </b-card>
    </div>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
export default {
    name: 'DutyPermissionIndex',
    components: { ResponseAlert },
    data() {
        return {
            config: {
                uri: this.$route.meta.permission.link,
                rows: [],
            }
        }
    },
    created() {
        this.get();
    },
    methods: {
        get() {
            // Ambil branch_id dari cookies
            const branchId = this.$cookies.get('branchId');
            if (!branchId) {
                this.config.rows = [];
                return;
            }
            this.$axios.get(api.duty_permission, {
                params: {
                    branch_id: branchId
                }
            })
            .then(res => {
                this.config.rows = res.data.data.data || [];
            });
        },
        destroy(id) {
            const _ = this;
				_.$dialog.confirm(
                `
                    <div class="delete-dialog-custom text-center">
                    <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                    <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>Duty Permission ?</div>
                    </div>
                `,
                {
                    okText: '<i class="fa fa-trash"></i> Delete',
                    okClass: 'btn btn-danger btn-delete-dialog',
                    cancelText: 'Keep Duty Permission',
                    html: true
                })
            .then(() => {
                this.$axios.delete(`${api.duty_permission}/${id}`)
                .then(() => this.get());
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