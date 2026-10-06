<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetPrediction extends Model
{
    use HasFactory;

    protected $table = 'budget_predictions';

    protected $fillable = [
        'branch_id',
        'type',
        'amount',
        'quarter',
        'year'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'key')) {
            $query->where(function ($sub) use ($request) {
                $sub->orWhere("name", "ilike", '%' . $request->key . '%')
                    ->orWhere("bank_name", "ilike", '%' . $request->key . '%')
                    ->orWhere("account_number", "ilike", '%' . $request->key . '%')
                    ->orWhere("account_name", "ilike", '%' . $request->key . '%');
            });
        }

        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }

        if (isValidReq($request, 'year')) {
            $query->where("year", $request->year);
        }
    }
}
