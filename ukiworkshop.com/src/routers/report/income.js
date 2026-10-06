const List = () => import('@/views/report/income/index')

export default {
    path: 'report-income',
    redirect: '/report-income',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Income Report'
    },
    children: [{
            path: '/',
            name: 'report-income',
            component: List,
            meta: {
                auth: true,
                label: 'Income Report',
                permission: {
                    link: "report-income",
                }
            }
        },
    ]
}