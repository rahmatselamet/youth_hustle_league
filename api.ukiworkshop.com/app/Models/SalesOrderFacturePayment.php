<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SalesOrderFacturePayment extends Model
{
    use HasFactory;

    protected $table = 'sales_order_facture_payment';

    protected $fillable = [
        'branch_id',
        'no',
        'sales_order_id',
        'sales_order_facture_id',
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
        'customer_deposit_id',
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

    protected $appends = ['print_url', 'receipt_url'];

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

    public function getKasirAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/sales-order-facture/receipt/print/'. $this->id);
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function salesOrderFacture()
    {
        return $this->belongsTo(SalesOrderFacture::class, 'sales_order_facture_id');
    }

    public function salesOrderFactureItems()
    {
        return $this->belongsTo(SalesOrderFactureItem::class, 'sales_order_facture_id','sales_order_facture_id','id');
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {

            });
        }

        if(isValidReq($request,'sales_order_id')){
            $query->where(function($sub) use($request) {
                $sub->where("sales_order_id",$request->sales_order_id);
            });
        }
        if(isValidReq($request,'sales_order_facture_id')){
            $query->where(function($sub) use($request) {
                $sub->where("sales_order_facture_id",$request->sales_order_facture_id);
            });
        }
        if(isValidReq($request,'payment_method_id')){
            $query->where(function($sub) use($request) {
                $sub->where("payment_method_id",$request->payment_method_id);
            });
        }
    }

    public function getReceiptUrlAttribute()
    {
        // Ambil receipt dari payment_detail JSON
        $detail = $this->payment_detail ? json_decode($this->payment_detail, true) : [];
        if (isset($detail['receipt']) && $detail['receipt']) {
            // Jika sudah URL lengkap, return langsung
            if (str_starts_with($detail['receipt'], 'http')) {
                return $detail['receipt'];
            }
            // Jika path relatif, rakit URL lengkap
            return asset('storage/' . $detail['receipt']);
        }
        return null;
    }
}
