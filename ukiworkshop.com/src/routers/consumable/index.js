// Consumable
const ListConsumable = () => import('@/views/consumable/index')
const FormConsumable = () => import('@/views/consumable/form')
const ViewConsumable = () => import('@/views/consumable/view')

export default {
    path: 'consumable',
    redirect: '/consumable',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Consumable'
    },
    children: [
        {
            path: '/',
            name: 'consumable',
            component: ListConsumable,
            meta: {
                auth: true,
                label: 'Consumable',
                permission: {
                    link: "consumable",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addconsumable',
            component: FormConsumable,
            meta: {
                auth: true,
                label: 'Add Consumable',
                permission: {
                    link: "consumable",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewconsumable',
            component: ViewConsumable,
            meta: {
                auth: true,
                label: 'View Consumable',
                permission: {
                    link: "consumable",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editconsumable',
            component: FormConsumable,
            meta: {
                auth: true,
                label: 'Edit Consumable',
                permission: {
                    link: "consumable",
                    action: "update"
                },
            }
        },
    ]
}