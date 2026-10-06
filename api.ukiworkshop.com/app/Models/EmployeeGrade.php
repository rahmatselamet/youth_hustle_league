<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeGrade extends Model
{
    protected $fillable = [
        'branch_id', 'name', 'status'
    ];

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
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }
    }
}