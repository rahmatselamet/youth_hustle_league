// WorkOrder
const ListWorkOrderFactureRecap = () => import('@/views/recap/work_order_facture_recap/index')
const FormWorkOrderFactureRecap = () => import('@/views/recap/work_order_facture_recap/form')
const ViewWorkOrderFactureRecap = () => import('@/views/recap/work_order_facture_recap/view')

export default {
    path: 'work-order-facture-recap',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Work Order Facture Recap'
    },
    children: [{
            path: '/',
            name: 'work-order-facture-recap',
            component: ListWorkOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Work Order Facture Recap',
                permission: {
                    link: "work-order-facture-recap",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addpWorkOrderFactureRecap',
            component: FormWorkOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Add Work Order Facture Recap',
                permission: {
                    link: "work-order-facture-recap",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editWorkOrderFactureRecap',
            component: FormWorkOrderFactureRecap,
            meta: {
                auth: true,
                label: 'Edit Work Order Facture Recap',
                permission: {
                    link: "work-order-facture-recap",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewWorkOrderFactureRecap',
            component: ViewWorkOrderFactureRecap,
            meta: {
                auth: true,
                label: 'View Work Order Facture Recap',
                permission: {
                    link: "work-order-facture-recap",
                    action: "read"
                },
            }
        },
    ]
}