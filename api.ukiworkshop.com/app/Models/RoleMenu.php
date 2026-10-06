<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleMenu extends Model
{
    protected $fillable = [
        'role_id',
        'menu_id',
        'actions'
    ];

    public $timestamps = false;

    public function getActionsAttribute($val){
        return $val ? json_decode($val) : [];
    }
}