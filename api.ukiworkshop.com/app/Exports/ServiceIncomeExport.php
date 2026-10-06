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

class ServiceIncomeExport implements FromView, ShouldAutoSize, WithEvents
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
                $event->sheet->getDelegate()->getStyle('A4:Q6')->getFont()->setSize(14);
                $event->sheet->getDelegate()->getStyle('A4:Q6')->getFont()->setBold(true);
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A6","B6","C6","D6","E6","F6","G6","H6","I6","J6","K6","L6","M6","N6","O6","P6","Q6"];
                foreach($heading_cell as $cell){
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach(array("A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q") as $cell){
                    for($i = 7; $i < $this->count+7; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(14);
                    }
                }
            },
        ];
    }

    public function view(): View
    {
        $query = WorkOrder::with("branch","services","parts","facture")
                    ->has('facture')
                    ->orderBy("date","asc");
        if(isValidReq($this->request,'start_date')){
            $query->whereHas("facture",function($q){
                $q->where('date', '>=', Carbon::parse($this->request->start_date)->format('Y-m-d'));
            });
        }
        if(isValidReq($this->request,'end_date')){
            $query->whereHas("facture",function($q){
                $q->where('date', '<=', Carbon::parse($this->request->end_date)->format('Y-m-d'));
            });
        }
        if(isValidReq($this->request,'branch_id')){
            $query->where("branch_id",$this->request->branch_id);
        }
        $query = $query->get();
        $this->count = 0;
        foreach($query as $q){
            foreach($q->services as $s){
                $this->count += 1;
            }
            foreach($q->parts as $p){
                $this->count += 1;
            }
        }
        return view('export.service-income', [
            'title' => 'Service Income Report',
            'request' => $this->request,
            'rows' => $query
        ]);
    }
}