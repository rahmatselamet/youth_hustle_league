<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Supplier;
use Auth;

class SupplierController extends Controller
{
    // public function index(Request $request){
    //     try {
    //         $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
    //         $query = Supplier::with(['branch'])
    //                     ->order($request)
    //                     ->filter($request);
    //         $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            
    //         return successResp("",$result);

    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }

    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $user = Auth::user();

            $query = Supplier::with(['branch'])
                        ->order($request)
                        ->filter($request);

            if ($user) {
                if ((int) $user->branch_id === 4) {
                    $query->where('branch_id', 4);
                } else {
                    $query->where('branch_id', '!=', 4);
                }
            }

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
        
            return successResp("",$result);

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    // public function show($id,Request $request){
    //     try {
    //         $query = Supplier::with(['branch'])->find($id);
    //         if($query){
    //             return successResp("",$query);
    //         }else{
    //             return errorResp("Data tidak ditemukan",422);
    //         }

    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }

    public function show($id,Request $request){
        try {
            $user = Auth::user();

            $query = Supplier::with(['branch'])
                ->where('id', $id);

            if ($user) {
                if ((int) $user->branch_id === 4) {
                    $query->where('branch_id', 4);
                } else {
                    $query->where('branch_id', '!=', 4);
                }
            }

            $supplier = $query->first();

            if($supplier){
                return successResp("",$supplier);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'supplier_type' => 'required',
                'name' => 'required',
                'branch_id' => 'required',
                'phone' => 'required|unique:suppliers,phone',
                'status' => 'required',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $req = $request->all();
            $req['code'] = now();
            $store = Supplier::create($req);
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
                'supplier_type' => 'required',
                'name' => 'required',
                'branch_id' => 'required',
                'phone' => 'required|unique:suppliers,phone,'. $id,
                'status' => 'required',
            ]);
            
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = Supplier::find($id);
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
            $data = Supplier::find($id);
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