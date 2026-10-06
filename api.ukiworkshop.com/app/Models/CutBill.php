<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CutBill extends Model
{
    protected $fillable = [
        'part_warranty_claim_id',
        'supplier_id',
        'note',
        'file',
        'amount',
        'purchase_order_facture_id',
    ];

    protected $casts = [
        'amount' => 'integer',
        'supplier_id' => 'integer',
        'part_warranty_claim_id' => 'integer',
        'purchase_order_facture_id' => 'integer',
    ];

    public function claim()
    {
        return $this->belongsTo(PartWarrantyClaim::class, 'part_warranty_claim_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function getFileAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }
}