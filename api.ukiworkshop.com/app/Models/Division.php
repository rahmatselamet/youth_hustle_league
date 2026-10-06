<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

class Division extends Model
{
    protected $fillable = [
        'branch_id',
        'type',
        'name',
        'parent_id',
        'status'
    ];

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    public function parent(){
        return $this->belongsTo("App\Models\Division","parent_id");
    }

    public function subdivisions()
    {
        return $this->hasMany("App\Models\Division",'parent_id','id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("name","ilike",'%'.$request->key.'%');
            });
        }
        // if(isValidReq($request,'branch_id')){
        //     $query->where(function($sub) use($request) {
        //         $sub->where("branch_id",$request->branch_id);
        //     });
        // }
        if(isValidReq($request,'parent_id')){
            $query->where(function($sub) use($request) {
                $sub->where("parent_id",$request->parent_id);
            });
        }
        if(isValidReq($request,'type')){
            $query->where(function($sub) use($request) {
                $sub->where("type",$request->type);
            });
        }
        if(isValidReq($request,'status')){
            $query->where(function($sub) use($request) {
                $sub->where("status",$request->status);
            });
        }
    }
}