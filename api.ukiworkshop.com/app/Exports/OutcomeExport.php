<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use App\Models\OutcomeFacturePayment;

class OutcomeExport implements FromView, WithEvents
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
                    if ($column !== 'D') {
                        $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                    }
                }
            },
        ];
    }

    public function view(): View
    {
        $branchId = $this->request->branch_id;
        $query = OutcomeFacturePayment::with(['outcomes.outcomePurpose', 'outcomesFacture'])
            ->whereHas('outcomesFacture', function ($query) use ($branchId) {
                $query->where('status', 'paid');
                $query->where('branch_id', $branchId);
            })
            ->leftJoin('outcome_factures', 'outcome_facture_payments.outcome_facture_id', '=', 'outcome_factures.id')
            ->filter($this->request)
            ->orderBy('outcome_factures.no', 'desc')
            ->get();

        $this->count = $query->count();

        return view('export.outcome', ['outcomes' => $query, 'title' => 'Outcome Report', 'request' => $this->request]);
    }
}
