<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UnreceivedPartsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Date',
            'PO Number',
            'Part Code',
            'Part Name',
            'Qty Ordered',
            'Qty Received',
            'Qty Remaining',
            'Status',
            'Supplier',
            'WO Number',
            'SO Number',
            'Note',
        ];
    }
}
