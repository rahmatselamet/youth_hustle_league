<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnConsignment extends Model
{
    protected $fillable = [
        'sales_order_id',
        'part_id',
        'qty_available',
        'qty_return',
        'created_by_id',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function part()
    {
        return $this->belongsTo(Part::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}