<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Type;
use App\Models\Brand;
use App\Models\Models;
use App\Models\Color;
use App\Models\Vehicle;

class VehicleController extends Controller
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
            $query = Vehicle::has("customer_detail")
                        ->with('customer_detail')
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
                'vehicle_number' => 'required',
                'brand_id' => 'required',
                'type_id' => 'required',
                'model_id' => 'required',
                'chassis_number' => 'required',
                'engine_number' => 'required',
                'transmission' => 'required',
                'color_id' => 'required',
                'stnk_date' => 'required',
                'branch_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $vehicle = Vehicle::where("vehicle_number", $request->vehicle_number)->count();
            if($vehicle){
                return errorResp("Vehicle Number is exist",422);
            }

            // Cek duplikat chassis_number
            $chassis = Vehicle::where("chassis_number", $request->chassis_number)->count();
            if($chassis){
                return errorResp("Chassis Number is exist",422);
            }

            // Cek duplikat engine_number
            $engine = Vehicle::where("engine_number", $request->engine_number)->count();
            if($engine){
                return errorResp("Engine Number is exist",422);
            }

            $brand = Brand::find($request->brand_id);
            if(!$brand){
                return errorResp("Brand not found",422);
            }

            $type = Type::find($request->type_id);
            if(!$type){
                return errorResp("Type not found",422);
            }

            $model = Models::find($request->model_id);
            if(!$model){
                return errorResp("Model not found",422);
            }

            $color = Color::find($request->color_id);
            if(!$color){
                return errorResp("Color not found",422);
            }

            $data = $request->all();
            /* Insert to vehicle table */
            $data['code'] = now();
            $data['submission_date'] = now();
            $data['brand_detail'] = json_encode($brand);
            $data['type_detail'] = json_encode($type);
            $data['model_detail'] = json_encode($model);
            $data['color_detail'] = json_encode($color);
            $store = Vehicle::create($data);
            if ($store) {
                $vehicle = Vehicle::with(['customer_detail'])->find($store->id);
                return successResp("Berhasil menyimpan data", ['vehicle' => $vehicle]);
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
            $query = Vehicle::with(['customer_detail'])->find($id);
            if ($query) {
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
                'vehicle_number' => 'required',
                'brand_id' => 'required',
                'type_id' => 'required',
                'model_id' => 'required',
                'chassis_number' => 'required',
                'engine_number' => 'required',
                'transmission' => 'required',
                'color_id' => 'required',
                'stnk_date' => 'required',
                'branch_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $brand = Brand::find($request->brand_id);
            if(!$brand){
                return errorResp("Brand not found",422);
            }

            $type = Type::find($request->type_id);
            if(!$type){
                return errorResp("Type not found",422);
            }

            $model = Models::find($request->model_id);
            if(!$model){
                return errorResp("Model not found",422);
            }

            $color = Color::find($request->color_id);
            if(!$color){
                return errorResp("Color not found",422);
            }

            $vehicle = Vehicle::where("id", "!=", $id)
                        ->where("vehicle_number", $request->vehicle_number)
                        ->count();
            if($vehicle){
                return errorResp("Vehicle Number is exist",422);
            }

            // Cek duplikat chassis_number
            $chassis = Vehicle::where("id", "!=", $id)
                        ->where("chassis_number", $request->chassis_number)
                        ->count();
            if($chassis){
                return errorResp("Chassis Number is exist",422);
            }

            // Cek duplikat engine_number
            $engine = Vehicle::where("id", "!=", $id)
                        ->where("engine_number", $request->engine_number)
                        ->count();
            if($engine){
                return errorResp("Engine Number is exist",422);
            }

            $vehicle = Vehicle::find($id);
            if ($vehicle) {
                $data = $request->all();
                $data['brand_detail'] = json_encode($brand);
                $data['type_detail'] = json_encode($type);
                $data['model_detail'] = json_encode($model);
                $data['color_detail'] = json_encode($color);
                $update = $vehicle->update($data);
                if ($update) {
                    $vehicle = Vehicle::with(['customer_detail'])->find($id);
                    return successResp("Berhasil menyimpan data", ['vehicle' => $vehicle]);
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
            $data = Vehicle::find($id);
            if ($data) {
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function moveCustomer(Request $request, $id)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
        ]);

        $vehicle = Vehicle::find($id);
        if (!$vehicle) {
            return errorResp('Vehicle not found', 404);
        }

        $vehicle->customer_id = $request->customer_id;
        $vehicle->save();

        return successResp('Customer updated successfully', $vehicle);
    }
}
