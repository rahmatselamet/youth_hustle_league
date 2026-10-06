<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Models;
use Auth;

class ModelController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Models::with(['branch','brand','type'])
                        ->order($request)
                        ->filter($request);
            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Models::with(['branch','brand','type'])->find($id);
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
                'brand_id' => 'required',
                'type_id' => 'required',
                'model' => 'required',
                'cc' => 'required',
                'cylinder' => 'required',
                'year' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $req = $request->all();
            $req['code'] = now();
            $req['model'] = ucwords($request->model);
            // Pastikan hanya path relatif yang disimpan untuk image
            if (!empty($req['image']) && (str_contains($req['image'], 'http://') || str_contains($req['image'], 'https://'))) {
                $pos = strpos($req['image'], '/storage/');
                if ($pos !== false) {
                    $req['image'] = substr($req['image'], $pos + strlen('/storage/'));
                }
            }
            $store = Models::create($req);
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
                'brand_id' => 'required',
                'type_id' => 'required',
                'model' => 'required',
                'cc' => 'required',
                'cylinder' => 'required',
                'year' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = Models::find($id);
            if($data){
                $req = $request->all();
                $req['model'] = ucwords($request->model);
                // Pastikan hanya path relatif yang disimpan untuk image
                if (!empty($req['image']) && (str_contains($req['image'], 'http://') || str_contains($req['image'], 'https://'))) {
                    $pos = strpos($req['image'], '/storage/');
                    if ($pos !== false) {
                        $req['image'] = substr($req['image'], $pos + strlen('/storage/'));
                    }
                }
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
            $data = Models::find($id);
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
