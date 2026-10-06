// color
const Listcolor = () => import('@/views/setting/color/index')
const Formcolor = () => import('@/views/setting/color/form')

export default {
    path: 'color',
    redirect: '/color',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Color'
    },
    children: [{
            path: '/',
            name: 'color',
            component: Listcolor,
            meta: {
                auth: true,
                label: 'Color',
                permission: {
                    link: "color",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addcolor',
            component: Formcolor,
            meta: {
                auth: true,
                label: 'Add Color',
                permission: {
                    link: "color",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editcolor',
            component: Formcolor,
            meta: {
                auth: true,
                label: 'Edit Color',
                permission: {
                    link: "color",
                    action: 'update'
                },
            }
        },
    ]
}