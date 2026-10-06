<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerDepositItem extends Model
{
    protected $table = 'customer_deposit_items';

    protected $fillable = [
        'customer_deposit_id',
        'part_id',
        'part_detail',
        'qty',
        'price',
        'subtotal',
    ];

    protected $casts = [
        'part_detail' => 'array',
        'qty' => 'float',
        'price' => 'float',
        'subtotal' => 'float',
    ];

    protected $appends = ['part_detail', 'available_stock'];

    public function customerDeposit()
    {
        return $this->belongsTo(CustomerDeposit::class, 'customer_deposit_id');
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

    public function getAvailableStockAttribute()
    {
        $part = $this->part;
        $stock = $part ? $part->stock : 0;
        $qty = $this->qty;

        if ($qty < $stock) {
            return 'ready stock';
        } elseif ($qty == $stock) {
            return 'limited stock';
        } else {
            return 'out of stock';
        }
    }
}
