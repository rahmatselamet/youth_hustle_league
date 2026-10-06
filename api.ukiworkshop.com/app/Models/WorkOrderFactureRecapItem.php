<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkOrderFactureRecapItem extends Model
{
    protected $fillable = [
        'work_order_facture_recap_id',
        'work_order_facture_id',
        'date',
        'note',
        'spk'
    ];

    public function work_order_facture()
    {
        return $this->belongsTo(WorkOrderFacture::class,'work_order_facture_id')->with('work_order');
    }
    public function workOrderFacture()  // Relasi tambahan
    {
        return $this->belongsTo(WorkOrderFacture::class, 'work_order_facture_id');
    }
    public function work_order_facture_recap()
    {
        return $this->belongsTo(WorkOrderFactureRecap::class, 'work_order_facture_recap_id');
    }
}
