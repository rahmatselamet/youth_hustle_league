<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OutcomeFacture extends Model
{
    use HasFactory;

    protected $fillable = [
        'no',
        'branch_id',
        'outcome_id',
        'employee_id',
        'employee_detail',
        'date',
        'expired_at',
        'note',
        'file',
        'request_amount',
        'kasir_id',
        'kasir_detail',
        'status',
        'supplier_id',
        'vendor_id',
        'cancel_reason'
    ];

    protected $appends = ['status_display', 'total_payment', 'payment_remaining', 'detail_link'];


    public function getStatusDisplayAttribute($val)
    {
        $result = $val;
        switch ($this->status) {
            case "waiting_payment":
                $result = "Waiting Payment";
                break;
            case "waiting_facture":
                $result = "Waiting Facture";
                break;
            case "partial_payment":
                $result = "Partial Payment";
                break;
            case "paid":
                $result = "Paid";
                break;
            case "cancel":
                $result = "Cancel";
                break;
        }

        return $result;
    }

    public function getEmployeeDetailAttribute($val)
    {
        $relation = $this->employee;
        if (!$relation) {
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getKasirDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function outcomes()
    {
        return $this->belongsTo(Outcome::class, 'outcome_id')->with('outcomePurpose');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function outcomesFacturePayment()
    {
        return $this->hasMany(OutcomeFacturePayment::class, 'outcome_facture_id');
    }

    public function payments()
    {
        return $this->hasMany(OutcomeFacturePayment::class, 'outcome_facture_id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }


    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $branch = Branch::find($model->branch_id);
            if ($branch) {
                $model->no = 'OTF' . $branch->code . date('ym');
                $query = OutcomeFacture::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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

        if (isValidReq($request, 'branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        if (isValidReq($request, 'start_date')) {
            $query->whereDate("created_at", ">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if (isValidReq($request, 'end_date')) {
            $query->whereDate("created_at", "<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'expired_at')){
            $query->whereDate("expired_at", Carbon::parse($request->expired_at)->format('Y-m-d'));
        }

        if(isValidReq($request,'outcome_purpose_id')){
            $query->whereHas("outcomes", function($sub) use($request){
                return $sub->where("outcome_purpose_id", $request->outcome_purpose_id);
            });
        }

        // untuk search outcome no
        if (isValidReq($request, 'outcome_no')) {
            $query->whereHas('outcomes', function ($sub) use ($request) {
                $sub->where('no', 'ilike', '%' . $request->outcome_no . '%');
            });
        }

        if (isValidReq($request, 'supplier_id')) {
            $query->where("supplier_id", $request->supplier_id);
        }

        if (isValidReq($request, 'status')) {
            if($request->status == 'unpaid'){
                $query->whereIn("status", ["waiting_payment","partial_payment"])->doesnthave('recap');
            } else if ($request->status == 'paid'){
                $query->where("status","paid");
            } else if($request->status == 'partial_payment'){
                $query->where("status","partial_payment");
            } else {
                $query->where("status",$request->status);
            }
        }
    }

    public function recap()
    {
        return $this->belongsTo("\App\Models\OutcomeFactureRecapItem","id","outcome_facture_id");
    }
    
    public function getTotalPaymentAttribute()
    {
        return OutcomeFacturePayment::where("outcome_facture_id", $this->id)->sum("payment_amount");
    }

    public function getPaymentRemainingAttribute()
    {
        return $this->request_amount - $this->total_payment;
    }

    public function getDetailLinkAttribute(){
        return env('WEB_URL') .'/#/outcome-facture/view/' . $this->no . '?format=lite';
    }

    public function getFileAttribute($val)
    {
        return $val ? asset('storage/' . $val) : null;
    }
}
