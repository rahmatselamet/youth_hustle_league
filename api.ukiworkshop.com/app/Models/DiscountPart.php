<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountPart extends Model
{
    protected $fillable = [
        'discount_id', 'type', 'value', 'discount_type', 'part_id', 'branch_id'
    ];

    public function part()
    {
        return $this->belongsTo(\App\Models\Part::class, 'part_id');
    }
}