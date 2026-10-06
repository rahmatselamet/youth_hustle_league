<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cleanliness extends Model
{

    protected $table = "cleanliness";

    protected $fillable = [
		'branch_id',
		'employee_id',
		'date',
		'score',
	];

    /**
     * Get the branch for the branch_id.
     */
    public function branch()
    {
        return $this->belongsTo("App\Models\Branch", "branch_id");
    }

    public function employee()
    {
        return $this->belongsTo("App\Models\User", "employee_id");
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id", $request->branch_id);
        }

        if(isValidReq($request,'user_id')){
            $query->where("user_id", $request->user_id);
        }

        if(isValidReq($request,'start_date')){
            $query->where("date",">=", $request->start_date);
        }

        if(isValidReq($request,'end_date')){
            $query->where("date","<=", $request->end_date);
        }

        if(isValidReq($request, 'employee_id')){
            $query->where("employee_id", $request->employee_id);
        }
    }

    public static function getMonthlyScore($employee_id,  $start_date, $end_date){
        $score = self::where("employee_id", $employee_id)
                            ->whereDate("date",">=", $start_date)
                            ->whereDate("date","<=", $end_date)
                            ->selectRaw("AVG(score) AS avg_score")
                            ->first();
        $score = $score->avg_score ?? 0;
        return $score;
    }
}
