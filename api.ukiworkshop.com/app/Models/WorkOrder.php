<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use App\Models\WorkOrderComplaint;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderService;
use App\Models\WorkOrderAssignment;
use App\Models\Service;
use App\Models\Inventory;
use Carbon\Carbon;
use Auth;

class WorkOrder extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'wo_return_number',
        'date',
        'expired_at',
        'submission_date',
        'type',
        'vehicle_id',
        'vehicle_detail',
        'customer_id',
        'customer_detail',
        'pic_name',
        'pic_phone',
        'odometer_in',
        'odometer_out',
        'stooring_detail',
        'grand_total',
        'estimation_time',
        'status', // draft, pending, on progress, checking_by_karu, checking_by_sa, close
        'complaint',
        'instruction',
        'created_by_id',
        'created_by',
        'updated_by_id',
        'updated_by',
        'estimation_created_by_id', //tambahan user id yang buat estimasi
        'estimation_created_by', //tambahan user id yang buat estimasi
        'finish_at',
        'karu_id',
        'karu_detail',
        'estimation_cost',
        'status_complaints', // open , done
        'status_unit_checklist', // open, done
        'partman_status', // open, done,
        'sa_status', // open, done,
        'foreman_status', // open, done,
        'mechanic_status',
        'status_payment',
        'files',
        'spk',
        'note',
        'estimation_note',
        'rating',
        'cancel_reason',
        // waranty type
        'main_operation',
        'ofp',
        'service_history',
        'form_delta',
        'pwc',
        'file_attacment',
        'dpc',
        'partman_id',
        'partman_detail',
    ];

    protected $appends = [
        "status_display",
        "status_payment_display",
        "partman_status_display",
        "sa_status_display",
        "foreman_status_display",
        "mechanic_status_display",
        "status_complaints_display",
        "status_unit_checklist_display",
        "print_url",
        "total_service",
        "total_part"
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            self::generateCode($model->id);
        });
    }

    public static function generateCode($wo_id){
        $wo = WorkOrder::find($wo_id);
        $branch = Branch::find($wo->branch_id);
        if($wo && $branch){
            if($wo->status == 'draft'){
                $wo->no = 'EST' . $branch->code . date('ym');
            } else {
                $prefix = "WO";
                switch($wo->type){
                    case "Stooring":
                        $prefix = "STO";
                    break;
                    case "Warranty":
                        $prefix = "WC";
                    break;
                }
                $wo->no = $prefix . $branch->code . date('ym');
            }

            $check_wo = WorkOrder::where("no","like",$wo->no.'%')->orderBy("no","desc")->first();
            if(!$check_wo){
                $wo->no = $wo->no . "0001";
            } else {
                $inc = substr($check_wo->no,-4) + 1;
                $wo->no = $wo->no . str_pad($inc, 4, '0', STR_PAD_LEFT);
            }
            $wo->save();
        }
    }

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    public function customer(){
        return $this->belongsTo("App\Models\Customer","customer_id")->with(['customer_type','city','province']);
    }

    public function facture(){
        return $this->belongsTo("App\Models\WorkOrderFacture","id","work_order_id");
    }

    public function complaints(){
        return $this->hasMany("App\Models\WorkOrderComplaint","work_order_id")->orderBy("id","asc");
    }

    public function parts(){
        return $this->hasMany("App\Models\WorkOrderPart","work_order_id")->with('part')->orderBy("id","asc");
    }

    public function services(){
        return $this->hasMany("App\Models\WorkOrderService","work_order_id")->with('mechanics')->orderBy("id","asc");
    }

    public function assignments(){
        return $this->hasMany("App\Models\WorkOrderAssignment","work_order_id")->with('work_order_service')->orderBy("id","asc");
    }

    public function unit_checklists(){
        return $this->hasMany("App\Models\WorkOrderUnitChecklist","work_order_id")->orderBy("id","asc");
    }

    public function requests(){
        return $this->hasMany("App\Models\WorkOrderRequest","work_order_id")->orderBy("id","asc");
    }

    public function vehicle(){
        return $this->belongsTo("App\Models\Vehicle","vehicle_id")->with('brand');
    }

    public function setServices($work_order_id, $services){
        if(is_array($services)){
            $ids = [];
            foreach($services as $v){
                $wo_service = $v['id'] != 0 ? WorkOrderService::find($v['id']) : new WorkOrderService;
                if($wo_service){
                    $wo_service->work_order_id = $work_order_id;
                    $wo_service->service_id = $v['service']['id'];
                    $wo_service->service_name = $v['service']['service_name'];
                    $wo_service->service_price = toInteger($v['service']['price']);
                    $wo_service->service_detail = json_encode($v['service']);
                    $wo_service->note = $v['note'] ?? null;
                    $wo_service->reason = $v['reason'] ?? null;
                    $wo_service->status = $v['status'];
                    $wo_service->outcome_number = isset($v['selectedOutcome']['no']) ? $v['selectedOutcome']['no'] : null;
                    $wo_service->on_loc = isset($v['on_loc']) ? $v['on_loc'] : 0;
                    $wo_service->save();
                    $ids[] = $wo_service->id;
                }
            }
            if(count($ids)){
                WorkOrderService::where("work_order_id", $work_order_id)
                    ->whereNotIn("id", $ids)
                    ->delete();
                WorkOrderAssignment::where("work_order_id", $work_order_id)
                    ->whereNotIn("work_order_service_id", $ids)
                    ->delete();
            }
        }
    }

    public function setParts($work_order_id, $parts){
        if(is_array($parts)){
            $ids = [];
            foreach($parts as $v){
                $wo_part = $v['id'] != 0 ? WorkOrderPart::find($v['id']) : new WorkOrderPart;
                if($wo_part){
                    $wo_part->work_order_id = $work_order_id;
                    $wo_part->part_id = $v['part']['id'];
                    $wo_part->part_name = $v['part']['part_name'];
                    $wo_part->qty = $v['qty'];
                    $wo_part->hpp = toInteger($v['part']['hpp']);
                    $wo_part->price = toInteger($v['price']);
                    $wo_part->subtotal = $v['qty'] * toInteger($v['price']);
                    $wo_part->part_detail = json_encode($v['part']);
                    $wo_part->note = '';
                    $wo_part->image = isset($v['image']) ? $v['image'] : "";
                    $wo_part->sa_status = $v['sa_status'];
                    $wo_part->partman_status = isset($v['partman_status']) ? $v['partman_status'] : 1;
                    $wo_part->save();
                    $ids[] = $wo_part->id;
                }
            }
            if(count($ids)){
                WorkOrderPart::where("work_order_id", $work_order_id)
                    ->whereNotIn("id", $ids)
                    ->delete();
            } else {
                WorkOrderPart::where("work_order_id", $work_order_id)->delete();
            }
        }
    }

    public function setComplaints($work_order_id, $complaints){
        if(is_array($complaints)){
            $ids = [];
            foreach($complaints as $v){
                $wo_complaint = $v['id'] != 0 ? WorkOrderComplaint::find($v['id']) : new WorkOrderComplaint;
                if($wo_complaint){
                    $wo_complaint->work_order_id = $work_order_id;
                    $wo_complaint->complaint = $v['complaint'];
                    $wo_complaint->save();
                    $ids[] = $wo_complaint->id;
                }
            }
            if(count($ids)){
                WorkOrderComplaint::where("work_order_id", $work_order_id)
                    ->whereNotIn("id", $ids)
                    ->delete();
            }
        }
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
	    if($request->orderby == 'date'){
	       return $query->orderby("date","desc")->orderBy("id","desc");
	    } else {
               return $query->orderby($request->orderby,$request->sort);
            }
	}
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("no","ilike",'%'.$request->key.'%')
                    ->orWhereHas('vehicle', function ($subQuery) use ($request) {
                        return $subQuery->where("vehicle_number","ilike",'%'.$request->key.'%');
                    });
            });
        }
        if(isValidReq($request,'created_by')){
            $query->where("created_by","ilike",'%'.$request->created_by.'%');
        }
        if(isValidReq($request,'foreman')){
            $query->where("karu_detail","ilike",'%'.$request->foreman.'%');
        }
        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'start_date_submission')){
            $query->whereDate("submission_date",">=", Carbon::parse($request->start_date_submission)->format('Y-m-d'));
        }
        if(isValidReq($request,'expired_at')){
            $query->whereDate("expired_at", Carbon::parse($request->expired_at)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date_submission')){
            $query->whereDate("submission_date","<=", Carbon::parse($request->end_date_submission)->format('Y-m-d'));
        }
        if(isValidReq($request,'branch_id')){
            $query->where(function($sub) use($request) {
                $sub->where("branch_id",$request->branch_id);
            });
        }
        if(isValidReq($request,'vehicle_id')){
            $query->where(function($sub) use($request) {
                $sub->where("vehicle_id",$request->vehicle_id);
            });
        }
        if(isValidReq($request,'customer_id')){
            $query->where(function($sub) use($request) {
                $sub->where("customer_id",$request->customer_id);
            });
        }
        if(isValidReq($request,'type')){
            $query->where(function($sub) use($request) {
                $sub->where("type",$request->type);
            });
        }
        if(isValidReq($request,'type_id')){
            $query->whereHas('vehicle', function($q) use($request) {
                $q->where('type_id', $request->type_id);
            });
        }
        if(isValidReq($request,'model_id')){
            $query->whereHas('vehicle', function($q) use($request) {
                $q->where('model_id', $request->model_id);
            });
        }
        if (isValidReq($request, 'status_multiple')) {
            $statuses = explode(',', $request->status_multiple);
            $query->whereIn('status', $statuses);
        }
        if(isValidReq($request,'status')){
            if($request->status == 'not_estimation'){
                $query->where("status","!=","draft");
            } else {
                $query->where("status",$request->status);
            }
        }

        if(isValidReq($request,'status_payment')){
            $query->where("status_payment",$request->status_payment);
        }

        if(isValidReq($request,'partman_status')){
            $query->where("partman_status",$request->partman_status);
        }

        if(isValidReq($request,'mechanic_status')){
            $query->where("mechanic_status",$request->mechanic_status);
        }

        if(isValidReq($request,'sa_status')){
            $query->where("sa_status",$request->sa_status);
        }

        if(isValidReq($request,'foreman_status')){
            $query->where("foreman_status",$request->foreman_status);
        }

        if(isValidReq($request,'mechanics_wo')){
            $query->whereHas('assignments', function ($query) {
                return $query->where('mechanic_id', Auth::id());
            })
            ->where("status", "on_progress")
            ->whereIn("mechanic_status", ["waiting_assigment","waiting_queue","processing"]);
        }

        if(isValidReq($request,'available_for_sa')){
            $query->where("created_by_id", Auth::id());
        }

        if(isValidReq($request,'available_for_foreman')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("karu_id", 0)
                    ->orWhere("karu_id", Auth::id());
            });
        }

        if(isValidReq($request,'brand_id')){
            if($request->brand_id != null){
                $query->whereHas("vehicle",function($query) use($request){
                    $query->where("brand_id", $request->brand_id);
                });
            }
        }
    }

    public function getCustomerDetailAttribute($val){
        $customer = $this->customer;
        if(!$customer){
            $customer = $val ? json_decode($val) : [];
        }
        return $customer;
    }

    public function getVehicleDetailAttribute($val){
        $vehicle = $this->vehicle;
        if(!$vehicle){
            $vehicle = $val ? json_decode($val) : [];
        }
        return $vehicle;
    }

    public function getCreatedByAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getKaruDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getStooringDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getStatusDisplayAttribute(){
        $result = '';
        switch($this->status){
            case"draft":
                $result = "Draft";
            break;
            case"pending":
                $result = "Pending";
            break;
            case"on_progress":
                $result = "On Progress";
            break;
            case"checking_karu":
                $result = "Checking By Foreman";
            break;
            case"checking_sa":
                $result = "Checking By SA";
            break;
            case"close":
                $result = "Close";
            break;
            case"cancel":
                $result = "Cancel";
            break;
        }
        return $result;
    }

    public function getPartmanStatusDisplayAttribute(){
        $result = $this->partman_status;
        switch($this->partman_status){
            case"open":
                $result = "Open";
            break;
            case"done":
                $result = "Done";
            break;
        }
        return $result;
    }

    public function getStatusComplaintsDisplayAttribute(){
        $val = $this->status_complaints;
        $result = $val;
        switch($val){
            case"open":
                $result = "Open";
            break;
            case"done":
                $result = "Done";
            break;
        }
        return $result;
    }

    public function getSaStatusDisplayAttribute(){
        $val = $this->sa_status;
        $result = $val;
        switch($val){
            case"open":
                $result = "Open";
            break;
            case"done":
                $result = "Done";
            break;
        }
        return $result;
    }

    public function getMechanicStatusDisplayAttribute(){
        $val = $this->mechanic_status;
        $result = $val;
        switch($val){
            case"waiting_assigment":
                $result = "Waiting Assigment";
            break;
            case"waiting_queue":
                $result = "Waiting Queue";
            break;
            case"processing":
                $result = "Processing";
            break;
            case"review_foreman":
                $result = "Review Foreman";
            break;
            case"done":
                $result = "Done";
            break;
        }
        return $result;
    }

    public function getForemanStatusDisplayAttribute(){
        $val = $this->foreman_status;
        $result = $val;
        switch($val){
            case"open":
                $result = "Open";
            break;
            case"done":
                $result = "Done";
            break;
        }
        return $result;
    }

    public function getStatusUnitChecklistDisplayAttribute(){
        $val = $this->status_unit_checklist;
        $result = $val;
        switch($val){
            case"open":
                $result = "Open";
            break;
            case"done":
                $result = "Done";
            break;
        }
        return $result;
    }

    public function getStatusPaymentDisplayAttribute(){
        $result = $this->status_payment;
        switch($this->status_payment){
            case"review_admin":
                $result = "Review Admin";
            break;
            case"waiting_facture":
                $result = "Waiting Facture";
            break;
            case"waiting_payment":
                $result = "Waiting Payment";
            break;
            case"partial_payment":
                $result = "Partial Payment";
            break;
            case"paid":
                $result = "Paid";
            break;
        }
        return $result;
    }

    // public function getSpkAttribute($value){
    //     return $value ? asset('storage/'.getOriginalName($value)) : '';
    // }

    public function getSpkAttribute($value)
    {
        return $value ? asset('storage/' . ltrim(str_replace(asset('storage/'), '', $value), '/')) : '';
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/work-order/print/'. $this->id);
    }

    public function getTotalServiceAttribute(){
        $services = WorkOrderService::where("work_order_id", $this->id)->sum("service_price");
        return $services;
    }

    public function getTotalPartAttribute(){
        $parts = WorkOrderPart::where("work_order_id", $this->id)->sum("subtotal");
        return $parts;
    }

    public function getFilesAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }

    public function getDpcAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }

    public function getServiceHistoryAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }

    public function getFormDeltaAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }

    public function getPwcAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }

    public function getFileAttacmentAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }
}
