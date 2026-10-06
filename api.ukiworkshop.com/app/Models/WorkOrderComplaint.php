<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderComplaint extends Model
{
    protected $fillable = [
        'work_order_id',
        'complaint',
        'status'
    ];
}