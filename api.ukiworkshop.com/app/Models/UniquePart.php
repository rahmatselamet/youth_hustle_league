<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniquePart extends Model
{
    protected $fillable = [
        'division_id',
        'type_of_part_id',
        'part_id',
        'code',
        'name',
        'other_name',
        'on_hand',
        'price',
        'branch_id',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function typeOfPart()
    {
        return $this->belongsTo(TypeOfPart::class, 'type_of_part_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function part()
    {
        return $this->belongsTo(\App\Models\Part::class, 'part_id');
    }

    public function partBranches()
    {
        return $this->hasMany(\App\Models\PartBranch::class, 'part_id');
    }    
}