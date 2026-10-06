<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\RoleMenu;

class Role extends Model
{
    protected $fillable = [
        'name','status'
    ];

    public function menus()
    {
        return $this->hasMany(RoleMenu::class,'role_id','id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->where("name","ilike",'%'.$request->key.'%');
            });
        }
        if(isValidReq($request,'status')){
            $query->where(function($sub) use($request) {
                $sub->where("status",$request->status);
            });
        }
    }

    public function setMenu($role_id, $menus){
        if(is_array($menus)){
            $insert = [];
            RoleMenu::where("role_id", $role_id)->delete();
            foreach($menus as $v){
                $store = RoleMenu::firstOrNew([
                    "role_id" => $role_id,
                    "menu_id" => $v['id'],
                ]);
                $store->actions = json_encode($v['actions']);
                $store->save();
            }
        }
    }

    public function roleMenus()
    {
        return $this->hasMany(\App\Models\RoleMenu::class, 'role_id', 'id');
    }
}