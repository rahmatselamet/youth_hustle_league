<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderPart extends Model
{
    protected $fillable = [
        'work_order_id',
        'part_id',
        'part_name',
        'part_detail',
        'qty',
        'hpp',
        'price',
        'subtotal',
        'note',
        'image',
        'sa_status', // 1 = waiting approval, 2= approve
        'partman_status', // 1 = waiting approval, 2= approve,
        'pickup_by',
        'cust_approve'
    ];

    public function part()
    {
        return $this->belongsTo(Part::class,'part_id');
    }

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class,'work_order_id');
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

    public function getPickupByAttribute($val){
        return $val ? json_decode($val) : [];
    }
}
