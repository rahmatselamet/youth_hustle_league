<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

class PurchaseOrderFacturePayment extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'purchase_order_id',
        'purchase_order_facture_id',
        'payment_method_id',
        'payment_method_detail',
        'payment_detail',
        'wallet_id',
        'wallet_detail',
        'payment_amount',
        'kasir_id',
        'kasir_detail',
        'receipt',
        'note'
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = 'PMT' . $branch->code . date('ym') . str_pad($model->id, 4, '0', STR_PAD_LEFT);
                $model->save();
            }
        });
    }

    public function getKasirDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getPaymentMethodDetailAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getWalletDetailAttribute($val){
        $relation = $this->wallet;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getPaymentDetailAttribute($val){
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
                $sub->orWhere("no","ilike",'%'.$request->key.'%');
            });
        }
        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'purchase_order_id')){
            $query->where("purchase_order_id",$request->purchase_order_id);
        }
        if(isValidReq($request,'purchase_order_facture_id')){
            $query->where("purchase_order_facture_id",$request->purchase_order_facture_id);
        }
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function getReceiptAttribute($val){
        return $val ? asset('storage/'.$val) : null;
    }
}
