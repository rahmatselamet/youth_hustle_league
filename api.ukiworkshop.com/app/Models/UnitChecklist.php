<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitChecklist extends Model
{
    protected $fillable = [
        'name', 'parent_id'
    ];

    public $timestamps = false;

    public function childs()
    {
        return $this->hasMany(UnitChecklist::class,'parent_id','id');
    }
}