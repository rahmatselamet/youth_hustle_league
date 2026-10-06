<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderAssignment extends Model
{
    protected $fillable = [
        'work_order_id',
        'work_order_service_id',
        'mechanic_id',
        'mechanic',
        'stall_id',
        'stall',
        'start_at',
        'pause_at',
        'finish_at',
        'time',
        'status', // waiting_queue, on_progress ,pause_progress, finish,complete
        'reason',
    ];

    protected $appends = [
        'time_display', 'status_display'
    ];

    public function getMechanicAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getStallAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function work_order_service(){
        return $this->belongsTo("App\Models\WorkOrderService","work_order_service_id");
    }

    public function getStatusDisplayAttribute(){
        $val = $this->status;
        switch($val){
            case"waiting_queue":
                $result = "Waiting Queue";
            break;
            case"on_progress":
                $result = "On Progress";
            break;
            case"pause_progress":
                $result = "Pause Progress";
            break;
            case"finish":
                $result = "Finish";
            break;
            case"done":
                $result = "Done";
            break;
            case"cancel":
                $result = "Cancel";
            break;
        }
        return $result;
    }

    public function getTimeDisplayAttribute(){
        $val = $this->time;
        if($val > 0){
            $satuan = 'minutes';
            if($val > 59){
                $satuan = 'Hours';
                $val = $val / 60;
                if(!is_int($val)){
                    $val = number_format($val, 1, '.', '');   
                }
            }
            return $val . ' '. $satuan;
        } else {
            return null;
        }
    }
}