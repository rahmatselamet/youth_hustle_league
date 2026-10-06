// asset
const ListAsset = () => import('@/views/setting/asset/index')
const FormAsset = () => import('@/views/setting/asset/form')

export default {
    path: 'asset',
    redirect: '/asset',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Asset'
    },
    children: [{
            path: '/',
            name: 'asset',
            component: ListAsset,
            meta: {
                auth: true,
                label: 'Asset',
                permission: {
                    link: "asset",
                    action: 'read'
                }
            }
        },
        {
            path: 'add',
            name: 'addAsset',
            component: FormAsset,
            meta: {
                auth: true,
                label: 'Add Asset',
                permission: {
                    link: "asset",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editAsset',
            component: FormAsset,
            meta: {
                auth: true,
                label: 'Edit Asset',
                permission: {
                    link: "asset",
                    action: 'update' // tadinya edit
                },
            }
        },
    ]
}