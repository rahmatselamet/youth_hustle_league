<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SalesOrderFactureRecapItem;

class SalesOrderFactureRecapItemsController extends Controller
{
    public function show($id,Request $request){
        try {
            $query = SalesOrderFactureRecapItem::with(['sales_order_facture'])->find($id);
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
