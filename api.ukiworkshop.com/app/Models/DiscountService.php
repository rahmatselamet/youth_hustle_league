<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountService extends Model
{
    protected $fillable = [
        'discount_id', 'type', 'value', 'discount_type', 'service_id', 'branch_id'
    ];

    public function service()
    {
        return $this->belongsTo(\App\Models\Service::class, 'service_id');
    }
}