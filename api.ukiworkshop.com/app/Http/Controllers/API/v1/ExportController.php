<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Exports\UnreceivedPartsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\EmployeeLevel;
use App\Exports\EmployeeLevelExport;

class ExportController extends Controller
{
    public function exportUnreceivedParts(Request $request)
    {
        $branch_id = auth()->user()->branch_id;
        // Mengambil data yang dibutuhkan dari request
        $branch_id = $request->branch_id;
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $supplier_id = $request->supplier_id;
        $status_receive = $request->status_receive;
        $status_payment = $request->status_payment;

        // Melakukan query dan mengambil data (sama seperti yang ada di file Blade)
        $data = \DB::table('purchase_order_items as poi')
            ->join('purchase_orders as po', 'poi.purchase_order_id', '=', 'po.id')
            ->join('suppliers as s', 'po.supplier_id', '=', 's.id')
            ->join('parts as p', 'poi.part_id', '=', 'p.id')
            ->leftJoin('work_orders as wo', 'poi.wo_id', '=', 'wo.id')
            ->leftJoin('sales_orders as so', 'poi.so_id', '=', 'so.id')
            ->where('poi.qty_receive', '<', DB::raw('poi.qty'))
            ->where('po.status', '=', 'waiting_delivery')
            ->where('po.branch_id', '=', $branch_id)
            ->select(
                'po.date',
                'po.no',
                'p.barcode',
                'p.part_name',
                'poi.qty',
                'poi.qty_receive',
                DB::raw('(poi.qty - poi.qty_receive) as qty_remaining'),
                'po.status',
                's.name as supplier_name',
                'wo.no as work_order_no',
                'so.sales_number',
                'po.note'
            )
            ->orderBy('po.date', 'asc')
            ->get();

            $formattedData = $data->map(function($item) {
                return [
                    'date' => $item->date,
                    'purchase_order_no' => $item->no,
                    'barcode' => $item->barcode,
                    'part_name' => $item->part_name,
                    'qty' => $item->qty,
                    'qty_receive' => $item->qty_receive,
                    'qty_remaining' => $item->qty_remaining,
                    'status' => $item->status,
                    'supplier_name' => $item->supplier_name,
                    'work_order_no' => $item->work_order_no ?? '-',
                    'sales_number' => $item->sales_number ?? '-',
                    'note' => $item->note ?? '-',
                ];
            });

        // Mengekspor data ke Excel
        return Excel::download(new UnreceivedPartsExport($data), 'Unreceived_Parts_Report_' . now()->format('dmY') . '.xlsx');
    }

    public function exportEmployeeLevels(Request $request)
    {
        // Ambil branch_id dari request, fallback ke user login jika tidak ada
        $branch_id = $request->branch_id ?? (auth()->user()->branch_id ?? null);

        $query = EmployeeLevel::with('employee_grade')
            ->select('id', 'employee_grade_id', 'name', 'basic_salary')
            ->orderBy('id', 'asc');

        if ($branch_id) {
            $query->where('branch_id', $branch_id);
        }

        $rawData = $query->get();

        // Mapping data dengan nomor urut
        $data = $rawData->map(function($item, $index) {
            return [
                'id' => $item->id,
                'grade_name' => $item->employee_grade ? $item->employee_grade->name : '-',
                'name' => $item->name,
                'basic_salary' => $item->basic_salary,
            ];
        });

        return \Maatwebsite\Excel\Facades\Excel::download(new EmployeeLevelExport($data), 'Employee_Levels_' . now()->format('dmY') . '.xlsx');
    }
}
