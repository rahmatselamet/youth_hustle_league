<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Type;
use App\Models\Models;
use App\Models\Color;
use App\Models\Customer;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'branch_id',
        'vehicle_number',
        'customer_id',
        'brand_id',
        'brand_detail',
        'type_id',
        'type_detail',
        'model_id',
        'model_detail',
        'chassis_number',
        'engine_number',
        'transmission',
        'color_id',
        'color_detail',
        'stnk_date',
        'submission_date',
        'delivery_date',
        'year_production'
    ];

    public function customer_detail(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id')->with(['province','city','branch', 'customer_type']);
    }

    /**
     * Get the brand for the brand_id.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(Models::class, 'model_id');
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class, 'color_id');
    }

    /**
     * Get the customer for the customer_id.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id')->with(['province','city','branch', 'customer_type']);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("vehicle_number","ilike",'%'.$request->key.'%')
                    ->orWhere("chassis_number","ilike",'%'.$request->key.'%')
                    ->orWhere("engine_number","ilike",'%'.$request->key.'%');
            });
        }

        if(isValidReq($request,'customer_id')){
            $query->where(function($sub) use($request) {
                $sub->where("customer_id",$request->customer_id);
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

        if(isValidReq($request,'model_id')){
            $query->where(function($sub) use($request) {
                $sub->where("model_id",$request->model_id);
            });
        }
    }

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->code = "V".$branch->code . date('y');
                $query = Vehicle::where("code","like",$model->code.'%')->orderBy("code","desc")->first();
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

    public function getBrandDetailAttribute($val){
        $relation = $this->brand;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getTypeDetailAttribute($val){
        $relation = $this->type;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getModelDetailAttribute($val){
        $relation = $this->model;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getColorDetailAttribute($val){
        $relation = $this->color;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }
}
