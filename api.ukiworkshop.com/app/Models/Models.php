<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

class Models extends Model
{
    protected $table= 'cars';

    protected $fillable = [
        'branch_id',
        'code',
        'brand_id',
        'type_id',
        'model',
        'cc',
        'cylinder',
        'year',
        'status',
        'engine_name',
        'year_end',
        'image'
    ];

    protected $appends = ['key'];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->code = "BC".$branch->code . date('y');
                $query = Models::where("code","like",$model->code.'%')->orderBy("code","desc")->first();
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

    public function brand(){
        return $this->belongsTo("App\Models\Brand","brand_id");
    }

    public function type(){
        return $this->belongsTo("App\Models\Type","type_id");
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("model","ilike",'%'.$request->key.'%')
                    ->orWhereHas("brand",function($sub) use($request){
                        return $sub->where("name","ilike",'%'.$request->key.'%');
                    })
                    ->orWhereHas("type",function($sub) use($request){
                        return $sub->where("name","ilike",'%'.$request->key.'%');
                    });;
            });
        }
        if(isValidReq($request,'branch_id')){
            $query->where(function($sub) use($request) {
                $sub->where("branch_id",$request->branch_id);
            });
        }
        if(isValidReq($request,'brand_id')){
            $query->where(function($sub) use($request) {
                $sub->where("brand_id",$request->brand_id);
            });
        }
        if(isValidReq($request,'type_id')){
            $query->where(function($sub) use($request) {
                $sub->where("type_id",$request->type_id);
            });
        }
        if(isValidReq($request,'status')){
            $query->where(function($sub) use($request) {
                $sub->where("status",$request->status);
            });
        }
    }

    public function getKeyAttribute(){
        return $this->brand->name ." ".$this->type->name . " ".$this->model." ".$this->engine_name." ".$this->cc." CC ".$this->cylinder." CYL ".$this->year." - ".$this->year_end;
    }

    public function getImageAttribute($value)
    {
        return $value ? asset('storage/' . $value) : '';
    }
}
