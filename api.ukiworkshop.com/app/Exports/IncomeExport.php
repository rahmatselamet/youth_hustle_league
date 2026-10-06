<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Part;
use App\Models\CustomerDeposit;
use App\Models\WorkOrderFacture;
use App\Models\SalesOrderFacture;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use App\Models\WorkOrderFacturePayment;
use App\Models\SalesOrderFacturePayment;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class IncomeExport implements FromView, WithEvents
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
                $event->sheet->getDelegate()->getStyle('A2')->getFont()->setSize(15);
                $event->sheet->getDelegate()->getStyle('A2')->getFont()->setBold(true);
                $event->sheet->getDelegate()->getStyle('A4:G6')->getFont()->setSize(12);
                $event->sheet->getDelegate()->getStyle('A4:G6')->getFont()->setBold(true);
                $event->sheet->getDelegate()->getStyle('A8:M8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A8", "B8", "C8", "D8", "E8", "F8", "G8", "H8", "I8", "J8", "K8", "L8", "M8"];
                foreach ($heading_cell as $cell) {
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach (array("A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M") as $cell) {
                    for ($i = 9; $i < $this->count + 9; $i++) {
                        $event->sheet->getDelegate()->getStyle($cell . $i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell . $i)->getFont()->setSize(12);
                    }
                }

                // Autosize columns
                foreach (range('A', 'M') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }

    public function view(): View
    {
        $subQuery = DB::table('work_order_facture_parts')
            ->selectRaw('SUM(((part_detail::json->>\'hpp\')::numeric) * qty) as total_hpp_price')
            ->whereColumn('work_order_facture_id', 'work_order_factures.id')
            ->toSql();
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
                        (SELECT total_hpp_price FROM ($subQuery) as hpp_subquery) as total_hpp_price,
                        work_order_factures.coupon_discount + work_order_factures.voucher_discount+work_order_factures.special_discount as discount
                    ")
            ->where('work_orders.status', '!=', 'cancel')
            ->where('work_order_factures.status', '!=', 'cancel')
            ->withSum('services as total_service_price', 'subtotal')
            ->withSum('services as discount_service', 'discount')
            ->withSum('parts as total_part_price', 'subtotal')
            ->withSum('parts as discount_part', 'discount')
            ->with(['payments'])
            ->orderBy('work_orders.no', 'ASC');



        if (isValidReq($this->request, 'customer')) {
            $wo->where('customers.name', 'iLike', '%' . $this->request->customer . '%');
        }
        if (isValidReq($this->request, 'wallet_id')) {
            $wo->where('wallets.id', $this->request->wallet_id);
        }
        if (isValidReq($this->request, 'status')) {
            $wo->where('work_order_factures.status', $this->request->status);
        }
        if (isValidReq($this->request, 'branch_id')) {
            $wo->where('work_orders.branch_id', $this->request->branch_id);
        }
        if (isValidReq($this->request, 'start_date')) {
            $wo->whereDate("work_orders.date", ">=", Carbon::parse($this->request->start_date)->format('Y-m-d'));
        }
        if (isValidReq($this->request, 'end_date')) {
            $wo->whereDate("work_orders.date", "<=", Carbon::parse($this->request->end_date)->format('Y-m-d'));
        }
        $sum = $wo->sum('work_orders.grand_total');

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
                    0 as total_service_price,
                    0 as discount,
                    0 as discount_service,
                    0 as total_part_price,
                    0 as discount_part
                ")
                ->with(['payments'])
            ->where('customer_deposits.status', 'approve')
            ->orderBy('customer_deposits.no', 'ASC');



        if (isValidReq($this->request, 'start_date')) {
            $customerDeposit->whereDate("customer_deposits.date", ">=", Carbon::parse($this->request->start_date)->format('Y-m-d'));
        }
        if (isValidReq($this->request, 'end_date')) {
            $customerDeposit->whereDate("customer_deposits.date", "<=", Carbon::parse($this->request->end_date)->format('Y-m-d'));
        }

        if (isValidReq($this->request, 'customer')) {
            $customerDeposit->where('customers.name', 'iLike', '%' . $this->request->customer . '%');
        }
        if (isValidReq($this->request, 'wallet_id')) {
            $customerDeposit->where('customer_deposits.wallet', $this->request->wallet_id);
        }
        if (isValidReq($this->request, 'status')) {
            $customerDeposit->where('customer_deposits.status', $this->request->status);
        }
        if (isValidReq($this->request, 'branch_id')) {
            $customerDeposit->where('customer_deposits.branch_id', $this->request->branch_id);
        }


        $subQuerySO = DB::table('sales_order_items')
            ->selectRaw('SUM(((part_detail::json->>\'hpp\')::numeric) * qty) as total_hpp_price')
            ->whereColumn('sales_order_id', 'sales_orders.id')
            ->toSql();

        // $so = SalesOrderFacture::join("sales_orders", "sales_orders.id", "sales_order_factures.sales_order_id")
        //     ->join('customers', 'customers.id', 'sales_orders.customer_id')
        //     ->selectRaw("
        //             '-' as wallet_name,
        //             sales_order_factures.id as id,
        //             sales_order_factures.date as date,
        //             sales_order_factures.no as document_code,
        //             'SO' as type,
        //             sales_order_factures.customer_detail::json as customer,
        //             customers.id as customer_id,
        //             '{}' as vehicle,
        //             sales_order_factures.status as status,
        //             sales_order_factures.grand_total as total,
        //             (SELECT total_hpp_price FROM ($subQuerySO) as hpp_subquery) as total_hpp_price,
        //             0 as total_service_price,
        //             sales_order_factures.discount as discount,
        //             0 as discount_service,
        //             0 as discount_part
        //         ")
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
                    0 as total_service_price,
                    sales_order_factures.discount + COALESCE(sales_order_factures.voucher_discount, 0) as discount,
                    0 as discount_service,
                    0 as discount_part
                ")
            ->where('sales_order_factures.status', '!=', 'cancel')
            ->withSum('items as total_part_price', 'subtotal')
            // ->withSum('items as discount_part', 'discount')
            ->with(['payments'])
            ->orderBy('sales_order_factures.no', 'ASC');





        if (isValidReq($this->request, 'orderby') && isValidReq($this->request, 'sort')) {
            $so->orderby($this->request->orderby, $this->request->sort);
        }

        if (isValidReq($this->request, 'customer')) {
            $so->where('customers.name', 'iLike', '%' . $this->request->customer . '%');
        }
        if (isValidReq($this->request, 'wallet_id')) {
            $so->where('wallet_id', $this->request->wallet_id);
        }

        if (isValidReq($this->request, 'status')) {
            $so->where('sales_orders.status', $this->request->status);
        }
        if (isValidReq($this->request, 'branch_id')) {
            $so->where('sales_orders.branch_id', $this->request->branch_id);
        }
        if (isValidReq($this->request, 'start_date')) {
            $so->whereDate("sales_order_factures.date", ">=", Carbon::parse($this->request->start_date)->format('Y-m-d'));
        }
        if (isValidReq($this->request, 'end_date')) {
            $so->whereDate("sales_order_factures.date", "<=", Carbon::parse($this->request->end_date)->format('Y-m-d'));
        }

        if (isValidReq($this->request, 'type')) {
            if ($this->request->type == "WO") {
                $customerDeposit->where('customer_deposits.id', "0");
                $so->where('sales_order_factures.id', "0");
            } else if ($this->request->type == "SO") {
                $customerDeposit->where('customer_deposits.id', "0");
                $wo->where('work_order_factures.id', "0");
            } else if ($this->request->type == "SM") {
                $so->where('sales_order_factures.id', "0");
                $wo->where('work_order_factures.id', "0");
            }
        }

        $data = $so->get()->merge($wo->get())->merge($customerDeposit->get())->sortBy('document_code')->values();



        $this->count = $data->count();

        return view('export.income', [
            'incomes' => $data,
            "title" => "Report Income",
            "request" => $this->request
        ]);
    }
}
