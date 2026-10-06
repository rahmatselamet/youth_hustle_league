<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'code',
        'name',
        'address',
        'province_id',
        'city_id',
        'phone',
        'email',
        'status',
        'flat_rate',
        'tax',
        'quartal_sales_target',
        'monthly_sales_target',
        'service_target',
        'unit_target',
        'mechanic_unit_target',
        'mechanic_sales_target',
        'karu_unit_target',
        'karu_sales_target',
        'number_of_employees',
        'map_point',
        'latitude',
        'longitude',
        'total_land_area',
        'main_voltage',
        'point_percentage',
        'persentase_anggaran',
        'fee_per_distance',
        'fee_by_car',
        'fee_by_towing',
        'fuel_costs',
        'scale_up_target_unit',
        'daily_work_hour',
        'weekly_work_day',
        'montly_work_day',
        'clock_in',
        'clock_out',
        'weekly_bonus',
        'meal_allowance',
        'transportation_allowance',
        'healthy_allowance',
        'overtime_fee',
        'minimum_wage',
        'bonus_percentage',
        'sidebar_logo',
        'whatsapp',
        'facebook',
        'instagram',
        'tiktok',
        'verification_password',
        'service_discount_percentage',
        'service_note',
        'partshop_percentage',
        'workshop_percentage',
        'background_type',
        'background_value',
        'background_image',
        'background_blur',
        'background_overlay',
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->code = str_pad($model->id, 2, '0', STR_PAD_LEFT);;
            $model->save();
        });
    }

    public function province()
    {
        return $this->belongsTo("App\Models\Province", "province_id");
    }

    public function city()
    {
        return $this->belongsTo("App\Models\City", "city_id");
    }

    public function budgets()
    {
        return $this->hasMany("App\Models\Budget", "branch_id");
    }

    public function user()
    {
        return $this->hasMany("App\Models\User", "branch_id");
    }

    //relation to WORK_ORDER
    public function workOrders()
    {
        return $this->hasMany("App\Models\WorkOrder", "branch_id");
    }

    public function workOrderServices()
    {
        return $this->hasManyThrough("App\Models\WorkOrderService", "App\Models\WorkOrder", "branch_id", "work_order_id");
    }

    public function workOrderPart()
    {
        return $this->hasManyThrough("App\Models\WorkOrderPart", "App\Models\WorkOrder", "branch_id", "work_order_id");
    }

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
                $sub->where("name", "ilike", '%' . $request->key . '%');
            });
        }
        if (isValidReq($request, 'status')) {
            $query->where(function ($sub) use ($request) {
                $sub->where("status", $request->status);
            });
        }
    }

    // Hitung employee dengan filter Inactive saja
    public function countActiveEmployees()
    {
        return $this->user()
                    ->where('status', '!=', 'Inactive');
    }

    // Hitung employee tanpa Inactive dan Internship
    public function countFullyActiveEmployees()
    {
        return $this->user()
                    ->whereNotIn('status', ['Inactive', 'Internship']);
    }
}