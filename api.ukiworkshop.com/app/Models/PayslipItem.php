<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayslipItem extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'payslip_id',
        'type',
        'name',
        'note',
        'amount',
        'ref_id',
    ];
}
