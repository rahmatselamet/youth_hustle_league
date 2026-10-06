const List = () => import('@/views/report/service_income/index')

export default {
    path: 'report-service-income',
    redirect: '/report-service-income',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Report Service Income'
    },
    children: [{
            path: '/',
            name: 'report-service-income',
            component: List,
            meta: {
                auth: true,
                label: 'Report Service Income',
                permission: {
                    link: "report-service-income",
                }
            }
        },
    ]
}