const List = () => import('@/views/report/stock_opname/index')

export default {
    path: 'report-stock-opname',
    redirect: '/report-stock-opname',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Stock Opname Report'
    },
    children: [{
            path: '/',
            name: 'report-stock-opname',
            component: List,
            meta: {
                auth: true,
                label: 'Stock Opname Report',
                permission: {
                    link: "report-stock-opname",
                }
            }
        },
    ]
}