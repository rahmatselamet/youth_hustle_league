<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Part;
use App\Models\PurchaseOrderItem;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class PurchaseOrderExport implements FromView, WithEvents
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
                $event->sheet->getDelegate()->getStyle('A4:K6')->getFont()->setSize(12);
                $event->sheet->getDelegate()->getStyle('A4:K6')->getFont()->setBold(true);
                $event->sheet->getDelegate()->getStyle('A8:L8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A8", "B8", "C8", "D8", "E8", "F8", "G8", "H8", "I8", "J8", "K8", "L8"];
                foreach ($heading_cell as $cell) {
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach (array("A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L") as $cell) {
                    for ($i = 9; $i < $this->count + 9; $i++) {
                        $event->sheet->getDelegate()->getStyle($cell . $i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell . $i)->getFont()->setSize(12);
                    }
                }

                // Autosize columns
                foreach (range('A', 'L') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }

    public function view(): View
    {
        $request = $this->request;
        $query = PurchaseOrderItem::with(['purchase_order', 'part'])
            ->whereHas('purchase_order', function ($q) use ($request) {
                $q->whereIn('status', ['received', 'waiting_delivery']);
            })
            ->leftjoin('purchase_orders', 'purchase_orders.id', 'purchase_order_items.purchase_order_id')
            ->leftjoin('purchase_order_facture_items', function ($join) {
                $join->on('purchase_order_facture_items.part_id', '=', 'purchase_order_items.part_id')
                    ->on('purchase_order_facture_items.purchase_order_id', '=', 'purchase_order_items.purchase_order_id');
            })
            ->leftjoin('purchase_order_factures', function ($join) {
                $join->on('purchase_order_factures.id', '=', 'purchase_order_facture_items.purchase_order_facture_id')
                    ->where('purchase_order_factures.status', '!=', 'cancel');
            })
            ->leftjoin('purchase_order_receives', 'purchase_order_receives.id', 'purchase_order_factures.purchase_order_receive_id')
            ->leftJoin('part_purchase_order_checklists', function ($join) {
                $join->on('purchase_order_items.part_id', '=', 'part_purchase_order_checklists.part_id')
                    ->whereRaw('DATE(part_purchase_order_checklists.date) = DATE(purchase_orders.date)')
                    ->whereColumn('part_purchase_order_checklists.purchase_order_id', 'purchase_order_items.purchase_order_id');
            })
            ->orderBy('purchase_order_items.purchase_order_id', 'asc')
            ->select([
                'purchase_order_items.*',
                'purchase_order_facture_items.qty as facture_qty',
                'purchase_order_facture_items.price as facture_price',
                'purchase_order_facture_items.sell_price as facture_sell_price',
                'purchase_order_factures.status as facture_status',
                'purchase_order_factures.id as facture_id',
                'purchase_order_receives.status as receive_status',
                'part_purchase_order_checklists.is_checked as is_checked',
            ]);

        if (isValidReq($request, 'branch_id')) {
            $query->whereHas('purchase_order', function ($q) use ($request) {
                $q->where('purchase_orders.branch_id', $request->branch_id);
            });
        }

        if (isValidReq($request, 'start_date')) {
            $query->whereHas('purchase_order', function ($q) use ($request) {
                $q->whereDate("purchase_orders.date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            });
        }
        if (isValidReq($request, 'end_date')) {
            $query->whereHas('purchase_order', function ($q) use ($request) {
                $q->whereDate("purchase_orders.date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            });
        }

        if (isValidReq($request, 'part_code')) {
            $query->whereHas('part', function ($query) use ($request) {
                $query->where('code', 'like', '%' . $request->part_code . '%');
            });
        }

        if (isValidReq($request, 'part_name')) {
            $query->whereHas('part', function ($query) use ($request) {
                $query->where('part_name', 'like', '%' . $request->part_name . '%');
            });
        }

        if (isValidReq($request, 'supplier_id')) {
            $query->whereHas('purchase_order', function ($query) use ($request) {
                $query->where('supplier_id', $request->supplier_id);
            });
        }

        if (isValidReq($request, 'status_receive')) {
            $query->whereHas('purchase_order', function ($query) use ($request) {
                if ($request->status_receive == 'received') {
                    $query->where('status', 'received');
                } else if ($request->status_receive == 'waiting_delivery') {
                    $query->where('status', 'waiting_delivery');
                } else if ($request->status_receive == 'not_received') {
                    $query->where('status', '!=', 'received');
                }
            });
        }

        if (isValidReq($request, 'status_payment')) {

            if ($request->status_payment !== '-') {
                $query->whereHas('receiveItems.receive', function ($query) use ($request) {
                    $query->where('status', $request->status_payment);
                });
            } else if ($request->status_payment == '-') {
                $query->whereNull('purchase_order_receives.status');
            }
        }

        $this->count = $query->count();

        return view('export.purchase_order', [
            'purchase_order_items' => $query->get(),
            'title' => 'Purchase Order Report',
            'request' => $this->request
        ]);
    }
}
