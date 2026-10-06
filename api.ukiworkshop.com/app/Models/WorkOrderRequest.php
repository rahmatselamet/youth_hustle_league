<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderRequest extends Model
{
    protected $fillable = [
        'work_order_id',
        'type',
        'request',
        'image',
        'status'
    ];

    public function getImageAttribute($value)
    {
        // return $value ? asset('storage/'.getOriginalName($value)) : "";
        return $value ? asset('storage/'.$value) : "";
    }
}