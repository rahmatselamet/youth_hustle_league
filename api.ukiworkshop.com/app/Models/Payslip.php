<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\Outcome;
use App\Models\PayslipItem;
use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    protected $fillable = [
        'no',
        'branch_id',
        'employee_id',
        'employee_detail',
        'start_date',
        'end_date',
        'total_work_hours',
        'actual_work_hours',
        'take_home_pay',
        'fl_generate_bonus',
        'start_date_bonus',
        'end_date_bonus',
        'target_absent_percentage',
        'target_absent_value',
        'actual_absent_percentage',
        'actual_absent_value',
        'target_cleanliness_percentage',
        'target_cleanliness_value',
        'actual_cleanliness_percentage',
        'actual_cleanliness_value',
        'target_sop_percentage',
        'target_sop_value',
        'actual_sop_percentage',
        'actual_sop_value',
        'final_score',
        'score_criteria',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $appends = ['status_display', 'total_debit', 'total_credit', 'print_url','outcome'];


    public function getStatusDisplayAttribute($val)
    {
        $result = $val;
        switch ($this->status) {
            case "waiting_approval":
                $result = "Waiting Approval";
                break;
            case "approved":
                $result = "Approved";
                break;
            case "rejected":
                $result = "Rejected";
                break;
        }

        return $result;
    }

    public function getOutcomeAttribute(){
        return Outcome::where("employee_id", $this->employee_id)
                    ->where("outcome_purpose_id", "20")
                    ->where("status", "paid") // filter status
                    ->whereRaw("total_payment < request_amount")
                    ->first();
    }

    public function getActualWorkHoursAttribute($val){
        return formatedNumber($val);
    }

    public function getEmployeeDetailAttribute($val)
    {
        $relation = $this->employee;
        if (!$relation) {
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getCreatedByAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getUpdatedByAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }
    
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id')->with(['employee_grade','employee_level']);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function items()
    {
        return $this->hasMany(PayslipItem::class, 'payslip_id');
    }


    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $branch = Branch::find($model->branch_id);
            if ($branch) {
                $model->no = 'PS' . $branch->code . date('ym');
                $query = Payslip::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
                if(!$query){
                    $model->no = $model->no . "0001";
                } else {
                    $inc = substr($query->no,-4) + 1;
                    $model->no = $model->no . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }
                $model->save();
            }
        });
    }

    public function scopeOrder($query, $request)
    {
        if (isValidReq($request, 'orderby') && isValidReq($request, 'sort')) {
            return $query->orderby($request->orderby, $request->sort);
        }
    }

    public function scopeFilter($query, $request)
    {
        if (isValidReq($request, 'key')) {
            $query->where(function ($sub) use ($request) {
                $sub->where("no", "ilike", '%' . $request->key . '%');
            });
        }

        if (isValidReq($request, 'start_date')) {
            $query->whereDate("start_date", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if (isValidReq($request, 'end_date')) {
            $query->whereDate("end_date", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if (isValidReq($request, 'employee_id')) {
            $query->where("employee_id", $request->employee_id);
        }

        if (isValidReq($request, 'branch_id')) {
            $query->where("branch_id", $request->branch_id);
        }

        if (isValidReq($request, 'status')) {
            $query->where("status", $request->status);
        }
    }

    public function calculateTHP($payslipId){
        $take_home_pay = PayslipItem::where("payslip_id", $payslipId)
                    ->selectRaw("SUM(CASE WHEN type = 'D' THEN amount WHEN type = 'K' THEN -amount ELSE 0 END) as take_home_pay")
                    ->value('take_home_pay');
        return $take_home_pay ? $take_home_pay : 0;
    }

    public function getTotalDebitAttribute(){
        $total_debit = PayslipItem::where("payslip_id", $this->id)
                    ->selectRaw("SUM(CASE WHEN type = 'D' THEN amount END) as total_debit")
                    ->value('total_debit');
        return $total_debit ? $total_debit : 0;
    }

    public function getTotalCreditAttribute(){
        $total_credit = PayslipItem::where("payslip_id", $this->id)
                    ->selectRaw("SUM(CASE WHEN type = 'K' THEN amount END) as total_credit")
                    ->value('total_credit');
        return $total_credit ? $total_credit : 0;
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/payslip/print/'. $this->id);
    }


    public function getScoreCriteriaAttribute($val)
    {
        \Log::info('score_criteria accessor', ['val' => $val]);
        $result = scoreCriteria($val);
        return $result;
    }
}
