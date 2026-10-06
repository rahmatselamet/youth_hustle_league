<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\Models\CustomerDeposit;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class StockOpnameExport implements FromView, WithEvents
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
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A6", "B6", "C6", "D6", "E6", "F6", "G6", "H6", "I6", "J6", "K6"];
                foreach ($heading_cell as $cell) {
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach (array("A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K") as $cell) {
                    for ($i = 7; $i < $this->count + 7; $i++) {
                        $event->sheet->getDelegate()->getStyle($cell . $i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell . $i)->getFont()->setSize(12);
                    }
                }
            },
        ];
    }

    public function view(): View
    {
        $request = $this->request;

        $data = Part::with(['division', 'brand'])
            ->join('inventories', 'inventories.part_id', '=', 'parts.id')
            ->select('parts.*')
            ->selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as current_stock")
            ->groupBy('parts.id')
            ->havingRaw('SUM(CASE WHEN inventories.type = \'D\' THEN inventories.qty WHEN inventories.type = \'K\' THEN -inventories.qty ELSE 0 END) > 0')
            ->orderBy('parts.code')
            ->filter($request);

        // if (isValidReq($request, 'on_hand')) {
        //     if ($request->on_hand == 'true') {
        //         $data->join('inventories', 'inventories.part_id', '=', 'parts.id')
        //             ->select('parts.*')
        //             ->selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as current_stock")
        //             ->groupBy('parts.id')
        //             ->havingRaw('SUM(CASE WHEN inventories.type = \'D\' THEN inventories.qty WHEN inventories.type = \'K\' THEN -inventories.qty ELSE 0 END) > 0');
        //     }
        // }


        $this->count = $data->count();

        return view('export.stock_opname', ['parts' => $data->get(), 'title' => 'Report Stock Opname', 'request' => $this->request]);
    }
}
