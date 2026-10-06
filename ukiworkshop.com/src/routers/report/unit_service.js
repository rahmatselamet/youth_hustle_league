const List = () => import('@/views/report/unit_service/index')

export default {
    path: 'report-unit-service',
    redirect: '/report-unit-service',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Vehicle History'
    },
    children: [{
            path: '/',
            name: 'report-unit-service',
            component: List,
            meta: {
                auth: true,
                label: 'Vehicle History',
                permission: {
                    link: "report-unit-service",
                }
            }
        },
    ]
}