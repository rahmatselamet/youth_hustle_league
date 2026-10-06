// WorkOrder
const ListWorkOrder = () => import('@/views/vehicle_service/work_order/index')
const FormWorkOrder = () => import('@/views/vehicle_service/work_order/form')
const ViewWorkOrder = () => import('@/views/vehicle_service/work_order/view')

export default {
    path: 'work-order',
    redirect: '/work-order',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Work Order'
    },
    children: [{
            path: '/',
            name: 'work-order',
            component: ListWorkOrder,
            meta: {
                auth: true,
                label: 'Work Order',
                permission: {
                    link: "work-order",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addWorkOrder',
            component: FormWorkOrder,
            meta: {
                auth: true,
                label: 'Add Work Order',
                permission: {
                    link: "work-order",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editWorkOrder',
            component: FormWorkOrder,
            meta: {
                auth: true,
                label: 'Edit Work Order',
                permission: {
                    link: "work-order",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewWorkOrder',
            component: ViewWorkOrder,
            meta: {
                auth: true,
                label: 'View Work Order',
                permission: {
                    link: "work-order",
                    action: 'read'
                },
            }
        },
    ]
}