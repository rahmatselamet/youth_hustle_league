<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutcomePayslip extends Model
{
    protected $fillable = [
        'outcome_id',
        'outcome_purpose_id',
        'payslip_id',
        'employee_id',
        'generate_at',
        'start_date',
        'end_date',
        'take_home_pay',
        'branch_id',
    ];

    public function outcome()
    {
        return $this->belongsTo(Outcome::class);
    }

    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}