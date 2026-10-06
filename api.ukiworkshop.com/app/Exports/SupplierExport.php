<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Part;
use App\Models\OutcomeFacture;
use Illuminate\Contracts\View\View;
use App\Models\PurchaseOrderFacture;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class SupplierExport implements FromView, WithEvents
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
                $event->sheet->getDelegate()->getStyle('A8:G8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A8", "B8", "C8", "D8", "E8", "F8", "G8"];
                foreach ($heading_cell as $cell) {
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach (array("A", "B", "C", "D", "E", "F", "G") as $cell) {
                    for ($i = 9; $i < $this->count + 9; $i++) {
                        $event->sheet->getDelegate()->getStyle($cell . $i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell . $i)->getFont()->setSize(12);
                    }
                }


                // Autosize columns
                foreach (range('A', 'G') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }


    public function view(): View
    {
        $request = $this->request;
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



        $query = $poFacture->unionAll($outcomeFacture)->get();

        $this->count = $query->count();

        return view('export.supplier', [
            'suppliers' => $query,
            'title' => 'Supplier & Vendor Report',
            'request' => $this->request
        ]);
    }
}
