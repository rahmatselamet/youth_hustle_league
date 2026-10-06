<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderService;
use App\Models\WorkOrderAssignment;
use App\Models\WorkOrderComplaint;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Models\User;
use App\Models\Stall;
use App\Models\UnitChecklist;
use App\Models\WorkOrderUnitChecklist;
use App\Models\Inventory;
use App\Models\WorkOrderFacture;
use App\Models\WorkOrderRequest;
use App\Models\MechanicsTimer;
use Carbon\Carbon;
use Auth;
use PDF;

class WorkOrderController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = WorkOrder::with(['branch','parts','services','complaints','assignments','requests'])
                    ->order($request)
                    ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function print($workOrderId, Request $request)
    {
        $data['data'] = WorkOrder::with(['branch','parts','services','complaints','customer'])->find($workOrderId);
        $data['req'] = $request->all();
        if(!$data['data']){
            abort('404');
        }
        $template = $data['data']->status == 'draft' ? 'pdf.estimation' : 'pdf.work_order';
        $filename = $data['data']->status == 'draft' ? 'Estimation' : 'Work Order';
        return view($template,$data);
        //$pdf = PDF::loadView($template, $data);
        //return $pdf->stream($filename.' '.$data['data']->no.'.pdf');
    }

    public function printImage($workOrderId, Request $request)
    {
        $data['data'] = WorkOrder::with(['branch','parts','services','complaints','customer'])->find($workOrderId);
        $data['req'] = $request->all();
        if(!$data['data']){
            abort('404');
        }
        // Pilih template sesuai status
        $template = $data['data']->status == 'draft' ? 'pdf.estimation' : 'pdf.work_order';
        $filename = $data['data']->status == 'draft' ? 'Estimation' : 'Work Order';

        $pdf = \PDF::loadView($template, $data);
        $output = $pdf->output();

        // Convert PDF to Image
        return \App\Helpers\PdfHelper::pdfToImage($output, $filename.' '.$data['data']->no.'.jpg');
    }

    public function show($id,Request $request){
        try {
            $query = WorkOrder::with(['branch','parts','services','complaints','assignments','unit_checklists','requests']);
            if(is_numeric($id)){
                $query = $query->find($id);
            } else{
                $query = $query->where('no', '=', $id)->first();
            }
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
                'type' => 'required',
                'date' => 'required',
                'expired_at' => 'required',
                'vehicle_id' => 'required',
                'customer_id' => 'required',
                'grand_total' => 'required',
                'estimation_time' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            if(count($request->services) == 0){
                return errorResp("Work order should be have minimum one service", 422);
            }

            $customer = Customer::with(['customer_type','city','province'])->find($request->customer_id);
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $vehicle = Vehicle::with('brand')->find($request->vehicle_id);
            if(!$vehicle){
                return errorResp("Vehicle not found",422);
            }

            // --- Tambahan validasi baris kosong ---
            foreach ($request->services as $service) {
                if (!isset($service['service']['id']) || !$service['service']['id']) {
                    return errorResp("All service rows must be filled. Please select a service.", 422);
                }
            }
            foreach ($request->parts as $part) {
                if (!isset($part['part']['id']) || !$part['part']['id']) {
                    return errorResp("All part rows must be filled. Please select a part.", 422);
                }
            }

            $user = Auth::user();
            $WorkOrder = new WorkOrder;
            $WorkOrder->branch_id = $user->branch_id;
            $WorkOrder->no = date('ymdhis');
            $WorkOrder->date = Carbon::parse($request->date)->format('Y-m-d');
            $WorkOrder->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
            $WorkOrder->submission_date = isValidReq($request, 'submission_date') ? Carbon::parse($request->submission_date)->format('Y-m-d') : null;
            $WorkOrder->type = $request->type;
            $WorkOrder->vehicle_id = $request->vehicle_id;
            $WorkOrder->vehicle_detail = json_encode($vehicle);
            $WorkOrder->customer_id = $request->customer_id;
            $WorkOrder->customer_detail = json_encode($customer);
            $WorkOrder->pic_name = isValidReq($request, 'pic_name') ? $request->pic_name : '';
            $WorkOrder->pic_phone = isValidReq($request, 'pic_phone') ? $request->pic_phone : '';
            $WorkOrder->odometer_in = isValidReq($request, 'odometer_in') ? $request->odometer_in : 0;
            $WorkOrder->stooring_detail = isValidReq($request, 'stooring_detail') ? json_encode($request->stooring_detail) : null ;
            $WorkOrder->grand_total = toInteger($request->grand_total);
            $WorkOrder->estimation_time = generateNumber($request->estimation_time);
            $WorkOrder->estimation_cost = isValidReq($request, 'estimation_cost') ? $request->estimation_cost : 0;
            $WorkOrder->complaint = $request->complaint;
            $WorkOrder->instruction = $request->instruction;
            $WorkOrder->status = $request->status;
            $WorkOrder->created_by_id = $user->id;
            $WorkOrder->created_by = json_encode($user);
            if ($WorkOrder->status == 'draft') {
                $WorkOrder->estimation_created_by_id = $user->id;
                $WorkOrder->estimation_created_by = json_encode($user);
            }
            $WorkOrder->status_unit_checklist = "open";
            $WorkOrder->sa_status = "open";
            $WorkOrder->foreman_status = "open";
            $WorkOrder->mechanic_status = "waiting_assigment";
            $WorkOrder->status_complaints = is_array($request->complaints) && count($request->complaints) > 0 ? 'open' : 'done';
            $WorkOrder->partman_status = is_array($request->parts) && count($request->parts) > 0 ? 'open' : 'done';
            $WorkOrder->estimation_note = isValidReq($request, 'estimation_note') ? $request->estimation_note : '';

            // waranty
            $WorkOrder->main_operation = isValidReq($request, 'main_operation') ? $request->main_operation : '';
            $WorkOrder->ofp = isValidReq($request, 'ofp') ? $request->ofp : '';
            // $WorkOrder->service_history = isValidReq($request, 'service_history') ? $request->service_history : '';
            // $WorkOrder->form_delta = isValidReq($request, 'form_delta') ? $request->form_delta : '';
            // $WorkOrder->pwc = isValidReq($request, 'pwc') ? $request->pwc : '';
            // $WorkOrder->file_attacment = isValidReq($request, 'file_attacment') ? $request->file_attacment : '';
            // Sanitize file fields to store only relative path
            $service_history = isValidReq($request, 'service_history') ? $request->service_history : '';
            if ($service_history && (strpos($service_history, 'http://') === 0 || strpos($service_history, 'https://') === 0)) {
                $pos = strpos($service_history, '/storage/');
                if ($pos !== false) {
                    $service_history = substr($service_history, $pos + strlen('/storage/'));
                }
            }
            $WorkOrder->service_history = $service_history;

            $form_delta = isValidReq($request, 'form_delta') ? $request->form_delta : '';
            if ($form_delta && (strpos($form_delta, 'http://') === 0 || strpos($form_delta, 'https://') === 0)) {
                $pos = strpos($form_delta, '/storage/');
                if ($pos !== false) {
                    $form_delta = substr($form_delta, $pos + strlen('/storage/'));
                }
            }
            $WorkOrder->form_delta = $form_delta;

            $pwc = isValidReq($request, 'pwc') ? $request->pwc : '';
            if ($pwc && (strpos($pwc, 'http://') === 0 || strpos($pwc, 'https://') === 0)) {
                $pos = strpos($pwc, '/storage/');
                if ($pos !== false) {
                    $pwc = substr($pwc, $pos + strlen('/storage/'));
                }
            }
            $WorkOrder->pwc = $pwc;

            $file_attacment = isValidReq($request, 'file_attacment') ? $request->file_attacment : '';
            if ($file_attacment && (strpos($file_attacment, 'http://') === 0 || strpos($file_attacment, 'https://') === 0)) {
                $pos = strpos($file_attacment, '/storage/');
                if ($pos !== false) {
                    $file_attacment = substr($file_attacment, $pos + strlen('/storage/'));
                }
            }
            $WorkOrder->file_attacment = $file_attacment;

            if( $WorkOrder->save() ){
                $WorkOrder->setParts($WorkOrder->id, $request->parts);
                $WorkOrder->setServices($WorkOrder->id, $request->services);
                $WorkOrder->setComplaints($WorkOrder->id, $request->complaints);
                WorkOrderController::syncWorkOrderStatus($WorkOrder->id);
                $WorkOrder = WorkOrder::with(['parts','services'])->find($WorkOrder->id);
                return successResp("Berhasil menyimpan data", ["work_order" => $WorkOrder]);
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
                'type' => 'required',
                'vehicle_id' => 'required',
                'customer_id' => 'required',
                'vehicle_id' => 'required',
                'grand_total' => 'required',
                'estimation_time' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            if(count($request->services) == 0){
                return errorResp("Work order should be have minimum one service", 422);
            }

            $customer = Customer::with(['customer_type','city','province'])->find($request->customer_id);
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $vehicle = Vehicle::with('brand')->find($request->vehicle_id);
            if(!$vehicle){
                return errorResp("Vehicle not found",422);
            }

            // --- Tambahan validasi baris kosong ---
            foreach ($request->services as $service) {
                if (!isset($service['service']['id']) || !$service['service']['id']) {
                    return errorResp("All service rows must be filled. Please select a service.", 422);
                }
            }
            foreach ($request->parts as $part) {
                if (!isset($part['part']['id']) || !$part['part']['id']) {
                    return errorResp("All part rows must be filled. Please select a part.", 422);
                }
            }

            $user = Auth::user();
            $WorkOrder = WorkOrder::with(['parts','services'])
                            ->whereIn("status",["draft","pending","on_progress","checking_karu","checking_sa"])
                            ->where("id", $id)
                            ->first();
            if($WorkOrder){
                $status = $WorkOrder->status;
                $WorkOrder->submission_date = isValidReq($request, 'submission_date') ? Carbon::parse($request->submission_date)->format('Y-m-d') : null;
                $WorkOrder->type = $request->type;
                $WorkOrder->vehicle_id = $request->vehicle_id;
                $WorkOrder->vehicle_detail = json_encode($vehicle);
                $WorkOrder->customer_id = $request->customer_id;
                $WorkOrder->customer_detail = json_encode($customer);
                $WorkOrder->pic_name = isValidReq($request, 'pic_name') ? $request->pic_name : '';
                $WorkOrder->pic_phone = isValidReq($request, 'pic_phone') ? $request->pic_phone : '';
                $WorkOrder->odometer_in = isValidReq($request, 'odometer_in') ? $request->odometer_in : 0;
                $WorkOrder->stooring_detail = isValidReq($request, 'stooring_detail') ? json_encode($request->stooring_detail) : null ;
                $WorkOrder->grand_total = toInteger($request->grand_total);
                $WorkOrder->estimation_time = generateNumber($request->estimation_time);
                $WorkOrder->estimation_cost = isValidReq($request, 'estimation_cost') ? $request->estimation_cost : 0;
                $WorkOrder->instruction = $request->instruction;
                $WorkOrder->updated_by_id = $user->id;
                $WorkOrder->updated_by = json_encode($user);
                $WorkOrder->estimation_note = isValidReq($request, 'estimation_note') ? $request->estimation_note : '';
                
                if($status != 'draft' && $status != 'pending'){
                    if($request->type == 'Return'){
                        $branch = Branch::find($WorkOrder->branch_id);
                        if($branch && $WorkOrder->wo_return_number){
                            $WorkOrder->wo_return_number = 'UR'. $branch->code . date('ym') . str_pad($WorkOrder->id, 4, '0', STR_PAD_LEFT);
                        }
                        $WorkOrder->status = "on_progress";
                    }
                }

                // waranty
                $WorkOrder->main_operation = isValidReq($request, 'main_operation') ? $request->main_operation : '';
                $WorkOrder->ofp = isValidReq($request, 'ofp') ? $request->ofp : '';
                // $WorkOrder->service_history = isValidReq($request, 'service_history') ? $request->service_history : '';
                // $WorkOrder->form_delta = isValidReq($request, 'form_delta') ? $request->form_delta : '';
                // $WorkOrder->pwc = isValidReq($request, 'pwc') ? $request->pwc : '';
                // $WorkOrder->file_attacment = isValidReq($request, 'file_attacment') ? $request->file_attacment : '';
                // Sanitize file fields to store only relative path
                $service_history = isValidReq($request, 'service_history') ? $request->service_history : '';
                if ($service_history && (strpos($service_history, 'http://') === 0 || strpos($service_history, 'https://') === 0)) {
                    $pos = strpos($service_history, '/storage/');
                    if ($pos !== false) {
                        $service_history = substr($service_history, $pos + strlen('/storage/'));
                    }
                }
                $WorkOrder->service_history = $service_history;

                $form_delta = isValidReq($request, 'form_delta') ? $request->form_delta : '';
                if ($form_delta && (strpos($form_delta, 'http://') === 0 || strpos($form_delta, 'https://') === 0)) {
                    $pos = strpos($form_delta, '/storage/');
                    if ($pos !== false) {
                        $form_delta = substr($form_delta, $pos + strlen('/storage/'));
                    }
                }
                $WorkOrder->form_delta = $form_delta;

                $pwc = isValidReq($request, 'pwc') ? $request->pwc : '';
                if ($pwc && (strpos($pwc, 'http://') === 0 || strpos($pwc, 'https://') === 0)) {
                    $pos = strpos($pwc, '/storage/');
                    if ($pos !== false) {
                        $pwc = substr($pwc, $pos + strlen('/storage/'));
                    }
                }
                $WorkOrder->pwc = $pwc;

                $file_attacment = isValidReq($request, 'file_attacment') ? $request->file_attacment : '';
                if ($file_attacment && (strpos($file_attacment, 'http://') === 0 || strpos($file_attacment, 'https://') === 0)) {
                    $pos = strpos($file_attacment, '/storage/');
                    if ($pos !== false) {
                        $file_attacment = substr($file_attacment, $pos + strlen('/storage/'));
                    }
                }
                $WorkOrder->file_attacment = $file_attacment;
                $WorkOrder->dpc = isValidReq($request, 'dpc') ? $request->dpc : '';
                
                if( $WorkOrder->save() ){
                    
                    $WorkOrder->setParts($WorkOrder->id, $request->parts);
                    $WorkOrder->setServices($WorkOrder->id, $request->services);
                    $WorkOrder->setComplaints($WorkOrder->id, $request->complaints);
                    WorkOrderController::syncWorkOrderStatus($WorkOrder->id);


                    // check status
                    $part = WorkOrderPart::where("work_order_id", $WorkOrder->id)->where("partman_status", 1)->count();
                    $service = WorkOrderService::where("work_order_id", $WorkOrder->id)->doesntHave("mechanics")->count();
                    
                    if(!$part){
                        $WorkOrder->partman_status = "done";
                    }

                    if($WorkOrder->status != "draft" && $WorkOrder->status != "pending" && ($part || $service)){
                        if($part){
                            $WorkOrder->status = "on_progress";
                            $WorkOrder->sa_status = "done";
                            $WorkOrder->partman_status = "open";
                        }

                        if($service){
                            $WorkOrder->status = "on_progress";
                            $WorkOrder->sa_status = "done";
                            $WorkOrder->foreman_status = "open";
                            $WorkOrder->mechanic_status = "waiting_assigment";
                        }
                        $WorkOrder->save();
                    }


                    $WorkOrder = WorkOrder::with(['parts','services'])->find($WorkOrder->id);
                    // send notif
                    pushNotif([
                        "branch_id" => $WorkOrder->branch_id,
                        "user_id" => $WorkOrder->karu_id,
                        "title" => "Work Order Changed",
                        "message" => "There has been a data change in work order with vehicle number ".$WorkOrder->vehicle_detail->vehicle_number.", pleasee check!",
                        "module_type" => "WO",
                        "module_id" => $WorkOrder->id
                    ]);

                    if($WorkOrder->partman_status == 'open'){
                        $users = getUserByActions("setting_part");
                        foreach($users as $user){
                            pushNotif([
                                "branch_id" => $WorkOrder->branch_id,
                                "user_id" => $user->id,
                                "title" => "Work Order Changed",
                                "message" => "There has been a data change in work order with vehicle number ".$WorkOrder->vehicle_detail->vehicle_number.", pleasee check!",
                                "module_type" => "WO",
                                "module_id" => $WorkOrder->id
                            ]);
                        }
                    }

                    return successResp("Berhasil menyimpan data", ["work_order" => $WorkOrder]);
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

    public function updateByPartman($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'parts' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $error = "";
            foreach($request->parts as $v){
                if ($v['price'] < $v['part']['hpp']) {
                    $error =  "" . $v['part']['code'] . " cannot be less than \"Base Price\".";
                }

                // if (($v['price'] - ($v['part']['maximum_discount'] / 100) * $v['price']) < $v['part']['hpp']) {
                //     $error =  "" . $v['part']['code'] . " cannot be less than \"Minimum Price\".";
                // }

                if ($v['price'] <= ($v['part']['price'] - (($v['part']['price'] * $v['part']['maximum_discount'] / 100) + 1))) {
                    $error =  "" . $v['part']['code'] . " cannot be less than \"Minimum Price\".";
                }
            }
            if($error){
                return errorResp($error,422);
            }

            $user = Auth::user();
            $WorkOrder = WorkOrder::whereIn("status",["draft","pending","on_progress","checking_karu","checking_sa"])
                            ->where("partman_status", "open")
                            ->where("id", $id)
                            ->first();
            if($WorkOrder){
                $WorkOrder->partman_id = $user->id;
                $WorkOrder->partman_detail = json_encode($user);
                $WorkOrder->partman_status = 'open';
                $WorkOrder->grand_total = toInteger($request->grand_total);
                $WorkOrder->estimation_time = $request->estimation_time;
                $WorkOrder->estimation_cost = isValidReq($request, 'estimation_cost') ? $request->estimation_cost : 0;
                $WorkOrder->save();
                $WorkOrder->setParts($WorkOrder->id, $request->parts);
                WorkOrderController::syncWorkOrderStatus($WorkOrder->id);
                return successResp("Berhasil menyimpan data", ["work_order" => $WorkOrder]);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function send($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'odometer_in' => 'required',
                'submission_date' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $user = Auth::user();
            $WorkOrder = WorkOrder::where("status","draft")->where("id",$id)->first();
            if($WorkOrder){
                $WorkOrder->date = date('Y-m-d');
                $WorkOrder->submission_date = isValidReq($request, 'submission_date') ? Carbon::parse($request->submission_date)->format('Y-m-d') : null;
                $WorkOrder->odometer_in = isValidReq($request, 'odometer_in') ? $request->odometer_in : 0;
                $WorkOrder->status = "pending";
                // set as work order. user yang klik sebagai pemilik data
                $WorkOrder->created_by_id = $user->id;
                $WorkOrder->created_by = json_encode($user);
                $WorkOrder->estimation_note = isValidReq($request, 'estimation_note') ? $request->estimation_note : '';
                //$WorkOrder->updated_by_id = $user->id;
                //$WorkOrder->updated_by = json_encode($user);
                if( $WorkOrder->save() ){
                    WorkOrder::generateCode($WorkOrder->id);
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
            $data = WorkOrder::whereIn("status",["draft","pending","on_progress","checking_karu","checking_sa"])
                        ->where("id", $id)
                        ->first();
            if( $data){
                $data->delete();
                $data->parts()->delete();
                $data->services()->delete();
                $data->complaints()->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function unitChecklists(){
        $query  = UnitChecklist::with('childs')->where("parent_id", 0)->get();
        return successResp("",$query);
    }

    public function saveUnitChecklists(Request $request, $wo_id){
        $wo = WorkOrder::find($wo_id);

        // Cek apakah checklist sudah dilakukan (status_unit_checklist == 'done')
        if ($wo && $wo->status_unit_checklist == 'done') {
            // Ambil foreman dari salah satu WorkOrderUnitChecklist
            $wo_checklist = \App\Models\WorkOrderUnitChecklist::where('work_order_id', $wo_id)->first();
            $foreman_name = 'another foreman';
            if ($wo_checklist && $wo_checklist->checked_by) {
                $checked_by = is_string($wo_checklist->checked_by) ? json_decode($wo_checklist->checked_by) : $wo_checklist->checked_by;
                if (is_object($checked_by) && isset($checked_by->name)) {
                    $foreman_name = $checked_by->name;
                }
            }
            return errorResp("Refresh This page. This checklist has been filled in by {$foreman_name}.", 422);
        }

        $checklists = $request->unit_checklists;
        $user = Auth::user();
        $all_checklists = [];
        foreach($checklists as $v){
            $all_checklists[] = $v;
            if(is_array($v['childs'])){
                foreach($v['childs'] as $c){
                    $all_checklists[] = $c;
                }
            }
        }
        foreach($all_checklists as $v){
            $wo_checklist = WorkOrderUnitChecklist::firstOrNew([
                "work_order_id" => $wo_id,
                "unit_checklist_id" => $v['id'],
            ]);
            $wo_checklist->unit_checklist = json_encode($v);
            $wo_checklist->result = isset($v['result']) ? $v['result'] : '-';
            $wo_checklist->is_need_repair = isset($v['is_need_repair']) ? $v['is_need_repair'] : false;
            $wo_checklist->checked_by_id = $user->id;
            $wo_checklist->checked_by = json_encode($user);
            $wo_checklist->updated_by_id = $user->id;
            $wo_checklist->updated_by = json_encode($user);
            $wo_checklist->save();
        }

        // Pastikan karu_id selalu terisi jika checklist sudah diisi
        $wo = WorkOrder::find($wo_id);
        if($wo && empty($wo->karu_id)){
            $wo->karu_id = $user->id;
            $wo->karu_detail = json_encode($user);
            $wo->save();
        }

        $wo = WorkOrder::where("status","on_progress")
                ->where("id",$wo_id)
                ->first();
        if($wo){
            $wo->status_unit_checklist = "done";
            $wo->karu_id = $user->id;
            $wo->karu_detail = json_encode($user);
            $wo->save();
            WorkOrderController::syncWorkOrderStatus($wo_id);
        }

        return successResp("Sucessfully saved unit checklist");
    }

    public function changeStatus($id, Request $request){
        try {
            $data = WorkOrder::with('parts')->find($id);
            if( $data){
                
                if($request->status == 'close'){
                    if($data->status != "checking_sa"){
                        return errorResp("Unable to close work order, work order need to check by Service advisor first",422); 
                    }

                    if(WorkOrderRequest::where("status", "open")->where("work_order_id", $data->id)->count()){
                        return errorResp("Failed to close work order, you need to response all requests from foreman.",422); 
                    }

                    if(WorkOrderComplaint::where("work_order_id", $data->id)->where("status", "open")->count()){
                        return errorResp("Failed to close work order, All Complaint need to be completed.",422); 
                    }

                    if(WorkOrderAssignment::where("work_order_id", $data->id)->whereIn("status", ["waiting_queue","on_progress","pause_progress","finish"])->count()){
                        return errorResp("Failed to close work order, All Service need to be completed.",422); 
                    }
                }

                if($request->status == 'on_progress' && $data->type == 'Warranty' && !$data->dpc){
                    return errorResp("DPC must be filled in before sending work order to foreman.",422); 
                }

                $status = $data->status;
                $data->status = $request->status;
                if($request->has('note')){
                    $data->note = $request->note;
                }
                if($request->has('odometer_out')){
                    $data->odometer_out = $request->odometer_out;
                }
                if($request->status == 'on_progress'){
                    $data->sa_status = "done";
                }
                if($request->status == 'close'){
                    $data->finish_at = date('Y-m-d');
                }
                if($request->has('file')){
                    $data->files = $request->file;
                }
                $data->save();

                // send notif

                if($status == "close" && $data->status == "checking_sa"){
                    // send notif to sa
                    pushNotif([
                        "branch_id" => $data->branch_id,
                        "user_id" => $data->created_by_id,
                        "title" => "Work Order Reopen",
                        "message" => "Work order with vehicle number ".$data->vehicle_detail->vehicle_number." has reopen, please check!",
                        "module_type" => "WO",
                        "module_id" => $data->id
                    ]);
                }

                if($status == "pending" && $data->status == "on_progress"){
                    // send notif to foreman
                    $users = getUserByActions("check");
                    foreach($users as $user){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Work Order",
                            "message" => "There is a new work order for you with vehicle number ".$data->vehicle_detail->vehicle_number.", pleasee check",
                            "module_type" => "WO",
                            "module_id" => $data->id
                        ]);
                    }

                    if(count($data->parts)){
                        //send notif to partman
                        $users = getUserByActions("setting_part");
                        foreach($users as $user){
                            pushNotif([
                                "branch_id" => $user->branch_id,
                                "user_id" => $user->id,
                                "title" => "New Work Order",
                                "message" => "There is a new work order for you with vehicle number ".$data->vehicle_detail->vehicle_number.", pleasee check",
                                "module_type" => "WO",
                                "module_id" => $data->id
                            ]);
                        }
                    }
                }

                if($request->status == 'close'){
                    $users = getUserByMenu(35, "create");
                    foreach($users as $user){
                        if($user->id){
                            pushNotif([
                                "branch_id" => $user->branch_id,
                                "user_id" => $user->id,
                                "title" => "Work Order Closed",
                                "message" => "Work order with vehicle number ".$data->vehicle_detail->vehicle_number." has been closed by the service advisor, please create new facture!",
                                "module_type" => "CREATE_WO_FACTURE",
                                "module_id" => $data->id
                            ]);
                        }
                    }
                }

                return successResp("Succesfully saved data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function changeStatusPayment($id, Request $request){
        try {
            $data = WorkOrder::find($id);
            if( $data){
                $data->status_payment = $request->status_payment;
                $data->save();
                return successResp("Succesfully saved data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function changeStatusPartman($id, Request $request){
        try {
            $data = WorkOrder::where("id", $id)->where("status", "on_progress")->first();
            if( $data){
                if($request->partman_status == 'done'){
                    // check stock
                    $workOrderParts = WorkOrderPart::where("work_order_id", $id)
                                        ->where("partman_status", 1)
                                        ->get();
                    foreach($workOrderParts as $part){
                        $stock = Inventory::getInventoryDataByPartId($part->part_id, $data->branch_id);
                        if($stock < $part->qty){
                            return errorResp("Not enough stock for ". $part->part_name,422);
                        }
                    }

                    // Validasi: semua part harus sudah diisi pickup_by
                    foreach ($workOrderParts as $part) {
                        // pickup_by bisa array atau string tergantung implementasi, cek kosong
                        if (empty($part->pickup_by) || $part->pickup_by == '[]' || $part->pickup_by == '""') {
                            return errorResp("All parts must be filled 'Pickup By' before approve.", 422);
                        }
                    }
                    
                    self::addPartToInventory($id);

                    // check wo progress
                    if($data->mechanic_status == 'done'){
                        $data->status = "checking_sa";
                    }

                    // set pickup by
                    foreach($request->parts as $v){
                        $wo_part = WorkOrderPart::find($v['id']);
                        $wo_part->pickup_by = json_encode($v['pickup_by']);
                        $wo_part->save();
                        WorkOrderController::syncWorkOrderStatus($data->id);
                    }

                    $users = [$data->karu_id, $data->created_by_id];
                    foreach($users as $v){
                        pushNotif([
                            "branch_id" => $data->branch_id,
                            "user_id" => $v,
                            "title" => "Work Order Part Status",
                            "message" => "Your parts for work order with vehicle number ".$data->vehicle_detail->vehicle_number." has been processed",
                            "module_type" => "WO",
                            "module_id" => $data->id
                        ]);
                    }
                }
                $user = Auth::user();
                $data->partman_id = $user->id;
                $data->partman_detail = json_encode($user);
                $data->partman_status = $request->partman_status;
                $data->save();
                WorkOrderController::syncWorkOrderStatus($data->id);

                self::checkWoStatus($data->id);
                
                return successResp("Succesfully saved data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function assignMechanics(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'work_order_id' => 'required',
                'assigments' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $work_order = WorkOrder::where("id", $request->work_order_id)->where("status", "on_progress")->first();
            if($work_order){
                $assigments = $request->assigments;
                $ids = [];
                $wo_service_id = 0;
                foreach($assigments as $v){
                    $assigment = $v['id'] != 0 ? WorkOrderAssignment::find($v['id']) : new WorkOrderAssignment;
                    if($assigment){

                        $mechanic = User::find($v['mechanic_id']);
                        $stall = Stall::find($v['stall_id']);

                        $assigment->work_order_id = $request->work_order_id;
                        $assigment->work_order_service_id = $v['work_order_service_id'];
                        $assigment->mechanic_id = $v['mechanic_id'];
                        $assigment->mechanic = json_encode($mechanic);
                        $assigment->stall_id = $v['stall_id'];
                        $assigment->stall = json_encode($stall);

                        // Hanya set status ke waiting_queue jika assignment baru
                        if (!$assigment->exists) {
                            $assigment->status = "waiting_queue";
                        }
                        // Jika assignment lama, JANGAN ubah status apapun (biarkan status lama tetap)
                        $assigment->save();
                        $ids[] = $assigment->id;
                    }

                    $wo_service_id = $v['work_order_service_id'];
                }
                if(count($ids)){
                    WorkOrderAssignment::where("work_order_id", $request->work_order_id)
                        ->where("work_order_service_id", $wo_service_id)
                        ->whereNotIn("id", $ids)
                        ->delete();
                }

                $work_order->mechanic_status = "waiting_queue";
                $work_order->foreman_status = 'done';
                $work_order->save();
                WorkOrderController::syncWorkOrderStatus($request->work_order_id);

                // send notif
                $users = WorkOrderAssignment::where("work_order_id", $request->work_order_id)
                            ->where("work_order_service_id", $wo_service_id)
                            ->get();
                foreach($users as $user){
                    pushNotif([
                        "branch_id" => $work_order->branch_id,
                        "user_id" => $user->mechanic_id,
                        "title" => "New Assigment",
                        "message" => "There is new job for you, please check Work order with vehicle number ".$work_order->vehicle_detail->vehicle_number."!",
                        "module_type" => "WO",
                        "module_id" => $work_order->id
                    ]);
                }
                return successResp("Berhasil menyimpan data mekanik");
            } else {
                return errorResp("Work order tidak ditemukan", 404);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function startProgress(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'work_order_id' => 'required',
                'work_order_assignment_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $work_order = WorkOrder::where("id", $request->work_order_id)
                            ->where("status", "on_progress")
                            ->first();
            $work_order_assignment = WorkOrderAssignment::where("id", $request->work_order_assignment_id)->whereIn("status", ["waiting_queue","pause_progress"])->first();
            if($work_order && $work_order_assignment){
                // check apakah sudah melakukan unit checklist
                if($work_order->status_unit_checklist == 'open'){
                    return errorResp("Please finish unit checklist", 400);
                }

                // check apakah mekanik sedang ada task yg berjalan
                $existingtask = WorkOrderAssignment::where("mechanic_id", $work_order_assignment->mechanic_id)
                    ->where("status", "on_progress")
                    ->count();
                if($existingtask > 0){
                    return errorResp("You have a task in progress, pleasee stop the task to continue", 400);
                }

                $work_order_assignment->status = "on_progress";
                if(!$work_order_assignment->start_at){
                    $work_order_assignment->start_at = now();
                }
                $work_order_assignment->save();

                MechanicsTimer::setTimer($work_order_assignment->id);

                // save wo
                $work_order->mechanic_status = 'processing';
                $work_order->save();
                WorkOrderController::syncWorkOrderStatus($request->work_order_id);
                return successResp("Successfully saved data");
            } else {
                return errorResp("Work order can not be found", 404);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function pauseProgress(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'work_order_id' => 'required',
                'work_order_assignment_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $work_order = WorkOrder::where("id", $request->work_order_id)
                            ->where("status", "on_progress")
                            ->first();
            $work_order_assignment = WorkOrderAssignment::where("id", $request->work_order_assignment_id)->where("status", "on_progress")->first();
            if($work_order && $work_order_assignment){
                $work_order_assignment->status = "pause_progress";
                $work_order_assignment->save();
                WorkOrderController::syncWorkOrderStatus($request->work_order_id);
                MechanicsTimer::setTimer($work_order_assignment->id);
                return successResp("Successfully saved data");
            } else {
                return errorResp("Work order can not be found", 404);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function finishProgress(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'work_order_id' => 'required',
                'work_order_assignment_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $work_order = WorkOrder::where("id", $request->work_order_id)
                            ->where("status", "on_progress")
                            ->first();
            $work_order_assignment = WorkOrderAssignment::where("id", $request->work_order_assignment_id)->whereIn("status", ["on_progress","pause_progress"])->first();
            if($work_order && $work_order_assignment){

                // validation
                $on_progress_mechanic = WorkOrderAssignment::where("work_order_id", $request->work_order_id)
                                            ->whereIn("status",["waiting_queue","on_progress","pause_progress"])
                                            ->count();
                if($on_progress_mechanic == 1 && $work_order->partman_status !== 'done'){
                    return errorResp("Can not finish progress, Waiting partman to process sparepart", 400);
                }

                MechanicsTimer::setTimer($work_order_assignment->id);

                $work_order_assignment->time = MechanicsTimer::getTotalTime($work_order_assignment->id);
                $work_order_assignment->status = "finish";
                $work_order_assignment->finish_at = now();
                $work_order_assignment->save();
                WorkOrderController::syncWorkOrderStatus($request->work_order_id);
                
                // check pending service
                if(!WorkOrderService::where("work_order_id", $request->work_order_id)->doesntHave('mechanics')->count()){
                    // check all progress
                    $all_assignments = WorkOrderAssignment::where("work_order_id", $request->work_order_id)->count();
                    $all_assignment_finished = WorkOrderAssignment::where("work_order_id", $request->work_order_id)
                                                        ->whereIn("status",["done","finish"])
                                                        ->count();
                    if($all_assignments == $all_assignment_finished){
                        $work_order->status = "checking_karu";
                        $work_order->mechanic_status = 'review_foreman';
                        $work_order->save();
                        WorkOrderController::syncWorkOrderStatus($request->work_order_id);

                        pushNotif([
                            "branch_id" => $work_order->branch_id,
                            "user_id" => $work_order->karu_id,
                            "title" => "Work Order Status",
                            "message" => "Job has been completed by the mechanic please check Work order with vehicle number ".$work_order->vehicle_detail->vehicle_number."!",
                            "module_type" => "WO",
                            "module_id" => $work_order->id
                        ]);
                    }
                }
                return successResp("Successfully saved data");
            } else {
                return errorResp("Work order can not be found", 404);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function checkAllProgress($wo_id){
        $work_order = WorkOrder::find($wo_id);

        $all_service_done = false;
        $all_complaint_done = false;

        // check all progress complaint
        $all_complaint = WorkOrderComplaint::where("work_order_id", $wo_id)->count();
        $all_complaint_finished = WorkOrderComplaint::where("work_order_id", $wo_id)
                                            ->where("status","done")
                                            ->count();
        if($all_complaint == $all_complaint_finished){
            $work_order->status_complaints = "done";
            $all_complaint_done = true;
        }

        // check all progress
        $all_assignments = WorkOrderAssignment::where("work_order_id", $wo_id)
                                    ->has('work_order_service')
                                    ->count();
        $all_assignment_finished = WorkOrderAssignment::where("work_order_id", $wo_id)
                                            ->where("status","done")
                                            ->has('work_order_service')
                                            ->count();
        if($all_assignments == $all_assignment_finished){
            $all_service_done = true;
        }

        if($all_complaint_done && $all_service_done){
            $work_order->status = "checking_sa";

            pushNotif([
                "branch_id" => $work_order->branch_id,
                "user_id" => $work_order->created_by_id,
                "title" => "Work Order Status",
                "message" => "Work order with vehicle number ".$work_order->vehicle_detail->vehicle_number." has been checked by the foreman, please check!",
                "module_type" => "WO",
                "module_id" => $work_order->id
            ]);
        }
        $work_order->save();
    }

    public function completeProgress(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'work_order_id' => 'required',
                'work_order_assignment_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $work_order = WorkOrder::with('parts')
                                ->where("id", $request->work_order_id)
                                ->where("status", "checking_karu")
                                ->first();
            $work_order_assignment = WorkOrderAssignment::where("id", $request->work_order_assignment_id)
                                        ->where("status", "finish")
                                        ->first();
            if($work_order && $work_order_assignment){

                // if(!$work_order->files && count($work_order->parts) > 0){
                //     return errorResp("You need to upload used part image first",422);
                // }
                // add advice to service
                $wo_service = WorkOrderService::find($work_order_assignment->work_order_service_id);
                if($wo_service){
                    $wo_service->advice = $request->advice;
                    $wo_service->save();
                }

                $work_order_assignment->status = "done";
                $work_order_assignment->save();
                WorkOrderController::syncWorkOrderStatus($request->work_order_id);

                self::checkAllProgress($request->work_order_id);
                self::checkWoStatus($request->work_order_id);

                return successResp("Successfully saved data");
            } else {
                return errorResp("Work order can not be found", 404);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function completeComplaint(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'work_order_id' => 'required',
                'work_order_complaint_id' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $work_order = WorkOrder::where("id", $request->work_order_id)
                            ->where("status", "checking_karu")
                            ->first();
            $work_order_complaint = WorkOrderComplaint::find($request->work_order_complaint_id);
            if($work_order && $work_order_complaint){
                $work_order_complaint->status = "done";
                $work_order_complaint->save();

                self::checkAllProgress($request->work_order_id);
                WorkOrderController::syncWorkOrderStatus($request->work_order_id);
                return successResp("Successfully saved data");
            } else {
                return errorResp("Work order can not be found", 404);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    // public function uploadSecondPart($id, Request $request){
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'file' => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             return errorResp(implode(",",$validator->messages()->all()),422);
    //         }
    //         $data = WorkOrder::where("id", $id)
    //                     ->where("status", "checking_karu")
    //                     ->first();
    //         if( $data){
    //             // Hapus file lama jika ada
    //             if ($data->files) {
    //                 $oldPath = parse_url($data->files, PHP_URL_PATH); // dapatkan path dari url
    //                 $oldFile = public_path($oldPath);
    //                 if (file_exists($oldFile)) {
    //                     @unlink($oldFile);
    //                 }
    //             }

    //             $file = doUpload($request->file);
    //             if(!is_array($file)){
    //                 return errorResp($file,422);
    //             }
    //             $file = asset('storage/'.getOriginalName($file['filename']));

    //             $data->files = $file;
    //             $data->save();
    //             return successResp("Succesfully saved data");
    //         }else{
    //             return errorResp("Data tidak ditemukan",422);
    //         }
    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }

    public function uploadSecondPart($id, Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }
            $data = WorkOrder::where("id", $id)
                        ->where("status", "checking_karu")
                        ->first();
            if( $data){
                // Hapus file lama jika ada
                if ($data->files) {
                    $oldFile = $data->files;
                    if (strpos($oldFile, '/storage/') !== false) {
                        $oldFile = substr($oldFile, strpos($oldFile, '/storage/') + 9);
                    }
                    \Storage::disk('public')->delete($oldFile);
                }

                // Ambil menu dan branch_id dari request
                $menu = $request->has('menu') ? $request->menu : 'wo_second_part';
                $branch_id = $request->has('branch_id') ? $request->branch_id : $data->branch_id;

                // === PERBAIKI DI SINI ===
                $file = doUpload($request->file, $menu, $branch_id);
                if(!is_array($file)){
                    return errorResp($file,422);
                }
                // $data->files = asset('storage/' . $file['filename']);
                $data->files = $file['filename'];
                $data->save();
                return successResp("Succesfully saved data", [
                    // "file" => $data->files
                    "file" => asset('storage/' . $data->files)
                ]);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function uploadDpc($id, Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }
            $data = WorkOrder::find($id);
            if( $data){

                // // Hapus file lama jika ada
                // if ($data->dpc) {
                //     $oldPath = parse_url($data->dpc, PHP_URL_PATH);
                //     $oldFile = public_path($oldPath);
                //     if (file_exists($oldFile)) {
                //         @unlink($oldFile);
                //     }
                // }

                // $file = doUpload($request->file);
                // if(!is_array($file)){
                //     return errorResp($file,422);
                // }
                // $file = asset('storage/'.getOriginalName($file['filename']));

                // $data->dpc = $file;
                // $data->save();

                // Hapus file lama jika ada
                if ($data->dpc) {
                    // Ambil path relatif dari URL
                    $oldFile = $data->dpc;
                    if (strpos($oldFile, '/storage/') !== false) {
                        $oldFile = substr($oldFile, strpos($oldFile, '/storage/') + 9);
                    }
                    \Storage::disk('public')->delete($oldFile);
                }

                // Ambil menu dan branch_id dari request
                $menu = $request->has('menu') ? $request->menu : 'wo_dpc';
                $branch_id = $request->has('branch_id') ? $request->branch_id : $data->branch_id;

                $file = doUpload($request->file, $menu, $branch_id);
                if(!is_array($file)){
                    return errorResp($file,422);
                }
                $data->dpc = $file['filename'];
                $data->save();

                pushNotif([
                    "branch_id" => $data->branch_id,
                    "user_id" => $data->created_by_id,
                    "title" => "Work Order Warranty Updated",
                    "message" => "DPC for work order waranty with vehicle number ".$data->vehicle_detail->vehicle_number." is available, please check!",
                    "module_type" => "WO",
                    "module_id" => $data->id
                ]);
                return successResp("Succesfully saved data", [
                    "file" => asset('storage/' . $data->dpc)
                ]);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function deleteService($id){
        $wo_service = WorkOrderService::find($id);
        if($wo_service){
            $work_order_id = $wo_service->work_order_id;
            $count_services = WorkOrderService::where("work_order_id", $work_order_id)->count();
            if($count_services > 1){
                $wo_service->mechanics()->delete();
                $wo_service->delete();
                self::calculateWo($work_order_id);
                self::checkWoStatus($work_order_id);
                WorkOrderController::syncWorkOrderStatus($work_order_id);
                return successResp("Successfully delete data");
            } else {
                return errorResp("Work order should be have minimum one service", 422);
            }
        } else {
            return errorResp("Work order service can not be found", 404);
        }
    }

    public function deletePart($id){
        $wo_part = WorkOrderPart::find($id);
        if($wo_part){
            $work_order_id = $wo_part->work_order_id;
            $wo = WorkOrder::find($work_order_id);
            // sudah dibebankan
            if($wo && $wo_part->partman_status == 2){
                Inventory::create([
                    "branch_id" => $wo->branch_id,
                    'part_id' => $wo_part->part_id,
                    'type' => 'D',
                    'qty' => $wo_part->qty,
                    'reference_number' =>  $wo->no,
                    'created_by_id' => Auth::id(),
                    'reference_module' => 'VOID_WO'
                ]);
            }
            $wo_part->delete();
            self::calculateWo($work_order_id);
            self::checkWoStatus($work_order_id);
            WorkOrderController::syncWorkOrderStatus($work_order_id);
            return successResp("Successfully delete data");
        } else {
            return errorResp("Work order part can not be found", 404);
        }
    }

    public function calculateWo($woId){
        $WorkOrder = WorkOrder::find($woId);
        if($WorkOrder){
            $grand_total = WorkOrderPart::where("work_order_id", $woId)->sum("subtotal");
            $services = WorkOrderService::where("work_order_id", $woId)->get();
            $estimation_time = 0;
            foreach($services as $service){
                $grand_total += $service->service_price;
                $estimation_time += $service->service_detail->service_time;
            }
            $WorkOrder->grand_total = $grand_total;
            $WorkOrder->estimation_time = $estimation_time;
            $WorkOrder->save();
        }
    }

    public function checkWoStatus($woId){
        $wo = WorkOrder::find($woId);
        $wo_service = WorkOrderService::where("work_order_id", $woId)->get();
        $is_done = 0;
        $is_finish = 0;
        $status = 'on_progress';
        $mechanic_status = 'waiting_assigment';
        foreach($wo_service as $v){
            if($v->is_done){
                $is_done += 1;
            }

            if($v->is_finish){
                $is_finish += 1;
            }

            $wo_assigment = WorkOrderAssignment::where("work_order_service_id", $v->id)->count();
            if($wo_assigment){
                $mechanic_status = 'waiting_queue';
            }

            $wo_assigment = WorkOrderAssignment::where("work_order_service_id", $v->id)
                                ->whereIn("status",["on_progress","pause_progress"])
                                ->count();
            if($wo_assigment){
                $mechanic_status = 'processing';
            }
        }

        // Cek semua part sudah approve (partman_status = 2) dan sudah ada pickup_by
        $parts = WorkOrderPart::where("work_order_id", $woId)->get();
        $all_part_approved = true;
        foreach($parts as $part){
            if($part->partman_status != 2 || empty($part->pickup_by)){
                $all_part_approved = false;
                break;
            }
        }

        // === Perbaikan di sini ===
        // Jangan ubah ke checking_karu jika partman_status masih open
        if ($mechanic_status == 'review_foreman' && $wo->partman_status == 'done') {
            $status = 'checking_karu';
        } else if ($mechanic_status == 'review_foreman' && $wo->partman_status == 'open') {
            $status = 'on_progress';
            $mechanic_status = 'done';
        }

        if($is_finish == $wo_service->count()){
            if($wo->partman_status == 'done'){
                $status = 'checking_karu';
                $mechanic_status = 'review_foreman';
            } else {
                $status = 'on_progress';
                $mechanic_status = 'done';
            }
        }

        if(
            $is_done == $wo_service->count() &&
            $wo->status_complaints == 'done' &&
            $wo->partman_status == 'done' &&
            $all_part_approved
        ){
            $status = 'checking_sa';
            $mechanic_status = 'done';
        }

        $wo_parts = WorkOrderPart::where("work_order_id", $woId)->count();
        if(!$wo_parts){
            $wo->partman_status = "done";
        }

        $wo->status = $status;
        $wo->mechanic_status = $mechanic_status;
        $wo->save();
    }

    public function addPartToInventory($woId){
        $WorkOrder = WorkOrder::find($woId);
        if($WorkOrder){
            $WorkOrderParts = WorkOrderPart::where("work_order_id", $woId)
                                ->where("partman_status", 1)
                                ->get();
            foreach($WorkOrderParts as $part){
                // Cek apakah sudah pernah insert untuk kombinasi ini dan belum di-void
                $exists = Inventory::where('branch_id', $WorkOrder->branch_id)
                    ->where('part_id', $part->part_id)
                    ->where('reference_number', $WorkOrder->no)
                    ->where('reference_module', 'WO')
                    ->where('type', 'K')
                    ->exists();

                // Cek apakah sudah pernah di-void (dibatalkan)
                $voided = Inventory::where('branch_id', $WorkOrder->branch_id)
                    ->where('part_id', $part->part_id)
                    ->where('reference_number', $WorkOrder->no)
                    ->where('reference_module', 'VOID_WO')
                    ->where('type', 'D')
                    ->exists();

                WorkOrderPart::where("id", $part->id)->update(["partman_status" => 2]);

                // Insert hanya jika belum pernah insert atau sudah pernah di-void
                if(!$exists || $voided){
                    Inventory::create([
                        "branch_id" => $WorkOrder->branch_id,
                        'part_id' => $part->part_id,
                        'type' => 'K',
                        'qty' => $part->qty,
                        'reference_number' =>  $WorkOrder->no,
                        'created_by_id' => Auth::id(),
                        'reference_module' => 'WO'
                    ]);
                    // Ambil model_id dan brand_id dari vehicle_detail
                    $vehicleDetail = is_string($WorkOrder->vehicle_detail) ? json_decode($WorkOrder->vehicle_detail) : $WorkOrder->vehicle_detail;
                    $model_id = $vehicleDetail->model_id ?? null;
                    $brand_id = $vehicleDetail->brand_id ?? null;

                    if($model_id && $brand_id){
                        $existsPartModel = \App\Models\PartModel::where('part_id', $part->part_id)
                            ->where('model_id', $model_id)
                            ->where('brand_id', $brand_id)
                            ->exists();
                        if(!$existsPartModel){
                            \App\Models\PartModel::create([
                                'part_id' => $part->part_id,
                                'model_id' => $model_id,
                                'brand_id' => $brand_id,
                                'model_detail' => json_encode($vehicleDetail->model_detail ?? [])
                            ]);
                        }
                    }
                }
            }
        }
    }

    public function voidPartWo($woId){
        $WorkOrder = WorkOrder::find($woId);
        if($WorkOrder){
            $WorkOrderParts = WorkOrderPart::where("work_order_id", $woId)
                                    ->where("partman_status", 2)
                                    ->get();
            foreach($WorkOrderParts as $part){
                Inventory::create([
                    "branch_id" => $WorkOrder->branch_id,
                    'part_id' => $part->part_id,
                    'type' => 'D',
                    'qty' => $part->qty,
                    'reference_number' =>  $WorkOrder->no,
                    'created_by_id' => Auth::id(),
                    'reference_module' => 'VOID_WO'
                ]);

                $part->partman_status = 1;
                $part->save();
            }
        }
    }

    public function updatePart($id, Request $request){
        try {
            $wo_part = WorkOrderPart::find($id);
            if( $wo_part){
                $wo_part->pickup_by = json_encode($request->pickup_by);
                $wo_part->save();
                WorkOrderController::syncWorkOrderStatus($wo_part->work_order_id);
                return successResp("Succesfully saved data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function rate($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'star' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $user = Auth::user();
            $WorkOrder = WorkOrder::find($id);
            if($WorkOrder){
                $WorkOrder->rating = $request->star;
                $WorkOrder->save();

                WorkOrderFacture::where("work_order_id", $WorkOrder->id)->update(["is_close" => true]);
                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function cancel($id, Request $request){
        try {
            $data = WorkOrder::where("id", $id)
                    ->whereIn("status",["on_progress","checking_karu","checking_sa","cancel"])
                    ->first();
            if( $data){
                $data->status = "cancel";
                $data->cancel_reason = $request->has('cancel_reason') ? $request->cancel_reason : "-";
                $data->save();
                WorkOrderAssignment::where("work_order_id", $id)->update(["status" => "cancel"]);
                WorkOrderComplaint::where("work_order_id", $id)->update(["status" => "cancel"]);
                WorkOrderRequest::where("work_order_id", $id)->update(["status" => "cancel"]);
                WorkOrderFacture::where("work_order_id", $id)->delete();

                // kembalikan stock
                self::voidPartWo($id);
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",404);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    // wo return
    public function woReturn($id){
        try {
            $data = WorkOrder::where("id", $id)
                    ->where("status","close")
                    ->where("status_payment","!=","waiting_facture")
                    ->with('branch')
                    ->first();
            if( $data){
                $data->wo_return_number = "RTN" . $data->branch->code . date('ym') . str_pad($data->id, 4, '0', STR_PAD_LEFT);
                $data->status = "on_progress";
                $data->status_complaints = "open";
                $data->save();

                WorkOrderComplaint::where("work_order_id", $id)->update(["status"=> "open"]);
                WorkOrderController::syncWorkOrderStatus($id);

                pushNotif([
                    "branch_id" => $data->branch_id,
                    "user_id" => $data->created_by_id,
                    "title" => "Work Order Return",
                    "message" => "Work order with vehicle number ".$data->vehicle_detail->vehicle_number." has return, please check!",
                    "module_type" => "WO",
                    "module_id" => $data->id
                ]);

                pushNotif([
                    "branch_id" => $data->branch_id,
                    "user_id" => $data->karu_id,
                    "title" => "Work Order Return",
                    "message" => "Work order with vehicle number ".$data->vehicle_detail->vehicle_number." has return, please check!",
                    "module_type" => "WO",
                    "module_id" => $data->id
                ]);
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function reOpenMechanic(Request $request){
        $wo = WorkOrder::find($request->work_order_id);
        $assigment = WorkOrderAssignment::find($request->assigment_id);
        if($assigment){
            $assigment->status = "waiting_queue";
            $assigment->save();

            $wo->mechanic_status = "waiting_queue";
            $wo->save();

            pushNotif([
                "branch_id" => $wo->branch_id,
                "user_id" => $assigment->mechanic_id,
                "title" => "New Assigment",
                "message" => "There is new job for you, pleasee check Work order with vehicle number ".$wo->vehicle_detail->vehicle_number."!",
                "module_type" => "WO",
                "module_id" => $wo->id
            ]);
        } else {
            return errorResp("Data tidak ditemukan",404); 
        }
    }

    public static function syncWorkOrderStatus($woId)
    {
        $wo = \App\Models\WorkOrder::with(['parts', 'services', 'complaints', 'assignments'])->find($woId);
        if (!$wo) return;

        // 1. Sinkronisasi status_complaints
        $complaintOpen = $wo->complaints()->where('status', 'open')->count();
        $wo->status_complaints = $complaintOpen > 0 ? 'open' : 'done';

        // 2. Sinkronisasi partman_status
        $partOpen = $wo->parts()->where('partman_status', 1)->count();
        $wo->partman_status = $partOpen > 0 ? 'open' : 'done';

        // 3. Sinkronisasi mechanic_status
        $assignmentWaiting = $wo->assignments()->whereIn('status', ['waiting_queue'])->count();
        $assignmentOnProgress = $wo->assignments()->whereIn('status', ['on_progress', 'pause_progress'])->count();
        $assignmentFinish = $wo->assignments()->whereIn('status', ['finish'])->count();
        $assignmentDone = $wo->assignments()->whereIn('status', ['done'])->count();
        $totalAssignments = $wo->assignments()->count();

        if ($assignmentOnProgress > 0) {
            $wo->mechanic_status = 'processing';
        } elseif ($assignmentWaiting > 0) {
            $wo->mechanic_status = 'waiting_queue';
        } elseif ($assignmentFinish > 0) {
            $wo->mechanic_status = 'review_foreman';
        } elseif ($assignmentDone == $totalAssignments && $totalAssignments > 0) {
            $wo->mechanic_status = 'done';
        } else {
            $wo->mechanic_status = 'waiting_assigment';
        }

        // 4. Sinkronisasi status_unit_checklist
        $unitChecklistCount = $wo->unit_checklists()->count();
        $unitChecklistDone = $wo->unit_checklists()->where('result', '!=', null)->count();
        $wo->status_unit_checklist = ($unitChecklistCount > 0 && $unitChecklistCount == $unitChecklistDone) ? 'done' : 'open';

        // 5. Sinkronisasi status utama WO
        // Contoh logika sederhana, bisa disesuaikan dengan kebutuhan bisnis
        if ($wo->status_complaints == 'done' && $wo->partman_status == 'done' && $wo->mechanic_status == 'done') {
            $wo->status = 'checking_karu';
        }
        if ($wo->status_complaints == 'done' && $wo->partman_status == 'done' && $wo->mechanic_status == 'done' && $wo->status_unit_checklist == 'done') {
            $wo->status = 'checking_sa';
        }
        // Jika semua sudah done, bisa close
        if ($wo->status == 'checking_sa' && $wo->status_complaints == 'done' && $wo->partman_status == 'done' && $wo->mechanic_status == 'done') {
            // WO siap di-close oleh SA
        }

        $wo->save();
    }

    public function updateCustApprovePart($id, Request $request)
    {
        try {
            $wo_part = \App\Models\WorkOrderPart::find($id);
            if ($wo_part) {
                $wo_part->cust_approve = $request->cust_approve ? 1 : 0;
                $wo_part->save();
                return successResp("Successfully updated cust approve");
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function overtimeFee($wo_number)
    {
        try {
            // Cari work order
            $wo = \App\Models\WorkOrder::where('no', $wo_number)->first();
            if (!$wo) {
                return response()->json(['status' => false, 'message' => 'WO not found', 'data' => 0], 404);
            }
            // Cari facture yang statusnya bukan cancel
            $facture = \App\Models\WorkOrderFacture::where('work_order_id', $wo->id)
                ->where('status', '!=', 'cancel')
                ->first();
            if (!$facture) {
                return response()->json(['status' => true, 'message' => 'No facture', 'data' => 0]);
            }
            // Ambil semua service pada facture ini
            $services = \App\Models\WorkOrderFactureService::where('work_order_facture_id', $facture->id)->get();
            $totalJasa = 0;
            foreach ($services as $service) {
                // service_detail bisa array/obj/json, pastikan bisa di-decode
                $detail = is_string($service->service_detail) ? json_decode($service->service_detail, true) : $service->service_detail;
                $divisionId = isset($detail['division_id']) ? $detail['division_id'] : (is_object($detail) && isset($detail->division_id) ? $detail->division_id : null);
                if ($divisionId != 201) {
                    $totalJasa += $service->subtotal;
                }
            }
            $fee = round($totalJasa * 0.30); // 30% dari total jasa (kecuali division_id 201)
            return response()->json(['status' => true, 'message' => '', 'data' => $fee]);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(), 'data' => 0], 500);
        }
    }

    public function onLocCalculation($wo_number)
    {
        $wo = \App\Models\WorkOrder::where('no', $wo_number)->first();
        if (!$wo) {
            return response()->json(['message' => 'Work Order tidak ditemukan'], 404);
        }

        // Ambil semua work_order_services untuk WO ini
        $woServices = \App\Models\WorkOrderService::where('work_order_id', $wo->id)->get();
        // Buat mapping: service_id => on_loc
        $onLocMap = [];
        foreach ($woServices as $ws) {
            $onLocMap[$ws->service_id] = $ws->on_loc;
        }

        $factures = \App\Models\WorkOrderFacture::where('work_order_id', $wo->id)
            ->where('status', '!=', 'cancel')
            ->get();

        $total = 0;
        foreach ($factures as $facture) {
            $factureServices = \App\Models\WorkOrderFactureService::where('work_order_facture_id', $facture->id)->get();

            foreach ($factureServices as $svc) {
                // Cek mapping berdasarkan service_id
                if (isset($onLocMap[$svc->service_id]) && $onLocMap[$svc->service_id]) {
                    $service_price = floatval($svc->service_price);
                    $subtotal = floatval($svc->subtotal);

                    $serviceDetail = is_string($svc->service_detail) ? json_decode($svc->service_detail, true) : $svc->service_detail;
                    $price = isset($serviceDetail['price']) ? floatval($serviceDetail['price']) : 0;

                    $disc_percentage = $service_price > 0 ? (($service_price - $subtotal) / $service_price) : 0;

                    $calc = ($subtotal - ($price - ($price * $disc_percentage))) * 0.6;
                    $total += $calc;
                }
            }
        }

        return response()->json([
            'wo_number' => $wo_number,
            'on_loc_total' => round($total),
        ]);
    }
}
