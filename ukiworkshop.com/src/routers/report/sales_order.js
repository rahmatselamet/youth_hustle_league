const List = () => import('@/views/report/sales_order/index')

export default {
    path: 'report-sales-order',
    redirect: '/report-sales-order',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Sales Order Report'
    },
    children: [{
            path: '/',
            name: 'report-sales-order',
            component: List,
            meta: {
                auth: true,
                label: 'Sales Order Report',
                permission: {
                    link: "report-sales-order",
                }
            }
        },
    ]
}