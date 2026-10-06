<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartPurchaseOrderChecklist extends Model
{
    use HasFactory;
    protected $table = 'part_purchase_order_checklists';
    protected $fillable = ['part_id', 'purchase_order_id', 'date', 'is_checked','checked_by_id'];

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
