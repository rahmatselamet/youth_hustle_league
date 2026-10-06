// payment_method
const ListPaymentMethod = () => import('@/views/setting/payment_method/index')
const FormPaymentMethod = () => import('@/views/setting/payment_method/form')

export default {
    path: 'payment-method',
    redirect: '/payment-method',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Payment Method'
    },
    children: [{
            path: '/',
            name: 'payment-method',
            component: ListPaymentMethod,
            meta: {
                auth: true,
                label: 'Payment Method',
                permission: {
                    link: "payment-method",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addPaymentMethod',
            component: FormPaymentMethod,
            meta: {
                auth: true,
                label: 'Add Payment Method',
                permission: {
                    link: "payment-method",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editPaymentMethod',
            component: FormPaymentMethod,
            meta: {
                auth: true,
                label: 'Edit Payment Method',
                permission: {
                    link: "payment-method",
                    action: 'update'
                },
            }
        },
    ]
}