<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
    	'bank_name',
    	'account_number',
    	'account_name',
        'branch_id',
        'cashflow',
    ];

    protected $appends = ['balance'];

    /**
     * Get the branch for the branch_id.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    //cashflow
    public function cashFlow(){
        return $this->hasMany(CashFlow::class);
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("name","ilike",'%'.$request->key.'%')
                    ->orWhere("bank_name","ilike",'%'.$request->key.'%')
                    ->orWhere("account_number","ilike",'%'.$request->key.'%')
                    ->orWhere("account_name","ilike",'%'.$request->key.'%');
            });
        }

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id", $request->branch_id);
        }

        if(isValidReq($request,'type')){
            $query->where("type", $request->type);
        }
    }

    public static function getCurrentSaldo($walletId,$date = null)
    {
        $balance = DB::table('cash_flows')
            ->select(DB::raw("SUM(CASE WHEN cash_flows.type = 'D' THEN cash_flows.amount WHEN cash_flows.type = 'K' THEN -cash_flows.amount ELSE 0 END) as current_saldo"))
            ->where('cash_flows.wallet_id', '=', $walletId)
            ->value('current_saldo');


        if($date !== null){
            $balance = DB::table('cash_flows')
            ->select(DB::raw("SUM(CASE WHEN cash_flows.type = 'D' THEN cash_flows.amount WHEN cash_flows.type = 'K' THEN -cash_flows.amount ELSE 0 END) as current_saldo"))
            ->where('cash_flows.wallet_id', '=', $walletId)
            ->whereDate('cash_flows.created_at', '<', $date)
            ->value('current_saldo');
        }

        return $balance ? $balance : 0;
    }
    public static function getLastSaldo($walletId,$date)
    {
        $balance = DB::table('cash_flows')
            ->select(DB::raw("SUM(CASE WHEN cash_flows.type = 'D' THEN cash_flows.amount WHEN cash_flows.type = 'K' THEN - cash_flows.amount ELSE 0 END) as last_saldo"))
            ->where('cash_flows.wallet_id', '=', $walletId)
            ->whereDate('cash_flows.created_at', '<', $date)
            ->value('last_saldo');
        return $balance ? $balance : 0;
    }

    public function getBalanceAttribute()
    {
        $balance = $this->getCurrentSaldo($this->id);
        return $balance ? $balance : 0;
    }

}
