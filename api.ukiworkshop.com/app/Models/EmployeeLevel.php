<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeLevel extends Model
{
    protected $fillable = [
        'branch_id', 'employee_grade_id', 'name' ,'basic_salary', 'status'
    ];

    public function employee_grade(){
        return $this->belongsTo("App\Models\EmployeeGrade","employee_grade_id");
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'key')) {
            $query->where(function ($sub) use ($request) {
                $sub->where("name", "ilike", '%' . $request->key . '%')
                    ->orWhereHas('employee_grade', function ($q) use ($request) {
                        $q->where('name', 'ilike', '%' . $request->key . '%');
                    });
            });
        }
        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }
        if (isValidReq($request, 'employee_grade_id')) {
            $query->where("employee_grade_id", $request->employee_grade_id);
        }
        if (isValidReq($request, 'status')) {
            $query->where("status", $request->status);
        }
    }
}