// master-estimation
const ListMasterEstimation = () => import('@/views/setting/master_estimation/index')
const FormMasterEstimation = () => import('@/views/setting/master_estimation/form')
const ViewMasterEstimation = () => import('@/views/setting/master_estimation/view')

export default {
    path: 'master-estimation',
    redirect: '/master-estimation',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Master Estimation'
    },
    children: [{
            path: '/',
            name: 'master-estimation',
            component: ListMasterEstimation,
            meta: {
                auth: true,
                label: 'Master Estimation',
                permission: {
                    link: "master-estimation",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addestimation',
            component: FormMasterEstimation,
            meta: {
                auth: true,
                label: 'Add Master Estimation',
                permission: {
                    link: "master-estimation",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editestimation',
            component: FormMasterEstimation,
            meta: {
                auth: true,
                label: 'Edit Master Estimation',
                permission: {
                    link: "master-estimation",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewestimation',
            component: ViewMasterEstimation,
            meta: {
                auth: true,
                label: 'View Master Estimation',
                permission: {
                    link: "master-estimation",
                    action: 'read'
                },
            }
        },
    ]
}