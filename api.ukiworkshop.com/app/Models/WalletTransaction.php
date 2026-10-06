<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;
use Carbon\Carbon; // ini belum dimasukin jadi ga jalan search tanggal

class WalletTransaction extends Model
{
    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'type',
        'wallet_id',
        'wallet',
        'wallet_destination_id',
        'wallet_destination',
        'amount',
        'note',
        'file',
        'kasir_id',
        'kasir',
        'kabeng_id',
        'kabeng',
        'status',
        'employee_loan_outcome_id',
    ];

    protected $appends = [
        "status_display", "type_display"
    ];

    public function wallet(){
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    public function payments(){
        return $this->hasMany(Wallet::class, 'id','wallet_destination_id');
    }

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

    public function getTypeDisplayAttribute(){
        $result = $this->type;
        switch($this->type){
            case"D":
                $result = "Debit";
            break;
            case"K":
                $result = "Credit";
            break;
            case"T":
                $result = "Transfer";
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
                if($model->type == 'D'){
                    $model->no = "DB".$branch->code . date('ym');
                }else if($model->type == 'K'){
                    $model->no = "CR".$branch->code. date('ym');
                } else {
                    $model->no = "TF".$branch->code. date('ym');
                }

                $query = WalletTransaction::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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

        if(isValidReq($request,'type')){
            $query->where("type", $request->type);
        }

        if(isValidReq($request,'status')){
            $query->where("status", $request->status);
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'part_warranty_claim_id')){
            $query->where("part_warranty_claim_id", $request->part_warranty_claim_id);
        }
    }

    public function getWalletAttribute($val){
        $relation = $this->wallet_detail;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getWalletDestinationAttribute($val){
        $relation = $this->wallet_destination_detail;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getKasirAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getKabengAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function wallet_detail(){
        return $this->belongsTo("App\Models\Wallet","wallet_id");
    }

    public function wallet_destination_detail(){
        return $this->belongsTo("App\Models\Wallet","wallet_destination_id");
    }

    public function getFileAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }

    public function partWarrantyClaim()
    {
        return $this->belongsTo(PartWarrantyClaim::class, 'part_warranty_claim_id');
    }
    public function nettProfit()
    {
        return $this->belongsTo(NettProfit::class, 'nett_profit_id');
    }
}
