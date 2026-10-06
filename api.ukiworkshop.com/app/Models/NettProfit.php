<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NettProfit extends Model
{
    protected $fillable = [
        'branch_id', 'date', 'amount', 'status', 'has_been_paid', 'remaining'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}