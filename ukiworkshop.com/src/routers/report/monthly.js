const List = () => import('@/views/report/monthly/index')

export default {
    path: 'report-monthly',
    redirect: '/report-monthly',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Monthly Report'
    },
    children: [{
            path: '/',
            name: 'report-monthly',
            component: List,
            meta: {
                auth: true,
                label: 'Monthly Report',
                permission: {
                    link: "report-monthly",
                }
            }
        },
    ]
}