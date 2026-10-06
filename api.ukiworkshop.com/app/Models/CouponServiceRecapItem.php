<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouponServiceRecapItem extends Model
{
    protected $fillable = [
        'coupon_service_recap_id',
        'work_order_facture_id',
    ];

    public function work_order_facture()
    {
        return $this->belongsTo(WorkOrderFacture::class,'work_order_facture_id');
    }
}
