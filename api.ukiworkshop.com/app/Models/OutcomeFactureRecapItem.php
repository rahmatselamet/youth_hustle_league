<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutcomeFactureRecapItem extends Model
{
    protected $fillable = [
        'outcome_facture_recap_id',
        'outcome_facture_id',
        'note'
    ];

    public function outcome_facture()
    {
        return $this->belongsTo(OutcomeFacture::class,'outcome_facture_id')->with('outcomes');
    }
    public function outcome_facture_recap()
    {
        return $this->belongsTo(\App\Models\OutcomeFactureRecap::class, 'outcome_facture_recap_id');
    }
}