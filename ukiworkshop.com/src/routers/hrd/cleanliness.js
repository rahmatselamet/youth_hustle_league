// Consumable
const ListCleanliness =  () => import('@/views/hrd/cleanliness/index')
const FormCleanliness =  () => import('@/views/hrd/cleanliness/form')
const ViewCleanliness =  () => import('@/views/hrd/cleanliness/view')

export default {
    path: 'cleanliness',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Cleanliness'
    },
    children: [
        {
            path: '/',
            name: 'cleanliness',
            component: ListCleanliness,
            meta: {
                auth: true,
                label: 'Cleanliness',
                permission: {
                    link: "cleanliness",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addcleanliness',
            component: FormCleanliness,
            meta: {
                auth: true,
                label: 'Add Cleanliness',
                permission: {
                    link: "cleanliness",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewcleanliness',
            component: ViewCleanliness,
            meta: {
                auth: true,
                label: 'View Cleanliness',
                permission: {
                    link: "cleanliness",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editcleanliness',
            component: FormCleanliness,
            meta: {
                auth: true,
                label: 'Edit Cleanliness',
                permission: {
                    link: "cleanliness",
                    action: "update"
                },
            }
        },
    ]
}