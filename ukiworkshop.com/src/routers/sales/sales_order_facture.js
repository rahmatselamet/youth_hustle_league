// Sales Order Facture
const ListSalesOrderFacture = () => import('@/views/sales/sales_order_facture/index')
const FormSalesOrderFacture = () => import('@/views/sales/sales_order_facture/form2')
const ViewSalesOrderFacture = () => import('@/views/sales/sales_order_facture/view2')

export default {
    path: 'sales-order-facture',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'sales Order'
    },
    children: [{
            path: '/',
            name: 'sales-order-facture',
            component: ListSalesOrderFacture,
            meta: {
                auth: true,
                label: 'Sales Order Facture',
                permission: {
                    link: "sales-order-facture",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addSalesOrderFacture',
            component: FormSalesOrderFacture,
            meta: {
                auth: true,
                label: 'Add Sales Order Facture',
                permission: {
                    link: "sales-order-facture",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editSalesOrderFacture',
            component: FormSalesOrderFacture,
            meta: {
                auth: true,
                label: 'Edit Sales Order Facture',
                permission: {
                    link: "sales-order-facture",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewSalesOrderFacture',
            component: ViewSalesOrderFacture,
            meta: {
                auth: true,
                label: 'View Sales Order Facture',
                permission: {
                    link: "sales-order-facture",
                    action: "read"
                },
            }
        },
    ]
}