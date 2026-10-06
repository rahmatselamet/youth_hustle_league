<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'name', 'clock_in', 'clock_out', 'branch_id'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'shift_id');
    }
    
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'shift_id');
    }
}