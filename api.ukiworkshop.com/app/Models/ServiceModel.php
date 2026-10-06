<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'model_id',
        'model_detail'
    ];

    /**
     * Get the service that owns the model.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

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
