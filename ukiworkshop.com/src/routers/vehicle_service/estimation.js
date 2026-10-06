// estimation
const ListEstimation = () => import('@/views/vehicle_service/estimation/index')
const FormEstimation = () => import('@/views/vehicle_service/estimation/form2')
const ViewEstimation = () => import('@/views/vehicle_service/estimation/view2')

export default {
    path: 'estimation',
    redirect: '/estimation',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Estimation'
    },
    children: [{
            path: '/',
            name: 'estimation',
            component: ListEstimation,
            meta: {
                auth: true,
                label: 'Estimation',
                permission: {
                    link: "estimation",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addEstimation',
            component: FormEstimation,
            meta: {
                auth: true,
                label: 'Add Estimation',
                permission: {
                    link: "estimation",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editEstimation',
            component: FormEstimation,
            meta: {
                auth: true,
                label: 'Edit Estimation',
                permission: {
                    link: "estimation",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewEstimation',
            component: ViewEstimation,
            meta: {
                auth: true,
                label: 'View Estimation',
                permission: {
                    link: "estimation",
                    action: 'read'
                },
            }
        },
    ]
}