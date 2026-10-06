// Part Warranty Claim Router
const ListPartWarrantyClaim = () => import('@/views/information/sparepart/part_warranty_claim/index')
const FormPartWarrantyClaim = () => import('@/views/information/sparepart/part_warranty_claim/form')
const ViewPartWarrantyClaim = () => import('@/views/information/sparepart/part_warranty_claim/view')

export default {
    path: 'part-warranty-claim',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Part Warranty Claim'
    },
    children: [
        {
            path: '/',
            name: 'part-warranty-claim',
            component: ListPartWarrantyClaim,
            meta: {
                auth: true,
                label: 'Part Warranty Claim',
                permission: {
                    link: "part-warranty-claim",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addPartWarrantyClaim',
            component: FormPartWarrantyClaim,
            meta: {
                auth: true,
                label: 'Add Part Warranty Claim',
                permission: {
                    link: "part-warranty-claim",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewPartWarrantyClaim',
            component: ViewPartWarrantyClaim,
            meta: {
                auth: true,
                label: 'View Part Warranty Claim',
                permission: {
                    link: "part-warranty-claim",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editPartWarrantyClaim',
            component: FormPartWarrantyClaim,
            meta: {
                auth: true,
                label: 'Edit Part Warranty Claim',
                permission: {
                    link: "part-warranty-claim",
                    action: "update"
                },
            }
        },
    ]
}