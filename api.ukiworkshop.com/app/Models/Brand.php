<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        'name','status'
    ];

    public function types()
    {
        return $this->hasMany("App\Models\Type",'brand_id','id');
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
}