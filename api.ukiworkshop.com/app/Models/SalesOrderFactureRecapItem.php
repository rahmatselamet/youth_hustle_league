<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrderFactureRecapItem extends Model
{
    protected $fillable = [
        'sales_order_facture_recap_id',
        'sales_order_facture_id',
        'note',
        'spk'
    ];

    public function sales_order_facture()
    {
        return $this->belongsTo(SalesOrderFacture::class,'sales_order_facture_id')->with('salesOrder');
    }
    public function sales_order_facture_recap()
    {
        return $this->belongsTo(\App\Models\SalesOrderFactureRecap::class, 'sales_order_facture_recap_id');
    }
}
