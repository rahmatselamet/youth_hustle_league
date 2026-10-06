<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Branch;
use App\Models\Part;
use App\Models\Service;
use Illuminate\Support\Facades\DB;

class Estimation extends Model
{
    protected $fillable = [
        'branch_id',
        'name',
        'parts',
        'services',
        'created_by',
        'updated_by'
    ];

    public function models(): HasMany
    {
        return $this->hasMany(EstimationModel::class, 'estimation_id');
    }

    public function getPartsAttribute($val){
        $value = [];
        if($val){
            $parts = json_decode($val);
            foreach($parts as $part){
                if(isset($part->part->id)){
                    $part->part = Part::with(['division', 'subDivision', 'branch', 'models'])->where("id", $part->part->id)->first();
                    if($part->part){
                        $part->price = $part->part->price;
                        $value[] = $part;
                    }
                }
            }
        }
        return $value;
    }

    public function getServicesAttribute($val){

        $value = [];
        if($val){
            $services = json_decode($val);
            foreach($services as $service){
                if(isset($service->service->id)){
                    $service->service = Service::with(['models', 'division', 'subDivision', 'branch'])->where("id", $service->service->id)->first();
                    $value[] = $service;
                }
            }
        }
        return $value;
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("name","ilike",'%'.$request->key.'%');
            });
        }

        //if(isValidReq($request,'model_id')){
        //    $query->whereHas('models', function($q) use($request) {
        //        $q->where('model_id', $request->model_id);
        //    });
        //}
    }

    public function scopeWithGreenFirst($query, $model_id)
    {
        return $query->orderByRaw(
            "EXISTS (SELECT 1 FROM estimation_models WHERE estimation_models.estimation_id = estimations.id AND estimation_models.model_id = ?) DESC",
            [$model_id]
        );
    }
}
