// PurchaseOrder
const ListOutcomeFacture = () => import('@/views/outcome/outcome_facture/index')
const FormOutcomeFacture = () => import('@/views/outcome/outcome_facture/form')
const ViewOutcomeFacture = () => import('@/views/outcome/outcome_facture/view')

export default {
    path: 'outcome-facture',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Outcome Facture'
    },
    children: [{
            path: '/',
            name: 'outcome-facture',
            component: ListOutcomeFacture,
            meta: {
                auth: true,
                label: 'Outcome Facture',
                permission: {
                    link: "outcome-facture",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addkasirOutcomeFacture',
            component: FormOutcomeFacture,
            meta: {
                auth: true,
                label: 'Add Outcome Facture',
                permission: {
                    link: "outcome-facture",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editkasirOutcomeFacture',
            component: FormOutcomeFacture,
            meta: {
                auth: true,
                label: 'Edit Outcome Facture',
                permission: {
                    link: "outcome-facture",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewkasirOutcomeFacture',
            component: ViewOutcomeFacture,
            meta: {
                auth: true,
                label: 'View Outcome Facture',
                permission: {
                    link: "outcome-facture",
                    action: "read"
                },
            }
        },
    ]
}