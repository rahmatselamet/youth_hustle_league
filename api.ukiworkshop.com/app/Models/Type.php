<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $fillable = [
        'brand_id', 'name','status'
    ];

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function brand(){
        return $this->belongsTo("App\Models\Brand","brand_id");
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

        if(isValidReq($request,'brand_id')){
            $query->where("brand_id",$request->brand_id);
        }
    }
}