<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MechanicsTimer extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'work_order_assigment_id','start','end','time'
    ];

    public static function setTimer($wo_assigment_id){
        $timer = MechanicsTimer::where("work_order_assigment_id", $wo_assigment_id)
                    ->orderBy("id","desc")
                    ->first();
        if(!$timer || ($timer && $timer->end)){
            MechanicsTimer::create([
                "work_order_assigment_id" => $wo_assigment_id,
                "start" => Carbon::now()
            ]);
        } else {
            $end = Carbon::now();
            $start_at = Carbon::parse($timer->start);
            $timer->end = $end;
            $timer->time = round($start_at->diffInMinutes($end));
            $timer->save();
        }
    }

    public static function getTotalTime($wo_assigment_id){
        $time = MechanicsTimer::where("work_order_assigment_id", $wo_assigment_id)->sum("time");
        return $time ? $time : 0;
    }
}