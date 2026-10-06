<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Service;
use App\Models\ServiceModel;
use App\Models\ServiceBranch;
use App\Models\Branch;
use Auth;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Service::with(['models', 'division', 'subDivision', 'branch'])
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'division_id' => 'required',
                'sub_division_id' => 'required',
                'service_name' => 'required',
                'other_name' => 'nullable',
                'service_time' => 'required',
                'price' => 'required',
                'branch_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $data = $request->all();
            $data['service_time'] = generateNumber($request->service_time);
            /* Insert to service table */
            $store = Service::create($data);
            if ($store) {
                /* Insert into service models table */
                foreach ($data['models'] as $model) {
                    ServiceModel::create([
                        'service_id' => $store->id,
                        'model_id' => $model['id'],
                        'model_detail' => json_encode($model),
                    ]);
                }

                // Insert ke service_branches
            $user = auth()->user();
            $branchIds = $data['branch_ids'] ?? [];
            if (is_string($branchIds)) {
                $branchIds = json_decode($branchIds, true);
            }

            if ($user->role_id != 1) {
                // User biasa: hanya branch user login
                $branchIds = [$user->branch_id];
            }

            if (!empty($branchIds)) {
                foreach ($branchIds as $branch) {
                    $branchData = Branch::find(is_array($branch) ? $branch['id'] : $branch);
                    $flatRate = $branchData ? $branchData->flat_rate : 0;
                    // Ambil price dari input jika ada, fallback ke perhitungan default
                    $inputPrice = isset($data['price']) ? $data['price'] : null;
                    $price = $inputPrice !== null ? $inputPrice : round($data['service_time'] * $flatRate);

                    ServiceBranch::create([
                        'service_id' => $store->id,
                        'branch_id' => is_array($branch) ? $branch['id'] : $branch,
                        'price' => $price,
                    ]);
                }
            }

                $service = Service::with(['models', 'division', 'subDivision', 'branch'])->find($store->id);
                return successResp("Berhasil menyimpan data", ['service' => $service]);
            } else {
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $query = Service::with(['models'])->find($id);
            if ($query) {
                $branchIds = $query->serviceBranches->pluck('branch_id')->toArray();
                $query->branch_ids = $branchIds;
                return successResp("",$query);
            } else {
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'division_id' => 'required',
                'sub_division_id' => 'required',
                'service_name' => 'required',
                'other_name' => 'nullable',
                'service_time' => 'required',
                'price' => 'required',
                'branch_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $service = Service::find($id);
            if ($service) {
                $data = $request->all();
                $data['service_time'] = generateNumber($request->service_time);

                // Hapus kolom price dan branch_id agar tidak ikut terupdate
                unset($data['price'], $data['branch_id']);

                $update = $service->update($data);
                if ($update) {
                    /* Delete service models */
                    ServiceModel::where('service_id', $service->id)->delete();

                    /* Insert into service models table */
                    foreach ($data['models'] as $model) {
                        ServiceModel::create([
                            'service_id' => $service->id,
                            'model_id' => $model['id'],
                            'model_detail' => json_encode($model),
                        ]);
                    }

                    $user = auth()->user();
                    $branchIds = $data['branch_ids'] ?? [];
                    if (is_string($branchIds)) {
                        $branchIds = json_decode($branchIds, true);
                    }

                    if ($user->role_id != 1) {
                        // User biasa: hanya boleh update branch miliknya
                        $branchIds = [$user->branch_id];
                        // Hapus hanya service_branches untuk branch user login
                        ServiceBranch::where('service_id', $service->id)
                            ->where('branch_id', $user->branch_id)
                            ->delete();
                    } else {
                        // Super admin: hapus branch yang tidak dipilih
                        ServiceBranch::where('service_id', $service->id)
                            ->whereNotIn('branch_id', array_map(function($b) { return is_array($b) ? $b['id'] : $b; }, $branchIds))
                            ->delete();
                    }

                    // Insert/update service_branches yang dipilih
                    foreach ($branchIds as $branch) {
                        $branchData = Branch::find(is_array($branch) ? $branch['id'] : $branch);
                        $flatRate = $branchData ? $branchData->flat_rate : 0;
                        // $inputPrice = isset($data['price']) ? $data['price'] : null;
                        $inputPrice = isset($request->price) ? $request->price : null;
                        $price = $inputPrice !== null ? $inputPrice : round($data['service_time'] * $flatRate);

                        ServiceBranch::updateOrCreate(
                            [
                                'service_id' => $service->id,
                                'branch_id' => is_array($branch) ? $branch['id'] : $branch,
                            ],
                            [
                                'price' => $price,
                            ]
                        );
                    }

                    $service = Service::with(['models', 'division', 'subDivision', 'branch'])->find($id);
                    return successResp("Berhasil menyimpan data", ['service' => $service]);
                } else {
                    return errorResp("Gagal menyimpan data",422);
                }
            } else {
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $data = Service::find($id);
            if ($data) {
                $data->delete();

                /* Delete service models */
                ServiceModel::where('service_id', $data->id)->delete();

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
