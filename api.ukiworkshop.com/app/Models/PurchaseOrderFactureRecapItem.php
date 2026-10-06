<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderFactureRecapItem extends Model
{
    protected $fillable = [
        'purchase_order_facture_recap_id',
        'purchase_order_facture_id',
        'note'
    ];

    public function purchase_order_facture()
    {
        return $this->belongsTo(PurchaseOrderFacture::class,'purchase_order_facture_id')->with(['items.part', 'purchase_order']);
    }
    public function purchase_order_facture_recap()
    {
        return $this->belongsTo(\App\Models\PurchaseOrderFactureRecap::class, 'purchase_order_facture_recap_id');
    }
}
