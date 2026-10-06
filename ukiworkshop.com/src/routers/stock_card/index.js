// StockCard
const ListStockCard = () => import('@/views/stock_card/index')

export default {
    path: 'stock-card',
    redirect: '/stock-card',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Stock Card'
    },
    children: [{
            path: '/',
            name: 'stock-card',
            component: ListStockCard,
            meta: {
                auth: true,
                label: 'Stock Card',
                permission: {
                    link: "stock-card",
                    action: "read"
                }
            }
        },
    ]
}