<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDepositRefund extends Model
{
    protected $fillable = [
        'branch_id',
        'customer_deposit_id',
        'customer_id',
        'wallet_id',
        'amount',
        'note',
        'file',
        'status',
        'created_by',
        'approved_by',
    ];

    public function deposit()
    {
        return $this->belongsTo(CustomerDeposit::class, 'customer_deposit_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function wallet()
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }
}