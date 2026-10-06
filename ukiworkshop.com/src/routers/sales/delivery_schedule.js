const ListDeliverySchedule = () => import('@/views/sales/delivery_schedule/index.vue')

export default {
    path: 'delivery-schedule',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Delivery Schedule'
    },
    children: [
        {
            path: '/',
            name: 'delivery-schedule',
            component: ListDeliverySchedule,
            meta: {
                auth: true,
                label: 'Delivery Schedule',
                permission: {
                    link: "delivery-schedule",
                    action: ""
                }
            }
        },
    ]
}