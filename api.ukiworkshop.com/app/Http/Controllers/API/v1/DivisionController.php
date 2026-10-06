<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Division;
use Auth;

class DivisionController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Division::with(['branch','subdivisions','parent'])
                        ->order($request)
                        ->filter($request);
            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function structure($type)
    {
        try {
            $divisions = Division::where('parent_id', 0)
                            ->where("type", $type)
                            ->with('subdivisions')
                            ->get();

            $data['structures'] = [];

            foreach ($divisions as $key => $division) {
                $subdivisions = [];
                foreach ($division->subdivisions as $key2 => $subdivision) {
                    array_push(
                        $subdivisions,
                        [
                            'value' => ['division_id' => $division->id, 'sub_division_id' => $subdivision->id],
                            'text' => $subdivision->name
                        ]
                    );
                }

                $data['structures'][$key] = [
                    'label' => $division->name,
                    'options' => $subdivisions
                ];
            }

            return successResp("", $data);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Division::with(['branch','subdivisions','parent'])->find($id);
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
                'type' => 'required',
                'name' => 'required',
                'parent_id' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $req = $request->all();
            $store = Division::create($req);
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
                'type' => 'required',
                'name' => 'required',
                'parent_id' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = Division::find($id);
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
            $data = Division::find($id);
            if( $data){
                $data->delete();
                Division::where("parent_id", $data->id)->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
