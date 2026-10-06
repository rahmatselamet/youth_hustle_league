<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use App\Models\CustomerType;
use App\Models\SalesOrderFacture;
use App\Models\WorkOrderFacture;

class Customer extends Model
{
    protected $fillable = [
        'customer_type_id',
        'branch_id',
        'code',
        'name',
        'address',
        'province_id',
        'city_id',
        'maps',
        'latitude',
        'longitude',
        'email',
        'phone',
        'pic_name',
        'pic_phone',
        'pic_admin',
        'pic_admin_phone',
        'point',
        'deposit',
        'used_deposit',
        'top',
        'limit',
        'note',
        'contract_number',
        'is_member',
        'member_expired_at',
        'status',
        'pic_notes',
        'member_start_at',
        'phone_alternative',
        'card_number',
        'is_new_customer'
    ];

    protected $appends = [
        "total_deposit"
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            $customer_type = CustomerType::find($model->customer_type_id);
            if($branch && $customer_type){
                $model->code = $customer_type->code . $branch->code . date('ym');
                $query = Customer::where("code","like",$model->code.'%')->orderBy("code","desc")->first();
                if(!$query){
                    $model->code = $model->code . "0001";
                } else {
                    $inc = substr($query->code,-4) + 1;
                    $model->code = $model->code . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }
                $model->save();
            }
        });

    }

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    public function customer_type(){
        return $this->belongsTo("App\Models\CustomerType","customer_type_id");
    }

    public function vehicles(){
        return $this->hasMany("App\Models\Vehicle","customer_id");
    }

    public function province(){
        return $this->belongsTo("App\Models\Province","province_id");
    }

    public function city(){
        return $this->belongsTo("App\Models\City","city_id");
    }

    public function sales_order(){
        return $this->hasMany("App\Models\SalesOrder","customer_id");
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if (!isValidReq($request, 'field') && isValidReq($request, 'key')) {
            $keyword = $request->key;
    
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'ilike', "%$keyword%")
                  ->orWhereHas('vehicles', function ($subquery) use ($keyword) {
                      $subquery->where('vehicle_number', 'ilike', "%$keyword%");
                  });
            });
        }
        if(isValidReq($request,'field') && isValidReq($request,'key')){
            if($request->field == 'customer_type'){
                $query->whereHas('customer_type', function ($subquery) use($request) {
                    return $subquery->where('name',"ilike",'%'.$request->key.'%');
                });
            } else if($request->field == 'vehicle'){
                $query->whereHas('vehicles', function ($subquery) use($request) {
                    return $subquery->where('vehicle_number',"ilike",'%'.$request->key.'%');
                });
            } else if($request->field == 'chassis_number'){
                $query->whereHas('vehicles', function ($subquery) use($request) {
                    return $subquery->where('chassis_number', 'ilike', '%'.$request->key.'%');
                });
            } else if($request->field == 'engine_number'){
                $query->whereHas('vehicles', function ($subquery) use($request) {
                    return $subquery->where('engine_number', 'ilike', '%'.$request->key.'%');
                });
            } else {
                $query->where($request->field,"ilike",'%'.$request->key.'%');
            }
        }
        if(isValidReq($request,'branch_id')){
            $query->where(function($sub) use($request) {
                $sub->where("branch_id",$request->branch_id);
            });
        }
        if(isValidReq($request,'is_member')){
            $query->where(function($sub) use($request) {
                $sub->where("is_member",$request->is_member);
            });
        }
        if(isValidReq($request,'customer_type_id')){
            $query->where(function($sub) use($request) {
                $sub->where("customer_type_id",$request->customer_type_id);
            });
        }
        if(isValidReq($request,'status')){
            $query->where(function($sub) use($request) {
                $sub->where("status",$request->status);
            });
        }
    }

    public function getTotalDepositAttribute(){
        return $this->deposit - $this->used_deposit;
    }

    // public static function getTotalDebit($customerId){
    //     $factures = SalesOrderFacture::where("customer_id", $customerId)
    //                     // ->where("status", "!=", "paid") //cancel tidak dihitung
    //                     ->whereNotIn("status", ["paid", "cancel"])
    //                     ->get();
    //     $credit = 0;
    //     foreach($factures as $f){
    //         $credit += $f->payment_remaining;
    //     }

    //     $factures = WorkOrderFacture::where("customer_id", $customerId)
    //                     // ->where("status", "!=", "paid") // cancel tidak dihitung
    //                     ->whereNotIn("status", ["paid", "cancel"])
    //                     ->get();
    //     foreach($factures as $f){
    //         $credit += $f->payment_remaining;
    //     }
    //     return $credit;
    // }

    public static function getTotalDebit($customerId, $branchId = null){
        $querySO = SalesOrderFacture::where("customer_id", $customerId)
            ->whereNotIn("status", ["paid", "cancel"]);
        $queryWO = WorkOrderFacture::where("customer_id", $customerId)
            ->whereNotIn("status", ["paid", "cancel"]);
        if ($branchId) {
            $querySO->where("branch_id", $branchId);
            $queryWO->where("branch_id", $branchId);
        }
        $credit = 0;
        foreach($querySO->get() as $f){
            $credit += $f->payment_remaining;
        }
        foreach($queryWO->get() as $f){
            $credit += $f->payment_remaining;
        }
        return $credit;
    }
}
