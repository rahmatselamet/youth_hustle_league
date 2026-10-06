const ListDutyPermission = () => import('@/views/hrd/duty_permission/index.vue')
const FormDutyPermission = () => import('@/views/hrd/duty_permission/form.vue')
const ViewDutyPermission = () => import('@/views/hrd/duty_permission/view.vue')

export default {
    path: 'duty-permission',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Duty Permission'
    },
    children: [
        {
            path: '/',
            name: 'duty_permission',
            component: ListDutyPermission,
            meta: {
                auth: true,
                label: 'Duty Permission',
                permission: {
                    link: "duty-permission",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'adddutypermission',
            component: FormDutyPermission,
            meta: {
                auth: true,
                label: 'Add Duty Permission',
                permission: {
                    link: "duty-permission",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewdutypermission',
            component: ViewDutyPermission,
            meta: {
                auth: true,
                label: 'View Duty Permission',
                permission: {
                    link: "duty-permission",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editdutypermission',
            component: FormDutyPermission,
            meta: {
                auth: true,
                label: 'Edit Duty Permission',
                permission: {
                    link: "duty-permission",
                    action: "update"
                },
            }
        },
    ]
}