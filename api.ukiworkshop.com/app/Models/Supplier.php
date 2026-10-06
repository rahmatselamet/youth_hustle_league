<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use App\Models\PurchaseOrderFacture;

class Supplier extends Model
{
    protected $fillable = [
        'branch_id',
        'code',
        'name',
        'phone',
        'email',
        'supplier_type',
        'address',
        'payment_method',
        'top',
        'limit',
        'no_account',
        'bank_name',
        'account_name',
        'sales_name',
        'sales_phone',
        'sales_email',
        'pic_admin_name',
        'pic_admin_phone',
        'pic_admin_email',
        'status'
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $type = "";
                switch($model->supplier_type){
                    case "Temporary Supplier":
                        $type = "TS";
                    break;
                    case "Goods Direct Supplier":
                        $type = "GDS";
                    break;
                    case "Goods Supplier":
                        $type = "GS";
                    break;
                }
                $model->code = $type.$branch->code . date('ym');

                $query = Supplier::where("code","like",$model->code.'%')->orderBy("code","desc")->first();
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

    public function purchase(){
        return $this->belongsTo("App\Models\PurchaseOrder","id");
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){

        if(isValidReq($request,'field') && isValidReq($request,'key')){
            $query->where($request->field,"ilike",'%'.$request->key.'%');
        }
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }
        if(isValidReq($request,'supplier_type')){
            $query->where("supplier_type",$request->supplier_type);
        }
    }

    public static function getTotalDebit($supplierId){
        $po_facture = PurchaseOrderFacture::where("supplier_id", $supplierId)
                        ->whereNotIn("status", ["paid", "cancel"])
                        ->get();
        $credit = 0;
        foreach($po_facture as $po){
            $credit += $po->payment_remaining;
        }
        return $credit;
    }
}
