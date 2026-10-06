const List = () => import('@/views/report/customer_deposit/index')

export default {
    path: 'report-customer-deposit',
    redirect: '/report-customer-deposit',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Customer Deposit Report'
    },
    children: [{
            path: '/',
            name: 'report-customer-deposit',
            component: List,
            meta: {
                auth: true,
                label: 'Customer Deposit Report',
                permission: {
                    link: "report-customer-deposit",
                }
            }
        },
    ]
}