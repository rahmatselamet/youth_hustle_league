<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Asset;

class AssetController extends Controller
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
            $query = Asset::with(['assetType', 'branch','supplier'])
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
                'supplier_id' => 'required',
                'name' => 'required',
                'brand' => 'required',
                'model' => 'required',
                'type' => 'required',
                'serial_number' => 'required',
                'acquisition_value' => 'required',
                'residual_value' => 'required',
                'asset_location' => 'required',
                // 'asset_type_id' => 'required',
                'purchase_date' => 'required',
                'usedby_date' => 'required',
                'condition' => 'required',
                'acquisition_method' => 'required',
                'economic_age' => 'required',
                // 'photo' => 'required|mimes:jpeg,jpg,png,gif', // <-- dijadiin required
                'photo' => 'nullable',
                'branch_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $data = $request->all();
            $data['asset_number']= now();

            if($request->hasFile('photo')){
                // $photo = doUpload($request->photo);
                $photo = doUpload($request->photo, 'asset', $request->branch_id);
                if(!is_array($photo)){
                    return errorResp($photo,422);
                }
                $data['photo'] = $photo['filename'];
            }

            /* Insert to service table */
            $store = Asset::create($data);
            if ($store) {
                return successResp("Asset has been created");
            } else {
                return errorResp("Error while saving asset",422);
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
            $query = Asset::with(['assetType','supplier'])->find($id);
            if ($query) {
                return successResp("",$query);
            } else {
                return errorResp("Asset not found",422);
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
                'supplier_id' => 'required',
                'name' => 'required',
                'brand' => 'required',
                'model' => 'required',
                'type' => 'required',
                'serial_number' => 'required',
                'acquisition_value' => 'required',
                'residual_value' => 'required',
                'asset_location' => 'required',
                'asset_type_id' => 'required',
                'purchase_date' => 'required',
                'usedby_date' => 'required',
                'condition' => 'required',
                'acquisition_method' => 'required',
                'economic_age' => 'required',
                // 'photo' => 'mimes:jpeg,jpg,png,gif',
                // 'branch_id' => 'required',
                'photo' => 'nullable',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $service = Asset::find($id);
            if ($service) {
                $data = $request->all();

                /* Upload photo if request has file */
                if($request->hasFile('photo')){
                    // $photo = doUpload($request->photo);
                    $photo = doUpload($request->photo, 'asset', $service->branch_id);
                    if(!is_array($photo)){
                        return errorResp($photo,422);
                    }
                    $data['photo'] = $photo['filename'];
                }

                $update = $service->update($data);
                if ($update) {
                    return successResp("Asset has been updated");
                } else {
                    return errorResp("Error while saving asset",422);
                }
            } else {
                return errorResp("Asset not found",422);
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
            $data = Asset::find($id);
            if ($data) {
                $data->delete();
                return successResp("Asset has been deleted");
            }else{
                return errorResp("Asset not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
