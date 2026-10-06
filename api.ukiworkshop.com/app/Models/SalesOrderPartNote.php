<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrderPartNote extends Model
{
    protected $fillable = [
        'sales_order_id', 'part_id', 'qty', 'note', 'status', 'created_by', 'branch_id'
    ];

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }
}