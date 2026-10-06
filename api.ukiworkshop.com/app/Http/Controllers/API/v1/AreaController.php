<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Province;
use App\Models\City;
use Auth;

class AreaController extends Controller
{
    public function index(Request $request){
        // 
    }

    public function province(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Province::order($request)
                        ->filter($request);

            return successResp("",$query->get());

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function city(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = City::order($request)
                        ->filter($request);

            return successResp("",$query->get());

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}