<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesOrderFactureItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_order_facture_id',
        'part_id',
        'part_detail',
        'qty',
        'price',
        'subtotal',
        'discount_id', // <-- TAMBAHKAN INI
        // 'discount_detail'
    ];


    public function parts()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function getPartDetailAttribute($val){
        $relation = $this->parts;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function so_facture(){
        return $this->belongsTo("App\Models\SalesOrderFacture","sales_order_facture_id")->with('salesOrder');
    }

    public function salesOrderFacture()
    {
        return $this->belongsTo(SalesOrderFacture::class, 'id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'part_id')){
            $query->where("part_id",$request->part_id);
        }

        if(isValidReq($request,'branch_id')){
            $query->whereHas("so_facture",function($q) use($request){
                $q->where('branch_id', $request->branch_id);
            });
        }

        if(isValidReq($request,'start_date') && isValidReq($request,'end_date')){
            $query->whereHas('so_facture',function($q) use($request){
                $q->where('date', '>=', Carbon::parse($request->start_date)->startOfDay())
                  ->where('date', '<=', Carbon::parse($request->end_date)->endOfDay());
            });
        }

        if(isValidReq($request,'customer_id')){
            $query->whereHas('so_facture.customer', function($q) use($request) {
                $q->where("id", $request->customer_id);
            });
        }

        if(isValidReq($request,'customer')){
            $query->whereHas('so_facture.customer', function($q) use($request) {
                $q->where("name", 'iLike', '%' . $request->customer . '%');
            });
        }

        if(isValidReq($request,'part_code')){
            $query->whereHas('parts', function($q) use($request) {
                $q->where("code", 'ilike', '%'.$request->part_code.'%');
            });
        }

        if(isValidReq($request,'part_name')){
            $query->whereHas('parts', function($q) use($request) {
                $q->where("part_name", 'ilike', '%'.$request->part_name.'%');
            });
        }


        if(isValidReq($request,'employee')){
            $query->whereHas('so_facture.salesOrder', function($q) use($request) {
                $q->where("pickup_by", 'ilike', '%'.$request->employee.'%');
            });
        }

        if(isValidReq($request,'status')){
            $query->whereHas('so_facture', function($q) use($request) {
                $q->where("status", $request->status);
            });
        }
    }

    // public function getDiscountDetailAttribute($val){
    //     return $val ? json_decode($val, true) : [];
    // }
}
