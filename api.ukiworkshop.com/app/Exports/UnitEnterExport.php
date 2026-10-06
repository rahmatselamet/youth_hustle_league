<?php

namespace App\Exports;

use App\Models\WorkOrder;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class UnitEnterExport implements FromView, ShouldAutoSize, WithEvents
{

    public $count = 0;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A2')->getFont()->setSize(15);
                $event->sheet->getDelegate()->getStyle('A2')->getFont()->setBold(true);
                $event->sheet->getDelegate()->getStyle('A4:L7')->getFont()->setSize(14);
                $event->sheet->getDelegate()->getStyle('A4:L7')->getFont()->setBold(true);
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A7", "B7", "C7", "D7", "E7", "F7", "G7", "H7", "I7", "J7", "K7", "L7"];
                foreach ($heading_cell as $cell) {
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach (array("A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L") as $cell) {
                    for ($i = 7; $i < $this->count + 7; $i++) {
                        $event->sheet->getDelegate()->getStyle($cell . $i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell . $i)->getFont()->setSize(14);
                    }
                }

                // Autosize columns
                foreach (range('A', 'L') as $column) {
                    if ($column !== 'K') {
                        $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                    }
                }
            },
        ];
    }

    public function view(): View
    {

        $query = WorkOrder::with(['assignments'])
            ->where('status', '!=', 'cancel')
            ->where('status', '!=', 'pending')
            ->orderBy('no', 'ASC')
            ->filter($this->request);

        $this->count = $query->count() +1;

        return view('export.unit-enter', [
            'title' => 'Unit Entry Report',
            'request' => $this->request,
            'rows' => $query->get()
        ]);
    }
}
