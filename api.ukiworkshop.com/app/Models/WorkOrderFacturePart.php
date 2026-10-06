<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderFacturePart extends Model
{
    protected $fillable = [
        'work_order_facture_id',
        'part_id',
        'part_name',
        'part_detail',
        'qty',
        'price',
        'discount',
        'subtotal',
        'discount_id',
    ];

    public function part()
    {
        return $this->belongsTo(Part::class,'part_id');
    }

    public function workOrderFacture()
    {
        return $this->belongsTo(WorkOrderFacture::class);
    }

    public function getPartDetailAttribute($val){
        $relation = $this->part;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }
}
