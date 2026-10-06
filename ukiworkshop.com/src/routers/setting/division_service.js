// division_service
const Listdivision_service = () => import('@/views/setting/division_service/index')
const Formdivision_service = () => import('@/views/setting/division_service/form')

export default {
    path: 'division-service',
    redirect: '/division-service',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Service Division'
    },
    children: [{
            path: '/',
            name: 'division-service',
            component: Listdivision_service,
            meta: {
                auth: true,
                label: 'Service Division',
                permission: {
                    link: "division-service",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'adddivision_service',
            component: Formdivision_service,
            meta: {
                auth: true,
                label: 'Add Service Division',
                permission: {
                    link: "division-service",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editdivision_service',
            component: Formdivision_service,
            meta: {
                auth: true,
                label: 'Edit Service Division',
                permission: {
                    link: "division-service",
                    action: 'update'
                },
            }
        },
    ]
}