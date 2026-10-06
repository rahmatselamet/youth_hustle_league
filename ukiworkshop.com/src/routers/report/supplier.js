const List = () => import('@/views/report/supplier/index')

export default {
    path: 'report-supplier',
    redirect: '/report-supplier',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Supplier & Vendor Report'
    },
    children: [{
            path: '/',
            name: 'report-supplier',
            component: List,
            meta: {
                auth: true,
                label: 'Supplier & Vendor Report',
                permission: {
                    link: "report-supplier",
                }
            }
        },
    ]
}