<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurposeConsumable extends Model
{
    use HasFactory;

    public function consumables()
    {
        return $this->hasMany(Consumable::class, 'purpose_consumable_id');
    }
}
