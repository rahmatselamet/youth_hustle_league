<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use Carbon\Carbon;

class OutcomeFacturePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'no',
        'outcome_id',
        'outcome_facture_id',
        'payment_method_id',
        'payment_method_detail',
        'payment_detail',
        'wallet_id',
        'wallet_detail',
        'date',
        'note',
        'receipt',
        'payment_amount',
        'kasir_id',
        'kasir',
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $branch = Branch::find($model->branch_id);
            if ($branch) {
                $model->no = 'INV' . $branch->code . date('ym') . str_pad($model->id, 4, '0', STR_PAD_LEFT);
                $model->save();
            }
        });
    }

    public function getPaymentMethodDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }
    public function getPaymentDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getKasirAttribute($val)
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

    public function outcomes()
    {
        return $this->belongsTo(Outcome::class, 'outcome_id');
    }

    public function outcomesFacture()
    {
        return $this->belongsTo(OutcomeFacture::class, 'outcome_facture_id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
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
                // $sub->where("no", "ilike", '%' . $request->key . '%');
            });
        }

        if (isValidReq($request, 'outcome_facture_id')) {
            $query->where(function ($sub) use ($request) {
                $sub->where("outcome_facture_id", $request->outcome_facture_id);
            });
        }

        if (isValidReq($request, 'start_date')) {
            $query->whereHas('outcomesFacture', function ($sub) use ($request) {
                $sub->whereDate("date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
            });
        }

        if (isValidReq($request, 'end_date')) {
            $query->whereHas('outcomesFacture', function ($sub) use ($request) {
                $sub->whereDate("date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
            });
        }

        if (isValidReq($request, 'purpose_id')) {
            $query->whereHas('outcomes', function ($query) use ($request) {
                $query->where('outcome_purpose_id', $request->purpose_id);
            });
        }

        if (isValidReq($request, 'employee_id')) {
            $query->whereHas('outcomes', function ($query) use ($request) {
                $query->where('employee_id', $request->employee_id);
            });
        }

        // if (isValidReq($request, 'branch_id')) {
        //     $query->whereHas('outcomesFacture', function ($query) use ($request) {
        //         $query->where('branch_id', $request->branch_id);
        //     });
        // }
    }
}
