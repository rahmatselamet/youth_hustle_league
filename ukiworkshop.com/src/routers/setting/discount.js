// discount
const ListDiscount = () => import('@/views/setting/discount/index')
const FormDiscount = () => import('@/views/setting/discount/form')

export default {
    path: 'discount',
    redirect: '/discount',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Discount'
    },
    children: [{
            path: '/',
            name: 'discount',
            component: ListDiscount,
            meta: {
                auth: true,
                label: 'Discount',
                permission: {
                    link: "discount",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addDiscount',
            component: FormDiscount,
            meta: {
                auth: true,
                label: 'Add Discount',
                permission: {
                    link: "discount",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editDiscount',
            component: FormDiscount,
            meta: {
                auth: true,
                label: 'Edit Discount',
                permission: {
                    link: "discount",
                    action: 'update'
                },
            }
        },
    ]
}