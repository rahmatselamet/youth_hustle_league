<?php

namespace App\Http\Controllers\API\v1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Inventory;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Inventory::order($request)->filter($request);
            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            $beginning_stock = Inventory::getBeginningStock($request);
            $final_stock = Inventory::getFinalStock($request);

            // Tambahkan display_reference_number
            foreach ($result as $row) {
                $row->display_reference_number = $row->reference_number;
                if (in_array($row->reference_module, ['SO', 'VOID_SO'])) {
                    // Cari SOF yang sesuai part_id & qty
                    $so = \App\Models\SalesOrder::where('sales_number', $row->reference_number)->first();
                    $sof = null;
                    if($so){
                        $sofItem = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($so) {
                                $q->where('sales_order_id', $so->id)->where('status', '!=', 'cancel');
                            })
                            ->where('part_id', $row->part_id)
                            ->where('qty', $row->qty)
                            ->first();
                        if($sofItem && $sofItem->so_facture){
                            $sof = $sofItem->so_facture;
                        }
                    }
                    if($sof){
                        $row->display_reference_number = $sof->no;
                    }
                }
            }

            return successResp("",[
                "result" => $result,
                "beginning_stock" => $beginning_stock,
                "final_stock" => $final_stock
            ]);
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
