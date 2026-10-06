<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalTask extends Model
{
    protected $fillable = [
        'user_id',
        'branch_id',
        'title',
        'note',
        'deadline',
        'completed',
        'priority',
        'created_by',
    ];

    // Relasi ke User (yang menerima task)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Branch
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    // Relasi ke User (yang membuat task)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}