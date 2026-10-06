<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Part;

class PurchaseOrderReceiveItem extends Model
{
    protected $fillable = [
        'purchase_order_receive_id',
        'purchase_order_id',
        'purchase_order_items_id',
        'part_id',
        'part_name',
        'part_detail',
        'qty',
        'price',
        'delivery_no',
    ];

    protected $appends = [
        'last_sell_price'
    ];

    public function getPartDetailAttribute($val){
        $relation = $this->parts;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function parts()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function receive(){
        return $this->belongsTo(PurchaseOrderReceive::class, 'purchase_order_receive_id');
    }

    public function purchase_order_items()
    {
        return $this->belongsTo(PurchaseOrderItem::class, 'purchase_order_items_id');
    }

    public function getLastSellPriceAttribute(){
        $part = Part::where("id", $this->part_id)->first();
        return $part ? $part->price : 0;
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function purchase_order()
    {
        return $this->belongsTo(\App\Models\PurchaseOrder::class, 'purchase_order_id');
    }
}
