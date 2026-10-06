<?php

namespace App\Http\Controllers\API\v1;

use App\Models\CashFlow;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CashFlowController extends Controller
{
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = CashFlow::order($request)
                        ->filter($request);
            
            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            $beginning_balance = CashFlow::getBeginningBalance($request);
            $final_balance = CashFlow::getFinalBalance($request);
            return successResp("",[
                "result" => $result,
                "beginning_balance" => $beginning_balance,
                "final_balance" => $final_balance
            ]);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

}
