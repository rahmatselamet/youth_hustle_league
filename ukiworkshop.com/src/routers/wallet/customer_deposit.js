// Consumable
const ListCustomerDeposit = () => import('@/views/wallet/customer_deposit/index')
const FormCustomerDeposit = () => import('@/views/wallet/customer_deposit/form')
const ViewCustomerDeposit = () => import('@/views/wallet/customer_deposit/view')

export default {
    path: 'customer-deposit',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Customer Deposit',
    },
    children: [
        {
            path: '/',
            name: 'customer-deposit',
            component: ListCustomerDeposit,
            meta: {
                auth: true,
                label: 'Customer Deposit',
                permission: {
                    link: "customer-deposit",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addCustomerDeposit',
            component: FormCustomerDeposit,
            meta: {
                auth: true,
                label: 'Add Customer Deposit',
                permission: {
                    link: "customer-deposit",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewCustomerDeposit',
            component: ViewCustomerDeposit,
            meta: {
                auth: true,
                label: 'View Customer Deposit',
                permission: {
                    link: "customer-deposit",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editCustomerDeposit',
            component: FormCustomerDeposit,
            meta: {
                auth: true,
                label: 'Edit Customer Deposit',
                permission: {
                    link: "customer-deposit",
                    action: "update"
                },
            }
        },
    ]
}