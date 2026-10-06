<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stall extends Model
{
    protected $fillable = [
        'branch_id', 'name','status'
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
        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }

        if(isValidReq($request,'include_list_queue')){
            $query->selectRaw("stalls.*, (
                select string_agg(distinct(v.vehicle_number),',') from work_order_assignments as woa 
                join work_orders wo on wo.id = woa.work_order_id
                join vehicles as v on v.id = wo.vehicle_id
                where woa.stall_id = stalls.id 
                and woa.status != 'done'
                and wo.status != 'cancel'
            ) as queue");
        }
    }
}