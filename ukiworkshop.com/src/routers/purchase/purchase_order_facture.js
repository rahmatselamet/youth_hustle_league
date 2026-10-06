// PurchaseOrder
const ListPurchaseOrderFacture = () => import('@/views/purchase/purchase_order_facture/index')
const FormPurchaseOrderFacture = () => import('@/views/purchase/purchase_order_facture/form')
const ViewPurchaseOrderFacture = () => import('@/views/purchase/purchase_order_facture/view')

export default {
    path: 'purchase-order-facture',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Purchase Order Facture'
    },
    children: [{
            path: '/',
            name: 'purchase-order-facture',
            component: ListPurchaseOrderFacture,
            meta: {
                auth: true,
                label: 'Purchase Order Facture',
                permission: {
                    link: "purchase-order-facture",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addPurchaseOrderFacture',
            component: FormPurchaseOrderFacture,
            meta: {
                auth: true,
                label: 'Add Purchase Order Facture',
                permission: {
                    link: "purchase-order-facture",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editPurchaseOrderFacture',
            component: FormPurchaseOrderFacture,
            meta: {
                auth: true,
                label: 'Edit Purchase Order Facture',
                permission: {
                    link: "purchase-order-facture",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewPurchaseOrderFacture',
            component: ViewPurchaseOrderFacture,
            meta: {
                auth: true,
                label: 'View Purchase Order Facture',
                permission: {
                    link: "purchase-order-facture",
                    action: "read"
                },
            }
        },
    ]
}