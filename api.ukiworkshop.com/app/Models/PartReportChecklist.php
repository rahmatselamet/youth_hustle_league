<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartReportChecklist extends Model
{
    use HasFactory;
    protected $fillable = ['part_id', 'module_type', 'module_id', 'date', 'is_checked','checked_by_id'];

    protected $table = 'part_report_checklists';

    public function part()
    {
        return $this->belongsTo(Part::class);
    }
}
