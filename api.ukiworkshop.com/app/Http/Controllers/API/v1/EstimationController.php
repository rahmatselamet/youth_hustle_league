<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Estimation;
use App\Models\EstimationModel;
use Auth;

class EstimationController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $model_id = $request->get('model_id', null);

            // $baseQuery = Estimation::with('models')->order($request);

            // coba untuk optimasi query agar cepat
            $baseQuery = Estimation::select(['id', 'name'])
            ->with(['models' => function($q){
                $q->select('id','estimation_id','model_id'); // hanya id dan model_id
            }])
            ->order($request);

            // Cek apakah ada estimation yang punya model_id
            $hasGreen = false;
            if ($model_id) {
                $greenQuery = (clone $baseQuery)->whereHas('models', function($q) use ($model_id) {
                    $q->where('model_id', $model_id);
                });
                $hasGreen = $greenQuery->count() > 0;
            }

            if ($model_id && $hasGreen) {
                // Tampilkan hanya yang hijau
                $query = $baseQuery->whereHas('models', function($q) use ($model_id) {
                    $q->where('model_id', $model_id);
                });
            } else {
                // Tampilkan semua
                $query = $baseQuery;
            }

            $query->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = Estimation::with('models')->find($id);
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
                'name' => 'required',
                'models' => 'nullable',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $user = Auth::user();
            $req = $request->all();
            $req['parts'] = json_encode($request->parts);
            $req['services'] = json_encode($request->services);
            $req['created_by'] = $user->id;
            $req['branch_id'] = $user->branch_id;
            $store = Estimation::create($req);
            if( $store ){

                /* Insert into service models table */
                foreach ($req['models'] as $model) {
                    EstimationModel::create([
                        'estimation_id' => $store->id,
                        'model_id' => $model['id'],
                        'model_detail' => json_encode($model),
                    ]);
                }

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
                'name' => 'required',
                'models' => 'nullable',
            ]);
    
            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = Estimation::find($id);
            if($data){
                $req = $request->all();
                $req['parts'] = json_encode($request->parts);
                $req['services'] = json_encode($request->services);
                $req['updated_by'] = Auth::id();
                $update = $data->update($req);
                if( $update ){

                    /* Delete service models */
                    EstimationModel::where('estimation_id', $id)->delete();

                    /* Insert into service models table */
                    foreach ($req['models'] as $model) {
                        EstimationModel::create([
                            'estimation_id' => $id,
                            'model_id' => $model['id'],
                            'model_detail' => json_encode($model),
                        ]);
                    }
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
            $data = Estimation::find($id);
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