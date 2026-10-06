// wallet
const ListWallet = () => import('@/views/setting/wallet/index')
const FormWallet = () => import('@/views/setting/wallet/form')

export default {
    path: 'wallet',
    redirect: '/wallet',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Wallet'
    },
    children: [{
            path: '/',
            name: 'wallet',
            component: ListWallet,
            meta: {
                auth: true,
                label: 'Wallet',
                permission: {
                    link: "wallet",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addWallet',
            component: FormWallet,
            meta: {
                auth: true,
                label: 'Add Wallet',
                permission: {
                    link: "wallet",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editWallet',
            component: FormWallet,
            meta: {
                auth: true,
                label: 'Edit Wallet',
                permission: {
                    link: "wallet",
                    action: 'update'
                },
            }
        },
    ]
}