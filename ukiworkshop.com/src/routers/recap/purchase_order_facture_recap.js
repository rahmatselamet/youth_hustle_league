// PurchaseOrder
const ListPurchaseOrderFactureRecap = () => import('@/views/recap/purchase_order_facture_recap/index')
const FormPurchaseOrderFactureRecap = () => import('@/views/recap/purchase_order_facture_recap/form')
const ViewPurchaseOrderFactureRecap = () => import('@/views/recap/purchase_order_facture_recap/view')

export default {
    path: 'purchase-order-facture-recap',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Purchase Order Facture Recap'
    },
    children: [{
            path: '/',
            name: 'purchase-order-facture-recap',
            component: ListPurchaseOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Purchase Order Facture Recap',
                permission: {
                    link: "purchase-order-facture-recap",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addpPurchaseOrderFactureRecap',
            component: FormPurchaseOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Add Purchase Order Facture Recap',
                permission: {
                    link: "purchase-order-facture-recap",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editPurchaseOrderFactureRecap',
            component: FormPurchaseOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Edit Purchase Order Facture Recap',
                permission: {
                    link: "purchase-order-facture-recap",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewPurchaseOrderFactureRecap',
            component: ViewPurchaseOrderFactureRecap,
            meta: {
                auth: true,
                label: 'View Purchase Order Facture Recap',
                permission: {
                    link: "purchase-order-facture-recap",
                    action: "read"
                },
            }
        },
    ]
}