<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PartWarrantyClaim extends Model
{
    use HasFactory;

    protected $fillable = [
        'no',
        'branch_id',
        'employee_id',
        'purchase_order_id',
        'supplier_id',
        'method',
        'approval_id',
        'status',
        'note',
        'cancel_reason',
    ];

    // Nomor otomatis saat create
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $branchId = str_pad($model->branch_id, 2, '0', STR_PAD_LEFT);
            $year = date('y');
            $month = date('m');
            $lastNo = self::where('branch_id', $model->branch_id)
                ->whereYear('created_at', date('Y'))
                ->whereMonth('created_at', date('m'))
                ->orderBy('id', 'desc')
                ->first();

            $urut = $lastNo ? intval(substr($lastNo->no, -4)) + 1 : 1;
            $urutStr = str_pad($urut, 4, '0', STR_PAD_LEFT);

            $model->no = "PWC{$branchId}{$year}{$month}{$urutStr}";
        });
    }

    // Relasi
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function approval()
    {
        return $this->belongsTo(User::class, 'approval_id');
    }

    public function items()
    {
        return $this->hasMany(PartWarrantyClaimItem::class, 'part_warranty_claim_id');
    }

    public function exchangeGoods()
    {
        return $this->hasMany(ExchangeGoodItem::class, 'part_warranty_claim_id');
    }
}