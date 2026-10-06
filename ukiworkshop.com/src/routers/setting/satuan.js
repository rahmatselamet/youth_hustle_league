// satuan
const Listsatuan = () => import('@/views/setting/satuan/index')
const Formsatuan = () => import('@/views/setting/satuan/form')

export default {
    path: 'satuan',
    redirect: '/satuan',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Unit'
    },
    children: [{
            path: '/',
            name: 'satuan',
            component: Listsatuan,
            meta: {
                auth: true,
                label: 'Unit',
                permission: {
                    link: "satuan",
                    action: "",
                }
            }
        },
        {
            path: 'add',
            name: 'addsatuan',
            component: Formsatuan,
            meta: {
                auth: true,
                label: 'Add Unit',
                permission: {
                    link: "satuan",
                    action: "create",
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editsatuan',
            component: Formsatuan,
            meta: {
                auth: true,
                label: 'Edit Unit',
                permission: {
                    link: "satuan",
                    action: "update",
                },
            }
        },
    ]
}