<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FollowUpChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_type',
        'module_id',
        'part_id',
        'follow_up_date',
        'customer_detail',
        'is_done',
        'note',
        'checked_by_id',
    ];

    protected $casts = [
        'customer_detail' => 'array',
        'is_done' => 'boolean',
        'follow_up_date' => 'date:Y-m-d',
    ];

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }
}