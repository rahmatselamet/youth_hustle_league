<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

class Attendance extends Model
{

    protected $fillable = [
		'branch_id',
		'employee_id',
		'date',
		'entered_at',
        'actual_entered_at',
		'leaved_at',
		'actual_leaved_at',
        'shift_id'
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

    public static function getTotalWorkHour($employee_id,  $start_date, $end_date){
        $attendance = self::where("employee_id", $employee_id)
                            ->whereDate("date",">=", $start_date)
                            ->whereDate("date","<=", $end_date)
                            ->where("actual_leaved_at","!=", null)
                            ->where("actual_entered_at","!=", null)
                            ->selectRaw("SUM(EXTRACT(EPOCH FROM (actual_leaved_at - actual_entered_at)) / 3600) AS total_work_hours")
                            ->first();
        $total_work_hours = $attendance->total_work_hours ?? 0;
        return $total_work_hours;
    }

    public static function getTotalWorkDays($employee_id,  $start_date, $end_date){
        $attendance = self::where("employee_id", $employee_id)
                            ->whereDate("date",">=", $start_date)
                            ->whereDate("date","<=", $end_date)
                            ->where("actual_leaved_at","!=", null)
                            ->where("actual_entered_at","!=", null)
                            ->selectRaw("count(id) as total_days")
                            ->first();
        $total_days = $attendance->total_days ?? 0;
        return $total_days;
    }

    public static function getTotalLate($employee_id,  $start_date, $end_date){
        $attendance = self::where("employee_id", $employee_id)
                            ->whereDate("date",">=", $start_date)
                            ->whereDate("date","<=", $end_date)
                            ->where("actual_leaved_at","!=", null)
                            ->where("actual_entered_at","!=", null)
                            ->whereRaw("entered_at < actual_entered_at")
                            ->selectRaw("SUM(EXTRACT(EPOCH FROM (actual_entered_at - entered_at)) / 60)as total_minutes")
                            ->first();
        $total_minutes = $attendance->total_minutes ?? 0;
        return $total_minutes;
    }

    public static function getTotalEarlyLeave($employee_id,  $start_date, $end_date){
        $attendance = self::where("employee_id", $employee_id)
                            ->whereDate("date",">=", $start_date)
                            ->whereDate("date","<=", $end_date)
                            ->where("actual_leaved_at","!=", null)
                            ->where("actual_entered_at","!=", null)
                            ->whereRaw("actual_leaved_at < leaved_at")
                            ->selectRaw("SUM(EXTRACT(EPOCH FROM (leaved_at - actual_leaved_at)) / 60) as total_minutes")
                            ->first();
        $total_minutes = $attendance->total_minutes ?? 0;
        return $total_minutes;
    }

    public static function getAttendanceScore($employee, $start_date, $end_date){
        $actual_work_hour = self::getTotalWorkHour($employee->id, $start_date, $end_date);
        $target_work_hour = $employee->branch->montly_work_day * $employee->branch->daily_work_hour; 
        $actual_late = self::getTotalLate($employee->id, $start_date, $end_date);
        $max_late = $employee->branch->montly_work_day * 5;

        // Hitung bagian pertama
        if($actual_work_hour > 0){
            $part1 = ($actual_work_hour / $target_work_hour) * 60;

            // Hitung bagian kedua
            if ($actual_late <= $max_late) {
                $part2 = (1 - (($actual_late / $max_late) * 1)) * 20;
            } else {
                $part2 = 0;
            }

            // Hitung bagian ketiga
            if ($actual_late == 0) {
                $part3 = 1 * 20;
            } elseif ($actual_late >= $max_late) {
                $part3 = 0 * 20;
            } else {
                $part3 = (1 - ($actual_late / $max_late)) * 20;
            }

            // Total hasil
            $result = ($part1 + $part2 + $part3);
        } else {
            $result = 0;
        }

        return $result;
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    public static function hasShiftMismatch($employee_id, $start_date, $end_date)
    {
        $attendances = self::where("employee_id", $employee_id)
            ->whereDate("date", ">=", $start_date)
            ->whereDate("date", "<=", $end_date)
            ->get();

        foreach ($attendances as $row) {
            // Cek jam masuk
            if (!$row->entered_at || !$row->actual_entered_at) continue;
            $shiftIn = substr($row->entered_at, 11, 5);
            $actualIn = substr($row->actual_entered_at, 11, 5);
            $tolerance = 200; // 3 jam 20 menit

            $toMinutes = function ($str) {
                if (!$str) return null;
                [$h, $m] = explode(':', $str);
                return intval($h) * 60 + intval($m);
            };

            $shiftInMin = $toMinutes($shiftIn);
            $actualInMin = $toMinutes($actualIn);

            $mismatch = false;

            if ($shiftInMin !== null && $actualInMin !== null && abs($shiftInMin - $actualInMin) > $tolerance) {
                $mismatch = true;
            }

            if ($row->leaved_at && $row->actual_leaved_at) {
                $shiftOut = substr($row->leaved_at, 11, 5);
                $actualOut = substr($row->actual_leaved_at, 11, 5);
                $shiftOutMin = $toMinutes($shiftOut);
                $actualOutMin = $toMinutes($actualOut);
                if ($shiftOutMin !== null && $actualOutMin !== null && abs($shiftOutMin - $actualOutMin) > $tolerance) {
                    $mismatch = true;
                }

                // Hitung total jam kerja aktual
                if ($actualInMin !== null && $actualOutMin !== null) {
                    $actualWorkMinutes = $actualOutMin - $actualInMin;
                    if ($actualWorkMinutes < 360) { // < 6 jam
                        $mismatch = false;
                    }
                }
            }

            if ($mismatch) {
                return true;
            }
        }
        return false;
    }
}
