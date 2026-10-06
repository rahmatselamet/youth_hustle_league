<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsumableItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'consumable_id',
        'part_id',
        'part_detail',
        'qty',
        'subtotal',
        'note',
        'status',
    ];


    public function consumable()
    {
        return $this->belongsTo(Consumable::class);
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function getPartDetailAttribute($val){
        $relation = $this->part;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }
}
