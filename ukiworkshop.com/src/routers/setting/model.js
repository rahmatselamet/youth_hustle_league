// model
const Listmodel = () => import('@/views/setting/model/index')
const Formmodel = () => import('@/views/setting/model/form')

export default {
    path: 'model',
    redirect: '/model',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Model'
    },
    children: [{
            path: '/',
            name: 'model',
            component: Listmodel,
            meta: {
                auth: true,
                label: 'Model',
                permission: {
                    link: "model",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addmodel',
            component: Formmodel,
            meta: {
                auth: true,
                label: 'Add Model',
                permission: {
                    link: "model",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editmodel',
            component: Formmodel,
            meta: {
                auth: true,
                label: 'Edit Model',
                permission: {
                    link: "model",
                    action: 'update'
                },
            }
        },
    ]
}