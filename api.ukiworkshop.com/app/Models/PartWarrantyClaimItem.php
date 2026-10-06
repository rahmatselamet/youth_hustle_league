<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartWarrantyClaimItem extends Model
{
    protected $fillable = [
        'part_warranty_claim_id',
        'part_id',
        'barcode',
        'part_name',
        'qty',
        'price',
        'amount',
    ];

    public function claim()
    {
        return $this->belongsTo(PartWarrantyClaim::class, 'part_warranty_claim_id');
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }
}