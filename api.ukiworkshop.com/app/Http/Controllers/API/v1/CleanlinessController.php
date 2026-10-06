<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Cleanliness;
use App\Models\Branch;
use Auth;
use Excel;

class CleanlinessController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Cleanliness::with('employee')->order($request)
                        ->filter($request);
            
            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Cleanliness::with('employee')->find($id);
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'branch_id' => 'required',
                'employee_id' => 'required',
                'date' => 'required',
                'score'=> 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            if(Cleanliness::where("branch_id",$request->branch_id)
                    ->where("employee_id",$request->employee_id)
                    ->where("date",$request->date)
                    ->exists()){
                return errorResp("Employee has submited Cleanliness",422);
            }

            $branch = Branch::find($request->branch_id);
            if(!$branch){
                return errorResp("Branch  not exist",422);
            }

            $store = new Cleanliness;
            $store->branch_id = $request->branch_id;
            $store->employee_id = $request->employee_id;
            $store->date = $request->date;
            $store->score = $request->score;
            if( $store->save() ){
                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function update($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'branch_id' => 'required',
                'employee_id' => 'required',
                'date' => 'required',
                'score'=> 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $branch = Branch::find($request->branch_id);
            if(!$branch){
                return errorResp("Branch  not exist",422);
            }

            $data = Cleanliness::find($id);
            if($data){
                $data->employee_id = $request->employee_id;
                $data->date = $request->date;
                $data->score = $request->score;
                if( $data->save() ){
                    return successResp("Berhasil menyimpan data");
                }else{
                    return errorResp("Gagal menyimpan data",422);
                }
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function delete($id){
        try {
            $data = Cleanliness::find($id);
            if( $data){
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}