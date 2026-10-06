<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserShiftSchedule extends Model
{
    protected $fillable = [
        'user_id', 'shift_id', 'branch_id', 'start_date', 'end_date'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function shift() {
        return $this->belongsTo(Shift::class);
    }

    public function branch() {
        return $this->belongsTo(Branch::class);
    }
}
