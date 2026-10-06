<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\SalaryComponent;
use Auth;

class SalaryComponentController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = SalaryComponent::with('role')->order($request)
                        ->filter($request);
            
            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = SalaryComponent::with('role')->find($id);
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
                'role_id' => 'required',
                'code' => 'required',
                'name' => 'required',
                'amount' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            if(SalaryComponent::where("branch_id",$request->branch_id)
                    ->where("role_id",$request->role_id)
                    ->where("code",$request->code)
                    ->exists()){
                return errorResp("Kode sudah digunakan",422);
            }

            $req = $request->all();
            $store = SalaryComponent::create($req);
            if( $store ){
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
                'role_id' => 'required',
                'code' => 'required',
                'name' => 'required',
                'amount' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            if(SalaryComponent::where("branch_id",$request->branch_id)
                    ->where("role_id",$request->role_id)
                    ->where("code",$request->code)
                    ->where("id","!=",$id)
                    ->exists()){
                return errorResp("Kode sudah digunakan",422);
            }

            $data = SalaryComponent::find($id);
            if($data){
                $req = $request->all();
                $update = $data->update($req);
                if( $update ){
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
            $data = SalaryComponent::find($id);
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