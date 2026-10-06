<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderFactureSplitPrint extends Model
{
    protected $fillable = [
        'work_order_facture_id',
        'user_id',
        'split_number',
        'parts',
        'services',
        'params',
    ];

    protected $casts = [
        'parts' => 'array',
        'services' => 'array',
        'params' => 'array',
    ];

    public function facture()
    {
        return $this->belongsTo(WorkOrderFacture::class, 'work_order_facture_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}