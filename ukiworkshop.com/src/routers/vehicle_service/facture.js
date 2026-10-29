// WorkOrder
const ListWorkOrderFacture = () => import('@/views/vehicle_service/work_order_facture/index')
const FormWorkOrderFacture = () => import('@/views/vehicle_service/work_order_facture/form2')
const ViewWorkOrderFacture = () => import('@/views/vehicle_service/work_order_facture/view2')

export default {
    path: 'work-order-facture',
    redirect: '/work-order-facture',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Work Order Facture'
    },
    children: [{
            path: '/',
            name: 'work-order-facture',
            component: ListWorkOrderFacture,
            meta: {
                auth: true,
                label: 'Work Order Facture',
                permission: {
                    link: "work-order-facture",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addWorkOrderFacture',
            component: FormWorkOrderFacture,
            meta: {
                auth: true,
                label: 'Add Work Order Facture',
                permission: {
                    link: "work-order-facture",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editWorkOrderFacture',
            component: FormWorkOrderFacture,
            meta: {
                auth: true,
                label: 'Edit Work Order Facture',
                permission: {
                    link: "work-order-facture",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewWorkOrderFacture',
            component: ViewWorkOrderFacture,
            meta: {
                auth: true,
                label: 'View Work Order Facture',
                permission: {
                    link: "work-order-facture",
                    action: "read"
                },
            }
        },
    ]
}