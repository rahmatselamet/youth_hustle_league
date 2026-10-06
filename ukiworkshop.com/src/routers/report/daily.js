const List = () => import('@/views/report/daily/index')

export default {
    path: 'report-daily',
    redirect: '/report-daily',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Daily Report'
    },
    children: [{
            path: '/',
            name: 'report-daily',
            component: List,
            meta: {
                auth: true,
                label: 'Daily Report',
                permission: {
                    link: "report-daily",
                }
            }
        },
    ]
}