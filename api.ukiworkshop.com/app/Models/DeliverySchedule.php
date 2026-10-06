<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliverySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'sales_order_id',
        'delivery_date',
        'delivered_at',
        'status',
        'cancel_reason',
        'redelivery_reason',
        'created_by_id',
        'updated_by_id',
    ];

    protected $appends = [
        'status_display',
        'sales_order_date',
    ];

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id')
            ->with(['customer_type', 'customer', 'items.part']);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function getStatusDisplayAttribute()
    {
        switch ($this->status) {
            case 'waiting_delivery':
                return 'Waiting Delivery';
            case 'on_delivery':
                return 'On Delivery';
            case 'delivered':
                return 'Delivered';
            case 'cancel':
                return 'Cancel';
            default:
                return $this->status;
        }
    }

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderBy($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if (isValidReq($request, 'status')) {
            $query->where('status', $request->status);
        }

        if (isValidReq($request, 'statuses') && is_array($request->statuses) && count($request->statuses)) {
            $query->whereIn('status', $request->statuses);
        } elseif (isValidReq($request, 'status')) {
            $query->where('status', $request->status);
        }

        if (isValidReq($request, 'start_date')) {
            $query->whereHas('salesOrder', function ($sub) use ($request) {
                $sub->whereDate('date', '>=', Carbon::parse($request->start_date)->format('Y-m-d'));
            });
        }

        if (isValidReq($request, 'end_date')) {
            $query->whereHas('salesOrder', function ($sub) use ($request) {
                $sub->whereDate('date', '<=', Carbon::parse($request->end_date)->format('Y-m-d'));
            });
        }

        if (isValidReq($request, 'delivery_date')) {
            $query->whereDate('delivery_date', Carbon::parse($request->delivery_date)->format('Y-m-d'));
        }

        if (isValidReq($request, 'sales_number')) {
            $query->whereHas('salesOrder', function ($sub) use ($request) {
                $sub->where('sales_number', 'ilike', '%' . $request->sales_number . '%');
            });
        }

        if (isValidReq($request, 'customer_id')) {
            $query->whereHas('salesOrder', function ($sub) use ($request) {
                $sub->where('customer_id', $request->customer_id);
            });
        }

        if (isValidReq($request, 'key')) {
            $query->whereHas('salesOrder', function ($sub) use ($request) {
                $sub->where('sales_number', 'ilike', '%' . $request->key . '%')
                    ->orWhereHas('customer', function ($customerQuery) use ($request) {
                        $customerQuery->where('name', 'ilike', '%' . $request->key . '%');
                    });
            });
        }

        if (isValidReq($request, 'sales_order_id')) {
            $query->where('sales_order_id', $request->sales_order_id);
        }
    }

    public function getSalesOrderDateAttribute()
    {
        return optional($this->salesOrder)->date;
    }
}