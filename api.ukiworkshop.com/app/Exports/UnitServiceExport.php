<?php

namespace App\Exports;

use App\Models\Part;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use App\Models\WorkOrderFacturePayment;
use App\Models\SalesOrderFacturePayment;
use App\Models\WorkOrderService;
use App\Models\Vehicle;
use App\Models\Branch;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class UnitServiceExport implements FromView, WithEvents
{
    public function __construct($request,$count)
    {
        $this->request = $request;
        $this->count = $count;
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $event->sheet->getDelegate()->getStyle('A1:G13')->getFont()->setSize(15);
                $event->sheet->getDelegate()->getStyle('A1:G13')->getFont()->setBold(true);


                $event->sheet->getDelegate()->getStyle('A15:I15')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                $event->sheet->getDelegate()->getStyle('A16:I16')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('D3D3D3');
                $styleArray = [
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000'],
                        ]
                    ]
                ];

                $heading_cell = ["A15","B15","C15","D15","E15","F15","G15","H15","I15"];
                foreach($heading_cell as $cell){
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                $heading_cell = ["A16","B16","C16","D16","E16","F16","G16","H16","I16"];
                foreach($heading_cell as $cell){
                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray($styleArray);
                }

                foreach(array("A","B","C","D","E","F","G","H","I") as $cell){
                    for($i = 17; $i < $this->count+18; $i++){
                        $event->sheet->getDelegate()->getStyle($cell.$i)->applyFromArray($styleArray);
                        $event->sheet->getDelegate()->getStyle($cell.$i)->getFont()->setSize(12);
                    }
                }
            },
        ];
    }

    public function view(): View
    {

        $req = $this->request;
        $vehicle = Vehicle::with('customer')->where('vehicle_number', $req->vehicle_number)->first();
        $branch = Branch::whereHas('workOrderServices.workOrder', function($query) use ($vehicle) {
            $query->where('vehicle_id', $vehicle->id);
        })
        ->with(['workOrderServices' => function($query) use ($vehicle) {
            $query->whereHas('workOrder', function($subQuery) use ($vehicle) {
                $subQuery->where('vehicle_id', $vehicle->id);
            });
            $query->with('workOrder')->orderBy('no');
        }])
        ->with(['workOrderPart' => function($query) use ($vehicle) {
            $query->whereHas('workOrder', function($subQuery) use ($vehicle) {
                $subQuery->where('vehicle_id', $vehicle->id);
            });
            $query->with('workOrder')->orderBy('no');
        }])
        ->withSum(['workOrderServices as total_price_sum' => function($query) use ($vehicle) {
            $query->whereHas('workOrder', function($subQuery) use ($vehicle) {
                $subQuery->where('vehicle_id', $vehicle->id);
            });
        }], 'service_price')
        ->withSum(['workOrderPart as total_part_price_sum' => function($query) use ($vehicle) {
            $query->whereHas('workOrder', function($subQuery) use ($vehicle) {
                $subQuery->where('vehicle_id', $vehicle->id);
            });
        }], 'price')
        ->get();

        return view('export.unit_service', [
            'branch' => $branch,
            'count' => $this->count,
            "title"=>"Report Unit Service",
            "request"=>$this->request,
            "vehicle"=>$vehicle
        ]);
    }
}
