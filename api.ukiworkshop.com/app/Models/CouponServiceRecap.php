<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use App\Models\CouponServiceRecapItem;
use Carbon\Carbon;
use Auth;

class CouponServiceRecap extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'name',
        'pic_name',
        'email',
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
                $model->no = 'CSR' . $branch->code . date('ym');
                $query = CouponServiceRecap::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    public function items(){
        return $this->hasMany("App\Models\CouponServiceRecapItem","coupon_service_recap_id")
                    ->join("work_order_factures", "work_order_factures.id", "coupon_service_recap_items.work_order_facture_id")
                    ->join("work_orders", "work_orders.id", "work_order_factures.work_order_id")
                    ->orderBy('work_orders.submission_date','asc')
                    ->orderBy('work_order_factures.no','asc')
                    ->select("coupon_service_recap_items.*")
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
        if(isValidReq($request,'name')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("name","ilike",'%'.$request->name.'%');
            });
        }
        if(isValidReq($request,'pic_name')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("pic_name","ilike",'%'.$request->pic_name.'%');
            });
        }
        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'branch_id')){
            $query->where(function($sub) use($request) {
                $sub->where("branch_id",$request->branch_id);
            });
        }
        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }
    }

    public function getAdminDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getStatusDisplayAttribute($val){
        $result = $val;
        switch($this->status){
            case"waiting_for_send":
                $result = "Waiting fo Send";
            break;
            case"sent":
                $result = "Sent";
            break;
            case"paid":
                $result = "Paid";
            break;
        }
        return $result;
    }

    public function setItems($coupon_service_recap_id, $items){
        if(is_array($items)){
            $ids = [];
            foreach($items as $v){
                $recap_item = $v['id'] != 0 ? CouponServiceRecapItem::find($v['id']) : new CouponServiceRecapItem;
                if($recap_item){
                    $recap_item->coupon_service_recap_id = $coupon_service_recap_id;
                    $recap_item->work_order_facture_id = $v['work_order_facture']['id'];
                    $recap_item->save();
                    $ids[] = $recap_item->id;
                }
            }
            if(count($ids)){
                CouponServiceRecapItem::where("coupon_service_recap_id", $coupon_service_recap_id)
                    ->whereNotIn("id", $ids)
                    ->delete();
            }
        }
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/coupon-service-recap/print/'. $this->id);
    }

    public function getReceiptUrlAttribute(){
        return url('api/v1/coupon-service-recap/receipt/print/'. $this->id);
    }
}
