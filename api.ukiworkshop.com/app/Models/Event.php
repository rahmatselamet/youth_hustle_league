<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'branch_id','employee_id','date','title'
    ];

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        // Filter berdasarkan bulan yang dikirimkan
        if (isValidReq($request, 'month')) {
            $month = $request->month;
            $query->whereYear("date", substr($month, 0, 4))
                ->whereMonth("date", substr($month, 5, 2));
        } else {
            // Default ke bulan ini
            $query->whereYear("date", date('Y'))
                ->whereMonth("date", date('m'));
        }

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'employee_id')){
            $query->where("employee_id",$request->employee_id);
        }
    }
}