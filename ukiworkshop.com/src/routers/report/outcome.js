const List = () => import('@/views/report/outcome/index')

export default {
    path: 'report-outcome',
    redirect: '/report-outcome',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Outcome Report'
    },
    children: [{
            path: '/',
            name: 'report-outcome',
            component: List,
            meta: {
                auth: true,
                label: 'Outcome Report',
                permission: {
                    link: "report-outcome",
                }
            }
        },
    ]
}