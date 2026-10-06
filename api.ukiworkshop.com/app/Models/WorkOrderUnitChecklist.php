<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderUnitChecklist extends Model
{
    protected $fillable = [
        'work_order_id',
        'unit_checklist_id',
        'unit_checklist',
        'result',
        'is_need_repair',
        'checked_by_id',
        'checked_by',
        'updated_by_id',
        'updated_by',
    ];

    public function getUnitChecklistAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getCheckedByAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getUpdatedByAttribute($val){
        return $val ? json_decode($val) : [];
    }
}