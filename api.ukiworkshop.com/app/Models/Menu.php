<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class Menu extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name','parent_id','link','icon','sequence', 'desc','actions'
    ];


    public $timestamps = false;

    public function childs(){
        return $this->hasMany('App\Models\Menu','parent_id','id');
    }

    public function role_menu(){
        return $this->hasMany('App\Models\RoleMenu','menu_id','id');
    }

    // for user menu
    public function submenu(){
        return $this->hasMany('App\Models\Menu','parent_id','id')
                    ->whereHas("role_menu",function($sub) {
                        $sub->where("role_id",Auth::user()->role_id);
                    })
                    ->orderBy("sequence", "asc");
    }

    public function getActionsAttribute($val){
        return $val ? json_decode($val) : [];
    }
}