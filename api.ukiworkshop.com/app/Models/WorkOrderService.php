<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\WorkOrderAssignment;
use Carbon\Carbon;

class WorkOrderService extends Model
{
    protected $fillable = [
        'work_order_id',
        'service_id',
        'service_name',
        'service_price',
        'on_loc', // tambahkan ini
        'service_detail',
        'note',
        'reason',
        'outcome_number',
        'advice',
        'status', // 1 = waiting approval, 2= approve
    ];

    protected $appends = ['is_done', 'is_finish'];

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'key')) {
            $query->where(function ($sub) use ($request) {
                $sub->where("work_order_services.service_name", "iLike", '%' . $request->key . '%')
                    ->orWhereHas('service', function($q) use ($request) {
                        $q->where('service_name', 'iLike', '%' . $request->key . '%');
                    });
            });
        }

        if (isValidReq($request, 'start_date')) {
            $query->whereHas('workOrder', function ($query) use ($request) {
                $query->whereDate('date', '>=', Carbon::parse($request->start_date)->format('Y-m-d'));
            });
        }

        if (isValidReq($request, 'end_date')) {
            $query->whereHas('workOrder', function ($query) use ($request) {
                $query->whereDate('date', '<=', Carbon::parse($request->end_date)->format('Y-m-d'));
            });
        }

        if (isValidReq($request, 'division_id')) {
            $query->whereHas('service', function ($query) use ($request) {
                $query->where('division_id', $request->division_id);
            });
        }

        if (isValidReq($request, 'branch_id')) {
            $query->whereHas('workOrder', function ($query) use ($request) {
                $query->where('branch_id', $request->branch_id);
            });
        }

        if (isValidReq($request, 'vehicle_number')) {
            $query->whereHas('workOrder', function ($query) use ($request) {
                $query->whereHas('vehicle', function ($query) use ($request) {
                    $query->where('vehicle_number', 'iLike', '%' . $request->vehicle_number . '%');
                });
            });
        }
    }

    public function getIsDoneAttribute()
    {
        $all_assignments = WorkOrderAssignment::where("work_order_id", $this->work_order_id)
            ->where("work_order_service_id", $this->id)
            ->count();
        $all_assignment_finished = WorkOrderAssignment::where("work_order_id", $this->work_order_id)
            ->where("work_order_service_id", $this->id)
            ->where("status", "done")
            ->count();
        return ($all_assignments > 0 && $all_assignments == $all_assignment_finished) ? true : false;
    }

    public function getIsFinishAttribute()
    {

        $all_assignments = WorkOrderAssignment::where("work_order_id", $this->work_order_id)
            ->where("work_order_service_id", $this->id)
            ->count();
        $all_assignment_finished = WorkOrderAssignment::where("work_order_id", $this->work_order_id)
            ->where("work_order_service_id", $this->id)
            ->whereIn("status", ["finish", "done"])
            ->count();
        return ($all_assignments > 0 && $all_assignments == $all_assignment_finished) ? true : false;
    }

    public function getServiceDetailAttribute($val)
    {
        $relation = $this->service;
        if (!$relation) {
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function mechanics()
    {
        return $this->hasMany("App\Models\WorkOrderAssignment", "work_order_service_id");
    }

    public function workOrder()
    {
        return $this->belongsTo("App\Models\WorkOrder", "work_order_id");
    }

    public function service()
    {
        return $this->belongsTo("App\Models\Service", "service_id");
    }

    public function workOrderAssignment()
    {
        return $this->hasOne("App\Models\WorkOrderAssignment", "work_order_service_id");
    }
}
