<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'wo_id',
        'so_id',
        'part_id',
        'part_name',
        'part_detail',
        'qty',
        'qty_receive',
        'price',
        'subtotal',
        'note',
        'status',
    ];

    protected $appends = [
        'qty_in',
    ];

    public function getQtyInAttribute(){
        return 0;
    }

    public function parts()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function purchase_order()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function receiveItems(){
        return $this->hasOne(PurchaseOrderReceiveItem::class, 'purchase_order_items_id');
    }

    //join to purchase order facture items
    public function factureItems(){
        return $this->belongsTo(PurchaseOrderFactureItem::class, 'part_id','part_id')->where(function ($query) {
            $query->where('purchase_order_id', $this->purchase_order_id);
        });
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }


    public function purchase_order_receive_items()
    {
        return $this->hasOne(PurchaseOrderReceiveItem::class, 'purchase_order_items_id');
    }

    public function getPartDetailAttribute($val){
        $part = $this->part;
        if(!$part){
            $part = $val ? json_decode($val) : [];
            if(isset($part->id)){
                $part->stock = Inventory::getInventoryDataByPartId($this->part_id);
            }
        }
        return $part;
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {

            });
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("created_at",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("created_at","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'branch_id')){
            $query->whereHas('purchase_order', function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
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
            $query->whereHas('purchase_order', function ($query) use ($request) {
                $query->where('supplier_id', $request->supplier_id);
            });
        }

        if(isValidReq($request,'status_receive')){
            $query->whereHas('purchase_order', function ($query) use ($request) {
                if($request->status_receive == 'received'){
                    $query->where('status', 'received');
                } else if($request->status_receive == 'not_received'){
                    $query->where('status','!=','received');
                }
            });
        }

        if(isValidReq($request,'status_payment')){
            $query->whereHas('purchase_order', function ($query) use ($request) {
                if($request->status_payment == 'paid'){
                    $query->where('status_payment', 'paid');
                } else if($request->status_payment == 'unpaid'){
                    $query->where('status_payment','!=','paid');
                }
            });
        }
    }
}
