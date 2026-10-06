const ListOutcomeFactureRecap = () => import('@/views/recap/outcome_facture_recap/index')
const FormOutcomeFactureRecap = () => import('@/views/recap/outcome_facture_recap/form')
const ViewOutcomeFactureRecap = () => import('@/views/recap/outcome_facture_recap/view')

export default {
    path: 'outcome-facture-recap',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Outcome Facture Recap'
    },
    children: [{
            path: '/',
            name: 'outcome-facture-recap',
            component: ListOutcomeFactureRecap,
            meta: {
                auth: true,
                label: 'Outcome Facture Recap',
                permission: {
                    link: "outcome-facture-recap",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addOutcomeFactureRecap',
            component: FormOutcomeFactureRecap,
            meta: {
                auth: true,
                label: 'Add Outcome Facture Recap',
                permission: {
                    link: "outcome-facture-recap",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editOutcomeFactureRecap',
            component: FormOutcomeFactureRecap,
            meta: {
                auth: true,
                label: 'Edit Outcome Facture Recap',
                permission: {
                    link: "outcome-facture-recap",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewOutcomeFactureRecap',
            component: ViewOutcomeFactureRecap,
            meta: {
                auth: true,
                label: 'View Outcome Facture Recap',
                permission: {
                    link: "outcome-facture-recap",
                    action: "read"
                },
            }
        },
    ]
}