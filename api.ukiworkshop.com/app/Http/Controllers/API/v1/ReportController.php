<?php

namespace App\Http\Controllers\API\v1;

use DB;
use Auth;
use Excel;
use Exception;
use Carbon\Carbon;
use App\Models\Part;
use App\Models\User;
use App\Models\Branch;

use App\Models\Budget;
use App\Models\Wallet;
use App\Models\Outcome;
use App\Models\Vehicle;
use App\Models\CashFlow;
use App\Models\Customer;
use App\Models\WorkOrder;
use App\Models\PartService;
use App\Exports\DailyExport;
use Illuminate\Http\Request;
use App\Exports\IncomeExport;
use App\Models\PurchaseOrder;
use App\Exports\MonthlyExport;
use App\Exports\OutcomeExport;
use App\Exports\ReceiveExport;
use App\Exports\ServiceExport;
use App\Models\ConsumableItem;
use App\Models\OutcomeFacture;
use App\Models\SalesOrderItem;
use App\Exports\SupplierExport;
use App\Models\CustomerDeposit;
use App\Models\PartServiceItem;
use App\Exports\OrderPartExport;
use App\Exports\UnitEnterExport;
use App\Models\BudgetPrediction;
use App\Models\WorkOrderFacture;
use App\Models\WorkOrderService;
use App\Exports\SalesOrderExport;

use App\Models\PurchaseOrderItem;
use App\Models\SalesOrderFacture;
use App\Models\WalletTransaction;
use App\Exports\PartServiceExport;
use App\Exports\StockOpnameExport;
use App\Exports\UnitServiceExport;
use App\Models\OutcomeFactureItem;
use App\Exports\ProductivityExport;
use App\Exports\PurchaseOrderExport;
use App\Exports\ServiceIncomeExport;
use App\Http\Controllers\Controller;
use App\Models\PurchaseOrderFacture;
use App\Models\PurchaseOrderPayment;
use App\Models\WorkOrderFactureItem;
use App\Models\WorkOrderFacturePart;
use App\Exports\StockSparepartExport;
use App\Models\OutcomeFacturePayment;


use App\Models\SalesOrderFactureItem;
use App\Models\WorkOrderFactureRecap;
use Illuminate\Support\Facades\Cache;
use App\Exports\CustomerDepositExport;
use App\Models\SalesOrderFactureRecap;
use App\Models\WorkOrderFacturePayment;
use App\Models\WorkOrderFactureService;
use App\Models\PurchaseOrderFactureItem;
use App\Models\SalesOrderFacturePayment;
use App\Models\WorkOrderFactureRecapItem;
use Illuminate\Support\Facades\Validator;
use App\Models\SalesOrderFactureRecapItem;
use App\Models\PurchaseOrderFacturePayment;
use App\Models\FollowUpChecklist;
use Illuminate\Support\Collection;

class ReportController extends Controller
{
    public function index()
    {
        // to do
    }

    public function serviceIncome(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = WorkOrderFacture::order($request)
                ->filter($request);

            return successResp("", $query->paginate($perPage));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function serviceIncomeExport(Request $request)
    {
        try {
            return Excel::download(new ServiceIncomeExport($request), 'Report Service Income ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
        // $data['rows'] = WorkOrder::with("branch","services","parts","facture")
        //                     ->has('facture')
        //                     ->get();
        // $data['title'] = "Report";
        // $data['request'] = $request;
        // return view('export.service-income',$data);
    }

    public function unitEnter(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = WorkOrder::with(['assignments'])
                ->where('status', '!=', 'cancel')
                ->where('status', '!=', 'pending')
                ->orderBy('no', 'ASC')
                ->filter($request);

            return successResp("", $query->paginate($perPage));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function unitEnterExport(Request $request)
    {
        try {
            return Excel::download(new UnitEnterExport($request), 'Report Unit Enter ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function stockSparepart(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = Part::order($request)
                ->filter($request);

            return successResp("", $query->paginate($perPage));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function stockSparepartExport(Request $request)
    {
        try {
            return Excel::download(new StockSparepartExport($request), 'Report Stock Sparepart ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function outcome(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;

            $query = OutcomeFacturePayment::with(['outcomes.outcomePurpose', 'outcomesFacture'])
                ->whereHas('outcomesFacture', function ($query) use ($request) {
                    $query->where('status', 'paid');
                    $query->where('branch_id', $request->branch_id);
                })
                ->leftJoin('outcome_factures', 'outcome_facture_payments.outcome_facture_id', '=', 'outcome_factures.id')
                ->orderBy('outcome_factures.no', 'desc')
                ->filter($request);

            $sum = $query->sum('payment_amount');

            return successResp("", $query->paginate($perPage), $sum);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function outcomeExport(Request $request)
    {
        try {
            return Excel::download(new OutcomeExport($request), 'Report Outcome ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function service(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = WorkOrderService::with(['workOrder', 'service.division'])
                ->whereHas('workOrder', function ($query) use ($request) {
                    $query->where('status', '!=', 'cancel');
                    // $query->orderBy('date', 'asc');
                })
                ->join('work_orders', 'work_orders.id', '=', 'work_order_services.work_order_id')
                ->leftjoin('work_order_factures', 'work_order_factures.work_order_id', '=', 'work_orders.id')
                ->leftjoin('work_order_facture_services', function ($join) {
                    $join->on('work_order_facture_services.work_order_facture_id', '=', 'work_order_factures.id')
                        ->on('work_order_facture_services.service_id', '=', 'work_order_services.service_id');
                })
                ->select([
                    'work_order_services.*',
                    'work_order_facture_services.subtotal as facture_service_price'
                ])
                ->filter($request)
                ->orderBy('work_orders.no', 'desc');

            $result = $query->get();
            $sum = 0;
            foreach ($result as $key => $value) {
                if ($value->facture_service_price !== null) {
                    $sum += $value->facture_service_price;
                } else {
                    $sum += $value->service_price;
                }
            }


            return successResp("", $query->paginate($perPage), $sum);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function serviceExport(Request $request)
    {
        try {
            return Excel::download(new ServiceExport($request), 'Report Service ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivity(Request $request)
    {
        try {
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
                            services
                        ON
                            services.id = work_order_services.service_id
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
                            AND work_order_factures.status != 'cancel'
                        JOIN work_order_facture_services ON work_order_facture_services.work_order_facture_id = work_order_factures.id
                            AND work_order_facture_services.service_id = work_order_services.service_id
                        WHERE
                            work_order_assignments.mechanic_id = users.id
                            AND work_order_assignments.time != 0
                            AND services.division_id != 201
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
                        AND work_order_factures.status != 'cancel'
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
                    AND work_orders.finish_at >= '" . $request->start_date . "'
                    AND work_orders.finish_at <= '" . $request->end_date . "') as unit_return,

                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.created_by_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.wo_return_number IS NOT NULL
                    AND work_orders.finish_at >= '" . $request->start_date . "'
                    AND work_orders.finish_at <= '" . $request->end_date . "') as unit_return_sa,

                    (SELECT COUNT(*) FROM work_orders
                    WHERE work_orders.karu_id = users.id
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.wo_return_number IS NOT NULL
                    AND work_orders.finish_at >= '" . $request->start_date . "'
                    AND work_orders.finish_at <= '" . $request->end_date . "') as unit_return_karu,

                    (SELECT AVG(work_orders.rating) FROM work_orders
                    WHERE EXISTS (SELECT 1 FROM work_order_factures
                    WHERE work_order_factures.work_order_id = work_orders.id
                    AND work_order_factures.kasir_id = users.id)
                    AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
                    AND work_orders.wo_return_number IS NOT NULL
                    AND work_orders.finish_at >= '" . $request->start_date . "'
                    AND work_orders.finish_at <= '" . $request->end_date . "') as unit_return_kasir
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
                ->filter($request);

            return successResp("", ($perPage == "All" ? $query->get() : $query->paginate($perPage)));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivityCashier(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $branchId = isValidReq($request, 'branch_id') ? $request->branch_id : 0;

            $anggaranOutcome = Budget::getAnggaranOutcome($branchId, $request->start_date, $request->end_date);
            $anggaranPurchase = Budget::getAnggaranPo($branchId, $request->start_date, $request->end_date);


            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $minStartDate = Carbon::parse($request->start_date)->subDay()->format('Y-m-d');

                $minEndDate = Carbon::parse($request->end_date)->subDay()->format('Y-m-d');
                $sql = "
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
                ->filter($request);
            $query = $perPage == "All" ? $query->get() : $query->paginate($perPage);

            foreach ($query as $user) {
                $user->anggaranOutcome = (int)$anggaranOutcome;
                $user->anggaranPurchase = (int)$anggaranPurchase;
            }



            return successResp("", $query);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivityAdmin(Request $request)
    {
        try {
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
                ->filter($request);

            return successResp("", ($perPage == "All" ? $query->get() : $query->paginate($perPage)));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivityPartman(Request $request)
    {
        try {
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

            //TODO ambil partman darimana??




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
                ->filter($request);

            return successResp("", ($perPage == "All" ? $query->get() : $query->paginate($perPage)));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivityKabeng(Request $request)
    {
        $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
        $branchId = isValidReq($request, 'branch_id') ? $request->branch_id : 1;
        $year = Carbon::parse($request->start_date)->year;
        $month = Carbon::parse($request->start_date)->month;
        $quarter = getQuarter($request->start_date);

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
            $query->whereHas('outcomePurpose', function ($sub) {
                $sub->whereNotIn('name', ['OPL - Ext Work', 'Reimbursements','Employee Loan']);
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

        $specialDiscount = WorkOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('special_discount');

        $voucherDiscount = WorkOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('voucher_discount');

        $serviceDiscount = WorkOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('service_discount');

        $totalSelectedDiscount = $specialDiscount + $voucherDiscount + $serviceDiscount;

        // $totalLabaBersih = $totalProfit - $totalOutcome;
        $totalLabaBersih = $totalProfit - $totalSelectedDiscount - $totalOutcome;
        $totalRaport = [];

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


            (SELECT
                    SUM(work_order_facture_services.subtotal / mechanic_count.total_mechanics)
                FROM
                    work_order_assignments
                JOIN
                    work_order_services
                ON
                    work_order_services.id = work_order_assignments.work_order_service_id
                JOIN
                    services
                ON
                    services.id = work_order_services.service_id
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
                    AND work_order_factures.status != 'cancel'
                JOIN work_order_facture_services ON work_order_facture_services.work_order_facture_id = work_order_factures.id
                    AND work_order_facture_services.service_id = work_order_services.service_id
                WHERE
                    work_order_assignments.mechanic_id = users.id
                    AND work_order_assignments.time != 0
                    AND services.division_id != 201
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
                AND work_order_factures.status != 'cancel'
            JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
            WHERE work_orders.karu_id = users.id
            AND work_orders.status = 'close' AND work_orders.branch_id = '" . $request->branch_id . "'
            AND work_orders.date >= '" . $request->start_date . "'
            AND work_orders.date <= '" . $request->end_date . "') as amount_service_karu,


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
            AND work_orders.date <= '" . $request->end_date . "') as approval_karu
        ";

        $allQuery = User::with(['role' => function ($query) {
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
            ->filter($request);

        foreach ($allQuery->get() as $value) {
            if ($value->role_id == 7) { // Mechanic
                $wo = $value->total_work_order;
                $unit = ($value->budget_prediction_unit_mechanic == null || $value->budget_prediction_unit_mechanic == 0) ? 0 : $value->budget_prediction_unit_mechanic;
                $result = ($unit == 0) ? 0 : ($wo / $unit) * 100;
                array_push($totalRaport, $result);



                $amount_service = $value->amount_service;
                $budget_prediction_service = ($value->budget_prediction_mechanic == null || $value->budget_prediction_mechanic == 0) ? 0 : $value->budget_prediction_mechanic;
                $amountService = ($budget_prediction_service == 0) ? 0 : ($amount_service / $budget_prediction_service) * 100;
                array_push($totalRaport, $amountService);

                $checklistOrder = $value->checklist_order;
                $approval = ($value->approval == null || $value->approval == 0) ? 0 : $value->approval;
                $res = ($approval == 0) ? 0 : ($checklistOrder / $approval) * 100;
                array_push($totalRaport, $res);
            } elseif ($value->role_id == 9) { // SA
                $wo = $value->total_work_order_sa;
                $unit = ($value->budget_prediction_unit_sa == null || $value->budget_prediction_unit_sa == 0) ? 0 : $value->budget_prediction_unit_sa;
                $result = ($unit == 0) ? 0 : ($wo / $unit) * 100;
                array_push($totalRaport, $result);

                $amount_service = $value->amount_service_sa;
                $budget_prediction_service = ($value->budget_prediction_sa == null || $value->budget_prediction_sa == 0) ? 0 : $value->budget_prediction_sa;
                $amountService = ($budget_prediction_service == 0) ? 0 : ($amount_service / $budget_prediction_service) * 100;
                array_push($totalRaport, $amountService);

                $checklistOrder = $value->checklist_order_sa;
                $approval = ($value->approval_sa == null || $value->approval_sa == 0) ? 0 : $value->approval_sa;
                $res = ($approval == 0) ? 0 : ($checklistOrder / $approval) * 100;
                array_push($totalRaport, $res);
            } elseif ($value->role_id == 8) { // Karu
                $wo = $value->total_work_order_karu;
                $unit = ($value->budget_prediction_unit_karu == null || $value->budget_prediction_unit_karu == 0) ? 0 : $value->budget_prediction_unit_karu;
                $result = ($unit == 0) ? 0 : ($wo / $unit) * 100;
                array_push($totalRaport, $result);

                $amount_service = $value->amount_service_karu;
                $budget_prediction_service = ($value->budget_prediction_karu == null || $value->budget_prediction_karu == 0) ? 0 : $value->budget_prediction_karu;
                $amountService = ($budget_prediction_service == 0) ? 0 : ($amount_service / $budget_prediction_service) * 100;
                array_push($totalRaport, $amountService);

                $checklistOrder = $value->checklist_order_karu;
                $approval = ($value->approval_karu == null || $value->approval_karu == 0) ? 0 : $value->approval_karu;
                $res = ($approval == 0) ? 0 : ($checklistOrder / $approval) * 100;
                array_push($totalRaport, $res);
            }
        }




        $anggaranOutcome = Budget::getAnggaranOutcome($branchId, $request->start_date, $request->end_date);
        $anggaranPurchase = Budget::getAnggaranPo($branchId, $request->start_date, $request->end_date);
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



        $queryCashier = User::with([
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
            ->get();

        foreach ($queryCashier as $value) {
            $paid = (intval(($value->budget_outcome_otc !== null) ? $value->budget_outcome_otc : 0) + intval(($value->budget_outcome_po !== null) ? $value->budget_outcome_po : 0));
            $all = $value->anggaranOutcome + $value->anggaranPurchase;
            $res = ($all == 0) ? 0 : ($paid / $all) * 100;
            array_push($totalRaport, $res);

            $paid = $value->ar_payment_paid_wo + $value->ar_payment_paid_so;
            $all = $value->ar_payment_all_wo + $value->ar_payment_all_so;
            $result = ($all == 0) ? 0 : ($paid / $all) * 100;
            array_push($totalRaport, $result);

            $paid = $value->debt_payment_paid_po + $value->debt_payment_paid_otc;
            $all = $value->debt_payment_all_po + $value->debt_payment_all_otc;
            $result = ($all == 0) ? 0 : ($paid / $all) * 100;
            array_push($totalRaport, $result);


            $pay = $value->wo_pay + $value->wallet_pay + $value->cd_pay + $value->of_pay + $value->so_pay + $value->po_pay;
            $voidAll = $value->all_void;
            $result = $pay - $voidAll;
            $res = ($pay == 0) ? 0 : ($result / $pay) * 100;
            array_push($totalRaport, $res);
        }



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




        $queryAdmin = User::with(['role' => function ($query) {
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
            ->filter($request)
            ->get();


        foreach ($queryAdmin as $value) {
            $paid = $value->recap_wo + $value->recap_so;
            $facture = $value->wo_facture + $value->so_facture;
            $result = ($facture == 0) ? 0 : ($paid / $facture) * 100;
            array_push($totalRaport, $result);

            $paid = $value->wo_recap_sent + $value->so_recap_sent;
            $facture = $value->wo_recap_all + $value->so_recap_all;
            $result = ($facture == 0) ? 0 : ($paid / $facture) * 100;
            array_push($totalRaport, $result);

            $checked = $value->checked_wo + $value->checked_so;
            $all = $value->part_wo_all + $value->part_so_all;
            $result = ($all == 0) ? 0 : ($checked / $all) * 100;
            array_push($totalRaport, $result);

            $checked = $value->po_checked;
            $all = $value->po_all;
            $result = ($all == 0) ? 0 : ($checked / $all) * 100;
            array_push($totalRaport, $result);
        }


        if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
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

        $queryPartman = User::with(['role' => function ($query) {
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
            ->get();


        foreach ($queryPartman as $value) {
            $paid = $value->wo_all - $value->wo_partman_open;
            $facture = $value->wo_all;
            $result = ($facture == 0) ? 0 : ($paid / $facture) * 100;
            array_push($totalRaport, $result);

            $paid = $value->po_no_cancel + $value->so_no_cancel;
            $facture = $value->po_all + $value->so_all;
            $result = ($facture == 0) ? 0 : ($paid / $facture) * 100;
            array_push($totalRaport, $result);

            $checked = $value->checked_wo + $value->checked_so;
            $all = $value->part_wo_all + $value->part_so_all;
            $result = ($all == 0) ? 0 : ($checked / $all) * 100;
            array_push($totalRaport, $result);

            $checked = $value->po_checked;
            $all = $value->po_checked_all;
            $result = ($all == 0) ? 0 : ($checked / $all) * 100;
            array_push($totalRaport, $result);
        }


        // $totalUser = User::where('status', '!=', 'Inactive')
        //     ->whereHas('role', function ($query) {
        //         $query->whereNotIn('id', [1, 6]);
        //         $query->whereIn('id', [3, 4, 5, 7, 8, 9]);
        //     })
        //     ->where('branch_id', $branchId)
        //     ->count();

        $countRaport = count($totalRaport);
        $totalRaport = array_sum($totalRaport);


        $totalRaport = ($countRaport > 0) ? ($totalRaport / $countRaport) : 0;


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


            // $query = User::with(['role' => function ($query) {
            //     $query->select('id', 'name');
            // },'branch'])
            //     ->whereHas('role', function ($query) {
            //         $query->where('id', '!=', 1);
            //         $query->whereIn('id', [6]);
            //     })
            //     ->where('status', '!=', 'Inactive')
            //     ->selectRaw($sql)
            //     ->order($request)
            //     ->filter($request)
            //     ->paginate($perPage);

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
                ->where('users.status', '!=', 'Inactive');


            if (isValidReq($request, 'name')) {
                $query->where('users.name', 'like', '%' . $request->name . '%');
            }

            if (isValidReq($request, 'role_id')) {
                $query->where('roles.id', $request->role_id);
            }

            //branch_id
            if (isValidReq($request, 'branch_id')) {
                $query->where('users.branch_id', $request->branch_id);
            }

            return successResp("", ($perPage == "All" ? $query->get() : $query->paginate($perPage)));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function productivityExport(Request $request)
    {
        try {
            return Excel::download(new ProductivityExport($request), 'Report Productivity ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function part(Request $request)
    {
        try {

            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $branchId = isValidReq($request, 'branch_id') ? $request->branch_id : null;

            // Subquery stok per cabang
            $onHandSubquery = "(SELECT SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) 
                FROM inventories 
                WHERE inventories.part_id = parts.id" . 
                ($branchId ? " AND inventories.branch_id = $branchId" : "") . 
            ")";
            $wo = WorkOrderFacturePart::join("work_order_factures", "work_order_factures.id", "work_order_facture_parts.work_order_facture_id")
                ->leftjoin('work_orders', 'work_orders.id', 'work_order_factures.work_order_id')
                ->leftjoin("parts", "parts.id", "work_order_facture_parts.part_id")
                ->leftjoin("divisions", "divisions.id", "parts.division_id")
                ->leftjoin("divisions as sub_division", "sub_division.id", "parts.sub_division_id")
                ->leftJoin('part_report_checklists', function ($join) {
                    $join->on('parts.id', '=', 'part_report_checklists.part_id')
                        ->where('part_report_checklists.module_type', 'WO')
                        ->whereRaw('CAST(part_report_checklists.module_id AS INTEGER) = work_order_factures.id')
                        ->whereRaw('part_report_checklists.date = work_orders.date');
                })
                ->selectRaw("
                        work_order_factures.id,
                        'WO' as type,
                        work_order_factures.branch_id,
                        work_orders.date  as date,
                        work_order_factures.no as document_code,
                        divisions.name as division_name,
                        parts.id as part_id,
                        parts.code as part_code,
                        parts.part_name,
                        sub_division.name as sub_division_name,
                        parts.merk as brand_name,
                        work_order_facture_parts.qty,
                        work_order_facture_parts.discount,
                        work_order_facture_parts.price,
                        $onHandSubquery as on_hand,
                        part_report_checklists.is_checked as is_checked
                    ")
                ->where('work_orders.status', '!=', 'cancel')
                ->where('work_orders.partman_status', '=', 'done')
                ->orderBy('work_order_factures.no', 'DESC');



            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $wo->whereBetween('work_orders.date', [$request->start_date, $request->end_date]);
            }

            if (isValidReq($request, 'part_code')) {
                $wo->where('parts.code', 'like', '%' . $request->part_code . '%');
            }

            if (isValidReq($request, 'part_name')) {
                $wo->where('parts.part_name', 'like', '%' . $request->part_name . '%');
            }

            if (isValidReq($request, 'brand_name')) {
                $wo->where('parts.merk', 'iLike', '%' . $request->brand_name . '%');
            }

            if (isValidReq($request, 'branch_id')) {
                $wo->where('work_order_factures.branch_id', $request->branch_id);
            }
            $sum = $wo->sum('work_order_facture_parts.price');


            $co = ConsumableItem::join('consumables', 'consumables.id', 'consumable_items.consumable_id')
                ->join('parts', 'parts.id', 'consumable_items.part_id')
                ->join('divisions', 'divisions.id', 'parts.division_id')
                ->join('divisions as sub_division', 'sub_division.id', 'parts.sub_division_id')
                ->leftJoin('part_report_checklists', function ($join) {
                    $join->on('parts.id', '=', 'part_report_checklists.part_id')
                        ->where('part_report_checklists.module_type', 'CO')
                        ->whereRaw('CAST(part_report_checklists.module_id AS INTEGER) = consumables.id')
                        ->whereRaw('part_report_checklists.date = consumables.date');
                })
                ->selectRaw("
                    consumables.id,
                    'CO' as type,
                    consumables.branch_id,
                    consumables.date as date,
                    consumables.no as document_code,
                    divisions.name as division_name,
                    parts.id as part_id,
                    parts.code as part_code,
                    parts.part_name,
                    sub_division.name as sub_division_name,
                    parts.merk as brand_name,
                    consumable_items.qty,
                    0 as discount,
                    consumable_items.subtotal as price,
                    $onHandSubquery as on_hand,
                    part_report_checklists.is_checked as is_checked
                    ")
                ->where('consumables.status', 'Approve')
                ->orderBy('consumables.no', 'ASC');


            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $co->where('consumables.date', '>=', $request->start_date)
                    ->where('consumables.date', '<=', $request->end_date);
            }

            if (isValidReq($request, 'part_code')) {
                $co->where('parts.code', 'like', '%' . $request->part_code . '%');
            }

            if (isValidReq($request, 'part_name')) {
                $co->where('parts.part_name', 'like', '%' . $request->part_name . '%');
            }

            if (isValidReq($request, 'brand_name')) {
                $co->where('parts.merk', 'iLike', '%' . $request->brand_name . '%');
            }

            if (isValidReq($request, 'branch_id')) {
                $co->where('consumables.branch_id', $request->branch_id);
            }

            $sum += $co->sum('consumable_items.subtotal');


            $so = SalesOrderFactureItem::join('sales_order_factures', 'sales_order_factures.id', 'sales_order_facture_items.sales_order_facture_id')
                ->join('sales_orders', 'sales_orders.id', 'sales_order_factures.sales_order_id')
                ->join("parts", "parts.id", "sales_order_facture_items.part_id")
                ->join("divisions", "divisions.id", "parts.division_id")
                ->join("divisions as sub_division", "sub_division.id", "parts.sub_division_id")
                ->leftJoin('part_report_checklists', function ($join) {
                    $join->on('parts.id', '=', 'part_report_checklists.part_id')
                        ->where('part_report_checklists.module_type', 'SO')
                        ->whereRaw('CAST(part_report_checklists.module_id AS INTEGER) = sales_order_factures.id')
                        ->whereRaw('part_report_checklists.date = sales_order_factures.date');
                })
                ->selectRaw("
                    sales_order_factures.id,
                    'SO' as type,
                    sales_orders.branch_id,
                    sales_order_factures.date as date,
                    sales_order_factures.no as document_code,
                    divisions.name as division_name,
                    parts.id as part_id,
                    parts.code as part_code,
                    parts.part_name,
                    sub_division.name as sub_division_name,
                    parts.merk as brand_name,
                    sales_order_facture_items.qty,
                    sales_order_facture_items.discount,
                    sales_order_facture_items.price,
                    $onHandSubquery as on_hand,
                    part_report_checklists.is_checked as is_checked
                    ")
                ->where('sales_orders.status', '!=', 'cancel')
                ->orderBy('sales_order_factures.no', 'ASC');



            if (isValidReq($request, 'start_date') && isValidReq($request, 'end_date')) {
                $so->whereBetween('sales_order_factures.date', [$request->start_date, $request->end_date]);
            }

            if (isValidReq($request, 'part_code')) {
                $so->where('parts.code', 'like', '%' . $request->part_code . '%');
            }

            if (isValidReq($request, 'part_name')) {
                $so->where('parts.part_name', 'like', '%' . $request->part_name . '%');
            }

            if (isValidReq($request, 'brand_name')) {
                $so->where('parts.merk', 'iLike', '%' . $request->brand_name . '%');
            }

            if (isValidReq($request, 'branch_id')) {
                $so->where('sales_orders.branch_id', $request->branch_id);
            }


            $sum += $so->sum('sales_order_facture_items.price');
            $so->unionAll($co)->unionAll($wo);


            return successResp("", $so->paginate($perPage), $sum);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    //partexport
    public function partExport(Request $request)
    {
        try {
            return Excel::download(new PartServiceExport($request), 'Report Part ' . date('ymd') . '.xlsx');
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    // public function income(Request $request)
    // {
    //     try {

    //         $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
    //         $subQuery = DB::table('work_order_facture_parts')
    //             ->selectRaw('SUM(((part_detail::json->>\'hpp\')::numeric) * qty) as total_hpp_price')
    //             ->whereColumn('work_order_facture_id', 'work_order_factures.id')
    //             ->toSql();
    //         $wo = WorkOrderFacture::join('work_orders', 'work_orders.id', 'work_order_factures.work_order_id')
    //             ->join('customers', 'customers.id', 'work_orders.customer_id')
    //             ->selectRaw("
    //                     '-' as wallet_name,
    //                     work_order_factures.id,
    //                     work_orders.date as date,
    //                     work_order_factures.no as document_code,
    //                     'WO' as type,
    //                     work_orders.customer_detail::json as customer,
    //                     customers.id as customer_id,
    //                     work_orders.vehicle_detail as vehicle,
    //                     work_order_factures.status as status,
    //                     work_order_factures.grand_total as total,
    //                     (SELECT total_hpp_price FROM ($subQuery) as hpp_subquery) as total_hpp_price,
    //                     work_order_factures.coupon_discount + work_order_factures.voucher_discount+work_order_factures.special_discount as discount
    //                 ")
    //             ->where('work_orders.status', '!=', 'cancel')
    //             ->where('work_order_factures.status', '!=', 'cancel')
    //             ->withSum('services as total_service_price', 'subtotal')
    //             ->withSum('services as discount_service', 'discount')
    //             ->withSum('parts as total_part_price', 'subtotal')
    //             ->withSum('parts as discount_part', 'discount')
    //             ->with(['payments'])
    //             ->orderBy('work_orders.no', 'ASC');


    //         if (isValidReq($request, 'customer')) {
    //             $wo->where('customers.name', 'iLike', '%' . $request->customer . '%');
    //         }
    //         if (isValidReq($request, 'wallet_id')) {
    //             $wo->whereHas('payments', function ($query) use ($request) {
    //                 $query->where('wallet_id', $request->wallet_id);
    //             });
    //         }
    //         if (isValidReq($request, 'status')) {
    //             $wo->where('work_order_factures.status', $request->status);
    //         }
    //         if (isValidReq($request, 'branch_id')) {
    //             $wo->where('work_orders.branch_id', $request->branch_id);
    //         }
    //         if (isValidReq($request, 'start_date')) {
    //             $wo->whereDate("work_orders.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
    //         }
    //         if (isValidReq($request, 'end_date')) {
    //             $wo->whereDate("work_orders.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
    //         }
    //         $sum = $wo->sum('work_orders.grand_total');



    //         $customerDeposit = CustomerDeposit::join('customers', 'customers.id', 'customer_deposits.customer_id')
    //             ->join('wallets', 'wallets.id', 'customer_deposits.wallet_id')
    //             ->selectRaw("
    //                 wallets.name as wallet_name,
    //                customer_deposits.id,
    //                customer_deposits.date as date,
    //                customer_deposits.no as document_code,
    //                'CD' as type,
    //                customer_deposits.customer::json as customer,
    //                customers.id as customer_id,
    //                '{}' as vehicle,
    //                customer_deposits.status as status,
    //                customer_deposits.amount as total,
    //                0 as total_hpp_price,
    //                0 as discount,
    //                 0 as total_service_price,
    //                 0 as discount_service,
    //                 0 as total_part_price,
    //                 0 as discount_part
    //             ")
    //             ->with(['payments'])
    //             ->where('customer_deposits.status', 'approve')
    //             ->orderBy('customer_deposits.no', 'ASC');



    //         if (isValidReq($request, 'start_date')) {
    //             $customerDeposit->whereDate("customer_deposits.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
    //         }
    //         if (isValidReq($request, 'end_date')) {
    //             $customerDeposit->whereDate("customer_deposits.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
    //         }

    //         if (isValidReq($request, 'customer')) {
    //             $customerDeposit->where('customers.name', 'iLike', '%' . $request->customer . '%');
    //         }
    //         if (isValidReq($request, 'wallet_id')) {
    //             $customerDeposit->where('customer_deposits.wallet_id', $request->wallet_id);
    //         }
    //         if (isValidReq($request, 'status')) {
    //             $customerDeposit->where('customer_deposits.status', $request->status);
    //         }
    //         if (isValidReq($request, 'branch_id')) {
    //             $customerDeposit->where('customer_deposits.branch_id', $request->branch_id);
    //         }
    //         $sum += $customerDeposit->sum('customer_deposits.amount');


    //         $subQuerySO = DB::table('sales_order_items')
    //             ->selectRaw('SUM(((part_detail::json->>\'hpp\')::numeric) * qty) as total_hpp_price')
    //             ->whereColumn('sales_order_id', 'sales_orders.id')
    //             ->toSql();

    //         $so = SalesOrderFacture::join("sales_orders", "sales_orders.id", "sales_order_factures.sales_order_id")
    //             ->join('customers', 'customers.id', 'sales_orders.customer_id')
    //             ->selectRaw("
    //                 '-' as wallet_name,
    //                 sales_order_factures.id as id,
    //                 sales_order_factures.date as date,
    //                 sales_order_factures.no as document_code,
    //                 'SO' as type,
    //                 sales_order_factures.customer_detail::json as customer,
    //                 customers.id as customer_id,
    //                 '{}' as vehicle,
    //                 sales_order_factures.status as status,
    //                 sales_order_factures.grand_total as total,
    //                 (SELECT total_hpp_price FROM ($subQuerySO) as hpp_subquery) as total_hpp_price,
    //                 sales_order_factures.discount as discount,
    //                 0 as total_service_price,
    //                 0 as discount_service
    //             ")
    //             ->where('sales_order_factures.status', '!=', 'cancel')
    //             ->withSum('items as total_part_price', 'subtotal')
    //             ->withSum('items as discount_part', 'discount')
    //             ->with(['payments'])
    //             ->orderBy('sales_order_factures.no', 'ASC');





    //         if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
    //             $so->orderby($request->orderby, $request->sort);
    //         }

    //         if (isValidReq($request, 'customer')) {
    //             $so->where('customers.name', 'iLike', '%' . $request->customer . '%');
    //         }
    //         if (isValidReq($request, 'wallet_id')) {
    //             $so->whereHas('payments', function ($query) use ($request) {
    //                 $query->where('wallet_id', $request->wallet_id);
    //             });
    //         }

    //         if (isValidReq($request, 'status')) {
    //             $so->where('sales_orders.status', $request->status);
    //         }
    //         if (isValidReq($request, 'branch_id')) {
    //             $so->where('sales_orders.branch_id', $request->branch_id);
    //         }
    //         if (isValidReq($request, 'start_date')) {
    //             $so->whereDate("sales_order_factures.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
    //         }
    //         if (isValidReq($request, 'end_date')) {
    //             $so->whereDate("sales_order_factures.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
    //         }

    //         if (isValidReq($request, 'type')) {
    //             if ($request->type == "WO") {
    //                 $customerDeposit->where('customer_deposits.id', "0");
    //                 $so->where('sales_order_factures.id', "0");
    //             } else if ($request->type == "SO") {
    //                 $customerDeposit->where('customer_deposits.id', "0");
    //                 $wo->where('work_order_factures.id', "0");
    //             } else if ($request->type == "SM") {
    //                 $so->where('sales_order_factures.id', "0");
    //                 $wo->where('work_order_factures.id', "0");
    //             }
    //         }
    //         $sum += $so->sum('sales_order_factures.grand_total');

    //         // // $so->get();
    //         $mergedResult = $so->get()->merge($wo->get())->merge($customerDeposit->get())->sortBy('document_code')->values(); // Reset keys after sorting

    //         $total = 0;
    //         $totalService = 0;
    //         $totalPart = 0;
    //         $totalHpp = 0;
    //         $totalDiscount = 0;
    //         $totalGrossProfit = 0;
    //         foreach ($mergedResult as $item) {
    //             $total += $item->total;
    //             $totalService += $item->total_service_price;
    //             $totalPart += $item->total_part_price;
    //             $totalHpp += $item->total_hpp_price;
    //             $totalDiscount +=  $item->discount ;
    //             $totalGrossProfit += $item->total - $item->total_hpp_price;
    //         }

    //         $resultTotal = [
    //             'total' => $total,
    //             'total_service' => $totalService,
    //             'total_part' => $totalPart,
    //             'total_hpp' => $totalHpp,
    //             'total_discount' => $totalDiscount,
    //             'total_gross_profit' => $totalGrossProfit,
    //         ];

    //         // Pagination details
    //         $page = $request->page ?: 1; // Default to page 1 if not provided
    //         $perPage = $perPage ?: 10; // Default to 10 items per page if not provided
    //         $totalItems = $mergedResult->count();
    //         $totalPages = (int) ceil($totalItems / $perPage);

    //         // Use forPage for pagination
    //         $paginatedResult = $mergedResult->forPage($page, $perPage)->values(); // Re-index paginated result

    //         // Prepare the response
    //         $responses = [
    //             'data' => $paginatedResult,
    //             'total' => $totalItems,
    //             'per_page' => $perPage,
    //             'current_page' => $page,
    //             'last_page' => $totalPages,
    //         ];




    //         // $result = $so->unionAll($wo)->unionAll($customerDeposit)->with('payments');
    //         // $result = $wo->unionAll($so)->get();
    //         return successResp("", $responses, $resultTotal);
    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(), 422);
    //     }
    // }

    public function income(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;

            // Subquery HPP PART
            $subQueryPart = DB::table('work_order_facture_parts')
                ->selectRaw('COALESCE(SUM(((part_detail::json->>\'hpp\')::numeric) * qty),0)')
                ->whereColumn('work_order_facture_id', 'work_order_factures.id')
                ->toSql();

            // Subquery HPP SERVICE (OUTCOME)
            $subQueryService = "
                COALESCE((
                    SELECT SUM(ofact.request_amount)
                    FROM work_order_facture_services wofs
                   JOIN work_order_factures wof ON wof.id = wofs.work_order_facture_id
                    JOIN work_orders wo ON wo.id = wof.work_order_id
                    JOIN work_order_services wos ON wos.work_order_id = wo.id AND wos.service_id = wofs.service_id
                    JOIN outcomes o ON o.no = wos.outcome_number
                    JOIN outcome_factures ofact ON ofact.outcome_id = o.id
                    WHERE wofs.work_order_facture_id = work_order_factures.id
                ),0)
            ";

            $wo = WorkOrderFacture::join('work_orders', 'work_orders.id', 'work_order_factures.work_order_id')
                ->join('customers', 'customers.id', 'work_orders.customer_id')
                ->selectRaw("
                    '-' as wallet_name,
                    work_order_factures.id,
                    work_orders.date as date,
                    work_order_factures.no as document_code,
                    'WO' as type,
                    work_orders.customer_detail::json as customer,
                    customers.id as customer_id,
                    work_orders.vehicle_detail as vehicle,
                    work_order_factures.status as status,
                    work_order_factures.grand_total as total,
                    ({$subQueryPart}) as total_hpp_part,
                    ({$subQueryService}) as total_hpp_service,
                    work_order_factures.coupon_discount + work_order_factures.voucher_discount + work_order_factures.special_discount + work_order_factures.service_discount as discount
                ")
                ->where('work_orders.status', '!=', 'cancel')
                ->where('work_order_factures.status', '!=', 'cancel')
                ->withSum('services as total_service_price', 'subtotal')
                ->withSum('services as discount_service', 'discount')
                ->withSum('parts as total_part_price', 'subtotal')
                ->withSum('parts as discount_part', 'discount')
                ->with(['payments'])
                ->orderBy('work_orders.no', 'ASC');

            if (isValidReq($request, 'customer')) {
                $wo->where('customers.name', 'iLike', '%' . $request->customer . '%');
            }
            if (isValidReq($request, 'wallet_id')) {
                $wo->whereHas('payments', function ($query) use ($request) {
                    $query->where('wallet_id', $request->wallet_id);
                });
            }
            if (isValidReq($request, 'status')) {
                $wo->where('work_order_factures.status', $request->status);
            }
            if (isValidReq($request, 'branch_id')) {
                $wo->where('work_orders.branch_id', $request->branch_id);
            }
            if (isValidReq($request, 'start_date')) {
                $wo->whereDate("work_orders.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'end_date')) {
                $wo->whereDate("work_orders.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }

            // Setelah get(), mapping agar total_hpp_price = total_hpp_part + total_hpp_service
            $woResult = $wo->get()->map(function($item) {
                $item->total_hpp_price = (float)$item->total_hpp_part + (float)$item->total_hpp_service;
                return $item;
            });

            // --- Customer Deposit (tidak diubah) ---
            $customerDeposit = CustomerDeposit::join('customers', 'customers.id', 'customer_deposits.customer_id')
                ->join('wallets', 'wallets.id', 'customer_deposits.wallet_id')
                ->selectRaw("
                    wallets.name as wallet_name,
                    customer_deposits.id,
                    customer_deposits.date as date,
                    customer_deposits.no as document_code,
                    'CD' as type,
                    customer_deposits.customer::json as customer,
                    customers.id as customer_id,
                    '{}' as vehicle,
                    customer_deposits.status as status,
                    customer_deposits.amount as total,
                    0 as total_hpp_price,
                    0 as discount,
                    0 as total_service_price,
                    0 as discount_service,
                    0 as total_part_price,
                    0 as discount_part
                ")
                ->with(['payments'])
                ->where('customer_deposits.status', 'approve')
                ->orderBy('customer_deposits.no', 'ASC');

            if (isValidReq($request, 'start_date')) {
                $customerDeposit->whereDate("customer_deposits.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'end_date')) {
                $customerDeposit->whereDate("customer_deposits.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'customer')) {
                $customerDeposit->where('customers.name', 'iLike', '%' . $request->customer . '%');
            }
            if (isValidReq($request, 'wallet_id')) {
                $customerDeposit->where('customer_deposits.wallet_id', $request->wallet_id);
            }
            if (isValidReq($request, 'status')) {
               $customerDeposit->where('customer_deposits.status', $request->status);
            }
            if (isValidReq($request, 'branch_id')) {
                $customerDeposit->where('customer_deposits.branch_id', $request->branch_id);
            }

            // ambil hpp dari sales order
            // $subQuerySO = DB::table('sales_order_items')
            //     ->selectRaw('SUM(((part_detail::json->>\'hpp\')::numeric) * qty) as total_hpp_price')
            //     ->whereColumn('sales_order_id', 'sales_orders.id')
            //     ->toSql();

            $subQuerySO = DB::table('sales_order_facture_items')
                ->selectRaw('SUM(((part_detail::json->>\'hpp\')::numeric) * qty) as total_hpp_price')
                ->whereColumn('sales_order_facture_id', 'sales_order_factures.id')
                ->toSql();

            // $so = SalesOrderFacture::join("sales_orders", "sales_orders.id", "sales_order_factures.sales_order_id")
            //     ->join('customers', 'customers.id', 'sales_orders.customer_id')
            //     ->selectRaw("
            //         '-' as wallet_name,
            //         sales_order_factures.id as id,
            //         sales_order_factures.date as date,
            //         sales_order_factures.no as document_code,
            //         'SO' as type,
            //         sales_order_factures.customer_detail::json as customer,
            //         customers.id as customer_id,
            //         '{}' as vehicle,
            //         sales_order_factures.status as status,
            //         sales_order_factures.grand_total as total,
            //         (SELECT total_hpp_price FROM ($subQuerySO) as hpp_subquery) as total_hpp_price,
            //         sales_order_factures.discount as discount,
            //         0 as total_service_price,
            //         0 as discount_service,
            //         0 as discount_part
            //     ")
            //     ->where('sales_order_factures.status', '!=', 'cancel')
            //     ->withSum('items as total_part_price', 'subtotal')
            //     // ->withSum('items as discount_part', 'discount')
            //     ->with(['payments'])
            //     ->orderBy('sales_order_factures.no', 'ASC');

             $so = SalesOrderFacture::join("sales_orders", "sales_orders.id", "sales_order_factures.sales_order_id")
                ->join('customers', 'customers.id', 'sales_orders.customer_id')
                ->selectRaw("
                    '-' as wallet_name,
                    sales_order_factures.id as id,
                    sales_order_factures.date as date,
                    sales_order_factures.no as document_code,
                    'SO' as type,
                    sales_order_factures.customer_detail::json as customer,
                    customers.id as customer_id,
                    '{}' as vehicle,
                    sales_order_factures.status as status,
                    sales_order_factures.grand_total as total,
                    (SELECT total_hpp_price FROM ($subQuerySO) as hpp_subquery) as total_hpp_price,
                    sales_order_factures.discount + COALESCE(sales_order_factures.voucher_discount, 0) as discount,
                    0 as total_service_price,
                    0 as discount_service,
                    0 as discount_part
                ")
                ->where('sales_order_factures.status', '!=', 'cancel')
                ->withSum('items as total_part_price', 'subtotal')
                // ->withSum('items as discount_part', 'discount')
                ->with(['payments'])
                ->orderBy('sales_order_factures.no', 'ASC');

            if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
                $so->orderby($request->orderby, $request->sort);
            }
            if (isValidReq($request, 'customer')) {
                $so->where('customers.name', 'iLike', '%' . $request->customer . '%');
            }
            if (isValidReq($request, 'wallet_id')) {
                $so->whereHas('payments', function ($query) use ($request) {
                    $query->where('wallet_id', $request->wallet_id);
                });
            }
            if (isValidReq($request, 'status')) {
                $so->where('sales_orders.status', $request->status);
            }
            if (isValidReq($request, 'branch_id')) {
                $so->where('sales_orders.branch_id', $request->branch_id);
            }
            if (isValidReq($request, 'start_date')) {
                $so->whereDate("sales_order_factures.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'end_date')) {
                $so->whereDate("sales_order_factures.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'type')) {
                if ($request->type == "WO") {
                    $customerDeposit->where('customer_deposits.id', "0");
                    $so->where('sales_order_factures.id', "0");
                } else if ($request->type == "SO") {
                    $customerDeposit->where('customer_deposits.id', "0");
                    $woResult = collect(); // kosongkan WO
                } else if ($request->type == "SM") {
                    $so->where('sales_order_factures.id', "0");
                    $woResult = collect();
                }
            }

            // --- Gabungkan hasil ---
            $soResult = $so->get();
            $cdResult = $customerDeposit->get();
            $mergedResult = $soResult->merge($woResult)->merge($cdResult)->sortBy('document_code')->values();

            // --- Hitung total ---
            $total = 0;
            $totalService = 0;
            $totalPart = 0;
            $totalHpp = 0;
            $totalDiscount = 0;
            $totalGrossProfit = 0;
            foreach ($mergedResult as $item) {
                $total += $item->total;
                $totalService += $item->total_service_price ?? 0;
                $totalPart += $item->total_part_price ?? 0;
                $totalHpp += $item->total_hpp_price ?? 0;
                $totalDiscount += ($item->discount ?? 0) + ($item->discount_service ?? 0) + ($item->discount_part ?? 0);
                $totalGrossProfit += $item->total - ($item->total_hpp_price ?? 0);
            }

            $resultTotal = [
                'total' => $total,
                'total_service' => $totalService,
                'total_part' => $totalPart,
                'total_hpp' => $totalHpp,
                'total_discount' => $totalDiscount,
                'total_gross_profit' => $totalGrossProfit,
            ];

            // --- Pagination details ---
            $page = $request->page ?: 1;
            $perPage = $perPage ?: 10;
            $totalItems = $mergedResult->count();
            $totalPages = (int) ceil($totalItems / $perPage);

            $paginatedResult = $mergedResult->forPage($page, $perPage)->values();

            $responses = [
                'data' => $paginatedResult,
                'total' => $totalItems,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => $totalPages,
            ];

            return successResp("", $responses, $resultTotal);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    //income export
    public function incomeExport(Request $request)
    {
        try {
            return Excel::download(new IncomeExport($request), 'Report Income ' . date('ymd') . '.xlsx');
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    //receive
    public function receive(Request $request)
    {
        try {

            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $wo = WorkOrderFacture::leftJoin('work_orders', 'work_orders.id', 'work_order_factures.work_order_id')
                ->join('customers', 'customers.id', 'work_order_factures.customer_id')
                ->join('vehicles', 'vehicles.id', 'work_order_factures.vehicle_id')
                ->leftJoin('work_order_facture_recap_items', 'work_order_facture_recap_items.work_order_facture_id', 'work_order_factures.id')
                ->leftJoin('work_order_facture_recaps', 'work_order_facture_recaps.id', 'work_order_facture_recap_items.work_order_facture_recap_id')
                ->selectRaw("
                    work_order_factures.id as facture_id,
                    work_order_factures.date as date,
                    work_order_factures.no as document_code,
                    'WO' as type,
                    customers.name as customer,
                    vehicles.vehicle_number,
                    work_order_factures.grand_total as facture_amount,
                    work_order_facture_recap_items.note as spk,
                    work_order_facture_recaps.status as recap_status,
                    work_order_factures.status as payment_status,
                    work_order_facture_recaps.no as no_facture_recap
                ")
                ->withSum('payments as total_payments', 'payment_amount')
                ->whereIn('work_order_factures.status', ['waiting_payment', 'partial_payment'])
                ->orderBy('work_order_factures.no', 'ASC');

            if (isValidReq($request, 'branch_id')) {
                $wo->where('work_order_factures.branch_id', $request->branch_id);
            }

            if (isValidReq($request, 'customer')) {
                $wo->where('customers.name', 'iLike', '%' . $request->customer . '%');
            }

            if (isValidReq($request, 'vehicle_number')) {
                $wo->where('vehicles.vehicle_number', 'like', '%' . $request->vehicle_number . '%');
            }

            if (isValidReq($request, 'spk')) {
                $wo->where('work_order_facture_recap_items.note', 'like', '%' . $request->spk . '%');
            }

            if (isValidReq($request, 'no_facture_recap')) {
                $wo->where('work_order_facture_recaps.no', 'like', '%' . $request->no_facture_recap . '%');
            }

            if (isValidReq($request, 'status_recap')) {
                $wo->where('work_order_facture_recaps.status', $request->status_recap);
            }

            if (isValidReq($request, 'start_date')) {
                $wo->whereDate("work_order_factures.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'end_date')) {
                $wo->whereDate("work_order_factures.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }

            $so = SalesOrderFacture::leftjoin('customers', 'customers.id', 'sales_order_factures.customer_id')
                ->leftJoin('sales_order_facture_recap_items', 'sales_order_facture_recap_items.sales_order_facture_id', 'sales_order_factures.id')
                ->leftJoin('sales_order_facture_recaps', 'sales_order_facture_recaps.id', 'sales_order_facture_recap_items.sales_order_facture_recap_id')
                ->selectRaw("
                    sales_order_factures.id as facture_id,
                    sales_order_factures.date as date,
                    sales_order_factures.no as document_code,
                    'SO' as type,
                    customers.name as customer,
                    '-' as vehicle_number,
                    sales_order_factures.grand_total as facture_amount,
                    '-' as spk,
                    sales_order_facture_recaps.status as recap_status,
                    sales_order_factures.status as payment_status,
                    sales_order_facture_recaps.no as no_facture_recap
                ")
                ->withSum('payments as total_payments', 'payment_amount')
                ->whereIn('sales_order_factures.status', ['waiting_payment', 'partial_payment'])
                ->orderBy('sales_order_factures.no', 'ASC');

            if (isValidReq($request, 'branch_id')) {
                $so->where('sales_order_factures.branch_id', $request->branch_id);
            }

            if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
                $so->orderby($request->orderby, $request->sort);
            }

            if (isValidReq($request, 'customer')) {
                $so->where('customers.name', 'iLike', '%' . $request->customer . '%');
            }


            if (isValidReq($request, 'status_recap')) {
                $so->where('sales_order_factures.id', 0);
            }

            if (isValidReq($request, 'vehicle_number') || isValidReq($request, 'spk')) {
                $so->where('sales_order_factures.id', 0);
            }

            if (isValidReq($request, 'no_facture_recap') || isValidReq($request, 'no_facture_recap')) {
                $so->where('public.sales_order_facture_recaps.no', 0);
            }

            if (isValidReq($request, 'start_date')) {
                $so->whereDate("sales_order_factures.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'end_date')) {
                $so->whereDate("sales_order_factures.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'type')) {
                if ($request->type == "WO") {
                    $so->where('sales_order_factures.id', "0");
                } else if ($request->type == "SO") {
                    $wo->where('work_order_factures.id', "0");
                }
            }
            $sum = $wo->get()->sum(function($facture) {
                return $facture->facture_amount - ($facture->total_payments == null ? 0 : $facture->total_payments);
            });
            $sum += $so->get()->sum(function($facture) {
                return $facture->facture_amount - ($facture->total_payments == null ? 0 : $facture->total_payments);
            });

            $so->unionAll($wo);

            return successResp("", $so->paginate($perPage), $sum);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function receiveExport(Request $request)
    {
        try {
            return Excel::download(new ReceiveExport($request), 'Report Receive ' . date('ymd') . '.xlsx');
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function customerDeposit(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = CustomerDeposit::with(['customer'])
                ->order($request)
                ->filter($request);

            $sum = $query->sum('amount');

            return successResp("", $query->paginate($perPage), $sum);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function customerDepositExport(Request $request)
    {
        try {
            return Excel::download(new CustomerDepositExport($request), 'Report Customer Deposit ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }


    public function salesOrder(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = SalesOrderFactureItem::with(['so_facture.customer.customer_type', 'so_facture.salesOrder', 'parts'])
                ->whereHas('so_facture', function ($q) use ($request) {
                    $q->where('status', '!=', 'cancel');
                })
                ->order($request)
                ->filter($request);

            // Query untuk menghitung total hpp
            $totalHpp = SalesOrderFactureItem::whereHas('so_facture', function ($q) use ($request) {
                    $q->where('status', '!=', 'cancel');
                })
                ->join('parts', 'sales_order_facture_items.part_id', '=', 'parts.id')
                ->filter($request)
                ->sum('parts.hpp');

            $sum = $query->sum('subtotal');
            $sumQty = $query->sum('qty');

            $sumSellPrice = $query->sum('price');


            $sumGrossProfit = 0;

            $query->each(function ($item) use (&$sumGrossProfit) {
                $sumGrossProfit += $item->subtotal - ($item->parts->hpp * $item->qty);
            });

            $countData = [
                'grand_total' => $sum,
                'qty' => $sumQty,
                'base_price' => $totalHpp,
                'sell_price' => $sumSellPrice,
                'gross_profit' => $sumGrossProfit,
            ];


            // $subtotal = $query->sum('subtotal');
            // $response = [
            //     'data' => $result->items(),
            //     'current_page' => $result->currentPage(),
            //     'last_page' => $result->lastPage(),
            //     'per_page' => $result->perPage(),
            //     'total' => $result->total(),
            //     'subtotal' => (int)$subtotal,
            // ];

            $result = $query->paginate($perPage);


            return successResp("", $result, $countData);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function salesOrderExport(Request $request)
    {
        try {
            return Excel::download(new SalesOrderExport($request), 'Report Sales Order ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

//purchase order report
    public function purchaseOrder(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;

            $query = DB::table('purchase_order_items')
                ->join('purchase_orders', function ($join) {
                    $join->on('purchase_order_items.purchase_order_id', '=', 'purchase_orders.id')
                        ->whereIn('purchase_orders.status', ['received', 'waiting_delivery']);
                })
                ->leftJoin('part_purchase_order_checklists', function ($join) {
                    $join->on('purchase_order_items.part_id', '=', 'part_purchase_order_checklists.part_id')
                        ->whereRaw('DATE(part_purchase_order_checklists.date) = DATE(purchase_orders.date)')
                        ->whereColumn('part_purchase_order_checklists.purchase_order_id', 'purchase_order_items.purchase_order_id');
                })
                ->orderBy('purchase_order_items.purchase_order_id', 'desc')
                ->select(
                    'purchase_orders.date as purchase_order_date',
                    'purchase_orders.no as purchase_order_no',
                    'purchase_orders.id as purchase_order_id', // untuk modal
                    DB::raw("purchase_order_items.part_detail::json->>'code' as part_code"),
                    'purchase_order_items.part_name',
                    'purchase_order_items.part_id',
                    'purchase_order_items.qty as purchase_qty',
                    'purchase_order_items.qty_receive as received_qty',
                    DB::raw("COALESCE((
                        SELECT SUM(pofi.qty)
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                            AND pofi.part_id = purchase_order_items.part_id
                    ), 0) as facture_qty"),
                    DB::raw("COALESCE((
                        SELECT pofi.price
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.part_id = purchase_order_items.part_id
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                        ORDER BY pofi.id DESC
                        LIMIT 1
                    ), purchase_order_items.price) as price_buy"),
                    DB::raw("COALESCE((
                        SELECT pofi.sell_price
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.part_id = purchase_order_items.part_id
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                        ORDER BY pofi.id DESC
                        LIMIT 1
                    ), 0) as price_sell"),
                    DB::raw("COALESCE((
                        SELECT SUM(pofi.qty)
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                            AND pofi.part_id = purchase_order_items.part_id
                    ), 0) * COALESCE((
                        SELECT pofi.price
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                            AND pofi.part_id = purchase_order_items.part_id
                        ORDER BY pofi.id DESC
                        LIMIT 1
                    ), purchase_order_items.price) as total"),
                    DB::raw("purchase_orders.supplier_detail::json->>'name' as supplier"),
                    DB::raw("CASE
                        WHEN purchase_order_items.qty_receive = 0 THEN 'waiting delivery'
                        WHEN purchase_order_items.qty_receive < purchase_order_items.qty THEN 'partially received'
                        WHEN purchase_order_items.qty_receive = purchase_order_items.qty THEN 'received'
                        ELSE '-'
                    END as status_received"),
                    DB::raw("COALESCE((
                        SELECT pof.status
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                            AND pofi.part_id = purchase_order_items.part_id
                        ORDER BY pofi.id DESC
                        LIMIT 1
                    ), CASE WHEN purchase_order_items.qty_receive > 0 THEN 'waiting facture' ELSE '-' END) as status_payment"),
                    // Tambahan: facture_id untuk modal
                    DB::raw("(
                        SELECT pofi.purchase_order_facture_id
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                            AND pofi.part_id = purchase_order_items.part_id
                        ORDER BY pofi.id DESC
                        LIMIT 1
                    ) as facture_id"),

                    // Tambahan: purchase_order_receive_id untuk modal
                    DB::raw("(
                        SELECT por.id
                        FROM purchase_order_receives por
                        WHERE por.purchase_order_id = purchase_order_items.purchase_order_id
                        ORDER BY por.id DESC
                        LIMIT 1
                    ) as purchase_order_receive_id"),
                    'part_purchase_order_checklists.is_checked as is_checked',
                    'purchase_order_items.is_done_delivery',
                );

            // Filter dinamis
            if (isValidReq($request, 'branch_id')) {
                $query->where('purchase_orders.branch_id', $request->branch_id);
            }

            if (isValidReq($request, 'start_date')) {
                $query->whereDate("purchase_orders.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }

            if (isValidReq($request, 'end_date')) {
                $query->whereDate("purchase_orders.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }

            if (isValidReq($request, 'part_code')) {
                $query->whereRaw("LOWER(purchase_order_items.part_detail::json->>'code') LIKE ?", ['%' . strtolower($request->part_code) . '%']);
            }

            if (isValidReq($request, 'part_name')) {
                $query->whereRaw("LOWER(purchase_order_items.part_name) LIKE ?", ['%' . strtolower($request->part_name) . '%']);
            }

            if (isValidReq($request, 'supplier_id')) {
                $query->where('purchase_orders.supplier_id', $request->supplier_id);
            }

            // Status Receive
            if (isValidReq($request, 'status_receive') && $request->status_receive !== '-') {
                if ($request->status_receive == 'received') {
                    $query->whereColumn('purchase_order_items.qty_receive', '=', 'purchase_order_items.qty');
                } elseif ($request->status_receive == 'waiting_delivery') {
                    $query->where('purchase_order_items.qty_receive', '=', 0)
                    ->where('purchase_order_items.is_done_delivery', false);
                } elseif ($request->status_receive == 'partially_received') {
                    $query->whereColumn('purchase_order_items.qty_receive', '<', 'purchase_order_items.qty')
                        ->where('purchase_order_items.qty_receive', '>', 0);
                } elseif ($request->status_receive == 'received_by_force') {
                    $query->where('purchase_order_items.is_done_delivery', true);
                }
            }

            // Status Payment
            if (isValidReq($request, 'status_payment')) {
                if ($request->status_payment === '-') {
                    $query->where(DB::raw("COALESCE((
                        SELECT pof.status
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                            AND pofi.part_id = purchase_order_items.part_id
                        ORDER BY pofi.id DESC
                        LIMIT 1
                    ), CASE WHEN purchase_order_items.qty_receive > 0 THEN 'waiting_facture' ELSE '-' END)"), '-');
                } elseif ($request->status_payment !== null) {
                    $query->where(DB::raw("COALESCE((
                        SELECT pof.status
                        FROM purchase_order_facture_items pofi
                        JOIN purchase_order_factures pof ON pof.id = pofi.purchase_order_facture_id
                        WHERE pof.status != 'cancel'
                            AND pofi.purchase_order_id = purchase_order_items.purchase_order_id
                            AND pofi.part_id = purchase_order_items.part_id
                        ORDER BY pofi.id DESC
                        LIMIT 1
                    ), CASE WHEN purchase_order_items.qty_receive > 0 THEN 'waiting_facture' ELSE '-' END)"), $request->status_payment);
                }
            }

            // Pagination manual
            $allQuery = clone $query;
            $results = $query->paginate($perPage);

            // Total halaman aktif
            $totals = [
                'qty' => $results->sum('facture_qty'),
                'buy_price' => $results->sum('price_buy'),
                'total' => $results->sum('total'),
                'sell_price' => $results->sum('price_sell'),
            ];

            // Total all (semua data hasil filter)
            $allData = collect($allQuery->get());
            $totalsAll = [
                'qty' => $allData->sum(function($item) { return (float) ($item->facture_qty ?? 0); }),
                'buy_price' => $allData->sum(function($item) { return (float) ($item->price_buy ?? 0); }),
                'total' => $allData->sum(function($item) { return (float) ($item->total ?? 0); }),
                'sell_price' => $allData->sum(function($item) { return (float) ($item->price_sell ?? 0); }),
            ];

            \Log::info('allData', $allData->toArray());

            return successResp('', $results, $totalsAll);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 500);
        }
    }
    
    public function purchaseOrderReceivedHistory(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 10;

            $query = DB::table('purchase_order_receive_items')
                ->join('purchase_order_receives', 'purchase_order_receive_items.purchase_order_receive_id', '=', 'purchase_order_receives.id')
                ->where('purchase_order_receive_items.part_id', $request->part_id)
                ->where('purchase_order_receive_items.purchase_order_id', $request->purchase_order_id)
                ->where('purchase_order_receives.status', '!=', 'cancel')
                ->select(
                    'purchase_order_receives.date as receive_date',
                    'purchase_order_receives.no as receive_no',
                    'purchase_order_receive_items.qty as qty',
                    'purchase_order_receives.id as purchase_order_receive_id'
                )
                ->orderBy('purchase_order_receives.date', 'desc');

            $result = $query->paginate($perPage);

            return successResp('', $result);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 500);
        }
    }

    public function purchaseOrderFactureHistory(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 10;

            $query = DB::table('purchase_order_facture_items')
                ->join('purchase_order_factures', 'purchase_order_facture_items.purchase_order_facture_id', '=', 'purchase_order_factures.id')
                ->where('purchase_order_facture_items.part_id', $request->part_id)
                ->where('purchase_order_facture_items.purchase_order_id', $request->purchase_order_id)
                ->where('purchase_order_factures.status', '!=', 'cancel')
                ->select(
                    'purchase_order_factures.date as facture_date',
                    'purchase_order_factures.no as facture_no',
                    'purchase_order_facture_items.qty as qty',
                    'purchase_order_facture_items.price as price',
                    DB::raw('purchase_order_facture_items.qty * purchase_order_facture_items.price as total'),
                    'purchase_order_facture_items.purchase_order_facture_id'
                )
                ->orderBy('purchase_order_factures.date', 'desc');

            $result = $query->paginate($perPage);

            return successResp('', $result);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 500);
        }
    }

    public function purchaseOrderExport(Request $request)
    {
        try {
            return Excel::download(new PurchaseOrderExport($request), 'Report Purchase Order ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    //supplier
    public function supplier(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $poFacture = PurchaseOrderFacture::join('suppliers', 'suppliers.id', 'purchase_order_factures.supplier_id')
                ->selectRaw("
                            purchase_order_factures.date as date,
                            purchase_order_factures.expired_at as due_date,
                            purchase_order_factures.no as document_code,
                            suppliers.name as supplier,
                            purchase_order_factures.grand_total as total,
                            purchase_order_factures.status as status,
                            'PO' as type
                        ")
                ->where('purchase_order_factures.status', '!=', 'cancel')
                ->orderBy('purchase_order_factures.no', 'ASC');

            if (isValidReq($request, 'branch_id')) {
                $poFacture->where('purchase_order_factures.branch_id', $request->branch_id);
            }

            if (isValidReq($request, 'start_date')) {
                $poFacture->whereDate("purchase_order_factures.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'end_date')) {
                $poFacture->whereDate("purchase_order_factures.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }

            if (isValidReq($request, 'status')) {
                if ($request->status == 'unpaid') {
                    $poFacture->whereIn("purchase_order_factures.status", ["waiting_payment", "partial_payment"]);
                } else if ($request->status == 'paid') {
                    $poFacture->where("purchase_order_factures.status", "paid");
                } else if ($request->status == 'partial_payment') {
                    $poFacture->where("purchase_order_factures.status", "partial_payment");
                } else {
                    $poFacture->where("purchase_order_factures.status", $request->status);
                }
            }

            if (isValidReq($request, 'supplier_id')) {
                $poFacture->where("purchase_order_factures.supplier_id", $request->supplier_id);
            }

            $sum = $poFacture->sum("purchase_order_factures.grand_total");

            $outcomeFacture = OutcomeFacture::join('suppliers', 'suppliers.id', 'outcome_factures.supplier_id')
                ->selectRaw("
                            outcome_factures.date as date,
                            outcome_factures.expired_at as due_date,
                            outcome_factures.no as document_code,
                            suppliers.name as supplier,
                            outcome_factures.request_amount as total,
                            outcome_factures.status as status,
                            'OUTCOME' as type
                        ")
                ->where('outcome_factures.status', '!=', 'cancel')
                ->orderBy('outcome_factures.no', 'ASC');

            if (isValidReq($request, 'branch_id')) {
                $outcomeFacture->where('outcome_factures.branch_id', $request->branch_id);
            }

            if (isValidReq($request, 'start_date')) {
                $outcomeFacture->whereDate("outcome_factures.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            }
            if (isValidReq($request, 'end_date')) {
                $outcomeFacture->whereDate("outcome_factures.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            }

            if (isValidReq($request, 'supplier_id')) {
                $outcomeFacture->where("outcome_factures.supplier_id", $request->supplier_id);
            }

            if (isValidReq($request, 'status')) {
                if ($request->status == 'unpaid') {
                    $outcomeFacture->whereIn("outcome_factures.status", ["waiting_payment", "partial_payment"]);
                } else if ($request->status == 'paid') {
                    $outcomeFacture->where("outcome_factures.status", "paid");
                } else if ($request->status == 'partial_payment') {
                    $outcomeFacture->where("outcome_factures.status", "partial_payment");
                } else {
                    $outcomeFacture->where("outcome_factures.status", $request->status);
                }
            }

            if (isValidReq($request, 'type')) {
                if ($request->type == 'PO') {
                    $outcomeFacture->where("outcome_factures.id", 0);
                } else if ($request->type == 'OUTCOME') {
                    $poFacture->where("purchase_order_factures.id", 0);
                }
            }

            $sum += $outcomeFacture->sum("outcome_factures.request_amount");

            $query = $poFacture->unionAll($outcomeFacture)->paginate($perPage);



            return successResp("", $query, $sum);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function supplierExport(Request $request)
    {
        try {
            return Excel::download(new SupplierExport($request), 'Report Supplier ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    //stockOpname
    public function stockOpname(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $year = isValidReq($request, 'year_opname') ? $request->year_opname : date('Y');
            $month = isValidReq($request, 'month_opname') ? $request->month_opname : date('m');

            $query = Part::with(['division', 'brand'])
            ->leftJoin('part_stock_opname_checklists', function ($join) use ($year, $month) {
                $join->on('parts.id', '=', 'part_stock_opname_checklists.part_id')
                    ->where('part_stock_opname_checklists.year', '=', $year)
                    ->where('part_stock_opname_checklists.month', '=', $month);
            })
            ->select('parts.*', 'part_stock_opname_checklists.is_checked')
            ->orderBy('parts.id', 'asc')
            ->filter($request);

            // Apply condition for 'on_hand'
            // if (isValidReq($request, 'on_hand')) {
            //     if ($request->on_hand == 'true') {
            //         $query->join('inventories', 'inventories.part_id', '=', 'parts.id')
            //             ->select('parts.*')
            //             ->selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as current_stock")
            //             ->groupBy('parts.id')
            //             ->havingRaw('SUM(CASE WHEN inventories.type = \'D\' THEN inventories.qty WHEN inventories.type = \'K\' THEN -inventories.qty ELSE 0 END) > 0');
            //     }
            // }

            // Apply condition for 'on_hand'
            if (isValidReq($request, 'on_hand')) {
                if ($request->on_hand == 'true') {
                    $query->join('inventories', function($join) use ($request) {
                        $join->on('inventories.part_id', '=', 'parts.id');
                            if (isValidReq($request, 'branch_id')) {
                                $join->where('inventories.branch_id', $request->branch_id);
                            }
                        })
                        ->select('parts.*')
                        ->selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as current_stock")
                        ->groupBy('parts.id')
                        ->havingRaw('SUM(CASE WHEN inventories.type = \'D\' THEN inventories.qty WHEN inventories.type = \'K\' THEN -inventories.qty ELSE 0 END) > 0');
                }
            }


            $data = Part::with(['division', 'brand'])
                ->join('inventories', 'inventories.part_id', '=', 'parts.id')
                ->select('parts.*')
                ->selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as current_stock")
                ->groupBy('parts.id')
                ->havingRaw('SUM(CASE WHEN inventories.type = \'D\' THEN inventories.qty WHEN inventories.type = \'K\' THEN -inventories.qty ELSE 0 END) > 0')
                ->orderBy('parts.code')
                ->filter($request);

            $totalHpp = 0;
            $totalSellPrice = 0;
            $data->each(function ($part) use (&$totalHpp, &$totalSellPrice) {
                $totalHpp += $part->stock * $part->hpp;
                $totalSellPrice += $part->stock * $part->price;
            });

            $resultTotal = [
                'total_hpp' => $totalHpp,
                'total_sell_price' => $totalSellPrice,
            ];

            return successResp("", $query->paginate($perPage), $resultTotal);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function stockOpnameExport(Request $request)
    {
        try {
            return Excel::download(new StockOpnameExport($request), 'Report StockOpname ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function orderPart(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 10;
            $branchId = $request->branch_id;

            // Ambil part_id yang ada di inventories untuk branch ini
            $partIds = \App\Models\Inventory::where('branch_id', $branchId)
                ->distinct()
                ->pluck('part_id')
                ->toArray();

            // Ambil semua PartBranch yang sesuai
            $allRows = \App\Models\PartBranch::with(['part', 'branch'])
                ->where('branch_id', $branchId)
                ->whereIn('part_id', $partIds)
                ->whereHas('part', function($q) use ($request) {
                    if (isValidReq($request, 'part_code')) {
                        $q->where('code', 'ilike', '%' . $request->part_code . '%');
                    }
                    if (isValidReq($request, 'part_name')) {
                        $q->where('part_name', 'ilike', '%' . $request->part_name . '%');
                    }
                })
                // Tambahan filter
                ->when(isValidReq($request, 'moving_analysis'), function($q) use ($request) {
                    $q->where('moving_analysis', $request->moving_analysis);
                })
                ->when(isValidReq($request, 'abc_revenue'), function($q) use ($request) {
                    $q->where('abc_revenue', $request->abc_revenue);
                })
                ->when(isValidReq($request, 'abc_quantity'), function($q) use ($request) {
                    $q->where('abc_quantity', $request->abc_quantity);
                })
                ->with(['part.purchaseOrderItems.purchase_order.supplier'])
                ->get();

            // $filteredRows = $allRows->filter(function ($pb) {
            //     $part = $pb->part;
            //     $onHand = \App\Models\Inventory::getInventoryDataByPartId($part->id, $pb->branch_id);
            //     return $pb->reorder_point >= $onHand;
            // })->values();
            
            // Filter: hanya tampil jika reorder_point >= on hand
            // $filteredRows = $allRows->filter(function ($pb) {
            //     $part = $pb->part;
            //     $onHand = \App\Models\Inventory::getInventoryDataByPartId($part->id, $pb->branch_id);

            //     $isDeathStock = strtolower($pb->moving_analysis) === 'death stock';
            //     $validROP = !is_null($pb->reorder_point) && $pb->reorder_point !== '';

            //     if ($isDeathStock) {
            //         // Death stock: tampilkan hanya jika reorder_point > 0 dan reorder_point >= on hand
            //         return $validROP && $pb->reorder_point > 0 && $pb->reorder_point >= $onHand;
            //     } else {
            //         // Selain death stock: tampilkan jika reorder_point >= on hand
            //         return $validROP && $pb->reorder_point >= $onHand;
            //     }
            // })->values();

            // Filter: hanya tampil jika minimum_stock >= on hand
            $filteredRows = $allRows->filter(function ($pb) {
                $part = $pb->part;
                $onHand = \App\Models\Inventory::getInventoryDataByPartId($part->id, $pb->branch_id);

                $isDeathStock = strtolower($pb->moving_analysis) === 'death stock';
                $validMinStock = !is_null($pb->minimum_stock) && $pb->minimum_stock !== '';

                if ($isDeathStock) {
                    // Death stock: tampilkan hanya jika minimum_stock > 0 dan minimum_stock >= on hand
                    return $validMinStock && $pb->minimum_stock > 1 && $pb->minimum_stock >= $onHand;
                } else {
                    // Selain death stock: minimum_stock harus > 0 dan minimum_stock >= on hand
                    return $validMinStock && $pb->minimum_stock > 0 && $pb->minimum_stock >= $onHand;
                }
            })->values();

            // Paginate manual
            $page = $request->page ?: 1;
            $total = $filteredRows->count();
            $rows = $filteredRows->forPage($page, $perPage)->values();

            // Transform data
            $rows = $rows->map(function ($pb) {
                $part = $pb->part;

                // Ambil semua purchase_order_items untuk part ini
                $waitingDeliveryItems = $part->purchaseOrderItems
                    ->filter(function ($item) {
                        return $item->purchase_order && $item->purchase_order->status === 'waiting_delivery';
                    });

                $pending_qty_sum = $waitingDeliveryItems->sum('qty');
                $pending_qty_receive = $waitingDeliveryItems->sum('qty_receive');
                return [
                    'code' => $part->code,
                    'part_name' => $part->part_name,
                    'stock' => \App\Models\Inventory::getInventoryDataByPartId($part->id, $pb->branch_id),
                    'pending_qty_sum' => $pending_qty_sum,
                    'pending_qty_receive' => $pending_qty_receive,
                    'purchase_order_items' => $waitingDeliveryItems->values(),
                    'minimum_stock' => $pb->minimum_stock,
                    'maximum_stock' => $pb->maximum_stock,
                    'reorder_point' => $pb->reorder_point,
                    'stock_level' => $pb->stock_level,
                    'moving_analysis' => $pb->moving_analysis,
                    'abc_revenue' => $pb->abc_revenue,
                    'abc_quantity' => $pb->abc_quantity,
                ];
            });

            // Response format sama seperti paginate
            $response = [
                'data' => $rows,
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => ceil($total / $perPage),
            ];

            return successResp("", $response);

        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

//     public function orderPart(Request $request)
// {
//     try {
//         $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
//         $daysPassed = getDaysThatHavePassed();

//         // Subquery utk total penjualan
//         $salesQty = "
//             (SELECT COALESCE(SUM(soi.qty), 0)
//              FROM sales_order_facture_items soi
//              JOIN sales_order_factures sof ON sof.id = soi.sales_order_facture_id
//              WHERE sof.status != 'cancel'
//              AND soi.part_id = parts.id)
//         ";

//         // Subquery utk total pemakaian WO
//         $workOrderQty = "
//             (SELECT COALESCE(SUM(wop.qty), 0)
//              FROM work_order_facture_parts wop
//              JOIN work_order_factures wof ON wof.id = wop.work_order_facture_id
//              JOIN work_orders wo ON wo.id = wof.work_order_id
//              WHERE wof.status != 'cancel'
//              AND wo.partman_status = 'done'
//              AND wop.part_id = parts.id)
//         ";

//         // Gabungan sales + work order
//         $totalUsage = "($salesQty + $workOrderQty)";

//         // STDDEV (dibungkus sekali pakai CTE)
//         $stdDev = "
//             (WITH months AS (
//                 SELECT generate_series('2024-08-01'::date, date_trunc('month', CURRENT_DATE), '1 month')::date AS month_start
//             ),
//             sales_data AS (
//                 SELECT date_trunc('month', sof.created_at) AS month,
//                        SUM(soi.qty) AS total_sales
//                 FROM sales_order_facture_items soi
//                 JOIN sales_order_factures sof ON sof.id = soi.sales_order_facture_id
//                 WHERE sof.status != 'cancel'
//                   AND soi.part_id = parts.id
//                   AND sof.created_at >= '2024-08-01'
//                 GROUP BY date_trunc('month', sof.created_at)
//             ),
//             purchase_data AS (
//                 SELECT date_trunc('month', wof.created_at) AS month,
//                        SUM(wop.qty) AS total_purchase
//                 FROM work_order_facture_parts wop
//                 JOIN work_order_factures wof ON wof.id = wop.work_order_facture_id
//                 JOIN work_orders wo ON wo.id = wof.work_order_id
//                 WHERE wof.status != 'cancel'
//                   AND wo.partman_status = 'done'
//                   AND wof.created_at >= '2024-08-01'
//                   AND wop.part_id = parts.id
//                 GROUP BY date_trunc('month', wof.created_at)
//             ),
//             combined_data AS (
//                 SELECT m.month_start AS month,
//                        COALESCE(sd.total_sales,0) AS total_sales,
//                        COALESCE(pd.total_purchase,0) AS total_purchase
//                 FROM months m
//                 LEFT JOIN sales_data sd ON sd.month = m.month_start
//                 LEFT JOIN purchase_data pd ON pd.month = m.month_start
//             )
//             SELECT STDDEV(total_sales + total_purchase) * SQRT(31)
//             FROM (
//                 SELECT month,
//                        SUM(total_sales) AS total_sales,
//                        SUM(total_purchase) AS total_purchase
//                 FROM combined_data
//                 GROUP BY month
//             ) AS monthly_data)
//         ";

//         // Distribusi normal
//         $distNormal = "
//             (SELECT (field_y+field_x)
//              FROM table_distribution_normal
//              ORDER BY ABS(value - (
//                  CASE WHEN $totalUsage > 0
//                       THEN 1 - (
//                           (SELECT COUNT(*) FROM (
//                                SELECT SUM(
//                                    CASE
//                                        WHEN i.type = 'D' THEN i.qty
//                                        WHEN i.type = 'K' THEN -i.qty
//                                        ELSE 0 END
//                                    ) OVER (PARTITION BY i.part_id ORDER BY i.id) as running_balance
//                                FROM inventories i
//                                WHERE i.part_id = parts.id
//                           ) AS subquery WHERE running_balance = 0) / $totalUsage
//                       )
//                       ELSE 0 END
//              )) ASC LIMIT 1)
//         ";

//         // Formula ROP final
//         $sql = "((($totalUsage / $daysPassed * 31) + $stdDev) * $distNormal)";

//         // Query utama
//         $query = Part::with(['purchaseOrderItems.purchase_order.supplier'])
//             ->join('inventories', 'inventories.part_id', '=', 'parts.id')
//             ->withSum([
//                 'purchaseOrderItems as pending_qty_sum' => function ($query) {
//                     $query->where('status', 'pending')
//                           ->whereHas('purchase_order', function ($q) {
//                               $q->whereNotIn('status', ['reject_kabeng', 'reject_kasir', 'cancel']);
//                           });
//                 }
//             ], 'qty')
//             ->withSum([
//                 'purchaseOrderItems as pending_qty_receive' => function ($query) {
//                     $query->where('status', 'pending')
//                           ->whereHas('purchase_order', function ($q) {
//                               $q->whereNotIn('status', ['reject_kabeng', 'reject_kasir', 'cancel']);
//                           });
//                 }
//             ], 'qty_receive')
//             ->selectRaw("parts.*")
//             ->selectRaw("$sql as rop_value")
//             ->filter($request)
//             ->whereRaw("$sql > 0")
//             ->whereRaw("$sql > (
//                 SELECT SUM(
//                     CASE WHEN i.type = 'D' THEN i.qty
//                          WHEN i.type = 'K' THEN -i.qty
//                          ELSE 0 END
//                 ) FROM inventories i WHERE i.part_id = parts.id
//             )")
//             ->groupBy('parts.id') // ⚡ tambah group biar distinct lebih efisien
//             ->paginate($perPage);

//         $query->getCollection()->transform(function ($part) {
//             $part->getCalculationsAttribute();
//             return $part;
//         });

//         return successResp("", $query);

//     } catch (Exception $e) {
//         return errorResp($e->getMessage(), 422);
//     }
// }

    // public function orderPart(Request $request)
    // {
    //     try {
    //         $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
    //         $daysPassed = getDaysThatHavePassed();
    //         $sql = "(SELECT
    //                     (
    //                         (((SELECT COALESCE(SUM(sales_order_facture_items.qty), 0)
    //                         FROM sales_order_facture_items
    //                         JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                         WHERE sales_order_factures.status != 'cancel'
    //                         AND sales_order_facture_items.part_id = parts.id) +

    //                         (SELECT COALESCE(SUM(work_order_facture_parts.qty), 0)
    //                         FROM work_order_facture_parts
    //                         JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                         JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
    //                         WHERE work_order_factures.status != 'cancel'
    //                         AND work_orders.partman_status = 'done'
    //                         AND work_order_facture_parts.part_id = parts.id)) / $daysPassed * 31)
    //                     ) +
    //                     (
    //                         WITH months AS (
    //                             SELECT generate_series(
    //                                 '2024-08-01'::date,
    //                                 date_trunc('month', CURRENT_DATE),
    //                                 '1 month'
    //                             )::date AS month_start
    //                         ),
    //                         sales_data AS (
    //                             SELECT
    //                                 date_trunc('month', sales_order_factures.created_at) AS month,
    //                                 SUM(sales_order_facture_items.qty) AS total_sales,
    //                                 0 AS total_purchase
    //                             FROM
    //                                 sales_order_facture_items
    //                             JOIN
    //                                 sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                             WHERE
    //                                 sales_order_factures.status != 'cancel'
    //                                 AND sales_order_facture_items.part_id = parts.id
    //                                 AND sales_order_factures.created_at >= '2024-08-01'
    //                             GROUP BY
    //                                 date_trunc('month', sales_order_factures.created_at)
    //                         ),
    //                         purchase_data AS (
    //                             SELECT
    //                                 date_trunc('month', work_order_factures.created_at) AS month,
    //                                 0 AS total_sales,
    //                                 SUM(work_order_facture_parts.qty) AS total_purchase
    //                             FROM
    //                                 work_order_facture_parts
    //                             JOIN
    //                                 work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                             JOIN
    //                                 work_orders ON work_orders.id = work_order_factures.work_order_id
    //                             WHERE
    //                                 work_order_factures.status != 'cancel'
    //                                 AND work_orders.partman_status = 'done'
    //                                 AND work_order_factures.created_at >= '2024-08-01'
    //                                 AND work_order_facture_parts.part_id = parts.id
    //                             GROUP BY
    //                                 date_trunc('month', work_order_factures.created_at)
    //                         ),
    //                         combined_data AS (
    //                             SELECT
    //                                 m.month_start AS month,
    //                                 COALESCE(sd.total_sales, 0) AS total_sales,
    //                                 COALESCE(pd.total_purchase, 0) AS total_purchase
    //                             FROM
    //                                 months m
    //                             LEFT JOIN sales_data sd ON sd.month = m.month_start
    //                             LEFT JOIN purchase_data pd ON pd.month = m.month_start
    //                         )
    //                         SELECT STDDEV(total_sales + total_purchase) * SQRT(31)
    //                         FROM (
    //                             SELECT
    //                                 month,
    //                                 SUM(total_sales) AS total_sales,
    //                                 SUM(total_purchase) AS total_purchase
    //                             FROM combined_data
    //                             GROUP BY month
    //                             ORDER BY month
    //                         ) AS monthly_data
    //                     ) *
    //                     (SELECT (field_y+field_x)
    //                     FROM table_distribution_normal
    //                     ORDER BY ABS(value - (
    //                         CASE
    //                             WHEN
    //                                 (
    //                                 (SELECT COALESCE(SUM(sales_order_facture_items.qty), 0)
    //                                 FROM sales_order_facture_items
    //                                 JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                                 WHERE sales_order_factures.status != 'cancel'
    //                                 AND sales_order_facture_items.part_id = parts.id) +

    //                                 (SELECT COALESCE(SUM(work_order_facture_parts.qty), 0)
    //                                 FROM work_order_facture_parts
    //                                 JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                                 JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
    //                                 WHERE work_order_factures.status != 'cancel'
    //                                 AND work_orders.partman_status = 'done'
    //                                 AND work_order_facture_parts.part_id = parts.id)
    //                             ) > 0
    //                             THEN 1 - (
    //                                 (SELECT COUNT(*) FROM (
    //                                     SELECT
    //                                         SUM(CASE
    //                                             WHEN inventories.type = 'D' THEN inventories.qty
    //                                             WHEN inventories.type = 'K' THEN -inventories.qty
    //                                             ELSE 0
    //                                         END) OVER (PARTITION BY inventories.part_id ORDER BY inventories.id) as running_balance
    //                                     FROM inventories
    //                                     WHERE inventories.part_id = parts.id
    //                                 ) AS subquery WHERE running_balance = 0) /
    //                                 (
    //                                     (SELECT COALESCE(SUM(sales_order_facture_items.qty), 0)
    //                                 FROM sales_order_facture_items
    //                                 JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                                 WHERE sales_order_factures.status != 'cancel'
    //                                 AND sales_order_facture_items.part_id = parts.id) +

    //                                     (SELECT COALESCE(SUM(work_order_facture_parts.qty), 0)
    //                                 FROM work_order_facture_parts
    //                                 JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                                 JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
    //                                 WHERE work_order_factures.status != 'cancel'
    //                                 AND work_orders.partman_status = 'done'
    //                                 AND work_order_facture_parts.part_id = parts.id)
    //                                 )
    //                             )
    //                             ELSE 0
    //                         END)) ASC
    //                         LIMIT 1
    //                     )
    //                 )";

    //         // if (($request->has('part_code') && $request->part_code != '') || ($request->has('part_name') && $request->part_name != '')) {
    //             $query = Part::with(['purchaseOrderItems.purchase_order.supplier'])
    //                 ->join('inventories', 'inventories.part_id', '=', 'parts.id')
    //                 ->withSum([
    //                     'purchaseOrderItems as pending_qty_sum' => function ($query) {
    //                         $query->where('status', 'pending')
    //                               ->whereHas('purchase_order', function ($q) {
    //                                   $q->whereNotIn('status', ['reject_kabeng', 'reject_kasir','cancel']);
    //                               });
    //                     }
    //                 ], 'qty')
    //                 ->withSum([
    //                     'purchaseOrderItems as pending_qty_receive' => function ($query) {
    //                         $query->where('status', 'pending')
    //                               ->whereHas('purchase_order', function ($q) {
    //                                   $q->whereNotIn('status', ['reject_kabeng', 'reject_kasir','cancel']);
    //                               });
    //                     }
    //                 ], 'qty_receive')
    //                 ->selectRaw("parts.*")
    //                 ->selectRaw($sql . ' as rop_value')
    //                 ->filter($request)
    //                 ->whereRaw(
    //                     "$sql > 0"
    //                 )

    //                 ->whereRaw("$sql > (
    //                         SELECT (SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END))
    //                         FROM inventories
    //                         WHERE inventories.part_id = parts.id
    //                     )
    //                 ")
    //                 ->distinct(['parts.id'])
    //                 ->paginate($perPage);


    //                 // dd($query->toArray());

    //             $query->getCollection()->transform(function ($part) {
    //                 $part->getCalculationsAttribute();
    //                 return $part;
    //             });;
    //         // }

    //         return successResp("", $query);


    //         // return successResp("", $query);
    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(), 422);
    //     }
    // }
    // public function orderPart2(Request $request)
    // {
    //     try {
    //         $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
    //         $daysPassed = getDaysThatHavePassed();
    //         $sql = "(SELECT
    //                     (
    //                         (((SELECT COALESCE(SUM(sales_order_facture_items.qty), 0)
    //                         FROM sales_order_facture_items
    //                         JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                         WHERE sales_order_factures.status != 'cancel'
    //                         AND sales_order_facture_items.part_id = parts.id) +

    //                         (SELECT COALESCE(SUM(work_order_facture_parts.qty), 0)
    //                         FROM work_order_facture_parts
    //                         JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                         JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
    //                         WHERE work_order_factures.status != 'cancel'
    //                         AND work_orders.partman_status = 'done'
    //                         AND work_order_facture_parts.part_id = parts.id)) / $daysPassed * 31)
    //                     ) +
    //                     (SELECT STDDEV(total_sales + total_purchase) * SQRT(31)
    //                         FROM (
    //                             SELECT month,
    //                                 SUM(total_sales) AS total_sales,
    //                                 SUM(total_purchase) AS total_purchase
    //                             FROM (
    //                                 SELECT
    //                                     EXTRACT(MONTH FROM sales_order_factures.created_at) AS month,
    //                                     SUM(sales_order_facture_items.qty) AS total_sales,
    //                                     0 AS total_purchase
    //                                 FROM
    //                                     sales_order_facture_items
    //                                 JOIN
    //                                     sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                                 WHERE
    //                                     sales_order_factures.status != 'cancel'
    //                                     AND EXTRACT(YEAR FROM sales_order_factures.created_at) = EXTRACT(YEAR FROM CURRENT_DATE)
    //                                     AND sales_order_facture_items.part_id = parts.id
    //                                 GROUP BY
    //                                     EXTRACT(MONTH FROM sales_order_factures.created_at)

    //                                 UNION ALL

    //                                 SELECT
    //                                     EXTRACT(MONTH FROM work_order_factures.created_at) AS month,
    //                                     0 AS total_sales,
    //                                     SUM(work_order_facture_parts.qty) AS total_purchase
    //                                 FROM
    //                                     work_order_facture_parts
    //                                 JOIN
    //                                     work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                                 JOIN
    //                                     work_orders ON work_orders.id = work_order_factures.work_order_id
    //                                 WHERE
    //                                     work_order_factures.status != 'cancel'
    //                                     AND work_orders.partman_status = 'done'
    //                                     AND EXTRACT(YEAR FROM work_order_factures.created_at) = EXTRACT(YEAR FROM CURRENT_DATE)
    //                                     AND work_order_facture_parts.part_id = parts.id
    //                                 GROUP BY
    //                                     EXTRACT(MONTH FROM work_order_factures.created_at)
    //                             ) AS combined
    //                             GROUP BY month
    //                             ORDER BY month
    //                         ) AS monthly_data
    //                     ) *
    //                     (SELECT (field_y+field_x)
    //                     FROM table_distribution_normal
    //                     ORDER BY ABS(value - (
    //                         CASE
    //                             WHEN
    //                                 (
    //                                 (SELECT COALESCE(SUM(sales_order_facture_items.qty), 0)
    //                                 FROM sales_order_facture_items
    //                                 JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                                 WHERE sales_order_factures.status != 'cancel'
    //                                 AND sales_order_facture_items.part_id = parts.id) +

    //                                 (SELECT COALESCE(SUM(work_order_facture_parts.qty), 0)
    //                                 FROM work_order_facture_parts
    //                                 JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                                 JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
    //                                 WHERE work_order_factures.status != 'cancel'
    //                                 AND work_orders.partman_status = 'done'
    //                                 AND work_order_facture_parts.part_id = parts.id)
    //                             ) > 0
    //                             THEN 1 - (
    //                                 (SELECT COUNT(*) FROM (
    //                                     SELECT
    //                                         SUM(CASE
    //                                             WHEN inventories.type = 'D' THEN inventories.qty
    //                                             WHEN inventories.type = 'K' THEN -inventories.qty
    //                                             ELSE 0
    //                                         END) OVER (PARTITION BY inventories.part_id ORDER BY inventories.id) as running_balance
    //                                     FROM inventories
    //                                     WHERE inventories.part_id = parts.id
    //                                 ) AS subquery WHERE running_balance = 0) /
    //                                 (
    //                                     (SELECT COALESCE(SUM(sales_order_facture_items.qty), 0)
    //                                 FROM sales_order_facture_items
    //                                 JOIN sales_order_factures ON sales_order_factures.id = sales_order_facture_items.sales_order_facture_id
    //                                 WHERE sales_order_factures.status != 'cancel'
    //                                 AND sales_order_facture_items.part_id = parts.id) +

    //                                     (SELECT COALESCE(SUM(work_order_facture_parts.qty), 0)
    //                                 FROM work_order_facture_parts
    //                                 JOIN work_order_factures ON work_order_factures.id = work_order_facture_parts.work_order_facture_id
    //                                 JOIN work_orders ON work_orders.id = work_order_factures.work_order_id
    //                                 WHERE work_order_factures.status != 'cancel'
    //                                 AND work_orders.partman_status = 'done'
    //                                 AND work_order_facture_parts.part_id = parts.id)
    //                                 )
    //                             )
    //                             ELSE 0
    //                         END)) ASC
    //                         LIMIT 1
    //                     )
    //                 )";

    //         if (($request->has('part_code') && $request->part_code != '') || ($request->has('part_name') && $request->part_name != '')) {
    //             $query = Part::with(['purchaseOrderItems.purchase_order.supplier'])
    //                 ->withSum([
    //                     'purchaseOrderItems as pending_qty_sum' => function ($query) {
    //                         $query->where('status', 'pending');
    //                     }
    //                 ], 'qty')
    //                 ->selectRaw($sql . ' as rop_value')
    //                 ->filter($request)
    //                 ->whereRaw(
    //                     "$sql > 0"
    //                 )

    //                 ->whereRaw("$sql > (
    //                     SELECT (SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END))
    //                     FROM inventories
    //                     WHERE inventories.part_id = parts.id
    //                 )
    //             ")
    //                 ->paginate($perPage);

    //             $query->getCollection()->transform(function ($part) {
    //                 $part->getCalculationsAttribute();
    //                 return $part;
    //             });;
    //         } else {
    //             $query = Cache::remember('parts_paginated_' . $perPage . '_page_' . $request->get('page', 1), now()->addHours(6), function () use ($perPage, $daysPassed, $request, $sql) {

    //                 $query = Part::with(['purchaseOrderItems.purchase_order.supplier'])
    //                     ->withSum([
    //                         'purchaseOrderItems as pending_qty_sum' => function ($query) {
    //                             $query->where('status', 'pending');
    //                         }
    //                     ], 'qty')
    //                     ->selectRaw($sql . ' as rop_value')
    //                     ->filter($request)
    //                     ->whereRaw(
    //                         "$sql > 0"
    //                     )

    //                     ->whereRaw("$sql > (
    //                     SELECT (SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END))
    //                     FROM inventories
    //                     WHERE inventories.part_id = parts.id
    //                 )
    //             ")
    //                     ->paginate($perPage);

    //                 $query->getCollection()->transform(function ($part) {
    //                     $part->getCalculationsAttribute();
    //                     return $part;
    //                 });;

    //                 return $query;
    //             });
    //         }


    //         return successResp("", $query);


    //         // return successResp("", $query);
    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(), 422);
    //     }
    // }

    public function orderPartExport(Request $request)
    {
        try {
            return Excel::download(new OrderPartExport($request), 'Report Order Part ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function unitService(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = WorkOrderService::with(['workOrder' => function ($query) {
                $query->with('branch');
                $query->where(function($q) {
                    $q->where('status', 'close')
                    ->orWhereNotNull('wo_return_number');
                });
            }, 'workOrderAssignment'])
                ->orderBy('work_order_id', 'desc')
                ->filter($request);

            return successResp("", $query->paginate($perPage));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    //export
    public function unitServiceExport(Request $request)
    {
        $vehicle = Vehicle::with('customer')->where('vehicle_number', $request->vehicle_number)->first();
        if (!$vehicle) {
            return errorResp('Vehicle not found', 404);
        }
        try {
            $count = 0;
            $branch = Branch::whereHas('workOrderServices.workOrder', function ($query) use ($vehicle) {
                $query->where('vehicle_id', $vehicle->id);
            })
                ->with(['workOrderServices' => function ($query) use ($vehicle) {
                    $query->whereHas('workOrder', function ($subQuery) use ($vehicle) {
                        $subQuery->where('vehicle_id', $vehicle->id);
                    });
                    $query->with('workOrder')->orderBy('no');
                }])
                ->with(['workOrderPart' => function ($query) use ($vehicle) {
                    $query->whereHas('workOrder', function ($subQuery) use ($vehicle) {
                        $subQuery->where('vehicle_id', $vehicle->id);
                    });
                    $query->with('workOrder')->orderBy('no');
                }])
                ->withSum(['workOrderServices as total_price_sum' => function ($query) use ($vehicle) {
                    $query->whereHas('workOrder', function ($subQuery) use ($vehicle) {
                        $subQuery->where('vehicle_id', $vehicle->id);
                    });
                }], 'service_price')
                ->withSum(['workOrderPart as total_part_price_sum' => function ($query) use ($vehicle) {
                    $query->whereHas('workOrder', function ($subQuery) use ($vehicle) {
                        $subQuery->where('vehicle_id', $vehicle->id);
                    });
                }], 'price')
                ->get();

            foreach ($branch as $key => $value) {
                $count += count($value->toArray()['work_order_services']);
                $count += count($value->toArray()['work_order_part']);
            }


            return Excel::download(new UnitServiceExport($request, $count), 'Report Unit Service ' . date('ymd') . '.xlsx');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    //DAily
    public function daily(Request $request)
    {
        $type = $request->type;
        $date = $request->date;
        $branchId = $request->branch_id;
        $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;

        //Chek Branch
        $branch = Branch::where('id', $branchId)->first();

        if (!$branch) {
            return response()->json(['error' => 'Branch not found'], 404);
        }

        if ($type == 'revenue') {
            //
            $wo = WorkOrderFacturePayment::join("work_order_factures", "work_order_factures.id", "work_order_facture_payments.work_order_facture_id")
                ->join('vehicles', 'vehicles.id', 'work_order_factures.vehicle_id')
                ->join('customers', 'customers.id', 'work_order_factures.customer_id')
                ->selectRaw("
                    work_order_factures.id,
                    'WO' as type,
                    work_order_factures.no as document_code,
                    work_order_factures.note as description,
                    work_order_factures.date as date,
                    CAST(work_order_facture_payments.payment_amount AS INT) as total,
                    work_order_factures.branch_id,
                    customers.name as customer,
                    vehicles.vehicle_number as vehicle_number,
                    work_order_factures.status as status,
                    work_order_facture_payments.wallet_detail as wallet,
                    '{}' as wallet_destination,
                    '-' as type_payment
                ")
                ->whereDate("work_order_factures.date", "=", $date)
                ->where('work_order_factures.branch_id', $branchId)
                ->where('wallet_id', '!=', 0)
                ->whereIn('work_order_factures.status', ['paid', 'partial_payment']);



            // sales_order_facture_payment.wallet_detail as wallet,
            $so = SalesOrderFacturePayment::join("sales_order_factures", "sales_order_factures.id", "sales_order_facture_payment.sales_order_facture_id")
                ->join('customers', 'customers.id', 'sales_order_factures.customer_id')
                ->selectRaw("
                        sales_order_factures.id,
                        'SO' as type,
                        sales_order_factures.no as document_code,
                        sales_order_factures.note as description,
                        sales_order_factures.date as date,
                        CAST(sales_order_facture_payment.payment_amount AS INT) as total,
                        sales_order_factures.branch_id,
                        customers.name as customer,
                        '-' as vehicle_number,
                        sales_order_factures.status as status,
                        sales_order_facture_payment.wallet_detail as wallet,
                        '{}' as wallet_destination,
                        '-' as type_payment
                    ")
                ->whereDate("sales_order_factures.date", "=", $date)
                ->where('sales_order_factures.branch_id', $branchId)
                ->whereIn('sales_order_factures.status', ['paid', 'partial_payment']);

            // customer_deposits.wallet as wallet,
            $cd = CustomerDeposit::join('customers', 'customers.id', 'customer_deposits.customer_id')
                ->selectRaw("
                        customer_deposits.id,
                        'CD' as type,
                        customer_deposits.no as document_code,
                        customer_deposits.note as description,
                        customer_deposits.updated_at,
                        CAST(customer_deposits.amount AS INT) as total,
                        customer_deposits.branch_id,
                        customers.name as customer,
                        '-' as vehicle_number,
                        customer_deposits.status as status,
                        customer_deposits.wallet as wallet,
                        '{}' as wallet_destination,
                        '-' as type_payment
                    ")
                ->whereDate("customer_deposits.updated_at", "=", $date)
                ->where('customer_deposits.branch_id', $branchId)
                ->where('customer_deposits.status', '=', 'approve');

            // wallet_transactions.wallet as wallet,
            $wallet = WalletTransaction::selectRaw("
                wallet_transactions.id,
                'WALLET' as type,
                wallet_transactions.no as document_code,
                wallet_transactions.note as description,
                wallet_transactions.updated_at,
                CAST(wallet_transactions.amount AS INT) as total,
                wallet_transactions.branch_id,
                '-' as customer,
                '-' as vehicle_number,
                wallet_transactions.status as status,
                wallet_transactions.wallet as wallet,
                wallet_transactions.wallet_destination as wallet_destination,
                wallet_transactions.type as type_payment
            ")
                ->where([
                    "status" => 'approve',
                    "wallet_transactions.branch_id" => $branchId
                ])
                ->whereIn('type', ['D', 'T'])
                ->whereDate("updated_at", "=", $date);


            $query = $wo->unionAll($so)->unionAll($cd)->unionAll($wallet)->get();
            // $query = $so->get();

            // $query = $so->get()->merge($wo->get())->merge($cd->get())->merge($wallet->get())->sortBy('document_code')->values();

            // $query = $wallet->get();


        } else if ($type == 'outcome') {

            $wallet = WalletTransaction::selectRaw("
                wallet_transactions.id,
                'WALLET' as type,
                '-' as supplier,
                wallet_transactions.no as document_code,
                wallet_transactions.updated_at as date,
                wallet_transactions.no as facture_no,
                wallet_transactions.note as description,
                CAST(wallet_transactions.amount AS INT) as total,
                wallet_transactions.status as status,
                wallet_transactions.wallet as wallet
            ")->where([
                "status" => "approve"
            ])
                ->whereIn('type', ['K', 'T'])
                ->whereDate("wallet_transactions.updated_at", "=", $date)->where('branch_id', $branchId);


            //
            $outcome = OutcomeFacturePayment::join("outcome_factures", "outcome_factures.id", "outcome_facture_payments.outcome_facture_id")
                ->join('outcomes', 'outcomes.id', 'outcome_factures.outcome_id')
                ->leftjoin('suppliers', 'suppliers.id', 'outcome_factures.supplier_id')
                ->selectRaw("
                outcomes.id,
                'OUTCOME' as type,
                suppliers.name as supplier,
                outcome_factures.no as document_code,
                outcome_factures.date as date,
                outcome_factures.no as facture_no,
                outcomes.note as description,
                CAST(outcome_factures.request_amount AS INT) as total,
                outcomes.status as status,
                outcome_facture_payments.wallet_detail as wallet
            ")->whereDate("outcome_factures.date", "=", $date)
                ->where('outcomes.branch_id', $branchId)
                ->whereIn('outcomes.status', ['paid', 'partial_payment']);


            $po = PurchaseOrderFacturePayment::join("purchase_order_factures", "purchase_order_factures.id", "purchase_order_facture_payments.purchase_order_facture_id")
                ->join('purchase_orders', 'purchase_orders.id', 'purchase_order_factures.purchase_order_id')
                ->leftjoin('suppliers', 'suppliers.id', 'purchase_orders.supplier_id')
                ->selectRaw("
                purchase_orders.id,
                'PO' as type,
                suppliers.name as supplier,
                purchase_order_factures.no as document_code,
                purchase_order_factures.date as date,
                purchase_order_factures.no as facture_no,
                purchase_orders.note as description,
                CAST(purchase_order_facture_payments.payment_amount AS INT) as total,
                purchase_orders.status_payment as status,
                purchase_order_facture_payments.wallet_detail as wallet
            ")
                ->whereDate("purchase_order_factures.date", "=", $date)
                ->where('purchase_order_factures.branch_id', $branchId)
                ->whereIn('purchase_orders.status_payment', ['paid', 'partial_payment']);

            $query = $wallet->unionAll($outcome)->unionAll($po)->get();
            // $query = $outcome->get();

            // $query = $outcome->get()->merge($po->get())->merge($wallet->get())->sortBy('document_code')->values();
        } else if ($type == 'summary') {
            $tanggal = $date;

            $query = Wallet::withSum(['cashFlow as cashFlow_sum' => function ($query) use ($date, $branchId) {
                $query->whereIn('type', ['D', 'T']);
                $query->whereDate('created_at', $date);
                $query->where('branch_id', $branchId);
            }], 'amount')
                ->withSum(['cashFlow as cashFlow_outcome' => function ($query) use ($date, $branchId) {
                    $query->whereIn('type', ['K', 'T']);
                    $query->whereDate('created_at', $date);
                    $query->where('branch_id', $branchId);
                }], 'amount')
                ->where('branch_id', $branchId)
                ->get();

            $query = $query->toArray();


            foreach ($query as $key => $value) {
                $query[$key]['last_saldo'] = Wallet::getLastSaldo($value['id'], $tanggal);
            }
        }

        return successResp("", $query);
    }

    public function dailyExport(Request $request)
    {
        return Excel::download(new DailyExport($request), 'Report Daily ' . date('ymd') . '.xlsx');
    }

    //monthly
    public function monthly(Request $request)
    {
        $year = $request->year;
        $month = $request->month;
        $branchId = $request->branch_id;
        $quarter = getQuarterMonth($month);

        //Chek Branch
        $branch = Branch::where('id', $branchId)->first();

        if (!$branch) {
            return response()->json(['error' => 'Branch not found'], 404);
        }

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
                $query->whereNotIn('name', ['OPL - Ext Work', 'Reimbursements','Employee Loan']);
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

        $specialDiscount = WorkOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('special_discount');

        $voucherDiscount = WorkOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('voucher_discount');

        $serviceDiscount = WorkOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('service_discount');

        $totalSelectedDiscount = $specialDiscount + $voucherDiscount + $serviceDiscount;

        // $totalLabaBersih = $totalProfit - ($totalOutcome);
        $totalLabaBersih = $totalProfit - $totalSelectedDiscount - $totalOutcome;

        // 1. CASHFLOW: Akumulasi balance semua wallet di branch YANG cashflow = true
        $cashflow = Wallet::where('branch_id', $branchId)
            ->where('cashflow', true) // tambahan filter
            ->get()
            ->sum('balance');

        // 2. BUFFER: Rata-rata request_amount outcome_factures (status paid, tahun sebelumnya, relasi ke outcomes purpose_id 5,7,9)
        $lastYear = $year - 1;
        $bufferQuery = OutcomeFacture::where('branch_id', $branchId)
            ->where('status', 'paid')
            ->whereYear('date', $lastYear)
            ->whereHas('outcomes', function($q) {
                $q->whereIn('outcome_purpose_id', [5,7,9]);
            });

        $bufferTotal = $bufferQuery->sum('request_amount');
        $buffer = $bufferTotal / 12;

        // 3. DEBT DUE: 
        $today = Carbon::today()->format('Y-m-d');
        // a. purchase_order_factures
        $poDebt = PurchaseOrderFacture::where('branch_id', $branchId)
            ->where('status', 'waiting_payment')
            ->whereDate('expired_at', '<=', $today)
            ->sum('grand_total');
        // b. outcome_factures
        $outcomeDebt = OutcomeFacture::where('branch_id', $branchId)
            ->where('status', 'waiting_payment')
            ->whereDate('expired_at', '<=', $today)
            ->sum('request_amount');
        $debtDue = $poDebt + $outcomeDebt;

        // 4. Dividend
        $dividend = $cashflow - $buffer - $debtDue;

        $nettProfit = $totalLabaBersih;

        // tampilan dividend 0 jika negatif
        // if ($dividend < 0) {
        //     $dividend_display = 0;
        //     $dividend_percent = 0;
        // } else {
        //     $dividend_display = $dividend;
        //     $dividend_percent = ($nettProfit != 0) ? round(($dividend / $nettProfit) * 100, 2) : 0;
        // }

        $dividend_display = $dividend;
        if ($nettProfit > 0 && $dividend > 0) {
            $dividend_percent = round(($dividend / $nettProfit) * 100, 2);
        } else {
            $dividend_percent = 0;
        }

        $discountWO = WorkOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->withSum('services as discount_service', 'discount')
            ->withSum('parts as discount_part', 'discount')
            ->get()
            ->sum(function ($workOrder) {
                return $workOrder->coupon_discount +
                    $workOrder->special_discount +
                    $workOrder->voucher_discount +
                    $workOrder->discount_service +
                    $workOrder->discount_part;
            });


        $discountSO = SalesOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            // ->withSum('items as discount_part', 'discount')
            ->get()
            ->sum(function ($salesOrder) {
                // return $salesOrder->discount +
                //     $salesOrder->discount_part;
                return $salesOrder->discount;
            });
        $discount = $discountWO + $discountSO;


        $totalPO = PurchaseOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'cancel')
            ->sum('grand_total');


        $totalPOPayment = PurchaseOrderFacturePayment::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->sum('payment_amount');
        $totalPOVoidPayment = CashFlow::whereMonth('created_at', $month)->whereYear('created_at', $year)->where('branch_id', $branchId)
            ->where('type', 'K')
            ->where('reference_module', 'VOID_PO_Payment')
            ->sum('amount');

        //TODO ambah Outcome Payment
        $outcomeFacturePayment = OutcomeFacturePayment::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->whereHas('outcomesFacture.supplier', function ($query) {
                $query->where('code', '!=', 'S01240021');
            })
            ->sum('payment_amount');

        $totalVoidOutcomePayment = CashFlow::whereMonth('created_at', $month)->whereYear('created_at', $year)->where('branch_id', $branchId)
            ->where('type', 'K')
            ->where('reference_module', 'VOID_OC_Payment')
            ->sum('amount');


        $totalPOPayment -= $totalPOVoidPayment;
        $outcomeFacturePayment -= $totalVoidOutcomePayment;

        $totalSupplierPayment = $totalPOPayment + $outcomeFacturePayment;

        $totalInvest = OutcomeFacture::whereHas('outcomes', function ($query) {
            $query->whereHas('outcomePurpose', function ($query) {
                $query->where('name', '=', 'Branch Investment');
            });
        })
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->whereIn('status', ['paid', 'partial_payment'])
            ->sum('request_amount');



        $outcomeNoPayment = OutcomeFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '=', 'waiting_payment')
            ->sum('request_amount');
        $outcomePartialPayment = OutcomeFacture::withSum('payments', 'payment_amount')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '=', 'partial_payment')
            ->get()
            ->sum(function ($outcomeFacture) {
                return $outcomeFacture->grand_total - $outcomeFacture->payments_sum_payment_amount;
            });
        $totalPoFacture = PurchaseOrderFacture::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '=', 'waiting_payment')
            ->sum('grand_total');
        $totalPoFacturePartialPayment = PurchaseOrderFacture::withSum('payments', 'payment_amount')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('branch_id', $branchId)
            ->where('status', '=', 'partial_payment')
            ->get()
            ->sum(function ($purchaseOrderFacture) {
                return $purchaseOrderFacture->grand_total - $purchaseOrderFacture->purchase_order_facture_payments_sum_payment_amount;
            });

        $totalHutang = $totalPoFacture + $outcomeNoPayment + $totalPoFacturePartialPayment + $outcomePartialPayment;
        //ambil dari waiting_payment dan partial_payment sisanya
        // dd($totalPoFacture);

        $partHppLastMonth = 0;
        $woFacturePartLastMonth = WorkOrderFacturePart::whereMonth('created_at', $month - 1)->whereYear('created_at', $year)->whereHas('workOrderFacture', function ($query) use ($branchId) {
            $query->where('branch_id', $branchId);
        })->get();
        foreach ($woFacturePartLastMonth as $item) {
            $partHppLastMonth += $item->part_detail->hpp * $item->qty;
        }
        $soFactureItemLastMonth = SalesOrderFactureItem::whereMonth('created_at', $month - 1)->whereYear('created_at', $year)->whereHas('salesOrderFacture', function ($query) use ($branchId) {
            $query->where('branch_id', $branchId);
        })->get();
        foreach ($soFactureItemLastMonth as $item) {
            $partHppLastMonth += $item->part_detail->hpp * $item->qty;
        }
        $partHppLastMonth = $partHppLastMonth * ($branch->persentase_anggaran / 100); //TODO


        $customerDepositMonth = CustomerDeposit::where('status', 'approve')
            ->where('branch_id', $branchId)
            ->sum('amount');

        $soByDeposit = SalesOrderFacturePayment::whereHas('paymentMethod', function ($query) {
            $query->where('name', 'Deposit');
        })
            // ->whereMonth('created_at', $month)
            // ->whereYear('created_at', $year)
            ->where('branch_id', $branchId)
            ->sum('payment_amount');
        $woByDeposit = WorkOrderFacturePayment::whereHas('paymentMethod', function ($query) {
            $query->where('name', 'Deposit');
        })
            // ->whereMonth('created_at', $month)
            // ->whereYear('created_at', $year)
            ->where('branch_id', $branchId)
            ->sum('payment_amount');
        $saveMoneyUnsed = $customerDepositMonth - ($soByDeposit + $woByDeposit);


        $totalDeposit = $customerDepositMonth + $soByDeposit;

        //TODO
        /**
         *
         * -TOtal Piutang
         *
         */


        //Budget For PO
        $budgetPO = 0;
        $woFacturePart = WorkOrderFacturePart::whereHas('workOrderFacture', function ($query) use ($branchId, $month, $year) {


            if($month == 1){
                $month = 12;
                $year = $year - 1;
            } else{
                $month = $month - 1;
            }

            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->get();

        foreach ($woFacturePart as $item) {
            $budgetPO += $item->part_detail->hpp * $item->qty;
        }
        $soFactureItem = SalesOrderFactureItem::whereHas('so_facture', function ($query) use ($branchId, $month, $year) {
            if($month == 1){
                $month = 12;
                $year = $year - 1;
            } else{
                $month = $month - 1;
            }

            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->get();
        foreach ($soFactureItem as $item) {
            $budgetPO += $item->part_detail->hpp * $item->qty;
        }

        //New Member
        $newCustomer = Customer::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->where('branch_id', $branchId)
            ->where('is_new_customer', 1)
            ->count();
        $targetRevenue = BudgetPrediction::where('branch_id', $branchId)
            ->where('type', 'revenue')
            ->where('quarter', $quarter)
            ->where('year', $year)
            ->first();




        $result = [
            'service_income' => (int)$serviceIncome, // Pendapatan
            'service_hpp' => (int)$serviceHpp,
            'service_profit' => (int)($serviceIncome - $serviceHpp),
            'part_income' => (int)$partIncome,
            'part_hpp' => (int)$partHpp,
            'part_profit' => (int)($partIncome - $partHpp),
            'total_profit' => (int)$totalProfit,
            'total_outcome' => (int)$totalOutcome,
            'laba_bersih' => (int)$totalLabaBersih,
            'dividend' => (int)$dividend_display,
            'dividend_percent' => (int)$dividend_percent,
            'discount' => (int)$discount,
            'total_po' => (int)$totalPO,
            'total_po_payment' => (int)$totalSupplierPayment,
            'total_invest' => (int)$totalInvest,
            'total_hutang' => (int)$totalHutang,
            'save_money_unused' => (int)$saveMoneyUnsed,
            'anggaran' => (int)($budgetPO * 80) / 100,
            'new_customer' => (int)$newCustomer,
            'target_revenue' => $targetRevenue ? (int)$targetRevenue->amount / 3 : 0,
            'so_facture_income' => (int)$soFacturePartIncome
        ];

        return successResp("", $result);
    }

    //monthly export
    public function monthlyExport(Request $request)
    {
        return Excel::download(new MonthlyExport($request), 'Report Monthly ' . date('ymd') . '.xlsx');
    }

    public function anggaran(Request $request) {}

    public function topCustomers(Request $request)
    {
        $branchId = $request->branch_id;
        $month = $request->month ? intval($request->month) : \Carbon\Carbon::now()->month;
        $year = $request->year ? intval($request->year) : \Carbon\Carbon::now()->year;

        // Khusus branch 4 pakai sales_order_factures (status != cancel), selain itu work_order_factures
        $factureTable = ($branchId == 4) ? 'sales_order_factures' : 'work_order_factures';

        // Bulan sebelumnya
        $prevMonth = $month == 1 ? 12 : $month - 1;
        $prevYear = $month == 1 ? $year - 1 : $year;

        $startMonth = \Carbon\Carbon::create($year, $month, 1)->startOfMonth()->format('Y-m-d');
        $endMonth = \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->format('Y-m-d');
        $startPrevMonth = \Carbon\Carbon::create($prevYear, $prevMonth, 1)->startOfMonth()->format('Y-m-d');
        $endPrevMonth = \Carbon\Carbon::create($prevYear, $prevMonth, 1)->endOfMonth()->format('Y-m-d');

        // Query top 20 dulu, biar sorting bisa lebih fleksibel
        // $top = \DB::table('work_order_factures')
        $top = \DB::table($factureTable)
            ->select('customer_id', \DB::raw('count(*) as freq'), \DB::raw('SUM(grand_total) as total'))
            ->where('status', '!=', 'cancel')
            ->whereBetween('date', [$startMonth, $endMonth])
            ->when($branchId, function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->groupBy('customer_id')
            ->orderByDesc('freq')
            ->orderByDesc('total')
            ->limit(20)
            ->get();

        // Ambil semua customer sekaligus (eager loading)
        $customerIds = $top->pluck('customer_id')->toArray();
        $customers = \App\Models\Customer::with('customer_type')
            ->whereIn('id', $customerIds)
            ->get()
            ->keyBy('id');

        $result = [];
        foreach ($top as $row) {
            $cust = $customers->get($row->customer_id);

            // Hitung frekuensi bulan lalu (filter branch)
            $prevFreq = \DB::table('work_order_factures')
                ->where('status', '!=', 'cancel')
                ->where('customer_id', $row->customer_id)
                ->when($branchId, function($q) use ($branchId) {
                    $q->where('branch_id', $branchId);
                })
                ->whereBetween('date', [$startPrevMonth, $endPrevMonth])
                ->count();

            $trend = $row->freq > $prevFreq ? 'up' : ($row->freq < $prevFreq ? 'down' : 'same');

            $result[] = [
                'customer_id' => $row->customer_id,
                'name' => $cust ? $cust->name : '-',
                'customer_type_name' => $cust && $cust->customer_type ? $cust->customer_type->name : '-',
                'freq' => $row->freq,
                'total' => $row->total,
                'prev_freq' => $prevFreq,
                'trend' => $trend,
            ];
        }

        // Sort ulang: jika freq sama, urutkan total terbesar
        $result = collect($result)->sort(function($a, $b) {
            if ($a['freq'] == $b['freq']) {
                return $b['total'] <=> $a['total'];
            }
            return $b['freq'] <=> $a['freq'];
        })->take(10)->values();

        return successResp('OK', $result);
    }

    public function topCustomersByTotal(Request $request)
    {
        $branchId = $request->branch_id;
        $month = $request->month ? intval($request->month) : \Carbon\Carbon::now()->month;
        $year = $request->year ? intval($request->year) : \Carbon\Carbon::now()->year;

        // Khusus branch 4 pakai sales_order_factures (status != cancel), selain itu work_order_factures
        $factureTable = ($branchId == 4) ? 'sales_order_factures' : 'work_order_factures';

        // Bulan sebelumnya
        $prevMonth = $month == 1 ? 12 : $month - 1;
        $prevYear = $month == 1 ? $year - 1 : $year;

        $startMonth = \Carbon\Carbon::create($year, $month, 1)->startOfMonth()->format('Y-m-d');
        $endMonth = \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->format('Y-m-d');
        $startPrevMonth = \Carbon\Carbon::create($prevYear, $prevMonth, 1)->startOfMonth()->format('Y-m-d');
        $endPrevMonth = \Carbon\Carbon::create($prevYear, $prevMonth, 1)->endOfMonth()->format('Y-m-d');

        // Query top 10 customer bulan ini berdasarkan grand_total, filter branch
        // $top = \DB::table('work_order_factures')
        $top = \DB::table($factureTable)
            ->select('customer_id', \DB::raw('SUM(grand_total) as total'))
            ->where('status', '!=', 'cancel')
            ->whereBetween('date', [$startMonth, $endMonth])
            ->when($branchId, function($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            })
            ->groupBy('customer_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Ambil semua customer sekaligus (eager loading)
        $customerIds = $top->pluck('customer_id')->toArray();
        $customers = \App\Models\Customer::with('customer_type')
            ->whereIn('id', $customerIds)
            ->get()
            ->keyBy('id');

        $result = [];
        foreach ($top as $row) {
            $cust = $customers->get($row->customer_id);

            // Hitung total bulan lalu (filter branch)
            $prevTotal = \DB::table('work_order_factures')
                ->where('status', '!=', 'cancel')
                ->where('customer_id', $row->customer_id)
                ->when($branchId, function($q) use ($branchId) {
                    $q->where('branch_id', $branchId);
                })
                ->whereBetween('date', [$startPrevMonth, $endPrevMonth])
                ->sum('grand_total');

            $trend = $row->total > $prevTotal ? 'up' : ($row->total < $prevTotal ? 'down' : 'same');

            $result[] = [
                'customer_id' => $row->customer_id,
                'name' => $cust ? $cust->name : '-',
                'customer_type_name' => $cust && $cust->customer_type ? $cust->customer_type->name : '-',
                'total' => $row->total,
                'prev_total' => $prevTotal,
                'trend' => $trend,
            ];
        }

        return successResp('OK', $result);
    }

    // public function customerReceivablesSummary(Request $request)
    // {
    //     $branchId = auth()->user()->branch_id ?? $request->branch_id;
    //     $customers = \App\Models\Customer::where('branch_id', $branchId)->get();

    //     $result = [];
    //     foreach ($customers as $cust) {
    //         // Hitung total debit customer di branch ini
    //         $total_debit = \App\Models\Customer::getTotalDebit($cust->id, $branchId);
    //         $limit = $cust->limit;

    //         // Cek apakah melebihi limit
    //         $credit_limit_warning = $limit > 0 && $total_debit > $limit;

    //         // Hitung jumlah faktur SO & WO
    //         $facture_count = 0;
    //         $amount = 0;
    //         $type = '';
    //         // SO
    //         $so = \App\Models\SalesOrderFacture::where('customer_id', $cust->id)
    //             ->where('branch_id', $branchId)
    //             ->whereNotIn('status', ['paid', 'cancel'])
    //             ->get();
    //         if ($so->count() > 0) {
    //             $facture_count += $so->count();
    //             $amount += $so->sum('payment_remaining');
    //             $type = 'SO';
    //         }
    //         // WO
    //         $wo = \App\Models\WorkOrderFacture::where('customer_id', $cust->id)
    //             ->where('branch_id', $branchId)
    //             ->whereNotIn('status', ['paid', 'cancel'])
    //             ->get();
    //         if ($wo->count() > 0) {
    //             $facture_count += $wo->count();
    //             $amount += $wo->sum('payment_remaining');
    //             if ($type == '') $type = 'WO';
    //         }

    //         if ($facture_count > 0) {
    //             $result[] = [
    //                 'customer_id' => $cust->id,
    //                 'customer_name' => $cust->name,
    //                 'type' => $type,
    //                 'facture_count' => $facture_count,
    //                 'amount' => $amount,
    //                 'credit_limit_warning' => $credit_limit_warning, // <-- Tambahkan ini
    //             ];
    //         }
    //     }
    //     return successResp('', $result);
    // }

    public function customerReceivablesSummary(Request $request)
    {
        $branchId = auth()->user()->branch_id ?? $request->branch_id;
        $customers = \App\Models\Customer::where('branch_id', $branchId)->get();

        $result = [];
        foreach ($customers as $cust) {
            // Hitung total debit customer di branch ini
            $total_debit = \App\Models\Customer::getTotalDebit($cust->id, $branchId);
            $limit = $cust->limit;

            // Cek apakah melebihi limit
            $credit_limit_warning = $limit > 0 && $total_debit > $limit;

            // SO
            $so = \App\Models\SalesOrderFacture::where('customer_id', $cust->id)
                ->where('branch_id', $branchId)
                ->whereNotIn('status', ['paid', 'cancel'])
                ->get();
            if ($so->count() > 0) {
                $result[] = [
                    'customer_id' => $cust->id,
                    'customer_name' => $cust->name,
                    'type' => 'SO',
                    'facture_count' => $so->count(),
                    'amount' => $so->sum('payment_remaining'),
                    'credit_limit_warning' => $credit_limit_warning,
                ];
            }

            // WO
            $wo = \App\Models\WorkOrderFacture::where('customer_id', $cust->id)
                ->where('branch_id', $branchId)
                ->whereNotIn('status', ['paid', 'cancel'])
                ->get();
            if ($wo->count() > 0) {
                $result[] = [
                    'customer_id' => $cust->id,
                    'customer_name' => $cust->name,
                    'type' => 'WO',
                    'facture_count' => $wo->count(),
                    'amount' => $wo->sum('payment_remaining'),
                    'credit_limit_warning' => $credit_limit_warning,
                ];
            }

            // CONSIGNMENT (CONS)
            $consOrders = \App\Models\SalesOrder::where('customer_id', $cust->id)
                ->where('branch_id', $branchId)
                ->where('consignment', true)
                ->whereNotIn('status', ['paid', 'cancel'])
                ->get();

            $cons_facture_count = 0;
            $cons_amount = 0;

            foreach ($consOrders as $so) {
                // Total grand_total SO konsinyasi
                $grand_total_so = $so->grand_total;

                // Total grand_total faktur yang sudah paid untuk SO ini
                $paid_factures = \App\Models\SalesOrderFacture::where('sales_order_id', $so->id)
                    ->where('status', 'paid')
                    ->sum('grand_total');

                $payment_remaining = $grand_total_so - $paid_factures;

                // Tampilkan hanya jika masih ada piutang
                if ($payment_remaining > 0) {
                    $cons_facture_count++;
                    $cons_amount += $payment_remaining;
                }
            }

            if ($cons_facture_count > 0) {
                $result[] = [
                    'customer_id' => $cust->id,
                    'customer_name' => $cust->name,
                    'type' => 'CONS',
                    'facture_count' => $cons_facture_count,
                    'amount' => $cons_amount,
                    'credit_limit_warning' => $credit_limit_warning,
                ];
            }
        }
        return successResp('', $result);
    }

    // public function unitEntrySummary(Request $request)
    // {
    //     $branchId = auth()->user()->branch_id ?? $request->branch_id;
    //     $today = Carbon::today();
    //     $year = $today->year;
    //     $currentMonth = $today->month;

    //     // Minggu (logic tetap seperti sebelumnya)
    //     $startOfMonth = Carbon::create($year, $currentMonth, 1);
    //     $firstMonday = $startOfMonth->copy()->startOfWeek(Carbon::MONDAY);
    //     if ($firstMonday->month != $startOfMonth->month) {
    //         $firstMonday = $startOfMonth->copy()->modify('next monday');
    //     }
    //     $weeks = [];
    //     $weekStart = $firstMonday->copy();
    //     while ($weekStart->month <= $currentMonth && $weekStart <= $today) {
    //         $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);
    //         if ($weekEnd > $today) $weekEnd = $today->copy();
    //         if ($weekEnd->month > $currentMonth) $weekEnd = $today->copy();
    //         $weeks[] = [$weekStart->copy(), $weekEnd->copy()];
    //         $weekStart = $weekEnd->copy()->addDay();
    //         if ($weekStart->month > $currentMonth || $weekStart > $today) break;
    //     }
    //     $weekCounts = [];
    //     foreach ($weeks as $w) {
    //         $count = \App\Models\WorkOrder::where('branch_id', $branchId)
    //             ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //             ->whereBetween('date', [$w[0]->format('Y-m-d'), $w[1]->format('Y-m-d')])
    //             ->count();
    //         $weekCounts[] = $count;
    //     }
    //     $avgWeek = count($weekCounts) ? round(array_sum($weekCounts) / count($weekCounts)) : 0;

    //     // Hari ini
    //     $todayCount = \App\Models\WorkOrder::where('branch_id', $branchId)
    //         ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //         ->whereDate('date', $today->format('Y-m-d'))
    //         ->count();

    //     // Bulan (logic baru: rata-rata per bulan dari Januari sampai bulan berjalan)
    //     $monthCounts = [];
    //     for ($m = 1; $m <= $currentMonth; $m++) {
    //         $start = Carbon::create($year, $m, 1)->startOfMonth();
    //         $end = ($m == $currentMonth) ? $today : Carbon::create($year, $m, 1)->endOfMonth();
    //         $count = \App\Models\WorkOrder::where('branch_id', $branchId)
    //             ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //             ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
    //             ->count();
    //         $monthCounts[] = $count;
    //     }
    //     $avgMonth = count($monthCounts) ? round(array_sum($monthCounts) / count($monthCounts)) : 0;

    //     // Average Day (tahun berjalan)
    //     $startOfYear = Carbon::create($year, 1, 1);
    //     $totalUnitYear = \App\Models\WorkOrder::where('branch_id', $branchId)
    //         ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //         ->whereBetween('date', [$startOfYear->format('Y-m-d'), $today->format('Y-m-d')])
    //         ->count();
    //     $totalDays = $today->diffInDays($startOfYear) + 1; // Termasuk hari ini
    //     $avgDay = $totalDays ? round($totalUnitYear / $totalDays) : 0;

    //     return successResp('', [
    //         'today' => $todayCount,
    //         'avg_week' => $avgWeek,
    //         'avg_month' => $avgMonth,
    //         'avg_day' => $avgDay, // Ganti avg_year jadi avg_day
    //     ]);
    // }

    // public function unitEntrySummary(Request $request)
    // {
    //     $branchId = auth()->user()->branch_id ?? $request->branch_id;
    //     $today = \Carbon\Carbon::today();
    //     $year = $today->year;
    //     $currentMonth = $today->month;

    //     // Ambil data branch untuk weekly_work_day
    //     $branch = \App\Models\Branch::find($branchId);
    //     $weeklyWorkDay = $branch && $branch->weekly_work_day > 0 ? $branch->weekly_work_day : 7; // default 7 jika null

    //     // Minggu (logic tetap seperti sebelumnya)
    //     $startOfMonth = \Carbon\Carbon::create($year, $currentMonth, 1);
    //     $firstMonday = $startOfMonth->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
    //     if ($firstMonday->month != $startOfMonth->month) {
    //         $firstMonday = $startOfMonth->copy()->modify('next monday');
    //     }
    //     $weeks = [];
    //     $weekStart = $firstMonday->copy();
    //     while ($weekStart->month <= $currentMonth && $weekStart <= $today) {
    //         $weekEnd = $weekStart->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
    //         if ($weekEnd > $today) $weekEnd = $today->copy();
    //         if ($weekEnd->month > $currentMonth) $weekEnd = $today->copy();
    //         $weeks[] = [$weekStart->copy(), $weekEnd->copy()];
    //         $weekStart = $weekEnd->copy()->addDay();
    //         if ($weekStart->month > $currentMonth || $weekStart > $today) break;
    //     }
    //     $weekCounts = [];
    //     foreach ($weeks as $w) {
    //         $count = \App\Models\WorkOrder::where('branch_id', $branchId)
    //             ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //             ->whereBetween('date', [$w[0]->format('Y-m-d'), $w[1]->format('Y-m-d')])
    //             ->count();
    //         $weekCounts[] = $count;
    //     }
    //     $avgWeek = count($weekCounts) ? round(array_sum($weekCounts) / count($weekCounts)) : 0;

    //     // Hari ini
    //     $todayCount = \App\Models\WorkOrder::where('branch_id', $branchId)
    //         ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //         ->whereDate('date', $today->format('Y-m-d'))
    //         ->count();

    //     // Bulan (logic lama: rata-rata per bulan dari Januari sampai bulan berjalan)
    //     $monthCounts = [];
    //     for ($m = 1; $m <= $currentMonth; $m++) {
    //         $start = \Carbon\Carbon::create($year, $m, 1)->startOfMonth();
    //         $end = ($m == $currentMonth) ? $today : \Carbon\Carbon::create($year, $m, 1)->endOfMonth();
    //         $count = \App\Models\WorkOrder::where('branch_id', $branchId)
    //             ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //             ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
    //             ->count();
    //         $monthCounts[] = $count;
    //     }
    //     $avgMonth = count($monthCounts) ? round(array_sum($monthCounts) / count($monthCounts)) : 0;

    //     // --- Average Day (berdasarkan hari kerja) ---
    //     $startOfYear = \Carbon\Carbon::create($year, 1, 1);
    //     $totalUnitYear = \App\Models\WorkOrder::where('branch_id', $branchId)
    //         ->whereNotIn('status', ['pending', 'cancel', 'draft'])
    //         ->whereBetween('date', [$startOfYear->format('Y-m-d'), $today->format('Y-m-d')])
    //         ->count();

    //     // Hitung jumlah minggu berjalan dari awal tahun sampai hari ini
    //     $totalDays = $startOfYear->diffInDays($today) + 1;
    //     $totalWeeks = ceil($totalDays / 7);
    //     $totalWorkDays = $totalWeeks * $weeklyWorkDay;

    //     // Jika hari ini belum hari terakhir minggu, tambahkan sisa hari kerja minggu ini
    //     $sisaHari = $totalDays % 7;
    //     if ($sisaHari > 0) {
    //         // Hitung hari kerja di minggu terakhir (misal weeklyWorkDay=6, Senin-Sabtu)
    //         // Asumsi hari kerja dimulai dari Senin (0=Senin, 6=Minggu)
    //         $startLastWeek = $today->copy()->subDays($sisaHari - 1);
    //         $workDaysThisWeek = 0;
    //         for ($i = 0; $i < $sisaHari; $i++) {
    //             $hariKe = $startLastWeek->copy()->addDays($i)->dayOfWeekIso; // 1=Senin, 7=Minggu
    //             if ($hariKe <= $weeklyWorkDay) $workDaysThisWeek++;
    //         }
    //         // Kurangi default penambahan minggu penuh dengan sisa hari kerja aktual minggu terakhir
    //         $totalWorkDays = ($totalWeeks - 1) * $weeklyWorkDay + $workDaysThisWeek;
    //     }

    //     $avgDay = $totalWorkDays > 0 ? round($totalUnitYear / $totalWorkDays) : 0;

    //     return successResp('', [
    //         'today' => $todayCount,
    //         'avg_week' => $avgWeek,
    //         'avg_month' => $avgMonth,
    //         'avg_day' => $avgDay,
    //     ]);
    // }

    public function unitEntrySummary(Request $request)
    {
        $branchId = auth()->user()->branch_id ?? $request->branch_id;
        $today = \Carbon\Carbon::today();
        $year = $today->year;
        $currentMonth = $today->month;
        $isBranch4 = ($branchId == 4);

        // Query dasar:
        // - Branch 4  = tabel sales_orders (status != cancel)
        // - Branch lain = tabel work_orders (status != pending/cancel/draft)
        $baseQuery = function () use ($branchId, $isBranch4) {
            if ($isBranch4) {
                return \App\Models\SalesOrder::query()
                    ->where('branch_id', $branchId)
                    ->where('status', '!=', 'cancel');
            }
            return \App\Models\WorkOrder::query()
                ->where('branch_id', $branchId)
                ->whereNotIn('status', ['pending', 'cancel', 'draft']);
        };

        // Ambil data branch untuk weekly_work_day
        $branch = \App\Models\Branch::find($branchId);
        $weeklyWorkDay = $branch && $branch->weekly_work_day > 0 ? $branch->weekly_work_day : 7; // default 7 jika null

        // Minggu (logic tetap seperti sebelumnya)
        $startOfMonth = \Carbon\Carbon::create($year, $currentMonth, 1);
        $firstMonday = $startOfMonth->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
        if ($firstMonday->month != $startOfMonth->month) {
            $firstMonday = $startOfMonth->copy()->modify('next monday');
        }
        $weeks = [];
        $weekStart = $firstMonday->copy();
        while ($weekStart->month <= $currentMonth && $weekStart <= $today) {
            $weekEnd = $weekStart->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
            if ($weekEnd > $today) $weekEnd = $today->copy();
            if ($weekEnd->month > $currentMonth) $weekEnd = $today->copy();
            $weeks[] = [$weekStart->copy(), $weekEnd->copy()];
            $weekStart = $weekEnd->copy()->addDay();
            if ($weekStart->month > $currentMonth || $weekStart > $today) break;
        }
        $weekCounts = [];
        foreach ($weeks as $w) {
            $count = $baseQuery()
                ->whereBetween('date', [$w[0]->format('Y-m-d'), $w[1]->format('Y-m-d')])
                ->count();
            $weekCounts[] = $count;
        }
        $avgWeek = count($weekCounts) ? round(array_sum($weekCounts) / count($weekCounts)) : 0;

        // Hari ini
        $todayCount = $baseQuery()
            ->whereDate('date', $today->format('Y-m-d'))
            ->count();

        // Bulan (rata-rata per bulan dari Januari sampai bulan berjalan)
        $monthCounts = [];
        for ($m = 1; $m <= $currentMonth; $m++) {
            $start = \Carbon\Carbon::create($year, $m, 1)->startOfMonth();
            $end = ($m == $currentMonth) ? $today : \Carbon\Carbon::create($year, $m, 1)->endOfMonth();
            $count = $baseQuery()
                ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
                ->count();
            $monthCounts[] = $count;
        }
        $avgMonth = count($monthCounts) ? round(array_sum($monthCounts) / count($monthCounts)) : 0;

        // --- Average Day (berdasarkan hari kerja) ---
        $startOfYear = \Carbon\Carbon::create($year, 1, 1);
        $totalUnitYear = $baseQuery()
            ->whereBetween('date', [$startOfYear->format('Y-m-d'), $today->format('Y-m-d')])
            ->count();

        // Hitung jumlah minggu berjalan dari awal tahun sampai hari ini
        $totalDays = $startOfYear->diffInDays($today) + 1;
        $totalWeeks = ceil($totalDays / 7);
        $totalWorkDays = $totalWeeks * $weeklyWorkDay;

        // Jika hari ini belum hari terakhir minggu, tambahkan sisa hari kerja minggu ini
        $sisaHari = $totalDays % 7;
        if ($sisaHari > 0) {
            // Hitung hari kerja di minggu terakhir (misal weeklyWorkDay=6, Senin-Sabtu)
            // Asumsi hari kerja dimulai dari Senin (0=Senin, 6=Minggu)
            $startLastWeek = $today->copy()->subDays($sisaHari - 1);
            $workDaysThisWeek = 0;
            for ($i = 0; $i < $sisaHari; $i++) {
                $hariKe = $startLastWeek->copy()->addDays($i)->dayOfWeekIso; // 1=Senin, 7=Minggu
                if ($hariKe <= $weeklyWorkDay) $workDaysThisWeek++;
            }
            // Kurangi default penambahan minggu penuh dengan sisa hari kerja aktual minggu terakhir
            $totalWorkDays = ($totalWeeks - 1) * $weeklyWorkDay + $workDaysThisWeek;
        }

        $avgDay = $totalWorkDays > 0 ? round($totalUnitYear / $totalWorkDays) : 0;

        return successResp('', [
            'today' => $todayCount,
            'avg_week' => $avgWeek,
            'avg_month' => $avgMonth,
            'avg_day' => $avgDay,
        ]);
    }
    
    public function customerTypePie(Request $request)
    {
        $type = $request->get('type', 'wo'); // 'wo' or 'so'
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $branchId = $request->get('branch_id'); // TAMBAHKAN INI

        $customerTypes = \App\Models\CustomerType::orderBy('id')->get();
        $result = [];
        $total = 0;

        foreach ($customerTypes as $ct) {
            $result[$ct->id] = [
                'id' => $ct->id,
                'name' => $ct->name,
                'count' => 0,
            ];
        }

        // if ($type == 'wo') {
        //     $factures = \App\Models\WorkOrderFacture::where('status', '!=', 'cancel')
        //         ->whereMonth('date', $month)
        //         ->whereYear('date', $year)
        //         ->with('customer');
        //         ->get();
        // } else {
        //     $factures = \App\Models\SalesOrderFacture::where('status', '!=', 'cancel')
        //         ->whereMonth('date', $month)
        //         ->whereYear('date', $year)
        //         ->with('customer')
        //         ->get();
        // }

        if ($type == 'wo') {
            $query = \App\Models\WorkOrderFacture::where('status', '!=', 'cancel')
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->with('customer');
            if ($branchId) {
                $query->where('branch_id', $branchId); // TAMBAHKAN INI
            }
            $factures = $query->get();
        } else {
            $query = \App\Models\SalesOrderFacture::where('status', '!=', 'cancel')
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->with('customer');
            if ($branchId) {
                $query->where('branch_id', $branchId); // TAMBAHKAN INI
            }
            $factures = $query->get();
        }

        foreach ($factures as $f) {
            if ($f->customer && $f->customer->customer_type_id && isset($result[$f->customer->customer_type_id])) {
                $result[$f->customer->customer_type_id]['count']++;
                $total++;
            }
        }

        // Hitung persentase
        foreach ($result as &$r) {
            $r['percentage'] = $total > 0 ? round(($r['count'] / $total) * 100, 2) : 0;
        }

        return response()->json([
            'data' => array_values($result),
            'total' => $total,
        ]);
    }

    public function brandPie(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $branchId = $request->get('branch_id');

        // Ambil work order sesuai filter
        $query = \App\Models\WorkOrder::query()
            ->whereNotIn('status', ['draft', 'pending', 'cancel'])
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $workOrders = $query->get();

        // Hitung jumlah per brand_id
        $brandCounts = [];
        foreach ($workOrders as $wo) {
            $vehicleDetail = is_array($wo->vehicle_detail) ? $wo->vehicle_detail : json_decode($wo->vehicle_detail, true);
            if (isset($vehicleDetail['brand_id']) && $vehicleDetail['brand_id']) {
                $brandId = $vehicleDetail['brand_id'];
                if (!isset($brandCounts[$brandId])) {
                    $brandCounts[$brandId] = 0;
                }
                $brandCounts[$brandId]++;
            }
        }

        // Ambil nama brand
        $brands = \App\Models\Brand::whereIn('id', array_keys($brandCounts))->get()->keyBy('id');

        $result = [];
        $total = array_sum($brandCounts);

        foreach ($brandCounts as $brandId => $count) {
            if ($count > 0 && isset($brands[$brandId])) {
                $result[] = [
                    'id' => $brandId,
                    'name' => $brands[$brandId]->name,
                    'count' => $count,
                    'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0,
                ];
            }
        }

        // Urutkan dari count terbesar
        usort($result, function($a, $b) {
            return $b['count'] <=> $a['count'];
        });

        return response()->json([
            'data' => $result,
            'total' => $total,
        ]);
    }

    public function brandModelPie(Request $request)
    {
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $branchId = $request->get('branch_id');

        // Ambil work order sesuai filter
        $query = \App\Models\WorkOrder::query()
            ->whereNotIn('status', ['draft', 'pending', 'cancel'])
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $workOrders = $query->get();

        // Hitung jumlah per brand_id dan model_key
        $brandCounts = [];
        $modelCounts = [];

        foreach ($workOrders as $wo) {
            $vehicleDetail = is_array($wo->vehicle_detail) ? $wo->vehicle_detail : json_decode($wo->vehicle_detail, true);
            if (isset($vehicleDetail['brand_id']) && $vehicleDetail['brand_id']) {
                $brandId = $vehicleDetail['brand_id'];
                $brandKey = $brandId;
                // pilih mau yang key atau name untuk model
                // $modelKey = isset($vehicleDetail['model_detail']['key']) ? $vehicleDetail['model_detail']['key'] : null;
                $modelKey = isset($vehicleDetail['type_detail']['name']) ? $vehicleDetail['type_detail']['name'] : null;

                if (!isset($brandCounts[$brandKey])) $brandCounts[$brandKey] = 0;
                $brandCounts[$brandKey]++;

                if ($modelKey) {
                    if (!isset($modelCounts[$brandKey])) $modelCounts[$brandKey] = [];
                    if (!isset($modelCounts[$brandKey][$modelKey])) $modelCounts[$brandKey][$modelKey] = 0;
                    $modelCounts[$brandKey][$modelKey]++;
                }
            }
        }

        // Ambil nama brand
        $brands = \App\Models\Brand::whereIn('id', array_keys($brandCounts))->get()->keyBy('id');

        $result = [];
        $total = array_sum($brandCounts);

        foreach ($brandCounts as $brandId => $count) {
            if ($count > 0 && isset($brands[$brandId])) {
                // Model breakdown
                $models = [];
                $totalBrand = $count;
                if (isset($modelCounts[$brandId])) {
                    foreach ($modelCounts[$brandId] as $key => $modelCount) {
                        $models[] = [
                            'key' => $key,
                            'count' => $modelCount,
                            'percentage' => $totalBrand > 0 ? round(($modelCount / $totalBrand) * 100, 2) : 0,
                        ];
                    }
                    // Urutkan model dari count terbesar
                    usort($models, function($a, $b) {
                        return $b['count'] <=> $a['count'];
                    });
                }
                $result[] = [
                    'id' => $brandId,
                    'name' => $brands[$brandId]->name,
                    'count' => $count,
                    'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0,
                    'models' => $models,
                ];
            }
        }

        // Urutkan brand dari count terbesar
        usort($result, function($a, $b) {
            return $b['count'] <=> $a['count'];
        });

        return response()->json([
            'data' => $result,
            'total' => $total,
        ]);
    }

    public function popularTimes(Request $request)
    {
        $branchId = auth()->user()->branch_id ?? $request->branch_id;
        $mode = $request->mode ?? 'hour'; // hour|day|week

        // Khusus branch 4 ambil dari sales_orders (status != cancel), selain itu work_orders
        if ($branchId == 4) {
            $query = \App\Models\SalesOrder::where('branch_id', $branchId)
                ->where('status', '!=', 'cancel');
        } else {
            $query = \App\Models\WorkOrder::where('branch_id', $branchId)
                ->whereNotIn('status', ['pending', 'cancel', 'draft']);
        }

        $result = [];

        if ($mode === 'heatmap') {
            // 7 hari x 24 jam
            $heatmap = [];
            // Inisialisasi array 7x24
            for ($d = 0; $d < 7; $d++) {
                $heatmap[$d] = array_fill(0, 24, 0);
            }
            $totalWeeks = (clone $query)->selectRaw('EXTRACT(YEAR FROM created_at) as y, EXTRACT(WEEK FROM created_at) as w')
                ->distinct()->get()->count();

            $data = $query->select(
                    DB::raw('EXTRACT(DOW FROM created_at) as day'),
                    DB::raw('EXTRACT(HOUR FROM created_at) as hour'),
                    DB::raw('count(*) as total')
                )
                ->groupBy(DB::raw('EXTRACT(DOW FROM created_at)'), DB::raw('EXTRACT(HOUR FROM created_at)'))
                ->get();

            foreach ($data as $row) {
                $d = intval($row->day);
                $h = intval($row->hour);
                $heatmap[$d][$h] = $totalWeeks > 0 ? round($row->total / $totalWeeks, 2) : 0;
            }
            $result['heatmap'] = $heatmap;
        }

        if ($mode === 'hour') {
            $totalDays = (clone $query)->select(DB::raw('DATE(created_at)'))->distinct()->count();
            $data = $query->select(DB::raw('EXTRACT(HOUR FROM created_at) as hour'), DB::raw('count(*) as total'))
                ->groupBy(DB::raw('EXTRACT(HOUR FROM created_at)'))
                ->orderBy('hour')
                ->get();
            $result = array_fill(0, 24, 0);
            foreach ($data as $row) {
                $result[intval($row->hour)] = $totalDays > 0 ? round($row->total / $totalDays, 2) : 0;
            }
        } elseif ($mode === 'day') {
            $totalWeeks = (clone $query)->selectRaw('EXTRACT(YEAR FROM created_at) as y, EXTRACT(WEEK FROM created_at) as w')
                ->distinct()->get()->count();
            $data = $query->select(DB::raw('EXTRACT(DOW FROM created_at) as day'), DB::raw('count(*) as total'))
                ->groupBy(DB::raw('EXTRACT(DOW FROM created_at)'))
                ->orderBy('day')
                ->get();
            $result = array_fill(0, 7, 0);
            foreach ($data as $row) {
                $result[intval($row->day)] = $totalWeeks > 0 ? round($row->total / $totalWeeks, 2) : 0;
            }
        } elseif ($mode === 'week') {
            // --- REVISI: Akumulasi seluruh data, klasifikasi ke 5 minggu per bulan ---
            $workOrders = $query->select('created_at')->get();
            $weekCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
            $months = [];

            foreach ($workOrders as $wo) {
                $dt = \Carbon\Carbon::parse($wo->created_at);
                $monthKey = $dt->format('Y-m');
                $months[$monthKey] = true;
                // Minggu ke-n dalam bulan (1-5)
                $weekOfMonth = intval(ceil($dt->day / 7));
                $weekOfMonth = min($weekOfMonth, 5); // Maksimal 5 minggu
                $weekCounts[$weekOfMonth]++;
            }
            $totalMonths = count($months);

            // Hitung rata-rata per minggu
            $result = [];
            for ($i = 1; $i <= 5; $i++) {
                $result[$i] = $totalMonths > 0 ? round($weekCounts[$i] / $totalMonths, 2) : 0;
            }
        }

        return response()->json([
            'status' => true,
            'mode' => $mode,
            'data' => $result,
        ]);
    }

    public function customerMap(Request $request)
    {
        $branchId = auth()->user()->branch_id ?? $request->branch_id;

        // Customer aktif di branch tsb yang sudah punya koordinat (latitude & longitude terisi)
        $customers = \App\Models\Customer::select(
                'id',
                'name',
                'phone',
                'address',
                'city_id',
                'province_id',
                'maps',
                'latitude',
                'longitude'
            )
            ->with(['city', 'province'])
            ->where('branch_id', $branchId)
            ->where('status', 'active')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->orderBy('name', 'ASC')
            ->get();

        return successResp('', $customers);
    }

    private function hasFollowUpPermission($action)
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        $menu = \App\Models\Menu::where('link', '/report-follow-up')->first();

        if (!$menu) {
            return false;
        }

        $roleMenu = \App\Models\RoleMenu::where('role_id', $user->role_id)
            ->where('menu_id', $menu->id)
            ->first();

        if (!$roleMenu) {
            return false;
        }

        foreach ($roleMenu->actions as $permission) {
            if (
                isset($permission->name) &&
                $permission->name === $action &&
                isset($permission->is_select) &&
                (int) $permission->is_select === 1
            ) {
                return true;
            }
        }

        return false;
    }

    public function followUp(Request $request)
    {
        try {
            if (!$this->hasFollowUpPermission('read')) {
            return errorResp('Access Forbidden', 403);
        }

        $canReadChecklist = $this->hasFollowUpPermission('read_checkbox');

            $type = $request->type;
            $branchId = $request->branch_id ?? Auth::user()->branch_id;
            $followUpDate = $request->follow_up_date;
            $partId = $request->part_id;
            $noTransactionAfter = isValidReq($request, 'no_transaction_after')
                ? (int) $request->no_transaction_after
                : null;

            if (!$type || !$followUpDate) {
                return successResp("", []);
            }

            // if ($type === 'SO') {
            //     if (!$partId) {
            //         return successResp("", []);
            //     }

            //     $part = Part::find($partId);
            //     if (!$part || !$part->follow_up) {
            //         return successResp("", []);
            //     }

            //     $sourceDate = Carbon::parse($followUpDate)
            //         ->subDays((int) ($part->follow_up_after ?? 0))
            //         ->format('Y-m-d');

            //     $rows = SalesOrderFacture::query()
            //         ->where('branch_id', $branchId)
            //         ->where('status', '!=', 'cancel')
            //         ->whereDate('date', $sourceDate)
            //         ->whereHas('items', function ($q) use ($partId) {
            //             $q->where('part_id', $partId);
            //         })
            //         ->orderBy('no', 'asc')
            //         ->orderBy('date', 'asc')
            //         ->get();

            //     $checklists = FollowUpChecklist::query()
            //         ->where('module_type', 'SO')
            //         ->where('part_id', $partId)
            //         ->whereDate('follow_up_date', $followUpDate)
            //         ->whereIn('module_id', $rows->pluck('id'))
            //         ->get()
            //         ->keyBy('module_id');

            //     // Ambil tanggal transaksi terakhir pelanggan + PART yang dipilih (tabel SO, status != cancel, cabang user)
            //     $customerIds = $rows->pluck('customer_id')->toArray();
            //     $lastTransactionRows = DB::table('sales_order_factures')
            //         ->join('sales_order_facture_items', 'sales_order_facture_items.sales_order_facture_id', '=', 'sales_order_factures.id')
            //         ->select('sales_order_factures.customer_id', DB::raw('MAX(sales_order_factures.date) as last_transaction_date'))
            //         ->where('sales_order_factures.branch_id', $branchId)
            //         ->where('sales_order_factures.status', '!=', 'cancel')
            //         ->where('sales_order_facture_items.part_id', $partId)
            //         ->whereIn('sales_order_factures.customer_id', $customerIds)
            //         ->groupBy('sales_order_factures.customer_id')
            //         ->get();

            //     $lastTransactionDates = [];
            //     foreach ($lastTransactionRows as $tr) {
            //         $lastTransactionDates[$tr->customer_id] = $tr->last_transaction_date;
            //     }

            //     // Hitung Order Cycle per customer (rata-rata selisih hari antar sales order part ini)
            //     $orderCycleRows = DB::table('sales_orders')
            //         ->join('sales_order_items', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
            //         ->select('sales_orders.customer_id', 'sales_orders.date')
            //         ->where('sales_orders.branch_id', $branchId)
            //         ->where('sales_orders.status', '!=', 'waiting_facture')
            //         ->where('sales_orders.status', '!=', 'cancel')
            //         ->where('sales_order_items.part_id', $partId)
            //         ->whereIn('sales_orders.customer_id', $customerIds)
            //         ->orderBy('sales_orders.customer_id')
            //         ->orderByDesc('sales_orders.date')
            //         ->get();

            //     $orderCycleDates = [];
            //     foreach ($orderCycleRows as $oc) {
            //         $orderCycleDates[$oc->customer_id][] = $oc->date;
            //     }

            //     $orderCycles = [];
            //     foreach ($orderCycleDates as $custId => $dates) {
            //         $orderCycles[$custId] = $this->calculateOrderCycle($dates);
            //     }

            //     $result = $rows->map(function ($row) use ($checklists, $canReadChecklist, $lastTransactionDates, $orderCycles) {
            //         $check = $checklists->get($row->id);

            //         $customerDetail = is_array($row->customer_detail)
            //             ? $row->customer_detail
            //             : (json_decode($row->getRawOriginal('customer_detail'), true) ?: []);

            //         return [
            //             'id' => $row->id,
            //             'no' => $row->no,
            //             'date' => $row->date,
            //             'name' => $customerDetail['name'] ?? '-',
            //             'phone' => $customerDetail['phone'] ?? '-',
            //             'last_transaction' => $lastTransactionDates[$row->customer_id] ?? null,
            //             'order_cycle' => $orderCycles[$row->customer_id] ?? null,
            //             'customer_detail' => $customerDetail,
            //             'reference_link' => env('WEB_URL') . '/#/sales-order-facture/view/' . $row->no . '?format=lite',
            //             'checklist_id' => $canReadChecklist && $check ? $check->id : null,
            //             'is_done' => $canReadChecklist && $check ? (bool) $check->is_done : false,
            //             'note' => $canReadChecklist && $check ? ($check->note ?? '') : '',
            //         ];
            //     })->values();

            //     return successResp("", $result);
            // }

            if ($type === 'SO') {
                if ($noTransactionAfter) {
                    // ============================================================
                    // MODE "No Transaction After" (periodo)
                    // sales_order_factures dari X bulan sebelum follow_up_date
                    // sampai follow_up_date, status != cancel, cabang user.
                    // Hanya customer yang 1x transaksi dalam periode.
                    // ============================================================
                    $startDate = Carbon::parse($followUpDate)
                        ->subMonths($noTransactionAfter)
                        ->format('Y-m-d');
                    $endDate = Carbon::parse($followUpDate)->format('Y-m-d');

                    // Ambil customer_id yang hanya ada 1x faktur dalam rentang waktu ini
                    $customerIds = DB::table('sales_order_factures')
                        ->select('customer_id')
                        ->where('branch_id', $branchId)
                        ->where('status', '!=', 'cancel')
                        ->whereBetween('date', [$startDate, $endDate])
                        ->groupBy('customer_id')
                        ->havingRaw('COUNT(*) = 1')
                        ->get()
                        ->pluck('customer_id')
                        ->toArray();

                    $rows = SalesOrderFacture::query()
                        ->where('branch_id', $branchId)
                        ->where('status', '!=', 'cancel')
                        ->whereBetween('date', [$startDate, $endDate])
                        ->whereIn('customer_id', $customerIds)
                        ->orderBy('no', 'asc')
                        ->orderBy('date', 'asc')
                        ->get();

                    // Checklists periode (part_id = null)
                    $checklists = FollowUpChecklist::query()
                        ->where('module_type', 'SO')
                        ->whereNull('part_id')
                        ->whereDate('follow_up_date', $followUpDate)
                        ->whereIn('module_id', $rows->pluck('id'))
                        ->get()
                        ->keyBy('module_id');

                    // Ambil tanggal transaksi terakhir setiap pelanggan (tabel SO, status != cancel, cabang user)
                    $customerIds = $rows->pluck('customer_id')->toArray();
                    $lastTransactionRows = DB::table('sales_order_factures')
                        ->select('customer_id', DB::raw('MAX(date) as last_transaction_date'))
                        ->where('branch_id', $branchId)
                        ->where('status', '!=', 'cancel')
                        ->whereIn('customer_id', $customerIds)
                        ->groupBy('customer_id')
                        ->get();

                    $lastTransactionDates = [];
                    foreach ($lastTransactionRows as $tr) {
                        $lastTransactionDates[$tr->customer_id] = $tr->last_transaction_date;
                    }

                    // Order cycle tanpa part -> tidak bisa dihitung, kolom tampilkan "-"
                    $orderCycles = [];
                } else {
                    // ============================================================
                    // MODE LAMA (Part based) - follow_up_after dari part
                    // ============================================================
                    if (!$partId) {
                        return successResp("", []);
                    }

                    $part = Part::find($partId);
                    if (!$part || !$part->follow_up) {
                        return successResp("", []);
                    }

                    $sourceDate = Carbon::parse($followUpDate)
                        ->subDays((int) ($part->follow_up_after ?? 0))
                        ->format('Y-m-d');

                    $rows = SalesOrderFacture::query()
                        ->where('branch_id', $branchId)
                        ->where('status', '!=', 'cancel')
                        ->whereDate('date', $sourceDate)
                        ->whereHas('items', function ($q) use ($partId) {
                            $q->where('part_id', $partId);
                        })
                        ->orderBy('no', 'asc')
                        ->orderBy('date', 'asc')
                        ->get();

                    $checklists = FollowUpChecklist::query()
                        ->where('module_type', 'SO')
                        ->where('part_id', $partId)
                        ->whereDate('follow_up_date', $followUpDate)
                        ->whereIn('module_id', $rows->pluck('id'))
                        ->get()
                        ->keyBy('module_id');

                    // Ambil tanggal transaksi terakhir pelanggan + PART yang dipilih (tabel SO, status != cancel, cabang user)
                    $customerIds = $rows->pluck('customer_id')->toArray();
                    $lastTransactionRows = DB::table('sales_order_factures')
                        ->join('sales_order_facture_items', 'sales_order_facture_items.sales_order_facture_id', '=', 'sales_order_factures.id')
                        ->select('sales_order_factures.customer_id', DB::raw('MAX(sales_order_factures.date) as last_transaction_date'))
                        ->where('sales_order_factures.branch_id', $branchId)
                        ->where('sales_order_factures.status', '!=', 'cancel')
                        ->where('sales_order_facture_items.part_id', $partId)
                        ->whereIn('sales_order_factures.customer_id', $customerIds)
                        ->groupBy('sales_order_factures.customer_id')
                        ->get();

                    $lastTransactionDates = [];
                    foreach ($lastTransactionRows as $tr) {
                        $lastTransactionDates[$tr->customer_id] = $tr->last_transaction_date;
                    }

                    // Hitung Order Cycle per customer (rata-rata selisih hari antar sales order part ini)
                    $orderCycleRows = DB::table('sales_orders')
                        ->join('sales_order_items', 'sales_order_items.sales_order_id', '=', 'sales_orders.id')
                        ->select('sales_orders.customer_id', 'sales_orders.date')
                        ->where('sales_orders.branch_id', $branchId)
                        ->where('sales_orders.status', '!=', 'waiting_facture')
                        ->where('sales_orders.status', '!=', 'cancel')
                        ->where('sales_order_items.part_id', $partId)
                        ->whereIn('sales_orders.customer_id', $customerIds)
                        ->orderBy('sales_orders.customer_id')
                        ->orderByDesc('sales_orders.date')
                        ->get();

                    $orderCycleDates = [];
                    foreach ($orderCycleRows as $oc) {
                        $orderCycleDates[$oc->customer_id][] = $oc->date;
                    }

                    $orderCycles = [];
                    foreach ($orderCycleDates as $custId => $dates) {
                        $orderCycles[$custId] = $this->calculateOrderCycle($dates);
                    }
                }

                $result = $rows->map(function ($row) use ($checklists, $canReadChecklist, $lastTransactionDates, $orderCycles) {
                    $check = $checklists->get($row->id);

                    $customerDetail = is_array($row->customer_detail)
                        ? $row->customer_detail
                        : (json_decode($row->getRawOriginal('customer_detail'), true) ?: []);

                    return [
                        'id' => $row->id,
                        'no' => $row->no,
                        'date' => $row->date,
                        'name' => $customerDetail['name'] ?? '-',
                        'phone' => $customerDetail['phone'] ?? '-',
                        'last_transaction' => $lastTransactionDates[$row->customer_id] ?? null,
                        'order_cycle' => $orderCycles[$row->customer_id] ?? null,
                        'customer_detail' => $customerDetail,
                        'reference_link' => env('WEB_URL') . '/#/sales-order-facture/view/' . $row->no . '?format=lite',
                        'checklist_id' => $canReadChecklist && $check ? $check->id : null,
                        'is_done' => $canReadChecklist && $check ? (bool) $check->is_done : false,
                        'note' => $canReadChecklist && $check ? ($check->note ?? '') : '',
                    ];
                })->values();

                return successResp("", $result);
            }

            if ($type === 'WO') {
                $sourceDate = Carbon::parse($followUpDate)
                    ->subDays(77) // estimasi 77 hari (3 bulan) untuk follow up WO
                    ->format('Y-m-d');

                $rows = WorkOrderFacture::query()
                    ->where('branch_id', $branchId)
                    ->where('status', '!=', 'cancel')
                    ->whereDate('date', $sourceDate)
                    ->orderBy('no', 'asc')
                    ->orderBy('date', 'asc')
                    ->get();

                $checklists = FollowUpChecklist::query()
                    ->where('module_type', 'WO')
                    ->whereNull('part_id')
                    ->whereDate('follow_up_date', $followUpDate)
                    ->whereIn('module_id', $rows->pluck('id'))
                    ->get()
                    ->keyBy('module_id');

                // Ambil tanggal transaksi terakhir setiap pelanggan (tabel WO, status != cancel, cabang user)
                $customerIds = $rows->pluck('customer_id')->toArray();
                $lastTransactionRows = DB::table('work_order_factures')
                    ->select('customer_id', DB::raw('MAX(date) as last_transaction_date'))
                    ->where('branch_id', $branchId)
                    ->where('status', '!=', 'cancel')
                    ->whereIn('customer_id', $customerIds)
                    ->groupBy('customer_id')
                    ->get();

                $lastTransactionDates = [];
                foreach ($lastTransactionRows as $tr) {
                    $lastTransactionDates[$tr->customer_id] = $tr->last_transaction_date;
                }

                $result = $rows->map(function ($row) use ($checklists, $canReadChecklist, $lastTransactionDates) {
                    $check = $checklists->get($row->id);

                    $workOrderDetail = $row->getRawOriginal('work_order_detail')
                        ? json_decode($row->getRawOriginal('work_order_detail'), true)
                        : [];

                    $customerDetail = isset($workOrderDetail['customer_detail']) && is_array($workOrderDetail['customer_detail'])
                        ? $workOrderDetail['customer_detail']
                        : [];

                    // Ambil vehicle_number dari work_order_detail (nested di vehicle_detail)
                    $vehicleDetail = isset($workOrderDetail['vehicle_detail']) && is_array($workOrderDetail['vehicle_detail'])
                        ? $workOrderDetail['vehicle_detail']
                        : [];
                    $vehicleNumber = $vehicleDetail['vehicle_number']
                        ?? ($workOrderDetail['vehicle_number'] ?? '-');

                    return [
                        'id' => $row->id,
                        'no' => $row->no,
                        'date' => $row->date,
                        'name' => $customerDetail['name'] ?? '-',
                        'phone' => $customerDetail['phone'] ?? '-',
                        'vehicle_number' => $vehicleNumber,
                        'last_transaction' => $lastTransactionDates[$row->customer_id] ?? null,
                        'customer_detail' => $customerDetail,
                        'reference_link' => env('WEB_URL') . '/#/work-order-facture/view/' . $row->no . '?format=lite',
                        'checklist_id' => $canReadChecklist && $check ? $check->id : null,
                        'is_done' => $canReadChecklist && $check ? (bool) $check->is_done : false,
                        'note' => $canReadChecklist && $check ? ($check->note ?? '') : '',
                    ];
                })->values();

                return successResp("", $result);
            }

            return successResp("", []);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function saveFollowUpChecklist(Request $request)
    {
        try {
            if (!$this->hasFollowUpPermission('update_checkbox')) {
                return errorResp('Access Forbidden', 403);
            }

            $validator = Validator::make($request->all(), [
                'module_type' => 'required|in:SO,WO',
                'module_id' => 'required|integer',
                'part_id' => 'nullable|integer',
                'follow_up_date' => 'required|date',
                'customer_detail' => 'nullable',
                'note' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $checklist = FollowUpChecklist::updateOrCreate(
                [
                    'module_type' => $request->module_type,
                    'module_id' => $request->module_id,
                    'part_id' => $request->part_id,
                    'follow_up_date' => $request->follow_up_date,
                ],
                [
                    'customer_detail' => $request->customer_detail,
                    'is_done' => true,
                    'note' => $request->note,
                    'checked_by_id' => Auth::id(),
                ]
            );

            return successResp("Checklist saved", $checklist);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function deleteFollowUpChecklist(Request $request)
    {
        try {
            if (!$this->hasFollowUpPermission('update_checkbox')) {
                return errorResp('Access Forbidden', 403);
            }

            $validator = Validator::make($request->all(), [
                'module_type' => 'required|in:SO,WO',
                'module_id' => 'required|integer',
                'part_id' => 'nullable|integer',
                'follow_up_date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            FollowUpChecklist::query()
                ->where('module_type', $request->module_type)
                ->where('module_id', $request->module_id)
                ->where('part_id', $request->part_id)
                ->whereDate('follow_up_date', $request->follow_up_date)
                ->delete();

            return successResp("Checklist deleted");
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    private function calculateOrderCycle($dates)
    {
        $count = count($dates);
        if ($count < 2) {
            return null; // butuh minimal 2 order agar ada selisih
        }

        $totalDays = 0;
        for ($i = 0; $i < $count - 1; $i++) {
            $totalDays += Carbon::parse($dates[$i])->diffInDays(Carbon::parse($dates[$i + 1]));
        }

        $average = $totalDays / ($count - 1);

        // pembulatan: desimal >= 0.5 naik, < 0.5 turun (sesuai round() PHP)
        return round($average);
    }
}
