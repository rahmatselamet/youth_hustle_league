<?php

namespace App\Exports;

use App\Models\Part;
use App\Models\ConsumableItem;
use App\Models\SalesOrderItem;
use Illuminate\Contracts\View\View;
use App\Models\WorkOrderFacturePart;
use App\Models\OutcomeFacturePayment;
use App\Models\SalesOrderFactureItem;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class PartServiceExport implements FromView, WithEvents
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
                foreach (range('A', 'G') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }
    public function view(): View
    {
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
                        (SELECT SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) FROM inventories WHERE inventories.part_id = parts.id) as on_hand,
                        part_report_checklists.is_checked as is_checked
                    ")
            ->where('work_orders.status', '!=', 'cancel')
            ->where('work_orders.partman_status', '=', 'done')
            ->orderBy('work_order_factures.no', 'DESC');



        if (isValidReq($this->request, 'start_date') && isValidReq($this->request, 'end_date')) {
            $wo->whereBetween('work_orders.date', [$this->request->start_date, $this->request->end_date]);
        }

        if (isValidReq($this->request, 'part_code')) {
            $wo->where('parts.code', 'like', '%' . $this->request->part_code . '%');
        }

        if (isValidReq($this->request, 'part_name')) {
            $wo->where('parts.part_name', 'like', '%' . $this->request->part_name . '%');
        }

        if (isValidReq($this->request, 'brand_name')) {
            $wo->where('parts.merk', 'iLike', '%' . $this->request->brand_name . '%');
        }

        if (isValidReq($this->request, 'branch_id')) {
            $wo->where('work_order_factures.branch_id', $this->request->branch_id);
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
                    (SELECT SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) FROM inventories WHERE inventories.part_id = parts.id) as on_hand,
                    part_report_checklists.is_checked as is_checked
                    ")
            ->where('consumables.status', 'Approve')
            ->orderBy('consumables.no', 'ASC');


        if (isValidReq($this->request, 'start_date') && isValidReq($this->request, 'end_date')) {
            $co->where('consumables.date', '>=', $this->request->start_date)
                ->where('consumables.date', '<=', $this->request->end_date);
        }

        if (isValidReq($this->request, 'part_code')) {
            $co->where('parts.code', 'like', '%' . $this->request->part_code . '%');
        }

        if (isValidReq($this->request, 'part_name')) {
            $co->where('parts.part_name', 'like', '%' . $this->request->part_name . '%');
        }

        if (isValidReq($this->request, 'brand_name')) {
            $co->where('parts.merk', 'iLike', '%' . $this->request->brand_name . '%');
        }

        if (isValidReq($this->request, 'branch_id')) {
            $co->where('consumables.branch_id', $this->request->branch_id);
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
                    (SELECT SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) FROM inventories WHERE inventories.part_id = parts.id) as on_hand,
                    part_report_checklists.is_checked as is_checked
                    ")
            ->where('sales_orders.status', '!=', 'cancel')
            ->orderBy('sales_order_factures.no', 'ASC');



        if (isValidReq($this->request, 'start_date') && isValidReq($this->request, 'end_date')) {
            $so->whereBetween('sales_order_factures.date', [$this->request->start_date, $this->request->end_date]);
        }

        if (isValidReq($this->request, 'part_code')) {
            $so->where('parts.code', 'like', '%' . $this->request->part_code . '%');
        }

        if (isValidReq($this->request, 'part_name')) {
            $so->where('parts.part_name', 'like', '%' . $this->request->part_name . '%');
        }

        if (isValidReq($this->request, 'brand_name')) {
            $so->where('parts.merk', 'iLike', '%' . $this->request->brand_name . '%');
        }

        if (isValidReq($this->request, 'branch_id')) {
            $so->where('sales_orders.branch_id', $this->request->branch_id);
        }


        $so->unionAll($co)->unionAll($wo);

        $data = $so->get();
        $this->count = $data->count();

        return view('export.part-service', [
            'parts' => $data,
            "title" => "Part Report",
            "request" => $this->request
        ]);
    }
}
