// salesOrder
const ListSalesOrderFactureRecap = () => import('@/views/recap/sales_order_facture_recap/index')
const FormSalesOrderFactureRecap = () => import('@/views/recap/sales_order_facture_recap/form')
const ViewSalesOrderFactureRecap = () => import('@/views/recap/sales_order_facture_recap/view')

export default {
    path: 'sales-order-facture-recap',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Sales Order Facture Recap'
    },
    children: [{
            path: '/',
            name: 'sales-order-facture-recap',
            component: ListSalesOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Sales Order Facture Recap',
                permission: {
                    link: "sales-order-facture-recap",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addSalesOrderFactureRecap',
            component: FormSalesOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Add Sales Order Facture Recap',
                permission: {
                    link: "sales-order-facture-recap",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editSalesOrderFactureRecap',
            component: FormSalesOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Edit Sales Order Facture Recap',
                permission: {
                    link: "sales-order-facture-recap",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewSalesOrderFactureRecap',
            component: ViewSalesOrderFactureRecap,
            meta: {
                auth: true,
                label: 'View Sales Order Facture Recap',
                permission: {
                    link: "sales-order-facture-recap",
                    action: "read"
                },
            }
        },
    ]
}