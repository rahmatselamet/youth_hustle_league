<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\WorkOrderFacture;
use App\Models\SalesOrderFacture;
use Illuminate\Contracts\View\View;
use App\Models\WorkOrderFacturePayment;
use App\Models\SalesOrderFacturePayment;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class ReceiveExport implements FromView, WithEvents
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
                $event->sheet->getDelegate()->getStyle('A4:I6')->getFont()->setSize(12);
                $event->sheet->getDelegate()->getStyle('A4:I6')->getFont()->setBold(true);
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A8", "B8", "C8", "D8", "E8", "F8", "G8", "H8", "I8"];
                foreach ($heading_cell as $cell) {
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach (array("A", "B", "C", "D", "E", "F", "G", "H", "I") as $cell) {
                    for ($i = 8; $i < $this->count + 8; $i++) {
                        $event->sheet->getDelegate()->getStyle($cell . $i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell . $i)->getFont()->setSize(12);
                    }
                }

                // Autosize columns
                foreach (range('A', 'I') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }

    public function view(): View
    {
        $branchId = $this->request->branch_id;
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
                    work_order_factures.status as payment_status
                ")
                ->withSum('payments as total_payments', 'payment_amount')
                ->whereIn('work_order_factures.status', ['waiting_payment', 'partial_payment'])
                ->orderBy('work_order_factures.no', 'ASC');



        if (isValidReq($this->request, 'customer')) {
            $wo->where('customers.name', 'iLike', '%' . $this->request->customer . '%');
        }

        if (isValidReq($this->request, 'vehicle_number')) {
            $wo->where('vehicles.vehicle_number', 'like', '%' . $this->request->vehicle_number . '%');
        }

        if (isValidReq($this->request, 'spk')) {
            $wo->where('work_order_facture_recap_items.spk', 'like', '%' . $this->request->spk . '%');
        }

        if (isValidReq($this->request, 'status_recap')) {
            $wo->where('work_order_facture_recaps.status', $this->request->status_recap);
        }

        if (isValidReq($this->request, 'start_date')) {
            $wo->whereDate("work_order_factures.date", ">=", Carbon::parse($this->request->start_date)->format('Y-m-d'));
        }
        if (isValidReq($this->request, 'end_date')) {
            $wo->whereDate("work_order_factures.date", "<=", Carbon::parse($this->request->end_date)->format('Y-m-d'));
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
                    sales_order_factures.status as payment_status
            ")
            ->withSum('payments as total_payments', 'payment_amount')
            ->whereIn('sales_order_factures.status', ['waiting_payment', 'partial_payment'])
            ->orderBy('sales_order_factures.no', 'ASC');


        if (isValidReq($this->request, 'orderby') && isValidReq($this->request, 'sort')) {
            $so->orderby($this->request->orderby, $this->request->sort);
        }

        if (isValidReq($this->request, 'customer')) {
            $so->where('customers.name', 'iLike', '%' . $this->request->customer . '%');
        }


        if (isValidReq($this->request, 'status_recap')) {
            $so->where('sales_order_factures.id', 0);
        }

        if (isValidReq($this->request, 'vehicle_number') || isValidReq($this->request, 'spk')) {
            $so->where('sales_order_factures.id', 0);
        }

        if (isValidReq($this->request, 'start_date')) {
            $so->whereDate("sales_order_factures.date", ">=", Carbon::parse($this->request->start_date)->format('Y-m-d'));
        }
        if (isValidReq($this->request, 'end_date')) {
            $so->whereDate("sales_order_factures.date", "<=", Carbon::parse($this->request->end_date)->format('Y-m-d'));
        }
        if (isValidReq($this->request, 'type')) {
            if ($this->request->type == "WO") {
                $so->where('sales_order_factures.id', "0");
            } else if ($this->request->type == "SO") {
                $wo->where('work_order_factures.id', "0");
            }
        }
        $sum = $wo->get()->sum(function($facture) {
            return $facture->facture_amount - ($facture->total_payments == null ? 0 : $facture->total_payments);
        });
        $sum += $so->get()->sum(function($facture) {
            return $facture->facture_amount - ($facture->total_payments == null ? 0 : $facture->total_payments);
        });

        $data = $so->unionAll($wo);


        $this->count = $data->count() + 1;

        return view('export.receive', [
            'receives' => $data->get()->map(function ($item) {
                $item->facture_amount = $item->facture_amount - ($item->total_payments ?? 0);
                return $item;
            }),
            'title' => 'Receive Report',
            'request' => $this->request
        ]);
    }
}
