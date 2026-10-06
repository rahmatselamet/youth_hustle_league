<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CashFlow extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'wallet_id',
        'type',
        'amount',
        'reference_module',
        'reference_number',
        'created_by_id',
    ];

    protected $appends = ['reference_link','reference_module_display','subject'];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $wallet = Wallet::find($model->wallet_id);
            if($wallet){
                $model->branch_id = $wallet->branch_id;
                $model->save();
            }
        });
    }


    // Relationships
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("reference_number","ilike",'%'.$request->key.'%');
            });
        }

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }

        if(isValidReq($request,'wallet_id')){
            $query->where("wallet_id",$request->wallet_id);
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("created_at",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'end_date')){
            $query->whereDate("created_at","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
    }

    public static function getBeginningBalance($request){
        $balance = self::selectRaw("SUM(CASE WHEN cash_flows.type = 'D' THEN cash_flows.amount WHEN cash_flows.type = 'K' THEN -cash_flows.amount ELSE 0 END) as balance");
        if(isValidReq($request,'wallet_id')){
            $balance->where("wallet_id",$request->wallet_id);
        }

        if(isValidReq($request,'start_date')){
            $balance->whereDate("created_at","<", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        $balance = $balance->value('balance');

        return $balance ? $balance : 0;
    }

    public static function getFinalBalance($request){
        $balance = self::selectRaw("SUM(CASE WHEN cash_flows.type = 'D' THEN cash_flows.amount WHEN cash_flows.type = 'K' THEN -cash_flows.amount ELSE 0 END) as balance");
        if(isValidReq($request,'wallet_id')){
            $balance->where("wallet_id",$request->wallet_id);
        }

        if(isValidReq($request,'end_date')){
            $balance->whereDate("created_at","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        $balance = $balance->value('balance');

        return $balance ? $balance : 0;
    }

    public function getReferenceLinkAttribute(){
        $link = '';
        $web_url = env('WEB_URL');
        switch($this->reference_module){
            case"Customer_Deposit":
            case"Void_Customer_Deposit":
                $link = $web_url .'/#/customer-deposit/view/' . $this->reference_number . '?format=lite';
            break;
            case"Customer_Deposit_Refund": // <-- Tambahkan ini
                $link = $web_url .'/#/customer-deposit/view/' . $this->reference_number . '?format=lite';
            break;
            case"OC_Payment":
            case"VOID_OC_Payment":
                $link = $web_url .'/#/outcome-facture/view/' . $this->reference_number . '?format=lite';
            break;
            case"PO_Payment":
            case"VOID_PO_Payment":
                    $link = $web_url .'/#/purchase-order-facture/view/' . $this->reference_number . '?format=lite';
            break;
            case"SO_Payment":
            case"VOID_SO_Payment":
                    $link = $web_url .'/#/sales-order-facture/view/' . $this->reference_number . '?format=lite';
            break;
            case"Wallet_Transaction":
            case"Void_Wallet_Transaction":
                    $link = $web_url .'/#/wallet-transaction/view/' . $this->reference_number . '?format=lite';
            break;
            case"WO_Payment":
            case"VOID_WO_Payment":
                    $link = $web_url .'/#/work-order-facture/view/' . $this->reference_number . '?format=lite';
            break;
        }
        return $link;
    }

    public function getReferenceModuleDisplayAttribute(){
        $type = '';
        switch($this->reference_module){
            case"Customer_Deposit":
                $type = "Customer Deposit";
            break;
            case"Customer_Deposit_Refund":
                $type = "Refund Customer Deposit";
            break;
            case"Void_Customer_Deposit":
                $type = "Void Customer Deposit";
            break;
            case"OC_Payment":
                $type = "Outcome Facture";
            break;
            case"VOID_OC_Payment":
                $type = "Void Outcome Facture";
            break;
            case"PO_Payment":
                $type = "PO Facture";
            break;
            case"VOID_PO_Payment":
                $type = "Void PO Facture";
            break;
            case"SO_Payment":
                $type = "SO Facture";
            break;
            case"VOID_SO_Payment":
                $type = "Void SO Facture";
            break;
            case"Wallet_Transaction":
                $type = "Wallet Transaction";
            break;
            case"Void_Wallet_Transaction":
                $type = "Void Wallet Transaction";
            break;
            case"WO_Payment":
                $type = "Work Order Facture";
            break;
            case"VOID_WO_Payment":
                $type = "Void Work Order Facture";
            break;
        }
        return $type;
    }

    public function getSubjectAttribute()
    {
        switch ($this->reference_module) {
            case 'Customer_Deposit':
            case 'Void_Customer_Deposit':
            case 'Customer_Deposit_Refund':
                $customer = $this->getRelatedJson('customer');
                return $this->extractName($customer);
            case 'OC_Payment':
            case 'VOID_OC_Payment':
                $outcomeFacture = \App\Models\OutcomeFacture::where('no', $this->reference_number)->first();
                if ($outcomeFacture) {
                    if ($outcomeFacture->supplier) return $outcomeFacture->supplier->name;
                    if ($outcomeFacture->vendor) return $outcomeFacture->vendor->name;
                }
                return '';
            case 'PO_Payment':
            case 'VOID_PO_Payment':
                $poFacture = \App\Models\PurchaseOrderFacture::where('no', $this->reference_number)->first();
                if ($poFacture) {
                    $supplierDetail = $poFacture->supplier_detail;
                    return $this->extractName($supplierDetail);
                }
                return '';
            case 'SO_Payment':
            case 'VOID_SO_Payment':
                $soFacture = \App\Models\SalesOrderFacture::where('no', $this->reference_number)->first();
                if ($soFacture) {
                    $customerDetail = $soFacture->customer_detail;
                    return $this->extractName($customerDetail);
                }
                return '';
            case 'Wallet_Transaction':
            case 'Void_Wallet_Transaction':
                $wt = \App\Models\WalletTransaction::where('no', $this->reference_number)->first();
                return $wt ? mb_substr($wt->note ?? '', 0, 100) : '';
            case 'WO_Payment':
            case 'VOID_WO_Payment':
                $woFacture = \App\Models\WorkOrderFacture::where('no', $this->reference_number)->first();
                if ($woFacture && $woFacture->customer) return $woFacture->customer->name;
                return '';
            default:
                return '';
        }
    }

    // Helper untuk ambil nama dari array/object
    protected function extractName($data)
    {
        if (is_array($data) && isset($data['name'])) return $data['name'];
        if (is_object($data) && isset($data->name)) return $data->name;
        return '';
    }

    protected function getRelatedJson($field)
    {
        $cd = \App\Models\CustomerDeposit::where('no', $this->reference_number)->first();
        if ($cd) {
            $val = $cd->$field;
            if (is_array($val)) return $val;
            if (is_string($val)) return json_decode($val, true);
            if (is_object($val)) return (array)$val;
        }
        return [];
    }
}
