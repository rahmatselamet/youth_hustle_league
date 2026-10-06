const List = () => import('@/views/report/receive/index')

export default {
    path: 'report-receive',
    redirect: '/report-receive',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Receive Report'
    },
    children: [{
            path: '/',
            name: 'report-receive',
            component: List,
            meta: {
                auth: true,
                label: 'Receivables Report',
                permission: {
                    link: "report-receive",
                }
            }
        },
    ]
}