<?php

namespace App\Exports;

use App\Models\Part;
use App\Models\Wallet;
use App\Models\Outcome;
use App\Models\Vehicle;
use App\Models\CashFlow;
use App\Models\PurchaseOrder;
use App\Models\OutcomeFacture;
use App\Models\CustomerDeposit;
use App\Models\WorkOrderService;
use App\Models\WalletTransaction;
use Illuminate\Contracts\View\View;
use App\Models\PurchaseOrderFacture;
use App\Models\OutcomeFacturePayment;
use App\Models\WorkOrderFacturePayment;
use App\Models\SalesOrderFacturePayment;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use App\Models\PurchaseOrderFacturePayment;

class DailyExport implements FromView, WithEvents
{
    public function __construct($request)
    {
        $this->request = $request;
    }
    public $countRevenue = 0;
    public $countOutcome = 0;
    public $countSummary = 0;
    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A1:B3')->getFont()->setSize(15);
                $event->sheet->getDelegate()->getStyle('A1:B3')->getFont()->setBold(true);

                foreach (['A', 'B', 'D'] as $columnID) {
                    $event->sheet->getDelegate()->getColumnDimension($columnID)->setAutoSize(true);
                }

                // $event->sheet->getDelegate()->getStyle('A4:L8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A4","B4","C4","D4"];
                foreach($heading_cell as $cell){
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                    $event->sheet->getDelegate()->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                }

                $rowOutcome = $this->countRevenue+7;
                $rowOutcomeMin = $rowOutcome-1;

                $event->sheet->getDelegate()->getStyle('A'.$rowOutcomeMin)->getFont()->setSize(15);
                $event->sheet->getDelegate()->getStyle('A'.$rowOutcomeMin)->getFont()->setBold(true);

                $heading_cellOutcome = ["A".$rowOutcome,"B".$rowOutcome,"C".$rowOutcome,"D".$rowOutcome];
                foreach($heading_cellOutcome as $cell){
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                    $event->sheet->getDelegate()->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                }

                $rowSummary = $this->countRevenue+$this->countOutcome+10;
                $rowSummaryMin = $rowSummary-1;

                $event->sheet->getDelegate()->getStyle('A'.$rowSummaryMin)->getFont()->setSize(15);
                $event->sheet->getDelegate()->getStyle('A'.$rowSummaryMin)->getFont()->setBold(true);

                $heading_cellSummary = ["A".$rowSummary,"B".$rowSummary,"C".$rowSummary,"D".$rowSummary,"E".$rowSummary];
                foreach($heading_cellSummary as $cell){
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                    $event->sheet->getDelegate()->getStyle($cell)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                }

                foreach(array("A","B","C","D") as $cell){
                    for($i = 5; $i < $this->countRevenue+5; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(12);
                    }

                    for($i = $this->countRevenue+8; $i < $this->countRevenue+$this->countOutcome+8; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(12);
                    }

                    for($i = $this->countRevenue+$this->countOutcome+11; $i < $this->countRevenue+$this->countOutcome+$this->countSummary+11; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(12);
                    }

                    for($i = $this->countRevenue+$this->countOutcome+14; $i < $this->countRevenue+$this->countOutcome+$this->countSummary+11+7; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(12);
                    }

                }

                foreach(array("E") as $cell){

                    for($i = $this->countRevenue+$this->countOutcome+11; $i < $this->countRevenue+$this->countOutcome+$this->countSummary+11; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(12);
                    }

                }
            },


        ];
    }

    public function revenue(){
        $date = $this->request->date;
        $branchId = $this->request->branch_id;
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
        $this->countRevenue += $query->count();
        return $query;
    }

    public function outcome(){
        $date = $this->request->date;
        $branchId = $this->request->branch_id;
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
                CAST(purchase_order_factures.grand_total AS INT) as total,
                purchase_orders.status_payment as status,
                purchase_order_facture_payments.wallet_detail as wallet
            ")
                ->whereDate("purchase_order_factures.date", "=", $date)
                ->where('purchase_order_factures.branch_id', $branchId)
                ->whereIn('purchase_orders.status_payment', ['paid', 'partial_payment']);

        $query = $wallet->unionAll($outcome)->unionAll($po)->get();

        $this->countOutcome += $query->count();

        return $query;
    }

    public function summary(){
        $date = $this->request->date;
        $branchId = $this->request->branch_id;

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
            $this->countSummary += $query->count();

        $query = $query->toArray();


        foreach ($query as $key => $value) {
            $query[$key]['last_saldo'] = Wallet::getLastSaldo($value['id'], $date);
        }



        return $query;
    }

    public function addedSummary(){
        $date = $this->request->date;
        $branchId = $this->request->branch_id;
        $outcomeCash = 0;
        $outcomeCashless = 0;
        $revenueCash = 0;
        $revenueCashless = 0;
        $walletTransaction = 0;

        $outcomeFacturePayCash = OutcomeFacturePayment::whereHas('wallet',function($query) use ($date,$branchId){
                                    $query->where('type','cash');
                                })->whereHas('outcomesFacture',function($query) use ($date,$branchId){
                                    $query->whereDate('date',$date);
                                    $query->where('branch_id',$branchId);
                                })
                                ->sum('payment_amount');
        $outcomeFacturePayCashless = OutcomeFacturePayment::whereHas('wallet',function($query) use ($date,$branchId){
                                    $query->where('type','=','cashless');
                                })->whereHas('outcomesFacture',function($query) use ($date,$branchId){
                                    $query->whereDate('date',$date);
                                    $query->where('branch_id',$branchId);
                                })
                                ->sum('payment_amount');

        $outcomeCash += $outcomeFacturePayCash;
        $outcomeCashless += $outcomeFacturePayCashless;

        $cashFlowCash = CashFlow::whereHas('wallet',function($query){
            $query->where('type','cash');
        })->whereDate('created_at',$date)->where('branch_id',$branchId)->sum('amount');
        $cashFlowCashless = CashFlow::whereHas('wallet',function($query) use ($date,$branchId){
            $query->where('type','cashless');
        })->whereDate('created_at',$date)->where('branch_id',$branchId)->sum('amount');

        $outcomeCash += $cashFlowCash;
        $outcomeCashless += $cashFlowCashless;

        $wo = WorkOrderFacturePayment::whereHas('wallet',function($query){
            $query->where('type','cash');
        })->whereHas('work_order_facture',function($query) use ($date,$branchId){
            $query->whereDate('date',$date);
            $query->where('branch_id',$branchId);
        })->sum('payment_amount');

        $so = SalesOrderFacturePayment::whereHas('wallet',function($query) use ($date,$branchId){
            $query->where('type','cash');
        })->whereHas('salesOrderFacture',function($query) use ($date,$branchId){
            $query->whereDate('date',$date);
            $query->where('branch_id',$branchId);
        })->sum('payment_amount');

        $revenueCash += $wo + $so;

        $cd = CustomerDeposit::whereHas('wallet',function($query){
            $query->where('type','cash');
        })->whereDate("date",$date)->where('branch_id',$branchId)->sum('amount');

        $revenueCash += $cd;


        $wallet =   WalletTransaction::whereHas('wallet',function($query) use ($date,$branchId){
            $query->where('type','cash');
        })->where([
                "type"=>"D",
                "wallet_transactions.branch_id"=>$branchId
            ])->whereDate("date",$date)->sum('amount');

        $revenueCash += $wallet;

        $walletTransaction = WalletTransaction::whereDate("date",$date)->where('branch_id',$branchId)->where('type','D')->sum('amount');

        return [
            'revenue_cash' => $revenueCash,
            'revenue_cashless' => $revenueCashless,
            'outcome_cash' => $outcomeCash,
            'outcome_cashless' => $outcomeCashless,
            'wallet_transaction' => $walletTransaction
        ];
    }

    public function view(): View
    {
        $branchId = $this->request->branch_id;


        $vehicle = Vehicle::with('customer')->where('vehicle_number', $this->request->vehicle_number)->first();


        return view('export.daily', [
            'date' => $this->request->date,
            'revenue' => $this->revenue(),
            'outcome' => $this->outcome(),
            'summary' => $this->summary(),
            'addedSummary' => $this->addedSummary(),
            "title"=>"Report Daily",
            "request"=>$this->request,
            "vehicle"=>$vehicle
        ]);
    }
}
