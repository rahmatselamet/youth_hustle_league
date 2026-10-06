<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\Models\CustomerDeposit;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class CustomerDepositExport implements FromView, WithEvents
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

                $event->sheet->getDelegate()->getStyle('A8:G8')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');

                // Autosize columns
                foreach (range('A', 'G') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }

    public function view(): View
    {
        $data = CustomerDeposit::with(['customer'])
            ->order($this->request)
            ->filter($this->request)
            ->get();

        $this->count = $data->count();

        return view('export.customer_deposit', [
            'customer_deposits' => $data,
            "title" => "Customer Deposit Report",
            "request" => $this->request
        ]);
    }
}
