<?php
namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NettProfit;

class NettProfitController extends Controller
{
    public function available(Request $request)
    {
        $branch_id = $request->branch_id;
        $data = NettProfit::where('branch_id', $branch_id)
            ->where('status', '!=', 'Fully Distributed')
            ->orderBy('date', 'desc')
            ->get();

        return successResp("", $data);
    }

    public function retainedEarning(Request $request)
    {
        $branch_id = $request->branch_id;
        $total = \App\Models\NettProfit::where('branch_id', $branch_id)->sum('remaining');
        return successResp("", ['retained_earning' => $total]);
    }

    public function statusByMonth(Request $request)
    {
        $branch_id = $request->branch_id;
        $year = $request->year;
        $month = $request->month;

        // Ambil data nett_profits untuk branch, tahun, dan bulan tertentu
        $data = \App\Models\NettProfit::where('branch_id', $branch_id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->first();

        return successResp("", [
            'status' => $data ? $data->status : null
        ]);
    }
}