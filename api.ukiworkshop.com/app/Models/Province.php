<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable = [
        'name'
    ];
    
    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderBy($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->where("name","ilike",'%'.$request->key.'%');
            });
        }
    }
    
}