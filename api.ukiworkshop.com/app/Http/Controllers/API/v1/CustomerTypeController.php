<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\CustomerType;
use Auth;

class CustomerTypeController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = CustomerType::order($request)
                        ->filter($request);
            
            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = CustomerType::find($id);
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
                'code' => 'required|unique:customer_types,code',
                'name' => 'required|unique:customer_types,name',
                'need_contract' => 'required',
                'top' => 'required',
                'limit' => 'required',
                'status' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $req = $request->all();
            $store = CustomerType::create($req);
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
                'code' => 'required|unique:customer_types,code,'.$id,
                'name' => 'required|unique:customer_types,name,'.$id,
                'need_contract' => 'required',
                'top' => 'required',
                'limit' => 'required',
                'status' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = CustomerType::find($id);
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
            $data = CustomerType::find($id);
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