<?php

namespace App\Models;

use App\Models\SalesOrderFacture;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Budget extends Model
{
    use HasFactory;

    protected $table = 'budgets';

    protected $fillable = [
        'branch_id',
        'type',
        'amount',
        'quarter',
        'year'
    ];

    protected $appends = [
        "type_display"
    ];

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'key')) {
            $query->where(function ($sub) use ($request) {
                $sub->orWhere("name", "ilike", '%' . $request->key . '%')
                    ->orWhere("bank_name", "ilike", '%' . $request->key . '%')
                    ->orWhere("account_number", "ilike", '%' . $request->key . '%')
                    ->orWhere("account_name", "ilike", '%' . $request->key . '%');
            });
        }

        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }

        if (isValidReq($request, 'type')) {
            $query->where("type", $request->type);
        }
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function getTypeDisplayAttribute()
    {
        $result = '';
        switch ($this->type) {
            case "outcome":
                $result = "Outcome";
                break;
            case "purchase_order":
                $result = "Purchase Order";
                break;
            case "unit":
                $result = "Unit";
                break;
            case "revenue":
                $result = "Revenue";
                break;
            case "service":
                $result = "Service";
                break;
            case "part":
                $result = "Part";
                break;
            case "sales_order":
                $result = "Sales Order";
                break;
            case "nett":
                $result = "Nett";
                break;
        }
        return $result;
    }

    public static function getAnggaranByType($branchId, $type, $year = 2024)
    {

        $allSumBudget = Budget::where('branch_id', $branchId)
            ->where('type', $type)
            ->where('year', '<=', $year)
            ->sum('amount');



        $quarterlyBudgetQuery = Budget::selectRaw("
                quarter,
                SUM(amount) AS total_amount
            ")
            ->where('branch_id', $branchId)
            ->where('type', $type)
            ->where('year', '<=', $year)
            ->groupBy('quarter')
            ->get();



        $percentage = [];
        foreach ($quarterlyBudgetQuery as $quarter) {
            $percentage[] = [
                'quarter' => $quarter->quarter,
                'percentage' => $quarter->total_amount / $allSumBudget * 100
            ];
        }



        $yearlyBudgets = Budget::selectRaw('year, SUM(amount) as total_amount')
            ->where('branch_id', $branchId)
            ->where('type', $type)
            ->where('year', '<=', $year)
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->get();



        $totalY = $yearlyBudgets->sum('total_amount');

        $totalXy = 0;
        $totalX = 0;
        $n = count($yearlyBudgets);
        $x2 = 0;
        foreach ($yearlyBudgets as $index => $value) {
            $indexpangkat2 = $index * $index;

            $x2 += $indexpangkat2;
            $totalX += $index;
            $totalXy += $index * $value->total_amount;
        }


        $denominator = ($n * $x2) - ($totalX * $totalX);

        if ($denominator == 0) {
            $result = 0;
        } else {
            $b = (($totalXy * $n) - ($totalX * $totalY)) / $denominator;
            $a = (($totalY / $n) - (($b * $totalX) / $n));
            $y = ($a + ($b * $n));

            $result = $y;
        }


        $hasil = [];
        foreach ($percentage as $value) {
            $hasil[] = [
                'quarter' => $value['quarter'],
                'value' => $result * $value['percentage'] / 100
            ];
        }

        return $hasil;
    }

    private static function calculateDaysInQuarters($startDate, $endDate)
    {
        $quarters = [
            1 => ['start' => '01-01', 'end' => '03-31'],
            2 => ['start' => '04-01', 'end' => '06-30'],
            3 => ['start' => '07-01', 'end' => '09-30'],
            4 => ['start' => '10-01', 'end' => '12-31'],
        ];

        // Get the year parts of the start and end dates
        $yearStart = date('Y', strtotime($startDate));
        $yearEnd = date('Y', strtotime($endDate));
        $result = [];

        // Iterate through each quarter
        foreach ($quarters as $quarter => $dates) {
            // Determine the start and end timestamps for the quarter
            $quarterStart = strtotime("{$yearStart}-{$dates['start']}");
            $quarterEnd = strtotime("{$yearEnd}-{$dates['end']}");

            // Calculate the period's actual start and end, considering the input dates
            $periodStart = max($quarterStart, strtotime($startDate));
            $periodEnd = min($quarterEnd, strtotime($endDate));

            // Check if the period is valid and calculate the number of days
            if ($periodStart <= $periodEnd) {
                $daysInQuarter = ($periodEnd - $periodStart) / (60 * 60 * 24) + 1;
                $result[$quarter] = $daysInQuarter;
            }
        }

        return $result;
    }


    public static function getAnggaranByQuarterOutcome($branchId, $quarter)
    {
        $quert = $quarter - 1;
        $outcomeFacture = OutcomeFacture::selectRaw('
                EXTRACT(YEAR FROM outcome_factures.date) as year,
                SUM(outcome_factures.request_amount) + COALESCE(SUM(payments.total_payment_amount), 0) as total_amount
            ')
            ->leftJoin(DB::raw('(
                    SELECT outcome_facture_id, SUM(payment_amount) as total_payment_amount
                    FROM outcome_facture_payments
                    GROUP BY outcome_facture_id
                ) as payments'), 'outcome_factures.id', '=', 'payments.outcome_facture_id')
            ->where('outcome_factures.branch_id', $branchId)
            ->where('outcome_factures.date', '>', '2024-10-01')
            ->whereIn('outcome_factures.status', ['paid', 'partial_payment'])
            ->groupBy(DB::raw('EXTRACT(YEAR FROM outcome_factures.date)'))
            ->get();



        $allSumBudget = Budget::where('branch_id', $branchId)
            ->where('type', 'outcome')
            ->sum('amount');

        $outcomeFactureTotalAmount = $outcomeFacture->sum('total_amount');
        $allSumBudget = $allSumBudget + $outcomeFactureTotalAmount;

        $quarterlyBudgetQuery = Budget::selectRaw("
                quarter,
                SUM(amount) AS total_amount
            ")
            ->where('branch_id', $branchId)
            ->where('type', 'outcome')
            ->groupBy('quarter');

        $outcomeFactureQuery = OutcomeFacture::selectRaw('
                EXTRACT(QUARTER FROM outcome_factures.date) as quarter,
                SUM(outcome_factures.request_amount) + COALESCE(SUM(payments.total_payment_amount), 0) as total_amount
            ')
            ->leftJoin(DB::raw('(
                    SELECT outcome_facture_id, SUM(payment_amount) as total_payment_amount
                    FROM outcome_facture_payments
                    GROUP BY outcome_facture_id
                ) as payments'), 'outcome_factures.id', '=', 'payments.outcome_facture_id')
            ->where('outcome_factures.branch_id', $branchId)
            ->where('outcome_factures.date', '>', '2024-10-01')
            ->whereIn('outcome_factures.status', ['paid', 'partial_payment'])
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM outcome_factures.date)'));


        $combinedData = DB::query()
            ->fromSub(function ($query) use ($quarterlyBudgetQuery, $outcomeFactureQuery) {
                $query->selectRaw('quarter, total_amount')
                    ->from(DB::raw("({$quarterlyBudgetQuery->toSql()}) as q1"))
                    ->mergeBindings($quarterlyBudgetQuery->getQuery())
                    ->unionAll(
                        DB::table(DB::raw("({$outcomeFactureQuery->toSql()}) as q2"))
                            ->mergeBindings($outcomeFactureQuery->getQuery())
                    );
            }, 'sub_query')
            ->selectRaw('quarter, SUM(total_amount) as total_amount')
            ->groupBy('quarter')
            ->orderBy('quarter', 'asc')
            ->get();



        $percentage = [];
        foreach ($combinedData as $quarter) {
            $percentage[] = [
                'quarter' => $quarter->quarter,
                'percentage' => $quarter->total_amount / $allSumBudget * 100
            ];
        }



        $yearlyBudgets = Budget::selectRaw('year, SUM(amount) as total_amount')
            ->where('branch_id', $branchId)
            ->where('type', 'outcome')
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->get();



        $totalY = $yearlyBudgets->sum('total_amount');
        $totalXy = 0;
        $totalX = 0;
        $n = count($yearlyBudgets);
        $x2 = 0;
        $indexs = 0;
        foreach ($yearlyBudgets as $index => $value) {
            $indexpangkat2 = $index * $index;
            $indexs = $index;

            $x2 += $indexpangkat2;
            $totalX += $index;
            $totalXy += $index * $value->total_amount;
        }


        $n += count($outcomeFacture);

        foreach ($outcomeFacture as $index => $value) {
            $indexs = $indexs + ($index + 1);
            $indexPangkat2 = $indexs * $indexs;
            $totalX += $indexs;
            $totalY += $value->total_amount;
            $totalXy += $indexs * $value->total_amount;

            $x2 += $indexPangkat2;
        }




        $denominator = ($n * $x2) - ($totalX * $totalX);
        if ($denominator == 0) {
            $result = 0;
        } else {
            $b = (($totalXy * $n) - ($totalX * $totalY)) / $denominator;
            $a = (($totalY / $n) - (($b * $totalX) / $n));
            $y = ($a + ($b * $n));
            $result = ($y * $percentage[$quert]['percentage']) / 100;
        }

        return $result;
    }

    public static function getAnggaranOutcome($branchId, $startDate, $endDate)
    {
        $result = self::calculateDaysInQuarters($startDate, $endDate);


        foreach ($result as $quarter => $days) {
            $result[$quarter] = (self::getAnggaranByQuarterOutcome($branchId, $quarter) / 26 / 3) * $days;
        }

        return array_sum($result);
    }

    public static function getAnggaranByQuarterPo($branchId, $quarter)
    {
        $quert = $quarter - 1;
        $purchaseOrderFacture = PurchaseOrderFacture::selectRaw('
                EXTRACT(YEAR FROM purchase_order_factures.date) as year,
                SUM(purchase_order_factures.grand_total) + COALESCE(SUM(payments.total_payment_amount), 0) as total_amount
            ')
            ->leftJoin(DB::raw('(
                    SELECT purchase_order_facture_id, SUM(payment_amount) as total_payment_amount
                    FROM purchase_order_facture_payments
                    GROUP BY purchase_order_facture_id
                ) as payments'), 'purchase_order_factures.id', '=', 'payments.purchase_order_facture_id')
            ->where('purchase_order_factures.branch_id', $branchId)
            ->where('purchase_order_factures.date', '>', '2024-10-01')
            ->whereIn('purchase_order_factures.status', ['paid', 'partial_payment'])
            ->groupBy(DB::raw('EXTRACT(YEAR FROM purchase_order_factures.date)'))
            ->get();

        $allSumBudget = Budget::where('branch_id', $branchId)
            ->where('type', 'purchase_order')
            ->sum('amount');

        $purchaseOrderFactureTotalAmount = $purchaseOrderFacture->sum('total_amount');
        $allSumBudget = $allSumBudget + $purchaseOrderFactureTotalAmount;

        $quarterlyBudgetQuery = Budget::selectRaw("
                quarter,
                SUM(amount) AS total_amount
            ")
            ->where('branch_id', $branchId)
            ->where('type', 'purchase_order')
            ->groupBy('quarter');

        $purchaseOrderFactureQuery = PurchaseOrderFacture::selectRaw('
                EXTRACT(QUARTER FROM purchase_order_factures.date) as quarter,
                SUM(purchase_order_factures.grand_total) + COALESCE(SUM(payments.total_payment_amount), 0) as total_amount
            ')
            ->leftJoin(DB::raw('(
                    SELECT purchase_order_facture_id, SUM(payment_amount) as total_payment_amount
                    FROM purchase_order_facture_payments
                    GROUP BY purchase_order_facture_id
                ) as payments'), 'purchase_order_factures.id', '=', 'payments.purchase_order_facture_id')
            ->where('purchase_order_factures.branch_id', $branchId)
            ->where('purchase_order_factures.date', '>', '2024-10-01')
            ->whereIn('purchase_order_factures.status', ['paid', 'partial_payment'])
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM purchase_order_factures.date)'));



        $combinedData = DB::query()
            ->fromSub(function ($query) use ($quarterlyBudgetQuery, $purchaseOrderFactureQuery) {
                $query->selectRaw('quarter, total_amount')
                    ->from(DB::raw("({$quarterlyBudgetQuery->toSql()}) as q1"))
                    ->mergeBindings($quarterlyBudgetQuery->getQuery())
                    ->unionAll(
                        DB::table(DB::raw("({$purchaseOrderFactureQuery->toSql()}) as q2"))
                            ->mergeBindings($purchaseOrderFactureQuery->getQuery())
                    );
            }, 'sub_query')
            ->selectRaw('quarter, SUM(total_amount) as total_amount')
            ->groupBy('quarter')
            ->orderBy('quarter', 'asc')
            ->get();

        $percentage = [];
        foreach ($combinedData as $quarter) {
            $percentage[] = [
                'quarter' => $quarter->quarter,
                'percentage' => $quarter->total_amount / $allSumBudget * 100
            ];
        }

        $yearlyBudgets = Budget::selectRaw('year, SUM(amount) as total_amount')
            ->where('branch_id', $branchId)
            ->where('type', 'purchase_order')
            ->groupBy('year')
            ->orderBy('year', 'asc')
            ->get();

        $totalY = $yearlyBudgets->sum('total_amount');
        $totalXy = 0;
        $totalX = 0;
        $n = count($yearlyBudgets);
        $x2 = 0;
        $indexs = 0;
        foreach ($yearlyBudgets as $index => $value) {
            $indexpangkat2 = $index * $index;
            $indexs = $index;

            $x2 += $indexpangkat2;
            $totalX += $index;
            $totalXy += $index * $value->total_amount;
        }

        $n += count($purchaseOrderFacture);

        foreach ($purchaseOrderFacture as $index => $value) {
            $indexs = $indexs + ($index + 1);
            $indexPangkat2 = $indexs * $indexs;
            $totalX += $indexs;
            $totalY += $value->total_amount;
            $totalXy += $indexs * $value->total_amount;

            $x2 += $indexPangkat2;
        }

        $denominator = ($n * $x2) - ($totalX * $totalX);
        if ($denominator == 0) {
            $result = 0;
        } else {
            $b = (($totalXy * $n) - ($totalX * $totalY)) / $denominator;
            $a = (($totalY / $n) - (($b * $totalX) / $n));
            $y = ($a + ($b * $n));

            $result  = ($y * $percentage[$quert]['percentage']) / 100;
        }
        return $result;
    }

    public static function getAnggaranPo($branchId, $startDate, $endDate)
    {
        $result = self::calculateDaysInQuarters($startDate, $endDate);

        foreach ($result as $quarter => $days) {
            $result[$quarter] = (self::getAnggaranByQuarterPo($branchId, $quarter) / 26 / 3) * $days;
        }

        return array_sum($result);
    }


    public static function generateAnggaranPo($branchId, $year)
    {

        $purchaseOrderFactureQuery = PurchaseOrderFacture::selectRaw('
                EXTRACT(QUARTER FROM purchase_order_factures.date) as quarter,
                SUM(purchase_order_factures.grand_total) + COALESCE(SUM(payments.total_payment_amount), 0) as total_amount
            ')
            ->leftJoin(DB::raw('(
                    SELECT purchase_order_facture_id, SUM(payment_amount) as total_payment_amount
                    FROM purchase_order_facture_payments
                    GROUP BY purchase_order_facture_id
                ) as payments'), 'purchase_order_factures.id', '=', 'payments.purchase_order_facture_id')
            ->where('purchase_order_factures.branch_id', $branchId)
            ->whereIn('purchase_order_factures.status', ['paid', 'partial_payment'])
            ->whereYear('purchase_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM purchase_order_factures.date)'))
            ->get();





        foreach ($purchaseOrderFactureQuery as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'purchase_order')
                ->where('year', $year)
                ->where('quarter', $value->quarter)
                ->first();


            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'purchase_order',
                    // 'amount' => $value->total_amount,
                    'amount' => max(0, round($value->total_amount)),
                    'quarter' => $value->quarter,
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' => $value->total_amount
                    'amount' => max(0, round($value->total_amount)),
                ]);
                $budget->save();
            }
        }

        $anggaranSo = self::getAnggaranByType($branchId, 'purchase_order', $year);



        foreach ($anggaranSo as $value) {
            $budget = BudgetPrediction::updateOrCreate(
                [
                    'branch_id' => $branchId,
                    'type' => 'purchase_order',
                    'quarter' => $value['quarter'],
                    'year' => $year + 1
                ],
                [
                    // 'amount' => (int)$value['value']
                    'amount' => max(0, round($value['value']))
                ]
            );
        }

        return true;
    }


    public static function generateAnggaranOutcome($branchId, $year)
    {

        $outcomeFactureQuery = OutcomeFacture::selectRaw('
                EXTRACT(QUARTER FROM outcome_factures.date) as quarter,
                SUM(outcome_factures.request_amount) + COALESCE(SUM(payments.total_payment_amount), 0) as total_amount
            ')
            ->leftJoin(DB::raw('(
                    SELECT outcome_facture_id, SUM(payment_amount) as total_payment_amount
                    FROM outcome_facture_payments
                    GROUP BY outcome_facture_id
                ) as payments'), 'outcome_factures.id', '=', 'payments.outcome_facture_id')
            ->where('outcome_factures.branch_id', $branchId)
            ->whereIn('outcome_factures.status', ['paid', 'partial_payment'])
            ->whereYear('outcome_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM outcome_factures.date)'))
            ->get();





        foreach ($outcomeFactureQuery as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'outcome')
                ->where('year', $year)
                ->where('quarter', $value->quarter)
                ->first();


            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'outcome',
                    // 'amount' => $value->total_amount,
                    'amount' => max(0, round($value->total_amount)),
                    'quarter' => $value->quarter,
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' => $value->total_amount
                    'amount' => max(0, round($value->total_amount)),
                ]);
                $budget->save();
            }
        }

        $anggaranSo = self::getAnggaranByType($branchId, 'outcome', $year);



        foreach ($anggaranSo as $value) {
            $budget = BudgetPrediction::updateOrCreate(
                [
                    'branch_id' => $branchId,
                    'type' => 'outcome',
                    'quarter' => $value['quarter'],
                    'year' => $year + 1
                ],
                [
                    // 'amount' => (int)$value['value']
                    'amount' => max(0, round($value['value']))
                ]
            );
        }

        return true;
    }

    public static function generateAnggaranSo($branchId, $year)
    {

        $purchaseOrderFactureQuery = SalesOrderFacture::selectRaw('
                EXTRACT(QUARTER FROM sales_order_factures.date) as quarter,
                SUM(sales_order_factures.grand_total) + COALESCE(SUM(payments.total_payment_amount), 0) as total_amount
            ')
            ->leftJoin(DB::raw('(
                    SELECT sales_order_facture_id, SUM(payment_amount) as total_payment_amount
                    FROM sales_order_facture_payment
                    GROUP BY sales_order_facture_id
                ) as payments'), 'sales_order_factures.id', '=', 'payments.sales_order_facture_id')
            ->where('sales_order_factures.branch_id', $branchId)
            ->whereIn('sales_order_factures.status', ['paid', 'partial_payment'])
            ->whereYear('sales_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM sales_order_factures.date)'))
            ->get();



        foreach ($purchaseOrderFactureQuery as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'sales_order')
                ->where('year', $year)
                ->where('quarter', $value->quarter)
                ->first();

            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'sales_order',
                    // 'amount' => $value->total_amount,
                    'amount' => max(0, round($value->total_amount)),
                    'quarter' => $value->quarter,
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' => $value->total_amount
                    'amount' => max(0, round($value->total_amount)),
                ]);
                $budget->save();
            }
        }

        $anggaranSo = self::getAnggaranByType($branchId, 'sales_order', $year);



        foreach ($anggaranSo as $value) {
            $budget = BudgetPrediction::updateOrCreate(
                [
                    'branch_id' => $branchId,
                    'type' => 'sales_order',
                    'quarter' => $value['quarter'],
                    'year' => $year + 1
                ],
                [
                    // 'amount' => (int)$value['value']
                    'amount' => max(0, round($value['value'])) // <-- pastikan tidak minus dan bulat
                ]
            );
        }

        return true;
    }


    public static function generateAnggaranUnit($branchId, $year)
    {
        $woService = WorkOrderService::selectRaw('
                EXTRACT(QUARTER FROM work_orders.date) as quarter,
                COUNT(work_order_services.*) as total_amount
            ')
            ->join('work_orders', 'work_orders.id', '=', 'work_order_services.work_order_id')
            ->where('work_orders.branch_id', $branchId)
            ->where('work_orders.status', 'close')
            ->whereYear('work_orders.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_orders.date)'))
            ->get();



        foreach ($woService as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'unit')
                ->where('year', $year)
                ->where('quarter', $value->quarter)
                ->first();

            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'unit',
                    // 'amount' => $value->total_amount,
                    'amount' => max(0, round($value->total_amount)),
                    'quarter' => $value->quarter,
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' =>  $value->total_amount
                    'amount' => max(0, round($value->total_amount)),
                ]);
                $budget->save();
            }
        }

        $anggaranUnit = self::getAnggaranByType($branchId, 'unit', $year);

        foreach ($anggaranUnit as $value) {
            $budget = BudgetPrediction::updateOrCreate(
                [
                    'branch_id' => $branchId,
                    'type' => 'unit',
                    'quarter' => $value['quarter'],
                    'year' => $year + 1
                ],
                [
                    // 'amount' => (int)$value['value']
                    'amount' => max(0, round($value['value']))
                ]
            );
        }

        return true;
    }

    public static function generateAnggaranService($branchId, $year)
    {

        $woFactureService = WorkOrderFactureService::selectRaw('
                EXTRACT(QUARTER FROM work_order_factures.date) as quarter,
                SUM(work_order_facture_services.subtotal) as total_amount
            ')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_services.work_order_facture_id')
            ->where('work_order_factures.branch_id', $branchId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->whereYear('work_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_order_factures.date)'))
            ->get();



        foreach ($woFactureService as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'service')
                ->where('year', $year)
                ->where('quarter', $value->quarter)
                ->first();

            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'service',
                    // 'amount' => $value->total_amount,
                    'amount' => max(0, round($value->total_amount)),
                    'quarter' => $value->quarter,
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' => $value->total_amount
                    'amount' => max(0, round($value->total_amount)),
                ]);
                $budget->save();
            }
        }

        $anggaranService = self::getAnggaranByType($branchId, 'service', $year);

        foreach ($anggaranService as $value) {
            $budget = BudgetPrediction::updateOrCreate(
                [
                    'branch_id' => $branchId,
                    'type' => 'service',
                    'quarter' => $value['quarter'],
                    'year' => $year + 1
                ],
                [
                    // 'amount' => (int)$value['value']
                    'amount' => max(0, round($value['value']))
                ]
            );
        }

        return true;
    }


    public static function generateAnggaranPart($branchId, $year)
    {


        $workOrderFacturePartQuery = WorkOrderFacturePart::selectRaw('
                EXTRACT(QUARTER FROM work_order_factures.date) as quarter,
                SUM(work_order_facture_parts.subtotal) as total_amount
            ')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->where('work_order_factures.branch_id', $branchId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->whereYear('work_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_order_factures.date)'));

        $salesOrderFactureItemQuery = SalesOrderFactureItem::selectRaw('
                EXTRACT(QUARTER FROM sales_order_factures.date) as quarter,
                SUM(sales_order_facture_items.subtotal) as total_amount
            ')
            ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->where('sales_order_factures.branch_id', $branchId)
            ->where('sales_order_factures.status', '!=', 'cancel')
            ->whereYear('sales_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM sales_order_factures.date)'));



        $combinedData = DB::query()
            ->fromSub(function ($query) use ($workOrderFacturePartQuery, $salesOrderFactureItemQuery) {
                $query->selectRaw('quarter, total_amount')
                    ->from(DB::raw("({$workOrderFacturePartQuery->toSql()}) as q1"))
                    ->mergeBindings($workOrderFacturePartQuery->getQuery())
                    ->unionAll(
                        DB::table(DB::raw("({$salesOrderFactureItemQuery->toSql()}) as q2"))
                            ->mergeBindings($salesOrderFactureItemQuery->getQuery())
                    );
            }, 'sub_query')
            ->selectRaw('quarter, SUM(total_amount) as total_amount')
            ->groupBy('quarter')
            ->orderBy('quarter', 'asc')
            ->get();

        foreach ($combinedData as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'part')
                ->where('year', $year)
                ->where('quarter', $value->quarter)
                ->first();

            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'part',
                    // 'amount' => $value->total_amount,
                    'amount' => max(0, round($value->total_amount)),
                    'quarter' => $value->quarter,
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' => $value->total_amount
                    'amount' => max(0, round($value->total_amount)),
                ]);
                $budget->save();
            }
        }

        $anggaranPart = self::getAnggaranByType($branchId, 'part', $year);

        foreach ($anggaranPart as $value) {
            $budget = BudgetPrediction::updateOrCreate(
                [
                    'branch_id' => $branchId,
                    'type' => 'part',
                    'quarter' => $value['quarter'],
                    'year' => $year + 1
                ],
                [
                    // 'amount' => (int)$value['value']
                    'amount' => max(0, round($value['value']))
                ]
            );
        }

        return true;
    }

    public static function generateAnggaranNett($branchId, $year)
    {


        $serviceIncome = WorkOrderFactureService::selectRaw(
            'EXTRACT(QUARTER FROM work_order_factures.date) as quarter,
            SUM(work_order_facture_services.subtotal) as total_amount'
        )
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_services.work_order_facture_id')
            ->where('work_order_factures.branch_id', $branchId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->whereYear('work_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_order_factures.date)'))
            ->get();


        $serviceHpp = OutcomeFacture::selectRaw(
            'EXTRACT(QUARTER FROM outcomes.date) as quarter,
            SUM(outcome_factures.request_amount) as total_amount'
        )
            ->join('outcomes', 'outcomes.id', '=', 'outcome_factures.outcome_id')
            ->whereHas('outcomes', function ($query) {
                $query->whereHas('outcomePurpose', function ($query) {
                    $query->whereIn('name', ['OPL - Ext Work', 'Reimbursements']);
                });
            })
            ->where('outcomes.branch_id', $branchId)
            ->where('outcomes.status', '!=', 'cancel')
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM outcomes.date)'))
            ->get();

        foreach ($serviceIncome as $key1 => $item1) {
            foreach ($serviceHpp as $item2) {
                if ($item1['quarter'] == $item2['quarter']) {
                    $item1['total_amount'] = $item1['total_amount'] - $item2['total_amount'];
                    break;
                }
            }
        }


        $woFacturePartIncome = WorkOrderFacturePart::selectRaw(
            'EXTRACT(QUARTER FROM work_order_factures.date) as quarter,
            SUM(work_order_facture_parts.subtotal) as total_amount'
        )
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->where('work_order_factures.branch_id', $branchId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->whereYear('work_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_order_factures.date)'))
            ->get();


        $soFacturePartIncome = SalesOrderFactureItem::selectRaw(
            'EXTRACT(QUARTER FROM sales_order_factures.date) as quarter,
            SUM(sales_order_facture_items.subtotal) as total_amount'
        )
            ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->where('sales_order_factures.branch_id', $branchId)
            ->where('sales_order_factures.status', '!=', 'cancel')
            ->whereYear('sales_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM sales_order_factures.date)'))
            ->get();

        foreach ($woFacturePartIncome as $key1 => $item1) {
            foreach ($soFacturePartIncome as $item2) {
                if ($item1['quarter'] == $item2['quarter']) {
                    $item1['total_amount'] = $item1['total_amount'] + $item2['total_amount'];
                    break;
                }
            }
        }

        $woFacturePart = WorkOrderFacturePart::selectRaw(
            'EXTRACT(QUARTER FROM work_order_factures.date) as quarter,
            SUM(parts.hpp * work_order_facture_parts.qty) as total_amount'
        )
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->join('parts', 'parts.id', '=', 'work_order_facture_parts.part_id')
            ->where('work_order_factures.branch_id', $branchId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->whereYear('work_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_order_factures.date)'))
            ->get();

        $soFactureItem = SalesOrderFactureItem::selectRaw(
            'EXTRACT(QUARTER FROM sales_order_factures.date) as quarter,
            SUM(parts.hpp * sales_order_facture_items.qty) as total_amount'
        )
            ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->join('parts', 'parts.id', '=', 'sales_order_facture_items.part_id')
            ->where('sales_order_factures.branch_id', $branchId)
            ->where('sales_order_factures.status', '!=', 'cancel')
            ->whereYear('sales_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM sales_order_factures.date)'))
            ->get();

        foreach ($woFacturePart as $key1 => $item1) {
            foreach ($soFactureItem as $item2) {
                if ($item1['quarter'] == $item2['quarter']) {
                    $item1['total_amount'] = $item1['total_amount'] + $item2['total_amount'];
                    break;
                }
            }
        }

        foreach ($woFacturePartIncome as $key1 => $item1) {
            foreach ($woFacturePart as $item2) {
                if ($item1['quarter'] == $item2['quarter']) {
                    $item1['total_amount'] = $item1['total_amount'] - $item2['total_amount'];
                    break;
                }
            }
        }


        foreach ($serviceIncome as $key1 => $item1) {
            foreach ($woFacturePartIncome as $item2) {
                if ($item1['quarter'] == $item2['quarter']) {
                    $item1['total_amount'] = $item1['total_amount'] + $item2['total_amount'];
                    break;
                }
            }
        }

        $totalProfit = $serviceIncome;


        $totalOutcome = OutcomeFacture::selectRaw(
            'EXTRACT(QUARTER FROM outcomes.date) as quarter,
            SUM(outcome_factures.request_amount) as total_amount'
        )
            ->join('outcomes', 'outcomes.id', '=', 'outcome_factures.outcome_id')
            // ->whereHas('outcomes', function ($query) {
            //     $query->whereHas('outcomePurpose', function ($query) {
            //         $query->whereNotIn('name', ['OPL - Ext Work', 'Reimbursements']);
            //     });
            // })
            ->whereNotIn('outcomes.outcome_purpose_id', [12, 13, 20])
            ->where('outcomes.branch_id', $branchId)
            ->where('outcomes.status', '!=', 'cancel')
            ->whereYear('outcomes.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM outcomes.date)'))
            ->get();

        // $totalWalletOut = WalletTransaction::selectRaw(
        //     'EXTRACT(QUARTER FROM date) as quarter,
        //         SUM(amount) as total_amount'
        // )
        //     ->where('type', 'K')
        //     ->where('status', 'approve')
        //     ->whereYear('date', $year)
        //     ->groupBy(DB::raw('EXTRACT(QUARTER FROM date)'))
        //     ->get();

        $totalLabaBersih = [];
        // Iterasi melalui $totalProfit untuk menghitung $totalLabaBersih
        foreach ($totalProfit as $keyProfit => $profit) {
            // $quarter = $profit['quarter'];
            $quarter = $profit->quarter;
            $totalOutcomeAmount = 0;
            // $totalWalletOutAmount = 0;

            // Cari matching quarter di $totalOutcome
            foreach ($totalOutcome as $outcome) {
                // if ($outcome['quarter'] == $quarter) {
                //     $totalOutcomeAmount = $outcome['total_amount'];
                //     break;
                // }
                if ($outcome->quarter == $quarter) { // <-- akses objek
                    $totalOutcomeAmount = $outcome->total_amount;
                    break;
                }
            }

            // Cari matching quarter di $totalWalletOut
            // foreach ($totalWalletOut as $walletOut) {
            //     if ($walletOut['quarter'] == $quarter) {
            //         $totalWalletOutAmount = $walletOut['total_amount'];
            //         break;
            //     }
            // }

            // Hitung totalLabaBersih untuk kuarter tersebut
            $totalLabaBersih[$keyProfit] = [
                "quarter" => $quarter,
                // "total_amount" => $profit['total_amount'] - $totalOutcomeAmount
                "total_amount" => $profit->total_amount - $totalOutcomeAmount
            ];
        }





        foreach ($totalLabaBersih as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'nett')
                ->where('year', $year)
                ->where('quarter', $value['quarter'])
                ->first();

            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'nett',
                    // 'amount' => $value['total_amount'],
                    'amount' => max(0, round($value['total_amount'])),
                    'quarter' => $value['quarter'],
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' => $value['total_amount']
                    'amount' => max(0, round($value['total_amount'])),
                ]);
                $budget->save();
            }
        }


        $anggaranNett = self::getAnggaranByType($branchId, 'nett', $year);
        try {
            foreach ($anggaranNett as $value) {
                $budget = BudgetPrediction::updateOrCreate(
                    [
                        'branch_id' => $branchId,
                        'type' => 'nett',
                        'quarter' => $value['quarter'],
                        'year' => $year + 1
                    ],
                    [
                        // 'amount' => (int)$value['value']
                        'amount' => max(0, round($value['value']))
                    ]
                );
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public static function generateAnggaranRevenue($branchId, $year)
    {


        $workOrderFacturePartQuery = WorkOrderFacturePart::selectRaw('
                EXTRACT(QUARTER FROM work_order_factures.date) as quarter,
                SUM(work_order_facture_parts.subtotal) as total_amount
            ')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_parts.work_order_facture_id')
            ->where('work_order_factures.branch_id', $branchId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->whereYear('work_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_order_factures.date)'));

        $salesOrderFactureItemQuery = SalesOrderFactureItem::selectRaw('
                EXTRACT(QUARTER FROM sales_order_factures.date) as quarter,
                SUM(sales_order_facture_items.subtotal) as total_amount
            ')
            ->join('sales_order_factures', 'sales_order_factures.id', '=', 'sales_order_facture_items.sales_order_facture_id')
            ->where('sales_order_factures.branch_id', $branchId)
            ->where('sales_order_factures.status', '!=', 'cancel')
            ->whereYear('sales_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM sales_order_factures.date)'));

        $workOrderFactureServiceQuery = WorkOrderFactureService::selectRaw('
                EXTRACT(QUARTER FROM work_order_factures.date) as quarter,
                SUM(work_order_facture_services.subtotal) as total_amount
            ')
            ->join('work_order_factures', 'work_order_factures.id', '=', 'work_order_facture_services.work_order_facture_id')
            ->where('work_order_factures.branch_id', $branchId)
            ->where('work_order_factures.status', '!=', 'cancel')
            ->whereYear('work_order_factures.date', $year)
            ->groupBy(DB::raw('EXTRACT(QUARTER FROM work_order_factures.date)'));



        $combinedData = DB::query()
            ->fromSub(function ($query) use ($workOrderFacturePartQuery, $salesOrderFactureItemQuery, $workOrderFactureServiceQuery) {
                $query->selectRaw('quarter, total_amount')
                    ->from(DB::raw("({$workOrderFacturePartQuery->toSql()}) as q1"))
                    ->mergeBindings($workOrderFacturePartQuery->getQuery())
                    ->unionAll(
                        DB::table(DB::raw("({$salesOrderFactureItemQuery->toSql()}) as q2"))
                            ->mergeBindings($workOrderFacturePartQuery->getQuery())
                    )
                    ->unionAll(
                        DB::table(DB::raw("({$salesOrderFactureItemQuery->toSql()}) as q3"))
                            ->mergeBindings($salesOrderFactureItemQuery->getQuery())
                    )->unionAll(
                        DB::table(DB::raw("({$workOrderFactureServiceQuery->toSql()}) as q4"))
                            ->mergeBindings($workOrderFactureServiceQuery->getQuery())
                    );
            }, 'sub_query')
            ->selectRaw('quarter, SUM(total_amount) as total_amount')
            ->groupBy('quarter')
            ->orderBy('quarter', 'asc')
            ->get();

        foreach ($combinedData as $value) {
            $budget = Budget::where('branch_id', $branchId)
                ->where('type', 'revenue')
                ->where('year', $year)
                ->where('quarter', $value->quarter)
                ->first();

            if (!$budget) {
                Budget::create([
                    'branch_id' => $branchId,
                    'type' => 'revenue',
                    // 'amount' => $value->total_amount,
                    'amount' => max(0, round($value->total_amount)),
                    'quarter' => $value->quarter,
                    'year' => $year
                ]);
            } else {
                $budget->update([
                    // 'amount' => $value->total_amount
                    'amount' => max(0, round($value->total_amount)),
                ]);
                $budget->save();
            }
        }

        $anggaranRevenue = self::getAnggaranByType($branchId, 'revenue', $year);

        foreach ($anggaranRevenue as $value) {
            $budget = BudgetPrediction::updateOrCreate(
                [
                    'branch_id' => $branchId,
                    'type' => 'revenue',
                    'quarter' => $value['quarter'],
                    'year' => $year + 1
                ],
                [
                    // 'amount' => (int)$value['value']
                    'amount' => max(0, round($value['value']))
                ]
            );
        }

        return true;
    }
}
