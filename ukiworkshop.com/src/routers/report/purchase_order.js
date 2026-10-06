const List = () => import('@/views/report/purchase_order/index')

export default {
    path: 'report-purchase-order',
    redirect: '/report-purchase-order',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Purchase Order Report'
    },
    children: [{
            path: '/',
            name: 'report-purchase-order',
            component: List,
            meta: {
                auth: true,
                label: 'Purchase Order Report',
                permission: {
                    link: "report-purchase-order",
                }
            }
        },
    ]
}