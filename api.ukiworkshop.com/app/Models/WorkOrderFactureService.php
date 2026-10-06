<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderFactureService extends Model
{
    protected $fillable = [
        'work_order_facture_id',
        'service_id',
        'service_name',
        'service_price',
        'service_detail',
        'discount',
        'subtotal',
        'discount_id',
    ];

    public function service()
    {
        return $this->belongsTo("App\Models\Service", "service_id");
    }

    public function facture()
    {
        return $this->belongsTo("App\Models\WorkOrderFacture", "work_order_facture_id");
    }

    public function getServiceDetailAttribute($val)
    {
        $relation = $this->service;
        if (!$relation) {
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }
}
