<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class DistributionNormal extends Model
{

    protected $fillable = [
        'field_x',
        'field_y',
        'value',
    ];

    protected $table = 'table_distribution_normal';
    public $timestamps = false;
}
