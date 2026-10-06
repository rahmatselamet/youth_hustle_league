<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartBranch extends Model
{
    use HasFactory;

    protected $table = 'part_branches';

    protected $fillable = [
        'part_id',
        'hpp',
        'price',
        'price_partshop',
        'price_workshop',
        'maximum_discount',
        'type_order',
        'remark',
        'cheaper',
        'correction_price',
        'location1',
        'location2',
        'branch_id',
    ];

    // Relasi ke Part
    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    // Relasi ke Branch
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}