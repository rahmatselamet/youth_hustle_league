<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\Models\WorkOrderService;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ServiceExport implements FromView, WithEvents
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
                $event->sheet->getDelegate()->getStyle('A8:I8')->getFont()->setSize(12);
                $event->sheet->getDelegate()->getStyle('A8:G6')->getFont()->setBold(true);
                $event->sheet->getDelegate()->getStyle('A8:I8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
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
                    for ($i = 9; $i < $this->count + 9; $i++) {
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
        $query = WorkOrderService::with(['workOrder', 'service.division'])
            ->whereHas('workOrder', function ($query) {
                $query->where('status', '!=', 'cancel');
                $query->orderBy('date', 'asc');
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
            ->filter($this->request)
            ->get();

        $this->count = $query->count();

        return view('export.service', ['services' => $query, 'title' => 'Service Report', 'request' => $this->request]);
    }
}
