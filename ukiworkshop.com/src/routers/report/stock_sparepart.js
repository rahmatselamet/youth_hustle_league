const List = () => import('@/views/report/stock_sparepart/index')

export default {
    path: 'report-stock-sparepart',
    redirect: '/report-stock-sparepart',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Report Stock Sparepart'
    },
    children: [{
            path: '/',
            name: 'report-stock-sparepart',
            component: List,
            meta: {
                auth: true,
                label: 'Report Stock Sparepart',
                permission: {
                    link: "report-stock-sparepart",
                }
            }
        },
    ]
}