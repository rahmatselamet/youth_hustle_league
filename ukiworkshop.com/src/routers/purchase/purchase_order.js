// PurchaseOrder
const ListPurchaseOrder = () => import('@/views/purchase/purchase_order/index')
const FormPurchaseOrder = () => import('@/views/purchase/purchase_order/form')
const ViewPurchaseOrder = () => import('@/views/purchase/purchase_order/view')

export default {
    path: 'purchase-order',
    redirect: '/purchase-order',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Purchase Order'
    },
    children: [{
            path: '/',
            name: 'purchase-order',
            component: ListPurchaseOrder,
            meta: {
                auth: true,
                label: 'Purchase Order',
                permission: {
                    link: "purchase-order",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addPurchaseOrder',
            component: FormPurchaseOrder,
            meta: {
                auth: true,
                label: 'Add Purchase Order',
                permission: {
                    link: "purchase-order",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editPurchaseOrder',
            component: FormPurchaseOrder,
            meta: {
                auth: true,
                label: 'Edit Purchase Order',
                permission: {
                    link: "purchase-order",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewPurchaseOrder',
            component: ViewPurchaseOrder,
            meta: {
                auth: true,
                label: 'View Purchase Order',
                permission: {
                    link: "purchase-order",
                    action: "read"
                },
            }
        },
    ]
}