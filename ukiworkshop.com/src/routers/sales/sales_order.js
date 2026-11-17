// Sales Order 
const ListSalesOrder = () => import('@/views/sales/sales_order/index')
const FormSalesOrder = () => import('@/views/sales/sales_order/form2')
const ViewSalesOrder = () => import('@/views/sales/sales_order/view2')

export default {
    path: 'sales-order',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Sales Order'
    },
    children: [{
            path: '/',
            name: 'sales-order',
            component: ListSalesOrder,
            meta: {
                auth: true,
                label: 'Sales Order ',
                permission: {
                    link: "sales-order",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addSalesOrder',
            component: FormSalesOrder,
            meta: {
                auth: true,
                label: 'Add Sales Order ',
                permission: {
                    link: "sales-order",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editSalesOrder',
            component: FormSalesOrder,
            meta: {
                auth: true,
                label: 'Edit Sales Order ',
                permission: {
                    link: "sales-order",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewSalesOrder',
            component: ViewSalesOrder,
            meta: {
                auth: true,
                label: 'View Sales Order ',
                permission: {
                    link: "sales-order",
                    action: "read"
                },
            }
        },
    ]
}