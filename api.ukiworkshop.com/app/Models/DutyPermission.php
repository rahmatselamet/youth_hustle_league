<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DutyPermission extends Model
{
    protected $fillable = [
        'branch_id', 'employee_id', 'start_date', 'end_date', 'note', 'status', 'approved_by', 'approved_at'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}