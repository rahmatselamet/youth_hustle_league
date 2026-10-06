<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Part;
use App\Models\User;
use App\Models\Budget;
use App\Models\OutcomeFacture;
use App\Models\BudgetPrediction;
use Illuminate\Contracts\View\View;
use App\Models\WorkOrderFacturePart;
use App\Models\SalesOrderFactureItem;
use App\Models\WorkOrderFacturePayment;
use App\Models\WorkOrderFactureService;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class ProductivityExport implements FromView, WithEvents
{

    public function __construct($request)
    {
        $this->request = $request;
    }
    public $count = 0;
    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {

                $columns = range('A', 'H');
                foreach ($columns as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }

    public function gettAll()
    {
        try {
            $request = $this->request;
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;


            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $diffStartEnd = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date));
                $diffStartEnd = $diffStartEnd + 1;


                $quarter = getQuarter($request->start_date);
                $budgetPredictionService = BudgetPrediction::where('branch_id', $request->branch_id)
                    ->where('type', 'service')
                    ->where('quarter', $quarter)
                    ->where('year', Carbon::parse($request->start_date)->year)
                    ->first();
                $budgetPredictionSparepart = BudgetPrediction::where('branch_id', $request->branch_id)
                    ->where('type', 'part')
                    ->where('quarter', $quarter)
                    ->where('year', Carbon::parse($request->start_date)->year)
                    ->first();

                $budgetPredictionUnit = BudgetPrediction::where('branch_id', $request->branch_id)
                    ->where('type', 'unit')
                    ->where('quarter', $quarter)
                    ->where('year', Carbon::parse($request->start_date)->year)
                    ->first();

                $mechanic = User::whereHas('role', function ($query) {
                    $query->where('id', 7);
                })->whereIn('status', ['Contract', 'Permanent'])->where('branch_id', $request->branch_id)->count();

                $sa = User::whereHas('role', function ($query) {
                    $query->where('id', 9);
                })->whereIn('status', ['Contract', 'Permanent'])->where('branch_id', $request->branch_id)->count();

                $karu = User::whereHas('role', function ($query) {
                    $query->where('id', 8);
                })->whereIn('status', ['Contract', 'Permanent'])->where('branch_id', $request->branch_id)->count();




                if ($budgetPredictionService !== null || $budgetPredictionSparepart !== null) {
                    $budgetPredictionSa = ((($budgetPredictionService->amount + $budgetPredictionSparepart->amount) / 3 / 26) / $sa) * $diffStartEnd;
                } else {
                    $budgetPredictionSa = 0;
                }


                if ($budgetPredictionService !== null) {
                    $budgetPredictionSaMechanic = ((($budgetPredictionService->amount) / 3 / 26) / $mechanic) * $diffStartEnd;
                    $budgetPredictionKaru = ((($budgetPredictionService->amount) / 3 / 26) / $karu) * $diffStartEnd;
                } else {
                    $budgetPredictionSaMechanic = 0;
                    $budgetPredictionKaru = 0;
                }


                if ($budgetPredictionUnit !== null) {
                    $budgetPredictionUnitMechanic = (($budgetPredictionUnit->amount / 3 / 26) / $mechanic) * $diffStartEnd;
                    $budgetPredictionUnitSa = (($budgetPredictionUnit->amount / 3 / 26) / $sa) * $diffStartEnd;
                    $budgetPredictionUnitKaru = (($budgetPredictionUnit->amount / 3 / 26) / $karu) * $diffStartEnd;
                } else {
                    $budgetPredictionUnitMechanic = 0;
                    $budgetPredictionUnitSa = 0;
                    $budgetPredictionUnitKaru = 0;
                }


                $sql = "
                    (SELECT COUNT(*) FROM work_orders
                    WHERE EXISTS (SELECT 1 FROM work_order_assignments
                    WHERE work_order_assignments.work_order_id = work_orders.id
                    AND work_order_assignments.mechanic_id = users.id)
                    AND NOT EXISTS (SELECT 1 FROM work_order_assignments
                    WHERE work_order_assignments.work_order_id = work_orders.id
                    AND work_order_assignments.mechanic_id = users.id AND work_order_assignments.time = 0)
                    AND work_orders.status = 'close'
                    AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as total_work_order,

                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.created_by_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as total_work_order_sa,

                    $budgetPredictionSa as budget_prediction_sa,
                    $budgetPredictionSaMechanic as budget_prediction_mechanic,

                    $budgetPredictionUnitSa as budget_prediction_unit_sa,
                    $budgetPredictionUnitMechanic as budget_prediction_unit_mechanic,

                    $budgetPredictionKaru as budget_prediction_karu,
                    $budgetPredictionUnitKaru as budget_prediction_unit_karu,



                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.karu_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as total_work_order_karu,

                    (SELECT COUNT(*) FROM work_order_factures
                    JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
                    WHERE work_order_factures.kasir_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as total_work_order_facture_kasir,

                    (SELECT
                            SUM(work_order_facture_services.subtotal / mechanic_count.total_mechanics)
                        FROM
                            work_order_assignments
                        JOIN
                            work_order_services
                        ON
                            work_order_services.id = work_order_assignments.work_order_service_id
                        JOIN
                            (SELECT
                                work_order_id,
                                work_order_service_id,
                                COUNT(DISTINCT mechanic_id) AS total_mechanics
                            FROM
                                work_order_assignments
                            GROUP BY
                                work_order_id,
                                work_order_service_id
                            ) AS mechanic_count
                        ON
                            mechanic_count.work_order_id = work_order_assignments.work_order_id
                            AND mechanic_count.work_order_service_id = work_order_assignments.work_order_service_id
                        JOIN work_orders ON work_orders.id = work_order_assignments.work_order_id
                        JOIN work_order_factures ON work_order_factures.work_order_id = work_orders.id
                        JOIN work_order_facture_services ON work_order_facture_services.work_order_facture_id = work_order_factures.id
                        WHERE
                            work_order_assignments.mechanic_id = users.id
                            AND work_order_assignments.time != 0
                            AND EXISTS (
                                SELECT
                                    1
                                FROM
                                    work_orders
                                WHERE
                                    work_orders.id = work_order_assignments.work_order_id
                                    AND work_orders.status = 'close'
                                    AND work_orders.branch_id = '" . $request->branch_id . "'
                                    AND work_orders.date >= '" . $request->start_date . "'
                                    AND work_orders.date <= '" . $request->end_date . "'
                            )
                        ) as amount_service,



                    (SELECT SUM(work_order_factures.grand_total) FROM work_orders
                    JOIN work_order_factures ON work_order_factures.work_order_id = work_orders.id
                    WHERE work_orders.created_by_id = users.id
                    AND work_order_factures.status != 'cancel'
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as amount_service_sa,

                    (SELECT SUM(work_order_facture_services.subtotal) FROM work_order_facture_services
                    JOIN work_order_factures ON work_order_factures.id = work_order_facture_services.work_order_facture_id
                    JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
                    WHERE work_orders.karu_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as amount_service_karu,

                    (SELECT SUM(work_order_factures.grand_total) FROM work_order_factures
                    JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
                    WHERE work_order_factures.kasir_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as amount_service_kasir,


                    (SELECT COUNT(*) FROM work_order_requests
                    JOIN work_orders ON work_orders.id = work_order_requests.work_order_id
                    WHERE EXISTS (SELECT 1 FROM work_order_assignments
                    WHERE work_order_assignments.work_order_id = work_orders.id
                    AND work_order_assignments.mechanic_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as checklist_order,

                    (SELECT COUNT(*) FROM work_order_requests
                    JOIN work_orders ON work_orders.id = work_order_requests.work_order_id
                    WHERE work_orders.created_by_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as checklist_order_sa,

                    (SELECT COUNT(*) FROM work_order_requests
                    JOIN work_orders ON work_orders.id = work_order_requests.work_order_id
                    WHERE work_orders.karu_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as checklist_order_karu,

                    (SELECT COUNT(*) FROM work_orders
                    JOIN work_order_requests ON work_order_requests.work_order_id = work_orders.id
                    WHERE EXISTS (SELECT 1 FROM work_order_factures
                    WHERE work_order_factures.work_order_id = work_orders.id
                    AND work_order_factures.kasir_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as checklist_order_kasir,



                    (SELECT COUNT(*) FROM work_order_requests
                    JOIN work_orders ON work_orders.id = work_order_requests.work_order_id
                    WHERE EXISTS (SELECT 1 FROM work_order_assignments
                    WHERE work_order_assignments.work_order_id = work_orders.id
                    AND work_order_assignments.mechanic_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_order_requests.status = 'done'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as approval,

                    (SELECT COUNT(*) FROM work_order_requests
                    JOIN work_orders ON work_orders.id = work_order_requests.work_order_id
                    WHERE work_orders.created_by_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_order_requests.status = 'done'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as approval_sa,

                    (SELECT COUNT(*) FROM work_order_requests
                    JOIN work_orders ON work_orders.id = work_order_requests.work_order_id
                    WHERE work_orders.karu_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_order_requests.status = 'done'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as approval_karu,

                    (SELECT COUNT(*) FROM work_orders
                    JOIN work_order_requests ON work_order_requests.work_order_id = work_orders.id
                    WHERE EXISTS (SELECT 1 FROM work_order_factures
                    WHERE work_order_factures.work_order_id = work_orders.id
                    AND work_order_factures.kasir_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_order_requests.status = 'done'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as approval_kasir,

                    (SELECT AVG(work_orders.rating) FROM work_orders
                        WHERE EXISTS (SELECT 1 FROM work_order_assignments
                        WHERE work_order_assignments.work_order_id = work_orders.id
                        AND work_order_assignments.mechanic_id = users.id)
                        AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                        AND work_orders.rating != 0
                        AND work_orders.date >= '" . $request->start_date . "'
                        AND work_orders.date <= '" . $request->end_date . "') as rating,

                    (SELECT AVG(work_orders.rating) FROM work_orders
                    WHERE work_orders.created_by_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.rating != 0
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as rating_sa,

                    (SELECT AVG(work_orders.rating) FROM work_orders
                    WHERE work_orders.karu_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.rating != 0
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as rating_karu,

                    (SELECT AVG(work_orders.rating) FROM work_orders
                    WHERE EXISTS (SELECT 1 FROM work_order_factures
                    WHERE work_order_factures.work_order_id = work_orders.id
                    AND work_order_factures.kasir_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.rating != 0
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as rating_kasir,

                    (SELECT COUNT(*) FROM work_orders
                    WHERE EXISTS (SELECT 1 FROM work_order_assignments
                    WHERE work_order_assignments.work_order_id = work_orders.id
                    AND work_order_assignments.mechanic_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.wo_return_number IS NOT NULL
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as unit_return,

                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.created_by_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.wo_return_number IS NOT NULL
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as unit_return_sa,

                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.karu_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.wo_return_number IS NOT NULL
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as unit_return_karu,

                    (SELECT AVG(work_orders.rating) FROM work_orders
                    WHERE EXISTS (SELECT 1 FROM work_order_factures
                    WHERE work_order_factures.work_order_id = work_orders.id
                    AND work_order_factures.kasir_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.wo_return_number IS NOT NULL
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as unit_return_kasir
                ";
            }

            $query = User::with(['role' => function ($query) {
                $query->select('id', 'name');
            }])
                ->whereHas('role', function ($query) {
                    $query->where('id', '!=', 1);
                    $query->whereIn('id', [7, 8, 9]);
                })
                ->where('status', '!=', 'Inactive')
                ->select('id', 'name', 'email', 'role_id')
                ->selectRaw($sql)
                ->order($request)
                ->filter($request)
                ->get()
                ->map(function ($item) {
                    if ($item->role->name === 'Mechanic') {
                        $item->amount_vehicle = $item->total_work_order / $item->budget_prediction_unit_mechanic;
                        $item->amount_service = $item->amount_service / $item->budget_prediction_mechanic;
                        $item->rating = round($item->rating, 2);
                    } else if ($item->role->name === 'Service Advisor') {
                        $item->amount_vehicle = $item->total_work_order_sa / $item->budget_prediction_unit_sa;
                        $item->amount_service = $item->amount_service_sa / $item->budget_prediction_sa;
                        $item->checklist_order = $item->checklist_order_sa;
                        $item->approval = $item->approval_sa;
                        $item->rating = round($item->rating_sa, 2);
                        $item->unit_return = $item->unit_return_sa;
                    } else if ($item->role->name === 'Foreman') {
                        $item->amount_vehicle = $item->total_work_order_karu / $item->budget_prediction_unit_karu;
                        $item->amount_service = $item->amount_service_karu / $item->budget_prediction_karu;
                        $item->checklist_order = $item->checklist_order_karu;
                        $item->approval = $item->approval_karu;
                        $item->rating = round($item->rating_karu, 2);
                        $item->unit_return = $item->unit_return_karu;
                    } else {
                        $item->amount_vehicle = 0;
                        $item->amount_service = 0;
                        $item->checklist_order = 0;
                        $item->approval = 0;
                        $item->rating = 0;
                        $item->unit_return = 0;
                    }

                    return $item;
                });

            return $query;
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function getCashier()
    {
        try {
            $request = $this->request;
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $branchId = isValidReq($request, 'branch_id') ? $request->branch_id : 0;

            $anggaranOutcome = Budget::getAnggaranOutcome($branchId, $request->start_date, $request->end_date);
            $anggaranPurchase = Budget::getAnggaranPo($branchId, $request->start_date, $request->end_date);


            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $minStartDate = Carbon::parse($request->start_date)->subDay()->format('Y-m-d');
                $minEndDate = Carbon::parse($request->end_date)->subDay()->format('Y-m-d');

                $sql = "
                    $anggaranOutcome as anggaranOutcome,
                    $anggaranPurchase as anggaranPurchase,

                    (SELECT SUM(outcome_factures.request_amount) FROM outcome_factures
                    JOIN outcomes ON outcomes.id = outcome_factures.outcome_id
                    WHERE outcome_factures.kasir_id = users.id
                    AND outcome_factures.status != 'cancel'
                    AND outcomes.outcome_purpose_id != 13
                    AND outcomes.outcome_purpose_id != 12
                    AND outcome_factures.date >= '" . $request->start_date . "'
                    AND outcome_factures.date <= '" . $request->end_date . "'
                    AND outcome_factures.branch_id = '" . $request->branch_id . "') as budget_outcome_otc,

                    (SELECT SUM(purchase_order_factures.grand_total) FROM purchase_order_factures
                    JOIN purchase_orders ON purchase_orders.id = purchase_order_factures.purchase_order_id
                    WHERE purchase_orders.kasir_id = users.id
                    AND purchase_order_factures.status != 'cancel'
                    AND purchase_order_factures.date >= '" . $request->start_date . "'
                    AND purchase_order_factures.date <= '" . $request->end_date . "'
                    AND purchase_order_factures.branch_id = '" . $request->branch_id . "') as budget_outcome_po,


                    (SELECT COUNT(*) FROM work_order_facture_payments
                    JOIN work_order_factures ON work_order_factures.id = work_order_facture_payments.work_order_facture_id
                    WHERE work_order_facture_payments.kasir_id = users.id
                    AND work_order_factures.status = 'paid'
                    AND work_order_factures.branch_id = '" . $branchId . "'
                    AND work_order_factures.expired_at >= '" . $minStartDate . "'
                    AND work_order_factures.expired_at <= '" . $minEndDate . "') as ar_payment_paid_wo,

                    (SELECT COUNT(*) FROM sales_order_facture_payment
                    JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_payment.sales_order_facture_id
                    WHERE sales_order_facture_payment.kasir_id = users.id
                    AND sales_order_factures.status = 'paid'
                    AND sales_order_factures.branch_id = '" . $branchId . "'
                    AND sales_order_factures.expired_at >= '" . $minStartDate . "'
                    AND sales_order_factures.expired_at <= '" . $minEndDate . "') as ar_payment_paid_so,

                    (SELECT COUNT(*) FROM work_order_factures
                    WHERE work_order_factures.status != 'cancel'
                    AND work_order_factures.branch_id = '" . $branchId . "'
                    AND work_order_factures.expired_at >= '" . $minStartDate . "'
                    AND work_order_factures.expired_at <= '" . $minEndDate . "') as ar_payment_all_wo,

                    (SELECT COUNT(*) FROM sales_order_factures
                    WHERE sales_order_factures.status != 'cancel'
                    AND sales_order_factures.branch_id = '" . $branchId . "'
                    AND sales_order_factures.expired_at >= '" . $minStartDate . "'
                    AND sales_order_factures.expired_at <= '" . $minEndDate . "') as ar_payment_all_so,

                    (SELECT COUNT(*) FROM purchase_order_facture_payments
                    JOIN purchase_order_factures ON purchase_order_factures.id = purchase_order_facture_payments.purchase_order_facture_id
                    WHERE purchase_order_facture_payments.kasir_id = users.id
                    AND purchase_order_factures.status = 'paid'
                    AND purchase_order_factures.branch_id = '" . $branchId . "'
                    AND purchase_order_factures.expired_at >= '" . $minStartDate . "'
                    AND purchase_order_factures.expired_at <= '" . $minEndDate . "') as debt_payment_paid_po,

                    (SELECT COUNT(*) FROM outcome_facture_payments
                    JOIN outcome_factures ON outcome_factures.id = outcome_facture_payments.outcome_facture_id
                    WHERE outcome_facture_payments.kasir_id = users.id
                    AND outcome_factures.status = 'paid'
                    AND outcome_factures.branch_id = '" . $branchId . "'
                    AND outcome_factures.expired_at >= '" . $minStartDate . "'
                    AND outcome_factures.expired_at <= '" . $minEndDate . "') as debt_payment_paid_otc,

                    (SELECT COUNT(*) FROM purchase_order_factures
                    WHERE purchase_order_factures.status != 'cancel'
                    AND purchase_order_factures.branch_id = '" . $branchId . "'
                    AND purchase_order_factures.expired_at >= '" . $minStartDate . "'
                    AND purchase_order_factures.expired_at <= '" . $minEndDate . "') as debt_payment_all_po,

                    (SELECT COUNT(*) FROM outcome_factures
                    WHERE outcome_factures.status != 'cancel'
                    AND outcome_factures.branch_id = '" . $branchId . "'
                    AND outcome_factures.expired_at >= '" . $minStartDate . "'
                    AND outcome_factures.expired_at <= '" . $minEndDate . "') as debt_payment_all_otc,

                    (SELECT COUNT(*) FROM work_order_facture_payments
                    WHERE work_order_facture_payments.kasir_id = users.id
                    AND work_order_facture_payments.date >= '" . $request->start_date . "'
                    AND work_order_facture_payments.date <= '" . $request->end_date . "'
                    AND work_order_facture_payments.branch_id = '" . $branchId . "') as wo_pay,

                    (SELECT COUNT(*) FROM wallet_transactions
                    WHERE wallet_transactions.kasir_id = users.id
                    AND wallet_transactions.date >= '" . $request->start_date . "'
                    AND wallet_transactions.date <= '" . $request->end_date . "'
                    AND wallet_transactions.branch_id = '" . $branchId . "') as wallet_pay,

                    (SELECT COUNT(*) FROM customer_deposits
                    WHERE customer_deposits.kasir_id = users.id
                    AND customer_deposits.date >= '" . $request->start_date . "'
                    AND customer_deposits.date <= '" . $request->end_date . "'
                    AND customer_deposits.branch_id = '" . $branchId . "') as cd_pay,

                    (SELECT COUNT(*) FROM outcome_facture_payments
                    WHERE outcome_facture_payments.kasir_id = users.id
                    AND outcome_facture_payments.date >= '" . $request->start_date . "'
                    AND outcome_facture_payments.date <= '" . $request->end_date . "'
                    AND outcome_facture_payments.branch_id = '" . $branchId . "') as of_pay,

                    (SELECT COUNT(*) FROM sales_order_facture_payment
                    WHERE sales_order_facture_payment.kasir_id = users.id
                    AND sales_order_facture_payment.date >= '" . $request->start_date . "'
                    AND sales_order_facture_payment.date <= '" . $request->end_date . "'
                    AND sales_order_facture_payment.branch_id = '" . $branchId . "') as so_pay,

                    (SELECT COUNT(*) FROM purchase_order_facture_payments
                    WHERE purchase_order_facture_payments.kasir_id = users.id
                    AND purchase_order_facture_payments.date >= '" . $request->start_date . "'
                    AND purchase_order_facture_payments.date <= '" . $request->end_date . "'
                    AND purchase_order_facture_payments.branch_id = '" . $branchId . "') as po_pay,

                    (SELECT COUNT(*) FROM cash_flows
                    WHERE cash_flows.created_by_id = users.id
                    AND cash_flows.created_at >= '" . $request->start_date . "'
                    AND cash_flows.type = 'K'
                    AND cash_flows.branch_id = '" . $branchId . "'
                    AND reference_module IN ('VOID_WO_Payment', 'Void_Wallet_Transaction','Void_Customer_Deposit','VOID_OC_Payment','VOID_SO_Payment','VOID_PO_Payment')
                    AND cash_flows.created_at <= '" . $request->end_date . "') as all_void
                ";
            }



            $query = User::with([
                'role' => function ($query) {
                    $query->select('id', 'name');
                }
            ])
                ->whereHas('role', function ($query) {
                    $query->where('id', '!=', 1);
                    $query->whereIn('id', [5]);
                })
                ->where('status', '!=', 'Inactive')
                ->select('id', 'name', 'email', 'role_id')
                ->selectRaw($sql)
                ->order($request)
                ->filter($request)
                ->get()
                ->map(function ($item) {


                    // BUDGET OUTCOME
                    $paid = (int)(($item->budget_outcome_otc !== null) ? $item->budget_outcome_otc : 0) + (int)(($item->budget_outcome_po !== null) ? $item->budget_outcome_po : 0);
                    $all = (int)$item->anggaranoutcome + (int)$item->anggaranpurchase;
                    $result = $paid / $all;
                    if ($result < 1) {
                        $item->budget_outcome = '100%';
                    } else {
                        $item->budget_outcome = number_format((100 - (($result * 100) - 100)), 2) . '%';
                    }

                    // AR PAYMENT
                    $arpaid = $item->ar_payment_paid_wo + $item->ar_payment_paid_so;
                    $arall = $item->ar_payment_all_wo + $item->ar_payment_all_so;
                    $item->ar_payment = $arpaid / $arall;

                    //DEBT PAYMENT
                    $debtpaid = $item->debt_payment_paid_po + $item->debt_payment_paid_otc;
                    $debtall = $item->debt_payment_all_po + $item->debt_payment_all_otc;
                    $item->debt_payment = $debtpaid / $debtall;

                    //NO VOID PAYMENT
                    $pay = $item->wo_pay + $item->wallet_pay + $item->cd_pay + $item->of_pay + $item->so_pay + $item->po_pay;
                    $voidAll = $item->all_void;
                    $result = $pay - $voidAll;
                    $item->no_void_payment = $result / $pay;


                    return $item;
                });

            return $query;
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivityAdmin()
    {
        try {
            $request = $this->request;
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $branchId = isValidReq($request, 'branch_id') ? $request->branch_id : 1;

            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $minStartDate = Carbon::parse($request->start_date)->subDay()->format('Y-m-d');
                $minEndDate = Carbon::parse($request->end_date)->subDay()->format('Y-m-d');
                $sql = "
                    (SELECT COUNT(*) FROM work_order_facture_recap_items
                    JOIN work_order_factures ON work_order_factures.id = work_order_facture_recap_items.work_order_facture_id
                    WHERE work_order_factures.kasir_id = users.id AND work_order_factures.branch_id = '" . $branchId . "'
                    AND work_order_facture_recap_items.date >= '" . $request->start_date . "'
                    AND work_order_facture_recap_items.date <= '" . $request->end_date . "') as recap_wo,

                    (SELECT COUNT(*) FROM sales_order_facture_recap_items
                    JOIN sales_order_facture_recaps ON sales_order_facture_recaps.id = sales_order_facture_recap_items.sales_order_facture_recap_id
                    JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_recap_items.sales_order_facture_id
                    WHERE sales_order_factures.branch_id = '" . $branchId . "'
                    AND sales_order_facture_recaps.admin_id = users.id
                    AND sales_order_facture_recaps.date >= '" . $request->start_date . "'
                    AND sales_order_facture_recaps.date <= '" . $request->end_date . "') as recap_so,

                    (SELECT COUNT(*) FROM work_order_factures
                    WHERE work_order_factures.kasir_id = users.id AND work_order_factures.branch_id = '" . $branchId . "'
                    AND work_order_factures.status = 'waiting_payment'
                    AND work_order_factures.date >= '" . $request->start_date . "'
                    AND work_order_factures.date <= '" . $request->end_date . "') as wo_facture,

                    (SELECT COUNT(*) FROM sales_order_factures
                    WHERE sales_order_factures.status = 'waiting_payment'
                    AND sales_order_factures.partman_id = users.id
                    AND sales_order_factures.branch_id = '" . $branchId . "'
                    AND sales_order_factures.date >= '" . $request->start_date . "'
                    AND sales_order_factures.date <= '" . $request->end_date . "') as so_facture,

                    (SELECT COUNT(*) FROM work_order_facture_recaps
                    WHERE work_order_facture_recaps.admin_id = users.id
                    AND work_order_facture_recaps.branch_id = '" . $branchId . "'
                    AND work_order_facture_recaps.date >= '" . $request->start_date . "'
                    AND work_order_facture_recaps.status = 'sent'
                    AND work_order_facture_recaps.date <= '" . $request->end_date . "') as wo_recap_sent,

                    (SELECT COUNT(*) FROM sales_order_facture_recaps
                    WHERE sales_order_facture_recaps.admin_id = users.id AND sales_order_facture_recaps.branch_id = '" . $branchId . "'
                    AND sales_order_facture_recaps.date >= '" . $request->start_date . "'
                    AND sales_order_facture_recaps.status = 'sent'
                    AND sales_order_facture_recaps.date <= '" . $request->end_date . "') as so_recap_sent,

                    (SELECT COUNT(*) FROM work_order_facture_recaps
                    WHERE work_order_facture_recaps.admin_id = users.id AND work_order_facture_recaps.branch_id = '" . $branchId . "'
                    AND work_order_facture_recaps.date >= '" . $request->start_date . "'
                    AND work_order_facture_recaps.date <= '" . $request->end_date . "') as wo_recap_all,

                    (SELECT COUNT(*) FROM sales_order_facture_recaps
                    WHERE sales_order_facture_recaps.admin_id = users.id
                    AND sales_order_facture_recaps.date >= '" . $request->start_date . "'
                    AND sales_order_facture_recaps.date <= '" . $request->end_date . "') as so_recap_all,

                    (SELECT COUNT(*)
                        FROM part_report_checklists prc
                        WHERE prc.module_type = 'WO'
                        AND prc.checked_by_id = users.id
                        AND EXISTS (
                            SELECT 1
                            FROM work_order_factures f
                            WHERE prc.module_id = f.id
                            AND f.status != 'cancel'
                            AND f.branch_id = '" . $branchId . "'
                            AND f.kasir_id = users.id
                            AND EXISTS (
                                SELECT 1
                                FROM work_orders w
                                WHERE w.id = f.work_order_id
                                AND w.partman_status = 'done'
                                AND w.date >= '" . $request->start_date . "'
                                AND w.date <= '" . $request->end_date . "'
                            )
                            AND EXISTS (
                                SELECT 1
                                FROM work_order_facture_parts p
                                WHERE p.work_order_facture_id = f.id
                            )
                        )
                    ) as checked_wo,

                    (SELECT COUNT(*)
                        FROM part_report_checklists prc
                        WHERE prc.module_type = 'SO'
                        AND prc.checked_by_id = users.id
                        AND EXISTS (
                            SELECT 1
                            FROM sales_order_factures f
                            WHERE f.status != 'cancel'
                            AND f.branch_id = '" . $branchId . "'
                            AND f.partman_id = users.id
                            AND f.date >= '" . $request->start_date . "'
                            AND f.date <= '" . $request->end_date . "'
                            AND EXISTS (
                                SELECT 1
                                FROM sales_orders w
                                WHERE w.id = f.sales_order_id
                                AND prc.module_id = w.id
                            )
                            AND EXISTS (
                                SELECT 1
                                FROM sales_order_facture_items p
                                WHERE p.sales_order_facture_id = f.id
                            )
                        )
                    ) as checked_so,

                    (SELECT COUNT(*) FROM work_order_facture_parts
                    JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
                    JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
                    WHERE work_orders.partman_status = 'done'
                    AND work_order_factures.status != 'cancel'
                    AND work_order_factures.branch_id = '" . $branchId . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as part_wo_all,

                    (SELECT COUNT(*) FROM sales_order_facture_items
                    JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
                    JOIN sales_orders ON sales_orders.id = sales_order_factures.sales_order_id
                    WHERE sales_order_factures.branch_id = '" . $branchId . "'
                    AND sales_order_factures.status != 'cancel'
                    AND sales_order_factures.date >= '" . $request->start_date . "'
                    AND sales_order_factures.date <= '" . $request->end_date . "') as part_so_all,

                    (SELECT COUNT(*)
                    FROM purchase_order_items
                    LEFT JOIN purchase_order_facture_items
                        ON purchase_order_facture_items.part_id = purchase_order_items.part_id
                        AND purchase_order_facture_items.purchase_order_id = purchase_order_items.purchase_order_id
                    LEFT JOIN purchase_order_factures
                        ON purchase_order_factures.id = purchase_order_facture_items.purchase_order_facture_id
                        AND purchase_order_factures.status != 'cancel'
                    LEFT JOIN purchase_order_receives
                        ON purchase_order_receives.id = purchase_order_factures.purchase_order_receive_id
                    WHERE EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.status IN ('received', 'waiting_delivery')
                        )
                        AND EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.branch_id = '" . $branchId . "'
                        )
                        AND EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.date::date >= '" . $request->start_date . "'
                        )
                        AND EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.date::date <= '" . $request->end_date . "'
                        )
                    ) as po_all,

                    (SELECT
                        COUNT(*)
                    FROM
                        part_purchase_order_checklists
                    WHERE
                        EXISTS (
                            SELECT
                                1
                            FROM
                                purchase_order_items
                            JOIN
                                purchase_orders
                                ON purchase_order_items.purchase_order_id = purchase_orders.id
                            LEFT JOIN
                                purchase_order_facture_items
                                ON purchase_order_facture_items.part_id = purchase_order_items.part_id
                                AND purchase_order_facture_items.purchase_order_id = purchase_order_items.purchase_order_id
                            LEFT JOIN
                                purchase_order_factures
                                ON purchase_order_factures.id = purchase_order_facture_items.purchase_order_facture_id
                                AND purchase_order_factures.status != 'cancel'
                            LEFT JOIN
                                purchase_order_receives
                                ON purchase_order_receives.id = purchase_order_factures.purchase_order_receive_id
                            WHERE
                                purchase_orders.id = part_purchase_order_checklists.purchase_order_id
                                AND purchase_orders.status IN ('received', 'waiting_delivery')
                                AND purchase_orders.branch_id = '" . $branchId . "'
                                AND purchase_orders.date::date >= '" . $request->start_date . "'
                                AND purchase_orders.date::date <= '" . $request->end_date . "'
                                AND part_purchase_order_checklists.date::date >= '" . $request->start_date . "'
                                AND part_purchase_order_checklists.date::date <= '" . $request->end_date . "'
                                AND part_purchase_order_checklists.checked_by_id = users.id
                        )
                    ) as po_checked
                ";
            }




            $query = User::with(['role' => function ($query) {
                $query->select('id', 'name');
            }])
                ->whereHas('role', function ($query) {
                    $query->where('id', '!=', 1);
                    $query->whereIn('id', [4]);
                })
                ->where('status', '!=', 'Inactive')
                ->select('id', 'name', 'email', 'role_id')
                ->selectRaw($sql)
                ->order($request)
                ->get()
                ->map(function ($item) {
                    //FACTURE RECAP
                    $paid = $item->recap_wo + $item->recap_so;
                    $facture = $item->wo_facture + $item->so_facture;
                    $item->facture_recap = ($facture != 0) ? $paid / $facture : 0;

                    //RECAP SEND
                    $paid = $item->wo_recap_sent + $item->so_recap_sent;
                    $facture = $item->wo_recap_all + $item->so_recap_all;
                    $item->recap_send = ($facture != 0) ? $paid / $facture : 0;

                    //DAILY OPNAME BALANCE
                    $checked = $item->checked_wo + $item->checked_so;
                    $all = $item->part_wo_all + $item->part_so_all;
                    $item->daily_opname_balance = ($all != 0) ? $checked / $all : 0;

                    //PO CHECKED
                    $checked = $item->po_checked;
                    $all = $item->po_all;
                    $item->po_checked = ($all != 0) ? $checked / $all : 0;

                    return $item;
                });

            return $query;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }


    public function productivityPartman()
    {
        try {
            $request = $this->request;
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $branchId = isValidReq($request, 'branch_id') ? $request->branch_id : 0;

            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $minStartDate = Carbon::parse($request->start_date)->subDay()->format('Y-m-d');
                $minEndDate = Carbon::parse($request->end_date)->subDay()->format('Y-m-d');
                $sql = "
                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.status IN ('on_progress', 'checking_karu', 'checking_sa', 'close')
                    AND work_orders.partman_id = users.id
                    AND work_orders.submission_date >= '" . $request->start_date . "'
                    AND work_orders.submission_date <= '" . $request->end_date . "'
                    AND work_orders.branch_id = '" . $branchId . "') as wo_all,

                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.partman_status = 'open'
                    AND work_orders.partman_id = users.id
                    AND work_orders.submission_date >= '" . $request->start_date . "'
                    AND work_orders.submission_date <= '" . $request->end_date . "'
                    AND work_orders.branch_id = '" . $branchId . "') as wo_partman_open,

                    (SELECT COUNT(*) FROM purchase_order_factures
                    WHERE purchase_order_factures.partman_id = users.id
                    AND purchase_order_factures.status != 'cancel'
                    AND purchase_order_factures.date >= '" . $request->start_date . "'
                    AND purchase_order_factures.date <= '" . $request->end_date . "'
                    AND purchase_order_factures.branch_id = '" . $branchId . "') as po_no_cancel,

                    (SELECT COUNT(*) FROM sales_order_factures
                    JOIN sales_orders ON sales_orders.id = sales_order_factures.sales_order_id
                    WHERE sales_order_factures.partman_id = users.id
                    AND sales_order_factures.status != 'cancel'
                    AND sales_order_factures.date >= '" . $request->start_date . "'
                    AND sales_order_factures.date <= '" . $request->end_date . "'
                    AND sales_order_factures.branch_id = '" . $branchId . "') as so_no_cancel,

                    (SELECT COUNT(*) FROM purchase_order_factures
                    WHERE purchase_order_factures.partman_id = users.id
                    AND purchase_order_factures.date >= '" . $request->start_date . "'
                    AND purchase_order_factures.date <= '" . $request->end_date . "'
                    AND purchase_order_factures.branch_id = '" . $branchId . "') as po_all,

                    (SELECT COUNT(*) FROM sales_order_factures
                    JOIN sales_orders ON sales_orders.id = sales_order_factures.sales_order_id
                    WHERE sales_order_factures.partman_id = users.id
                    AND sales_order_factures.date >= '" . $request->start_date . "'
                    AND sales_order_factures.date <= '" . $request->end_date . "'
                    AND sales_order_factures.branch_id = '" . $branchId . "') as so_all,

                    (SELECT COUNT(*)
                        FROM part_report_checklists prc
                        WHERE prc.module_type = 'WO'
                        AND EXISTS (
                            SELECT 1
                            FROM work_order_factures f
                            WHERE prc.module_id = f.id
                            AND f.status != 'cancel'
                            AND f.branch_id = '" . $branchId . "'
                            AND EXISTS (
                                SELECT 1
                                FROM work_orders w
                                WHERE w.id = f.work_order_id
                                AND w.partman_status = 'done'
                                AND w.partman_id = users.id
                                AND w.date >= '" . $request->start_date . "'
                                AND w.date <= '" . $request->end_date . "'
                            )
                            AND EXISTS (
                                SELECT 1
                                FROM work_order_facture_parts p
                                WHERE p.work_order_facture_id = f.id
                            )
                        )
                    ) as checked_wo,

                    (SELECT COUNT(*)
                        FROM part_report_checklists prc
                        WHERE prc.module_type = 'SO'
                        AND is_checked = true
                        AND EXISTS (
                            SELECT 1
                            FROM sales_order_factures f
                            WHERE f.status != 'cancel'
                            AND f.branch_id = '" . $branchId . "'
                            AND f.date >= '" . $request->start_date . "'
                            AND f.date <= '" . $request->end_date . "'
                            AND EXISTS (
                                SELECT 1
                                FROM sales_orders w
                                WHERE w.id = f.sales_order_id
                                AND prc.module_id = w.id
                                AND w.created_by_id = users.id
                            )
                            AND EXISTS (
                                SELECT 1
                                FROM sales_order_facture_items p
                                WHERE p.sales_order_facture_id = f.id
                            )
                        )
                    ) as checked_so,


                    (SELECT COUNT(*) FROM work_order_facture_parts
                    JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
                    JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
                    WHERE work_orders.partman_status = 'done'
                    AND work_order_factures.status != 'cancel'
                    AND work_order_factures.branch_id = '" . $branchId . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "') as part_wo_all,

                    (SELECT COUNT(*) FROM sales_order_facture_items
                    JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
                    JOIN sales_orders ON sales_orders.id = sales_order_factures.sales_order_id
                    WHERE sales_order_factures.branch_id = '" . $branchId . "'
                    AND sales_order_factures.status != 'cancel'
                    AND sales_order_factures.date >= '" . $request->start_date . "'
                    AND sales_order_factures.date <= '" . $request->end_date . "') as part_so_all,

                    (SELECT
                        COUNT(*)
                    FROM
                        part_purchase_order_checklists
                    WHERE
                        part_purchase_order_checklists.is_checked = true
                        AND EXISTS (
                            SELECT
                                1
                            FROM
                                purchase_order_items
                            JOIN
                                purchase_orders
                                ON purchase_order_items.purchase_order_id = purchase_orders.id
                            LEFT JOIN
                                purchase_order_facture_items
                                ON purchase_order_facture_items.part_id = purchase_order_items.part_id
                                AND purchase_order_facture_items.purchase_order_id = purchase_order_items.purchase_order_id
                            LEFT JOIN
                                purchase_order_factures
                                ON purchase_order_factures.id = purchase_order_facture_items.purchase_order_facture_id
                                AND purchase_order_factures.status != 'cancel'
                            LEFT JOIN
                                purchase_order_receives
                                ON purchase_order_receives.id = purchase_order_factures.purchase_order_receive_id
                            WHERE
                                purchase_orders.id = part_purchase_order_checklists.purchase_order_id
                                AND purchase_orders.status IN ('received', 'waiting_delivery')
                                AND purchase_orders.branch_id = '" . $branchId . "'
                                AND purchase_orders.date::date >= '" . $request->start_date . "'
                                AND purchase_orders.date::date <= '" . $request->end_date . "'
                                AND part_purchase_order_checklists.date::date >= '" . $request->start_date . "'
                                AND part_purchase_order_checklists.date::date <= '" . $request->end_date . "'
                                AND purchase_orders.partman_id = users.id
                        )
                    ) as po_checked,

                    (SELECT COUNT(*)
                    FROM purchase_order_items
                    LEFT JOIN purchase_order_facture_items
                        ON purchase_order_facture_items.part_id = purchase_order_items.part_id
                        AND purchase_order_facture_items.purchase_order_id = purchase_order_items.purchase_order_id
                    LEFT JOIN purchase_order_factures
                        ON purchase_order_factures.id = purchase_order_facture_items.purchase_order_facture_id
                        AND purchase_order_factures.status != 'cancel'
                    LEFT JOIN purchase_order_receives
                        ON purchase_order_receives.id = purchase_order_factures.purchase_order_receive_id
                    WHERE EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.status IN ('received', 'waiting_delivery')
                        )
                        AND EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.branch_id = '" . $branchId . "'
                        )
                        AND EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.date::date >= '" . $request->start_date . "'
                        )
                        AND EXISTS (
                            SELECT 1
                            FROM purchase_orders
                            WHERE purchase_order_items.purchase_order_id = purchase_orders.id
                            AND purchase_orders.date::date <= '" . $request->end_date . "'
                        )
                    ) as po_checked_all
                ";
            }

            $query = User::with(['role' => function ($query) {
                $query->select('id', 'name');
            }])
                ->whereHas('role', function ($query) {
                    $query->where('id', '!=', 1);
                    $query->whereIn('id', [3]);
                })
                ->where('status', '!=', 'Inactive')
                ->select('id', 'name', 'email', 'role_id')
                ->selectRaw($sql)
                ->order($request)
                ->filter($request)
                ->get()
                ->map(function ($item) {
                    //SUPPLY OF GOODS
                    $paid = $item->wo_all - $item->wo_partman_open;
                    $item->supply_of_goods = ($item->wo_all != 0) ? $paid / $item->wo_all : 0;

                    //CANCEL FACTURE
                    $paid = $item->po_no_cancel + $item->so_no_cancel;
                    $all = $item->po_all + $item->so_all;
                    $item->cancel_facture = ($all != 0) ? $paid / $all : 0;

                    //DAILY OPNAME BALANCE
                    $checked = $item->checked_wo + $item->checked_so;
                    $all = $item->part_wo_all + $item->part_so_all;
                    $item->daily_opname_balance = ($all != 0) ? $checked / $all : 0;

                    //PO CHECKED
                    $checked = $item->po_checked;
                    $all = $item->po_checked_all;
                    $item->po_checked = ($all != 0) ? $checked / $all : 0;

                    return $item;
                });

            return $query;
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivityKabeng($totalRaport)
    {
        $request = $this->request;
        $branchId = isValidReq($request, 'branch_id') ? $request->branch_id : 1;
        $year = Carbon::parse($request->start_date)->year;
        $month = Carbon::parse($request->start_date)->month;
        $quarter = getQuarter($request->start_date);
        $diffStartEnd = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date));
        $diffStartEnd = $diffStartEnd + 1;

        $serviceIncome = WorkOrderFactureService::whereHas('facture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->where('status', '!=', 'cancel');
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
        })
            ->sum('subtotal');


        $serviceHpp = OutcomeFacture::whereHas('outcomes', function ($query) {
            $query->whereHas('outcomePurpose', function ($query) {
                $query->whereIn('name', ['OPL - Ext Work', 'Reimbursements']);
            });
        })
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('request_amount');

        $partIncome = 0;
        $woFacturePartIncome = WorkOrderFacturePart::whereHas('workOrderFacture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->sum('subtotal');


        $soFacturePartIncome = SalesOrderFactureItem::whereHas('so_facture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->sum('subtotal');
        $partIncome = $woFacturePartIncome + $soFacturePartIncome;



        $partHpp = 0;
        $woFacturePart = WorkOrderFacturePart::whereHas('workOrderFacture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->get();

        foreach ($woFacturePart as $item) {
            $partHpp += $item->part_detail->hpp * $item->qty;
        }
        $soFactureItem = SalesOrderFactureItem::whereHas('so_facture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->get();
        foreach ($soFactureItem as $item) {
            $partHpp += $item->part_detail->hpp * $item->qty;
        }

        $totalProfit = ($serviceIncome - $serviceHpp) + ($partIncome - $partHpp); //Total Laba kotor

        $totalOutcome = OutcomeFacture::whereHas('outcomes', function ($query) {
            $query->whereHas('outcomePurpose', function ($query) {
                $query->whereNotIn('name', ['OPL - Ext Work', 'Reimbursements']);
            });
        })
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('status', '!=', 'cancel')
            ->where('branch_id', $branchId)

            ->sum('request_amount');

        //TRIAL SAMPAI AKHIR BULAN
        // $totalWalletOut = WalletTransaction::whereMonth('date', $month)
        //     ->whereYear('date', $year)
        //     ->where('type', 'K')
        //     ->where('status', 'approve')
        //     ->where('branch_id', $branchId)
        //     ->sum('amount');



        $totalLabaBersih = $totalProfit - $totalOutcome;

        $budgetPredictionNett = BudgetPrediction::where('branch_id', $branchId)
            ->where('year', $year)
            ->where('quarter', $quarter)
            ->where('type', 'nett')
            ->first();

        if (!$budgetPredictionNett) {
            $budgetPredictionNett = 0;
        } else {
            $budgetPredictionNett = $budgetPredictionNett->amount;
        }

        try {

            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $sql = "
                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.branch_id = '" . $branchId . "'
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "'
                    AND work_orders.status = 'close') as wo_close,

                    (SELECT AVG(work_orders.rating) FROM work_orders
                    WHERE work_orders.branch_id = '" . $branchId . "'
                    AND work_orders.rating > 0
                    AND work_orders.date >= '" . $request->start_date . "'
                    AND work_orders.date <= '" . $request->end_date . "'
                    AND work_orders.status = 'close') as wo_rating,

                    $totalLabaBersih as actual_nett_profit,
                    $budgetPredictionNett as target_nett_profit,
                    $totalRaport as total_raport

                ";
            }


            $query = User::join('roles', 'roles.id', 'users.role_id')
                ->leftJoin('branches', 'branches.id', 'users.branch_id')
                ->leftJoin('budget_predictions', function ($join) use ($year, $quarter) {
                    $join->on('budget_predictions.branch_id', 'users.branch_id')
                        ->where('budget_predictions.year', $year)
                        ->where('budget_predictions.quarter', $quarter)
                        ->where('budget_predictions.type', 'unit');
                })
                ->select('users.id', 'users.name', 'users.email', 'roles.name as role_name', 'branches.name as branch_name', 'budget_predictions.amount as target', 'branches.scale_up_target_unit')
                ->selectRaw($sql)
                ->where('roles.id', 6)
                ->where('roles.id', '!=', 1)
                ->where('users.status', '!=', 'Inactive')
                ->get()
                ->map(function ($item) use ($diffStartEnd) {
                    //UNIT ENTRY
                    $wo = $item->wo_close;

                    $target = (($item->target / 3 / 26 + (($item->target / 3 / 26 * $item->scale_up_target_unit) / 100)) * $diffStartEnd);
                    $item->unit_entry = ($target != 0) ? ($wo / $target) : 0;

                    //Customer Satisfaction
                    $item->rating = number_format($item->wo_rating, 1, '.', '');

                    // //EMPLOYEE PERFORMANCE
                    $item->employee_performance = number_format(($item->total_raport != 0) ? ($item->total_raport / 80) : 0, 2, '.', '');

                    // //Nett Profit
                    $actual = $item->actual_nett_profit;
                    $target = $item->target_nett_profit / 3;
                    $item->nett_profit = number_format(($target > 0) ? ($actual / $target) : 0, 2, '.', '');



                    return $item;
                });


            return $query;
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function view(): View
    {
        $totalRaport = [];
        $allData = $this->gettAll();
        $cashier = $this->getCashier();



        $admin = $this->productivityAdmin();


        $partman = $this->productivityPartman();





        foreach ($allData as $value) {

            array_push($totalRaport, $value->amount_vehicle * 100);
            array_push($totalRaport, $value->amount_service * 100);
            array_push($totalRaport, ($value->approval > 0) ? $value->checklist_order / $value->approval * 100 : 0);
        }



        foreach ($cashier as $value) {
            $paid = (intval(($value->budget_outcome_otc !== null) ? $value->budget_outcome_otc : 0) + intval(($value->budget_outcome_po !== null) ? $value->budget_outcome_po : 0));
            $all = $value->anggaranOutcome + $value->anggaranPurchase;
            $res = ($all == 0) ? 0 : $paid / $all * 100;

            array_push($totalRaport, $res);
            array_push($totalRaport, $value->ar_payment * 100);
            array_push($totalRaport, $value->debt_payment * 100);
            array_push($totalRaport, $value->no_void_payment * 100);
        }





        foreach ($admin as $value) {
            array_push($totalRaport, $value->facture_recap * 100);

            $paid = $value->wo_recap_sent + $value->so_recap_sent;
            $facture = $value->wo_recap_all + $value->so_recap_all;
            $result = ($facture == 0) ? 0 : $paid / $facture * 100;
            array_push($totalRaport, $result);

            array_push($totalRaport, $value->daily_opname_balance * 100);


            array_push($totalRaport, $value->po_checked * 100);
        }



        foreach ($partman as $value) {
            $paid = $value->wo_all - $value->wo_partman_open;
            $facture = $value->wo_all;
            $result = ($facture == 0) ? 0 : $paid / $facture * 100;
            array_push($totalRaport, $result);

            $paid = $value->po_no_cancel + $value->so_no_cancel;
            $facture = $value->po_all + $value->so_all;
            $result = ($facture == 0) ? 0 : $paid / $facture * 100;
            array_push($totalRaport, $result);

            $checked = $value->checked_wo + $value->checked_so;
            $all = $value->part_wo_all + $value->part_so_all;
            $result = ($all == 0) ? 0 : $checked / $all * 100;
            array_push($totalRaport, $result);

            array_push($totalRaport, $value->po_checked * 100);
        }




        $totalUser = User::where('status', '!=', 'Inactive')
            ->whereHas('role', function ($query) {
                $query->whereNotIn('id', [1, 6]);
                $query->whereIn('id', [3, 4, 5, 7, 8, 9]);
            })
            ->where('branch_id', $this->request->branch_id)
            ->count();


        $countRaport = count($totalRaport);
        $totalRaport = array_sum($totalRaport);

        $totalRaport = ($totalRaport / $countRaport) * 100;




        $kabeng = $this->productivityKabeng($totalRaport);

        return view('export.productivity', [
            'data' => $allData,
            'cashier' => $cashier,
            'admin' => $admin,
            'partman' => $partman,
            'kabeng' => $kabeng,
            "title" => "Productivity Report",
            "request" => $this->request
        ]);
    }
}
