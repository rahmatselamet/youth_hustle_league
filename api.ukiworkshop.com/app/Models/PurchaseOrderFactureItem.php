<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFactureItem extends Model
{
    protected $fillable = [
        'purchase_order_facture_id',
        'purchase_order_id',
        'facture_no',
        'part_id',
        'part_name',
        'part_detail',
        'qty',
        'price',
        'sell_price',
        'subtotal',
    ];

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function getPartDetailAttribute($val){
        $relation = $this->part;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function po(){
        return $this->belongsTo("App\Models\PurchaseOrder","purchase_order_id");
    }

    public function po_facture(){
        return $this->belongsTo("App\Models\PurchaseOrderFacture","purchase_order_facture_id");
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'part_id')){
            $query->where("part_id",$request->part_id);
        }

        if(isValidReq($request,'branch_id')){
            $query->whereHas("po",function($q) use($request){
                $q->where('branch_id', $request->branch_id);
            });
        }

        if(isValidReq($request,'start_date')){
            $query->whereHas('po',function($q) use($request){
                $q->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            });
        }
        if(isValidReq($request,'end_date')){
            $query->whereHas('po',function($q) use($request){
                $q->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            });
        }

        if(isValidReq($request,'part_code')){
            $query->whereHas('part', function ($query) use ($request) {
                $query->where('code', 'like', '%' . $request->part_code . '%');
            });
        }

        if(isValidReq($request,'part_name')){
            $query->whereHas('part', function ($query) use ($request) {
                $query->where('part_name', 'like', '%' . $request->part_name . '%');
            });
        }

        if(isValidReq($request,'supplier_id')){
            $query->whereHas('po', function ($query) use ($request) {
                $query->where('supplier_id', $request->supplier_id);
            });
        }

        if(isValidReq($request,'status_receive')){
            $query->whereHas('po', function ($query) use ($request) {
                if($request->status_receive == 'received'){
                    $query->where('status', 'received');
                } else if($request->status_receive == 'waiting_delivery'){
                    $query->where('status','waiting_delivery');
                }
                 else if($request->status_receive == 'not_received'){
                    $query->where('status','!=','received');
                }
            });
        }

        if(isValidReq($request,'status_payment')){
            $query->whereHas('po', function ($query) use ($request) {
                $query->where('status_payment',$request->status_payment);
            });
        }
    }
}
