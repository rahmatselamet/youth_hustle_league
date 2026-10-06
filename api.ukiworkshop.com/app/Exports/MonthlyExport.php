<?php

namespace App\Exports;

use App\Models\Part;
use App\Models\Branch;
use App\Models\Wallet;
use App\Models\Outcome;
use App\Models\Vehicle;
use App\Models\CashFlow;
use App\Models\Customer;
use App\Models\PurchaseOrder;
use App\Models\OutcomeFacture;
use App\Models\CustomerDeposit;
use App\Models\BudgetPrediction;
use App\Models\WorkOrderFacture;
use App\Models\WorkOrderService;
use App\Models\SalesOrderFacture;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use App\Models\PurchaseOrderFacture;
use App\Models\WorkOrderFacturePart;
use App\Models\OutcomeFacturePayment;
use App\Models\SalesOrderFactureItem;

use App\Models\WorkOrderFacturePayment;
use App\Models\WorkOrderFactureService;
use App\Models\SalesOrderFacturePayment;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use App\Models\PurchaseOrderFacturePayment;

class MonthlyExport implements FromView, WithEvents
{
    public function __construct($request)
    {
        $this->request = $request;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $styleArr = [
                    'font' => [
                        'bold' => true,
                        'color' => ['argb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'color' => ['argb' => 'FF808080'],
                    ],
                ];

                $event->sheet->getDelegate()->getStyle('A1:B1')->applyFromArray($styleArr);
                $event->sheet->getDelegate()->getStyle('A6:B6')->applyFromArray($styleArr);
                $event->sheet->getDelegate()->getStyle('A11:B11')->applyFromArray($styleArr);
                $event->sheet->getDelegate()->getStyle('A17:B17')->applyFromArray($styleArr);
                $event->sheet->getDelegate()->getColumnDimension('A')->setAutoSize(true);
                $event->sheet->getDelegate()->getColumnDimension('B')->setAutoSize(true);
            },
        ];
    }


    public function view(): View
    {
        $year = $this->request->year;
        $month = $this->request->month;
        $branchId = $this->request->branch_id;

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



        $totalLabaBersih = $totalProfit - ($totalOutcome);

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

        $totalPOPayment = PurchaseOrderFacturePayment::whereMonth('date', $month)->whereYear('date', $year)->where('branch_id', $branchId)->sum('payment_amount');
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
        })->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->where('branch_id', $branchId)
            ->sum('payment_amount');
        $woByDeposit = WorkOrderFacturePayment::whereHas('paymentMethod', function ($query) {
            $query->where('name', 'Deposit');
        })->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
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
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month - 1);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->get();

        foreach ($woFacturePart as $item) {
            $budgetPO += $item->part_detail->hpp * $item->qty;
        }
        $soFactureItem = SalesOrderFactureItem::whereHas('so_facture', function ($query) use ($branchId, $month, $year) {
            $query->where('branch_id', $branchId);
            $query->whereMonth('date', $month - 1);
            $query->whereYear('date', $year);
            $query->where('status', '!=', 'cancel');
        })->get();
        foreach ($soFactureItem as $item) {
            $budgetPO += $item->part_detail->hpp * $item->qty;
        }

        //New Member
        $newCustomer = Customer::whereMonth('created_at', $month)->whereYear('created_at', $year)->where('branch_id', $branchId)->where('is_new_customer', 1)->count();

        $quarter = getQuarterMonth($month);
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
            'discount' => (int)$discount,
            'total_po' => (int)$totalPO,
            'total_po_payment' => (int)$totalSupplierPayment,
            'total_invest' => (int)$totalInvest,
            'total_hutang' => (int)$totalHutang,
            'save_money_unused' => (int)$saveMoneyUnsed,
            'anggaran' => (int)($budgetPO * 80) / 100,
            'new_customer' => (int)$newCustomer,
            'target_revenue' => (int)$targetRevenue->amount / 3,
            'so_facture_part_income' => (int)$soFacturePartIncome
        ];

        return view('export.monthly', $result);
    }
}
