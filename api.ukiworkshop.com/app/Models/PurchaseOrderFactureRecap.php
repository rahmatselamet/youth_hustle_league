<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use App\Models\PurchaseOrderFactureRecapItem;
use Carbon\Carbon;
use Auth;

class PurchaseOrderFactureRecap extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'expired_date',
        'supplier_id',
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

    protected $appends = ['status_display','print_url'];


    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = 'PFR' . $branch->code . date('ym');
                $query = PurchaseOrderFactureRecap::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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

    public function supplier(){
        return $this->belongsTo("App\Models\Supplier","supplier_id");
    }

    public function items(){
        return $this->hasMany("App\Models\PurchaseOrderFactureRecapItem","purchase_order_facture_recap_id")
                    ->join("purchase_order_factures", "purchase_order_factures.id", "purchase_order_facture_recap_items.purchase_order_facture_id")
                    ->orderBy('purchase_order_factures.date','asc')
                    ->orderBy('purchase_order_factures.no','asc')
                    ->select("purchase_order_facture_recap_items.*")
                    ->with('purchase_order_facture');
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
        if(isValidReq($request,'supplier_id')){
            $query->where(function($sub) use($request) {
                $sub->where("supplier_id",$request->supplier_id);
            });
        }
        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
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
                $result = "Waiting fo Send";
            break;
            case"sent":
                $result = "Sent";
            break;
        }
        return $result;
    }

    public function setItems($purchase_order_facture_recap_id, $items){
        if(is_array($items)){
            $ids = [];
            foreach($items as $v){
                $recap_item = $v['id'] != 0 ? PurchaseOrderFactureRecapItem::find($v['id']) : new PurchaseOrderFactureRecapItem;
                if($recap_item){
                    $recap_item->purchase_order_facture_recap_id = $purchase_order_facture_recap_id;
                    $recap_item->purchase_order_facture_id = $v['purchase_order_facture']['id'];
                    $recap_item->save();
                    $ids[] = $recap_item->id;
                }
            }
            if(count($ids)){
                PurchaseOrderFactureRecapItem::where("purchase_order_facture_recap_id", $purchase_order_facture_recap_id)
                    ->whereNotIn("id", $ids)
                    ->delete();
            }
        }
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/purchase-order-facture-recap/print/'. $this->id);
    }
}
