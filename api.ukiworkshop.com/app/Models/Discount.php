<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Discount extends Model
{
    use HasFactory;

    protected $fillable = [
    	'customer_type_id',
    	'type',
    	'value',
    	'period',
        'branch_id',
        'name',
        'end_priod',
        'discount_type',
        'terms_cond' // tambahkan ini
    ];

    /**
     * Get the branch for the branch_id.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get the sub_division for the sub_division_id.
     */
    public function customerType(): BelongsTo
    {
        return $this->belongsTo(CustomerType::class, 'customer_type_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("type","ilike",'%'.$request->key.'%')
                    ->orWhere("name","ilike",'%'.$request->key.'%')
                    // Search ke relasi parts -> part -> code/barcode/part_name/merk
                    ->orWhereHas('parts.part', function($q) use($request) {
                            $q->where('code', 'ilike', '%'.$request->key.'%')
                            ->orWhere('barcode', 'ilike', '%'.$request->key.'%')
                            ->orWhere('part_name', 'ilike', '%'.$request->key.'%')
                            ->orWhere('merk', 'ilike', '%'.$request->key.'%');
                    })
                    // Search ke relasi services -> service -> code/service_name/other_name
                    ->orWhereHas('services.service', function($q) use($request) {
                        $q->where('code', 'ilike', '%'.$request->key.'%')
                            ->orWhere('service_name', 'ilike', '%'.$request->key.'%')
                            ->orWhere('other_name', 'ilike', '%'.$request->key.'%');
                    });
            });
        }

        if(isValidReq($request,'customer_type_id')){
            $query->where(function($sub) use($request) {
                $sub->where("customer_type_id",$request->customer_type_id)
                    ->orWhere("customer_type_id","all");
            });
        }

        if(isValidReq($request,'type')){
            $query->where("type",$request->type);
        }

        // Tambahan: filter by banyak part_id
        if(isValidReq($request,'part_ids')){
            $ids = explode(',', $request->part_ids);
            $query->whereHas('parts', function($q) use($ids) {
                $q->whereIn('part_id', $ids);
            });
        }

        // Tambahan: filter by banyak service_id
        if(isValidReq($request,'service_ids')){
            $ids = explode(',', $request->service_ids);
            $query->whereHas('services', function($q) use($ids) {
                $q->whereIn('service_id', $ids);
            });
        }

        // Filter aktif period (khusus untuk modal discount)
        if (isValidReq($request, 'active_period')) {
            $today = date('Y-m-d');
            $query->where(function($q) use ($today) {
                $q->where(function($sub) use ($today) {
                    $sub->where(function($sub2) use ($today) {
                        $sub2->whereNull('period')
                             ->orWhere('period', '<=', $today);
                    })
                    ->where(function($sub2) use ($today) {
                        $sub2->whereNull('end_priod')
                             ->orWhere('end_priod', '>=', $today);
                    });
                });
            });
        }
    }

    public function services()
    {
        return $this->hasMany(\App\Models\DiscountService::class, 'discount_id');
    }

    public function parts()
    {
        return $this->hasMany(\App\Models\DiscountPart::class, 'discount_id');
    }
}
