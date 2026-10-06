// Consumable
const ListWalletTransaction = () => import('@/views/wallet/wallet_transaction/index')
const FormWalletTransaction = () => import('@/views/wallet/wallet_transaction/form')
const ViewWalletTransaction = () => import('@/views/wallet/wallet_transaction/view')

export default {
    path: 'wallet-transaction',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Wallet Transaction',
    },
    children: [
        {
            path: '/',
            name: 'wallet-transaction',
            component: ListWalletTransaction,
            meta: {
                auth: true,
                label: 'Wallet Transaction',
                permission: {
                    link: "wallet-transaction",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addWalletTransaction',
            component: FormWalletTransaction,
            meta: {
                auth: true,
                label: 'Add Wallet Transaction',
                permission: {
                    link: "wallet-transaction",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewWalletTransaction',
            component: ViewWalletTransaction,
            meta: {
                auth: true,
                label: 'View Wallet Transaction',
                permission: {
                    link: "wallet-transaction",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editWalletTransaction',
            component: FormWalletTransaction,
            meta: {
                auth: true,
                label: 'Edit Wallet Transaction',
                permission: {
                    link: "wallet-transaction",
                    action: "update"
                },
            }
        },
    ]
}