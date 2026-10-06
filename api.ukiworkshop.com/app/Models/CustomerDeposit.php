<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use Carbon\Carbon;

class CustomerDeposit extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'customer_id',
        'customer',
        'wallet_id',
        'wallet',
        'amount',
        'note',
        'file',
        'kasir_id',
        'kasir',
        'kabeng_id',
        'kabeng',
        'status',
        'cust_name',
        'cust_contact',
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    protected $appends = [
        "status_display",
        "print_url",
        "remaining_amount",
        "used_status"
    ];

    public function getStatusDisplayAttribute(){
        $result = $this->status;
        switch($this->status){
            case"waiting_approval":
                $result = "Waiting Approval";
            break;
            case"reject":
                $result = "Reject";
            break;
            case"approve":
                $result = "Approve";
            break;
            case"void":
                $result = "Void";
            break;
        }

        return $result;
    }

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = "CD".$branch->code . date('ym');
                $query = CustomerDeposit::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
                if(!$query){
                    $model->no = $model->no . "0001";
                } else {
                    $inc = substr($query->no,-4) + 1;
                    $model->no = $model->no . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }
                $model->save();
            }
        });
    }

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    public function customer(){
        return $this->belongsTo("App\Models\Customer","customer_id");
    }

    public function wallet(){
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function payments(){
        return $this->hasMany(Wallet::class,'id','wallet_id');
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

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id", $request->branch_id);
        }

        if(isValidReq($request,'wallet_id')){
            $query->where("wallet_id", $request->wallet_id);
        }

        if(isValidReq($request,'customer_id')){
            $query->where("customer_id", $request->customer_id);
        }

        // customer
        if(isValidReq($request,'customer')){
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'iLike', '%' . $request->customer . '%');
            });
        }

        if(isValidReq($request,'status')){
            $query->where("status", $request->status);
        }

        if(isValidReq($request,'used_status')){
            switch(strtolower($request->used_status)) {
                case 'unused':
                    $query->where('used_amount', 0);
                    $query->where('status', 'approve');
                    break;
                case 'partially used':
                    $query->where('used_amount', '>', 0)
                          ->whereColumn('used_amount', '<', 'amount');
                    break;
                case 'completely used':
                    $query->whereColumn('used_amount', '>=', 'amount');
                    break;
            }
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
    }

    public function getWalletAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getKasirAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getKabengAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getCustomerAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/customer-deposit/print/'. $this->id);
    }

    // public function getRemainingAmountAttribute() {
    //     return $this->amount - $this->used_amount;
    // }
    public function getRemainingAmountAttribute() {
        $totalRefunded = $this->refunds()->where('status', 'approve')->sum('amount');
        return $this->amount - $this->used_amount - $totalRefunded;
    }

    // public function getUsedStatusAttribute() {
    //     if ($this->used_amount == 0) {
    //         return 'Unused';
    //     } else if ($this->used_amount > 0 && $this->used_amount < $this->amount) {
    //         return 'Partially Used';
    //     } else if ($this->used_amount >= $this->amount) {
    //         return 'Completely Used';
    //     }
    //     return 'unused';
    // }

    public function getUsedStatusAttribute() {
        $totalRefunded = $this->refunds()->where('status', 'approve')->sum('amount');
        $totalUsed = $this->used_amount + $totalRefunded;
        if ($totalUsed == 0) {
            return 'Unused';
        } else if ($totalUsed > 0 && $totalUsed < $this->amount) {
            return 'Partially Used';
        } else if ($totalUsed >= $this->amount) {
            return 'Completely Used';
        }
        return 'unused';
    }

    public function items()
    {
        return $this->hasMany(CustomerDepositItem::class, 'customer_deposit_id');
    }

    public function refunds()
    {
        return $this->hasMany(CustomerDepositRefund::class, 'customer_deposit_id');
    }

    public function getFileAttribute($value)
    {
        return $value ? asset('storage/' . $value) : '';
    }
}
