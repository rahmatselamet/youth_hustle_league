<?php

namespace App\Exports;

use App\Models\Part;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Carbon\Carbon;

class StockSparepartExport implements FromView, ShouldAutoSize, WithEvents
{

    public $count = 0;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A2')->getFont()->setSize(15);
                $event->sheet->getDelegate()->getStyle('A2')->getFont()->setBold(true);
                $event->sheet->getDelegate()->getStyle('A4:F4')->getFont()->setSize(14);
                $event->sheet->getDelegate()->getStyle('A4:F4')->getFont()->setBold(true);
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A4","B4","C4","D4","E4","F4"];
                foreach($heading_cell as $cell){
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach(array("A","B","C","D","E","F") as $cell){
                    for($i = 5; $i < $this->count+5; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(14);
                    }
                }
            },
        ];
    }

    public function view(): View
    {
        $query = Part::orderBy("part_name","asc")->filter($this->request);
        $this->count = $query->count();
        return view('export.stock-sparepart', [
            'title' => 'Stock Sparepart Report',
            'request' => $this->request,
            'rows' => $query->get()
        ]);
    }
}