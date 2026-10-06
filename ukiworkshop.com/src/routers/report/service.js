const List = () => import('@/views/report/service/index')

export default {
    path: 'report-service',
    redirect: '/report-service',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Service Report'
    },
    children: [{
            path: '/',
            name: 'report-service',
            component: List,
            meta: {
                auth: true,
                label: 'Service Report',
                permission: {
                    link: "report-service",
                }
            }
        },
    ]
}