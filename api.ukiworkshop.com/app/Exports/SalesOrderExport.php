<?php

namespace App\Exports;

use App\Models\Part;
use App\Models\SalesOrderItem;
use Illuminate\Contracts\View\View;
use App\Models\SalesOrderFactureItem;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithEvents;

class SalesOrderExport implements FromView, WithEvents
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
        $request = $this->request;
        $query = SalesOrderFactureItem::with(['so_facture.customer.customer_type', 'so_facture.salesOrder', 'parts'])
                ->whereHas('so_facture', function ($q) use ($request) {
                    $q->where('status', '!=', 'cancel');
                })
            ->order($request)
            ->filter($request)
            ->get();

        $this->count = $query->count();

        return view('export.sales_order', [
            'sales_orders' => $query,
            "title" => "Sales Order Report",
            "request" => $request
        ]);
    }
}
