<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryComponent extends Model
{
    protected $fillable = [
        'branch_id','code','role_id','name','amount'
    ];

    public function role()
    {
        return $this->belongsTo("App\Models\Role", "role_id");
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->where("name","ilike",'%'.$request->key.'%')
                    ->orWhere("code","ilike",'%'.$request->key.'%')
                    ->orWhereHas("role", function ($sq) use($request) {
                        $sq->where("name","ilike",'%'.$request->key.'%');
                    });
            });
        }

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id", $request->branch_id);
        }

        if(isValidReq($request,'role_id')){
            $query->where("role_id", $request->branch_id);
        }
    }
}