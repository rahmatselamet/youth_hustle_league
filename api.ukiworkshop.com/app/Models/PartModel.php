<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_id',
        'brand_id',
        'model_id',
        'model_detail'
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    /**
     * Get the part that owns the model.
     */
    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class, 'part_id');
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
