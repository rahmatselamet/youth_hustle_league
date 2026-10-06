<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Event;
use Auth;

class EventController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Event::order($request)
                        ->filter($request);
            
            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Event::find($id);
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
                'title' => 'required',
                'date' => 'required'
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $req = $request->all();
            $user = Auth::user();
            $req['branch_id'] = $user->branch_id;
            $req['employee_id'] = $user->id;
            $store = Event::create($req);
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
                'title' => 'required',
                'date' => 'required'
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = Event::find($id);
            if($data){
                $user = Auth::user();
                $req['branch_id'] = $user->branch_id;
                $req['employee_id'] = $user->id;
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
            $data = Event::find($id);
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