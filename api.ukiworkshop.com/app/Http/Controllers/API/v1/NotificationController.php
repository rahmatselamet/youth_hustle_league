<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Notification;
use Auth;

class NotificationController extends Controller
{
    public function index(Request $request){
        try {
            $request->request->add(['user_id' => Auth::id()]);
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Notification::order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function read($id){
        try {
            $query = Notification::find($id);
            if($query){
                $query->is_read = true;
                $query->save();
                return successResp("Successfully read notifications");
            }else{
                return errorResp("Data not found",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function readAll(){
        try {

            if(Notification::where("user_id", Auth::id())->update(["is_read" => true])){
                return successResp("Successfully read notifications");
            } else {
                return errorResp("System error",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}