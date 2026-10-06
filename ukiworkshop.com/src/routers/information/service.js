// service
const ListService = () => import('@/views/information/service/index')
const FormService = () => import('@/views/information/service/form')

export default {
    path: 'service',
    redirect: '/service',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Service'
    },
    children: [{
            path: '/',
            name: 'service',
            component: ListService,
            meta: {
                auth: true,
                label: 'Service',
                permission: {
                    link: "service",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addService',
            component: FormService,
            meta: {
                auth: true,
                label: 'Add Service',
                permission: {
                    link: "service",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editService',
            component: FormService,
            meta: {
                auth: true,
                label: 'Edit Service',
                permission: {
                    link: "service",
                    action: 'update'
                },
            }
        },
    ]
}