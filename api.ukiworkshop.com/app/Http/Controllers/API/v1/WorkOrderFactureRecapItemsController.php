<?php

namespace App\Http\Controllers\API\v1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\WorkOrderFactureRecapItem;

class WorkOrderFactureRecapItemsController extends Controller
{
    public function show($id,Request $request){
        try {
            $query = WorkOrderFactureRecapItem::with(['work_order_facture'])->find($id);
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
