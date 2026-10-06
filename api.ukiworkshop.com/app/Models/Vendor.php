<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

class Vendor extends Model
{
    protected $fillable = [
        'branch_id',
        'code',
        'name',
        'phone',
        'email',
        'address',
        'payment_method',
        'top',
        'limit',
        'no_account',
        'pic_name',
        'pic_phone',
        'pic_admin_name',
        'pic_admin_phone',
        'status'
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->code = "V".$branch->code . date('y');

                $query = Vendor::where("code","like",$model->code.'%')->orderBy("code","desc")->first();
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
            $query->where(function($sub) use($request) {
                $sub->where("branch_id",$request->branch_id);
            });
        }
        if(isValidReq($request,'status')){
            $query->where(function($sub) use($request) {
                $sub->where("status",$request->status);
            });
        }
    }
}