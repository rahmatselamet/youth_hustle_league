<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\WorkOrderRequest;
use App\Models\WorkOrder;

class WorkOrderRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //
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
            $requests = $request->has('requests') ? $request->requests : [$request->all()];
            $messages = [];
            $wo_id = null;
            foreach ($requests as $req) {
                $validator = Validator::make($req, [
                    'work_order_id' => 'required',
                    'type' => 'required',
                    'request' => 'required',
                ]);
                if ($validator->fails()) {
                    $messages[] = implode(",", $validator->messages()->all());
                    continue;
                }
                $data = $req;
                unset($data['id']);
                if (isset($data['image']) && $data['image']) {
                    if (is_file($data['image']) || (is_object($data['image']) && method_exists($data['image'], 'getClientOriginalName'))) {
                        // $image = doUpload($data['image']);

                        // Ambil menu dan branch_id dari $req
                        $menu = isset($req['menu']) ? $req['menu'] : 'wo_request';
                        $branch_id = isset($req['branch_id']) ? $req['branch_id'] : null;
                        $image = doUpload($data['image'], $menu, $branch_id);

                        if (!is_array($image)) {
                            $messages[] = $image;
                            continue;
                        }
                        $data['image'] = $image['filename'];
                    }
                }
                $data['status'] = 'open';
                $store = WorkOrderRequest::create($data);
                $wo_id = $data['work_order_id']; // ambil id WO untuk notif
            }
            // Kirim notif hanya sekali jika ada request berhasil
            if ($wo_id && count($messages) < count($requests)) {
                $wo = \App\Models\WorkOrder::find($wo_id);
                if($wo){
                    pushNotif([
                        "branch_id" => $wo->branch_id,
                        "user_id" => $wo->created_by_id,
                        "title" => "New Request Work Order",
                        "message" => "There are new requests for work order ".$wo->vehicle_detail->vehicle_number.", please check",
                        "module_type" => "WO",
                        "module_id" => $wo->id
                    ]);
                }
            }
            if (count($messages)) {
                return errorResp(implode(", ", $messages), 422);
            }
            return successResp("All requests have been created");
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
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
                'work_order_id' => 'required',
                'type' => 'required',
                'request' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $data = WorkOrderRequest::find($id);
            if ($data) {
                $req = $request->all();
                unset($req['id']);

                if($request->hasFile('image')){
                    // Hapus foto lama jika ada
                    if ($data->image) {
                        $oldFile = str_replace(asset('storage/'), '', $data->image);
                        Storage::disk('public')->delete($oldFile);
                    }

                    // Ambil menu dan branch_id dari $req
                    $menu = isset($req['menu']) ? $req['menu'] : 'wo_request';
                    $branch_id = isset($req['branch_id']) ? $req['branch_id'] : null;
                    $image = doUpload($request->image, $menu, $branch_id);

                    // $image = doUpload($request->image);
                    if(!is_array($image)){
                        return errorResp($image,422);
                    }
                    $req['image'] = $image['filename'];
                }

                $update = $data->update($req);
                if ($update) {

                    $wo = WorkOrder::find($request->work_order_id);
                    if($wo){
                        pushNotif([
                            "branch_id" => $wo->branch_id,
                            "user_id" => $wo->created_by_id,
                            "title" => "Request Work Order",
                            "message" => "There is a change data for request work order ".$wo->vehicle_detail->vehicle_number.", please check",
                            "module_type" => "WO",
                            "module_id" => $wo->id
                        ]);
                    }
                    
                    return successResp("Data has been updated");
                } else {
                    return errorResp("Error while saving data",422);
                }
            } else {
                return errorResp("Data not found",422);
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
    public function delete($id)
    {
        try {
            $data = WorkOrderRequest::find($id);
            if ($data) {
                $data->delete();

                return successResp("Successfully deleted data");
            }else{
                return errorResp("Data not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function done($id)
    {
        try {
            $data = WorkOrderRequest::find($id);
            if ($data) {
                $data->status = "done";
                $data->save();

                $wo = WorkOrder::find($data->work_order_id);
                if($wo){
                    pushNotif([
                        "branch_id" => $wo->branch_id,
                        "user_id" => $wo->karu_id,
                        "title" => "Request Work Order",
                        "message" => "Your request for work order ".$wo->vehicle_detail->vehicle_number." has been approved",
                        "module_type" => "WO",
                        "module_id" => $wo->id
                    ]);
                }

                return successResp("Successfully saved data");
            }else{
                return errorResp("Data not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function reject($id)
    {
        try {
            $data = WorkOrderRequest::find($id);
            if ($data) {
                $data->status = "reject";
                $data->save();

                $wo = WorkOrder::find($data->work_order_id);
                if($wo){
                    pushNotif([
                        "branch_id" => $wo->branch_id,
                        "user_id" => $wo->karu_id,
                        "title" => "Request Work Order",
                        "message" => "Your request for work order ".$wo->vehicle_detail->vehicle_number." has been rejected",
                        "module_type" => "WO",
                        "module_id" => $wo->id
                    ]);
                }
                return successResp("Successfully saved data");
            }else{
                return errorResp("Data not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
