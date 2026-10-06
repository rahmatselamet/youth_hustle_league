<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use App\Models\WorkOrderFacturePart;
use App\Models\WorkOrderFactureService;
use App\Models\Service;
use Carbon\Carbon;
use Auth;

class WorkOrderFacture extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'work_order_id',
        'work_order_detail',
        'date',
        'expired_at',
        'vehicle_id',
        'customer_id',
        'subtotal',
        'tax',
        'materai',
        'coupon_discount',
        'coupon_detail',
        'coupon_has_claim',
        'voucher_discount',
        'special_discount',
        'pph21',
        'pph21_active',
        'grand_total',
        'status',
        'note',
        'kasir_id',
        'kasir_detail',
        'kabeng_id',
        'kabeng_detail',
        'refund',
        'insurance_item',
        'is_close',
        'cancel_reason',
        'service_discount',
        'service_discount_active',
    ];

    protected $appends = ['status_display','total_payment','payment_remaining','print_url','delivery_note_url','detail_link'];


    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = 'WF' . $branch->code . date('ym');
                
                $query = WorkOrderFacture::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
                if(!$query){
                    $model->no = $model->no . "0001";
                } else {
                    $inc = substr($query->no,-4) + 1;
                    $model->no = $model->no . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }

                $model->save();
            }
        });
    }

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id")->with("city");
    }

    public function customer(){
        return $this->belongsTo("App\Models\Customer","customer_id");
    }

    public function vehicle(){
        return $this->belongsTo("App\Models\Vehicle","vehicle_id");
    }

    public function parts(){
        return $this->hasMany("App\Models\WorkOrderFacturePart","work_order_facture_id");
    }

    public function services(){
        return $this->hasMany("App\Models\WorkOrderFactureService","work_order_facture_id");
    }

    public function payments(){
        return $this->hasMany("App\Models\WorkOrderFacturePayment","work_order_facture_id");
    }

    public function work_order(){
        return $this->belongsTo("App\Models\WorkOrder","work_order_id")->with('complaints');
    }

    public function setServices($work_order_facture_id, $services){
        if(is_array($services)){
            $array = [];
            foreach($services as $v){
                $array[] = [
                    "work_order_facture_id" => $work_order_facture_id,
                    "service_id" => $v['service_id'],
                    "service_name" => $v['service_name'],
                    "service_price" => toInteger($v['service_price']),
                    "service_detail" => json_encode($v['service_detail']),
                    "discount" => $v['discount'],
                    "subtotal" => toInteger($v['subtotal']),
                    "discount_id" => $v['discount_id'] ?? null,
                    "created_at" => now(),
                    "updated_at" => now(),
                ];
            }
            WorkOrderFactureService::where("work_order_facture_id", $work_order_facture_id)->delete();
            if(count($array)){
                WorkOrderFactureService::insert($array);
            }
        }
    }

    public function setParts($work_order_facture_id, $parts){
        if(is_array($parts)){
            $array = [];
            foreach($parts as $v){
                $array[] = [
                    "work_order_facture_id" => $work_order_facture_id,
                    "part_id" => $v['part_id'],
                    "part_name" => $v['part_name'],
                    "part_detail" => json_encode($v['part_detail']),
                    "qty" => $v['qty'],
                    "price" => toInteger($v['price']),
                    "discount" => $v['discount'],
                    "subtotal" => toInteger($v['subtotal']),
                    "discount_id" => $v['discount_id'] ?? null,
                    "created_at" => now(),
                    "updated_at" => now(),
                ];
            }
            WorkOrderFacturePart::where("work_order_facture_id", $work_order_facture_id)->delete();
            if(count($array)){
                WorkOrderFacturePart::insert($array);
            }
        }
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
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
        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'expired_at')){
            $query->whereDate("expired_at", Carbon::parse($request->expired_at)->format('Y-m-d'));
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
        if(isValidReq($request,'status')){
            if($request->status == 'unpaid'){
                $query->whereIn("status", ["waiting_payment","partial_payment"])->doesnthave('recap');
            } else {
                $query->where("status",$request->status);
            }
        }
        if(isValidReq($request,'use_coupon_service')){
            $query->where("coupon_discount","!=",0)
                ->where("coupon_has_claim", 0)
                ->where("status", "!=", "cancel")
                ->doesntHave('coupon_recap');
        }
        if(isValidReq($request,'work_order_no')){
            $query->whereHas('work_order', function($q) use($request){
                $q->where("no","ilike",'%'.$request->work_order_no.'%');
            });
        }

        if(isValidReq($request,'work_order_id')){
            $query->where('work_order_id', $request->work_order_id);
        }
    }

    public function getWorkOrderDetailAttribute($val){
        $relation = $this->work_order;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getKasirDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getKabengDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getStatusDisplayAttribute($val){
        $result = $val;
        switch($this->status){
            case"waiting_approval":
                $result = "Waiting Approval";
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
            case"cancel":
                $result = "Cancel";
            break;
        }
        return $result;
    }

    public function getTotalPaymentAttribute(){
        return WorkOrderFacturePayment::where("work_order_facture_id", $this->id)->sum("payment_amount");
    }

    public function getPaymentRemainingAttribute(){
        return $this->grand_total - $this->total_payment;
    }

    public function getCouponDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/work-order-facture/print/'. $this->id);
    }

    public function getDeliveryNoteUrlAttribute(){
        return url('api/v1/work-order/delivery-note/'. $this->id);
    }

    public function recap(){
        return $this->belongsTo("App\Models\WorkOrderFactureRecapItem","id","work_order_facture_id");
    }

    public function getDetailLinkAttribute(){
        return env('WEB_URL') .'/#/work-order-facture/view/' . $this->no . '?format=lite';
    }

    public function coupon_recap(){
        return $this->belongsTo("App\Models\CouponServiceRecapItem","id","work_order_facture_id");
    }
}
