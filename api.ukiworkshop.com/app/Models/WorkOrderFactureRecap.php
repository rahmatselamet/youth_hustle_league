<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use App\Models\WorkOrderFactureRecapItem;
use Carbon\Carbon;
use Auth;

class WorkOrderFactureRecap extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'expired_date',
        'customer_id',
        'name',
        'address',
        'phone',
        'pic_name',
        'pic_phone',
        'payment_method_id',
        'payment_method_detail',
        'payment_detail',
        'start_date',
        'end_date',
        'total',
        'admin_id',
        'admin_detail',
        'status',
    ];

    protected $appends = ['status_display','print_url','receipt_url'];


    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = 'WFR' . $branch->code . date('ym') . str_pad($model->id, 4, '0', STR_PAD_LEFT);
                $model->save();
            }
        });
    }

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    public function customer(){
        return $this->belongsTo("App\Models\Customer","customer_id");
    }

    public function items(){
        return $this->hasMany("App\Models\WorkOrderFactureRecapItem","work_order_facture_recap_id")
                    ->orderBy('date','asc')
                    ->with('work_order_facture');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("no","ilike",'%'.$request->key.'%');
            });
        }
        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'expired_date')){
            $query->whereDate("expired_date", Carbon::parse($request->expired_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'branch_id')){
            $query->where(function($sub) use($request) {
                $sub->where("branch_id",$request->branch_id);
            });
        }
        if(isValidReq($request,'customer_id')){
            $query->where("customer_id",$request->customer_id);
        }
        if(isValidReq($request,'vehicle_id')){
            $query->whereHas('customer', function ($query)  use($request){
                return $query->whereHas('vehicles', function ($subquery) use($request){
                    return $subquery->where("id", $request->vehicle_id);
                });
            });
        }
        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }
        if (isValidReq($request, 'work_order_facture_no')) {
            $query->whereHas('items.workOrderFacture', function ($q) use ($request) {
                $q->where('no', 'ILIKE', '%' . $request->work_order_facture_no . '%');
            });
        }
        if (isValidReq($request, 'spk_no')) {
            $query->whereHas('items', function ($q) use ($request) {
                $q->where('note', 'ILIKE', '%' . $request->spk_no . '%');
            });
        }
    }

    public function getPaymentMethodDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getPaymentDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getAdminDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getStatusDisplayAttribute($val){
        $result = $val;
        switch($this->status){
            case"waiting_for_send":
                $result = "Waiting for Send";
            break;
            case"sent":
                $result = "Sent";
            break;
        }
        return $result;
    }

    public function setItems($work_order_facture_recap_id, $items){
        if(is_array($items)){
            $ids = [];
            foreach($items as $v){
                $recap_item = $v['id'] != 0 ? WorkOrderFactureRecapItem::find($v['id']) : new WorkOrderFactureRecapItem;
                if($recap_item){
                    $recap_item->work_order_facture_recap_id = $work_order_facture_recap_id;
                    $recap_item->work_order_facture_id = $v['work_order_facture']['id'];
                    $recap_item->date = $v['date'];
                    $recap_item->note = $v['note'];
                    $recap_item->save();
                    $ids[] = $recap_item->id;
                }
            }
            if(count($ids)){
                WorkOrderFactureRecapItem::where("work_order_facture_recap_id", $work_order_facture_recap_id)
                    ->whereNotIn("id", $ids)
                    ->delete();
            }
        }
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/work-order-facture-recap/print/'. $this->id);
    }

    public function getReceiptUrlAttribute(){
        return url('api/v1/work-order-facture-recap/receipt/print/'. $this->id);
    }
}
