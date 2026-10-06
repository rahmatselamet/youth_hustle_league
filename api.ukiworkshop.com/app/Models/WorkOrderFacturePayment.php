<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Model;

class WorkOrderFacturePayment extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'work_order_id',
        'work_order_facture_id',
        'payment_method_id',
        'payment_method_detail',
        'payment_detail',
        'wallet_id',
        'wallet_detail',
        'payment_amount',
        'kasir_id',
        'kasir_detail',
        'note',
        'customer_deposit_id',
    ];

    protected $appends = ['print_url'];


    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $branch = Branch::find($model->branch_id);
            if ($branch) {
                $model->no = 'PMT' . $branch->code . date('ym') . str_pad($model->id, 4, '0', STR_PAD_LEFT);
                $model->save();
            }
        });
    }

    public function getKasirDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getPaymentMethodDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getWalletDetailAttribute($val)
    {
        $relation = $this->wallet;
        if (!$relation) {
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getPaymentDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function work_order()
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }


    public function work_order_facture()
    {
        return $this->belongsTo(WorkOrderFacture::class, 'work_order_facture_id');
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function work_order_facture_services()
    {
        return $this->belongsTo(WorkOrderFactureService::class, 'work_order_facture_id', 'work_order_facture_id', 'id');
    }

    public function work_order_facture_parts()
    {
        return $this->belongsTo(WorkOrderFacturePart::class, 'work_order_facture_id', 'work_order_facture_id', 'id');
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
                $sub->orWhere("no", "ilike", '%' . $request->key . '%');
            });
        }
        if (isValidReq($request, 'start_date')) {
            $query->whereDate("date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if (isValidReq($request, 'end_date')) {
            $query->whereDate("date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }
        if (isValidReq($request, 'work_order_id')) {
            $query->where("work_order_id", $request->work_order_id);
        }
        if (isValidReq($request, 'work_order_facture_id')) {
            $query->where("work_order_facture_id", $request->work_order_facture_id);
        }
    }

    public function getPrintUrlAttribute()
    {
        return url('api/v1/work-order-facture/receipt/print/' . $this->id);
    }

    public function getReceiptAttribute($val)
    {
        return $val ? asset('storage/' . $val) : null;
    }
}
