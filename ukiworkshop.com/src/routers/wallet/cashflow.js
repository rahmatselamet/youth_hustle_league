// Cashflow
const ListCashflow = () => import('@/views/wallet/cashflow/index')

export default {
    path: 'cashflow',
    redirect: '/cashflow',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Cashflow'
    },
    children: [{
            path: '/',
            name: 'cashflow',
            component: ListCashflow,
            meta: {
                auth: true,
                label: 'Cashflow',
                permission: {
                    link: "cashflow",
                    action: "read"
                }
            }
        },
    ]
}