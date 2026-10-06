<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SalesOrderItem extends Model
{
    use HasFactory;


    public function getPartDetailAttribute($val){
        $relation = $this->part;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getDiscountDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                // $sub->orWhere("sales_number","ilike",'%'.$request->key.'%');
            });
        }

        if(isValidReq($request,'start_date') && isValidReq($request,'end_date')){
            $query->whereBetween('created_at', [Carbon::parse($request->start_date)->startOfDay(), Carbon::parse($request->end_date)->endOfDay()]);
        }

        if(isValidReq($request,'customer_id')){
            $query->whereHas('sales_order', function($q) use($request) {
                $q->where("customer_id", $request->customer_id);
            });
        }

        if(isValidReq($request,'customer')){
            $query->whereHas('sales_order.customer', function($q) use($request) {
                $q->where("name", 'iLike', '%' . $request->customer . '%');
            });
        }

        if(isValidReq($request,'part_code')){
            $query->whereHas('part', function($q) use($request) {
                $q->where("code", 'ilike', '%'.$request->part_code.'%');
            });
        }

        if(isValidReq($request,'part_name')){
            $query->whereHas('part', function($q) use($request) {
                $q->where("part_name", 'ilike', '%'.$request->part_name.'%');
            });
        }

        //TODO
        // if(isValidReq($request,'employee_id')){
        //     $query->whereHas('sales_order', function($q) use($request) {
        //         $q->where("employee_id", $request->employee_id);
        //     });
        // }

        if(isValidReq($request,'status')){
            $query->whereHas('sales_order', function($q) use($request) {
                $q->where("status", $request->status);
            });
        }
    }


    public function sales_order()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }
}
