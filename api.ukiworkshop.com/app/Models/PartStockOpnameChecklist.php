<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartStockOpnameChecklist extends Model
{
    use HasFactory;

    protected $table = 'part_stock_opname_checklists';

    protected $fillable = [
        'part_id',
        'year',
        'month',
        'is_checked',
        'checked_by_id'
    ];

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
