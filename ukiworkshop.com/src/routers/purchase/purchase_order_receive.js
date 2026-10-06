// PurchaseOrder
const ListPurchaseOrderReceive = () => import('@/views/purchase/purchase_order_receive/index')
const FormPurchaseOrderReceive = () => import('@/views/purchase/purchase_order_receive/form')
const ViewPurchaseOrderReceive = () => import('@/views/purchase/purchase_order_receive/view')

export default {
    path: 'purchase-order-receive',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Purchase Order'
    },
    children: [{
            path: '/',
            name: 'purchase-order-receive',
            component: ListPurchaseOrderReceive,
            meta: {
                auth: true,
                label: 'Purchase Order Receive',
                permission: {
                    link: "purchase-order-receive",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addPurchaseOrderReceive',
            component: FormPurchaseOrderReceive,
            meta: {
                auth: true,
                label: 'Add Purchase Order Receive',
                permission: {
                    link: "purchase-order-receive",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editPurchaseOrderReceive',
            component: FormPurchaseOrderReceive,
            meta: {
                auth: true,
                label: 'Edit Purchase Order Receive',
                permission: {
                    link: "purchase-order-receive",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewPurchaseOrderReceive',
            component: ViewPurchaseOrderReceive,
            meta: {
                auth: true,
                label: 'View Purchase Order Receive',
                permission: {
                    link: "purchase-order-receive",
                    action: "read"
                },
            }
        },
    ]
}