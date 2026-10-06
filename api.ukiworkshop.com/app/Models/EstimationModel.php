<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimationModel extends Model
{

    protected $fillable = [
        'estimation_id',
        'model_id',
        'model_detail'
    ];

    public function model(){
        return $this->belongsTo("App\Models\Models","model_id");
    }

    public function getModelDetailAttribute($val){
        $relation = $this->model;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }
}
