<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeOfPart extends Model
{
    protected $fillable = [
        'division_id',
        'name',
        'other_name',
        'status',
        'branch_id',
    ];

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}