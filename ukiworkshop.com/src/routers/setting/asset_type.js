// asset_type
const Listasset_type = () => import('@/views/setting/asset_type/index')
const Formasset_type = () => import('@/views/setting/asset_type/form')

export default {
    path: 'asset-type',
    redirect: '/asset-type',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Asset Type'
    },
    children: [{
            path: '/',
            name: 'asset-type',
            component: Listasset_type,
            meta: {
                auth: true,
                label: 'Asset Type',
                permission: {
                    link: "asset-type",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addasset-type',
            component: Formasset_type,
            meta: {
                auth: true,
                label: 'Add Asset Type',
                permission: {
                    link: "asset-type",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editasset-type',
            component: Formasset_type,
            meta: {
                auth: true,
                label: 'Edit Asset Type',
                permission: {
                    link: "asset-type",
                    action: 'update'
                },
            }
        },
    ]
}