<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorrectionPriceCheck extends Model
{
    protected $table = 'correction_price_check';

    protected $fillable = [
        'purchase_facture_id',
        'supplier_id',
        'part_id',
        'code',
        'barcode',
        'price',
        'hpp',
        'is_yes',
        'yes_by_id'
    ];
}
