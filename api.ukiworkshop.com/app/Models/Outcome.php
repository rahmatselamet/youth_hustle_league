<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Branch;

class Outcome extends Model
{
    use HasFactory;

    protected $fillable = [
        'no',
        'date',
        'employee_id',
        'employee_detail',
        'note',
        'request_amount',
        'overtime_fee',
        'outcome_purpose_id',
        'wo_number',
        'status',
        'kasir_id',
        'kasir_detail',
        'kabeng_id',
        'kabeng',
        'cancel_reason',
        'tenor',
        'installment',
        'payment_per_installment',
        'total_payment'
    ];

    protected $appends = [
        "status_display",
        "print_url"
    ];

    public function getEmployeeDetailAttribute($val)
    {
        $relation = $this->employee;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function getKasirDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getKabengAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/outcome/print/'. $this->id);
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->where("no", "ilike", '%' . $request->key . '%');
            });
        }

        if(isValidReq($request,'branch_id')){
            $query->where('branch_id', $request->branch_id);
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }

        if(isValidReq($request,'wo_number')){
            $query->where("wo_number", $request->wo_number);
        }
        
        if(isValidReq($request,'outcome_purpose_id')){
            $query->where("outcome_purpose_id",$request->outcome_purpose_id);
        }
        
        if(isValidReq($request,'employee_id')){
            $query->where("employee_id",$request->employee_id);
        }

        if(isValidReq($request,'outcome_purpose_id')){
            $query->where("outcome_purpose_id",$request->outcome_purpose_id);
        }

    }

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = "OTC" . $branch->code . date('y');
                $query = Outcome::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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

    public function getStatusDisplayAttribute($val){
        $result = $val;
        switch($this->status){
            case"waiting_facture":
                $result = "Waiting Facture";
            break;
            case"waiting_payment":
                $result = "Waiting Payment";
            break;
            case"partial_payment":
                $result = "Partial Payment";
            break;
            case"waiting_approve":
                $result = "Waiting Approve";
            break;
            case"reject":
                $result = "Reject";
            break;
            case"paid":
                $result = "Paid";
            break;
            case"cancel":
                $result = "Cancel";
            break;
        }

        return $result;
    }

    public function outcomePurpose()
    {
        return $this->belongsTo(OutcomePurpose::class);
    }

    public function payslips()
    {
        return $this->hasMany(OutcomePayslip::class, 'outcome_id');
    }

    public function loanRepayments()
    {
        return $this->hasMany(\App\Models\WalletTransaction::class, 'employee_loan_outcome_id')
            ->where('status', 'approve')
            ->orderBy('date', 'asc');
    }

    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class, 'branch_id');
    }
}