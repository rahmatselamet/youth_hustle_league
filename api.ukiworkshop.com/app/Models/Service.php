<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Branch;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'division_id',
        'sub_division_id',
        'service_name',
        'other_name',
        'service_time',
        'price',
        'branch_id',
        'other_information'
    ];

    /**
     * Get the models for the service.
     */
    public function models(): HasMany
    {
        return $this->hasMany(ServiceModel::class, 'service_id');
    }

    /**
     * Get the branch for the branch_id.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get the division for the division_id.
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Get the sub_division for the sub_division_id.
     */
    public function subDivision(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'sub_division_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("code","ilike",'%'.$request->key.'%')
                    ->orWhere("service_name","ilike",'%'.$request->key.'%')
                    ->orWhere("other_name","ilike",'%'.$request->key.'%');
            });
        }
        if(isValidReq($request,'division_id')){
            $query->where(function($sub) use($request) {
                $sub->where("division_id",$request->division_id);
            });
        }
        if(isValidReq($request,'sub_division_id')){
            $query->where(function($sub) use($request) {
                $sub->where("sub_division_id",$request->sub_division_id);
            });
        }
        // if(isValidReq($request,'branch_id')){
        //     $query->where(function($sub) use($request) {
        //         $sub->where("branch_id",$request->branch_id);
        //     });
        // }

        if(isValidReq($request,'branch_id')){
            $query->whereHas('serviceBranches', function($q) use($request){
                $q->where('branch_id', $request->branch_id);
            });
        }

        if(isValidReq($request,'brand_id')){
            $query->where(function($sub) use($request) {
                $sub->whereHas('models', function($q) use($request){
                    $q->whereHas('model', function($qsub) use($request){
                        $qsub->where('brand_id', $request->brand_id);
                    });
                });
                //->orWhereDoesntHave('models');
            });
        }

        if(isValidReq($request,'model_id')){
            $query->where(function($sub) use($request) {
                $sub->whereHas('models', function($q) use($request){
                    $q->where('model_id', $request->model_id);
                });
                //->orWhereDoesntHave('models');
            });
        }
    }

    public function serviceBranches()
    {
        return $this->hasMany(ServiceBranch::class, 'service_id');
    }

    // Accessor agar $service->price otomatis ambil dari service_branches
    public function getPriceAttribute($value)
    {
        $branchId = request()->branch_id ?? auth()->user()->branch_id ?? null;
        if ($branchId) {
            $serviceBranch = $this->serviceBranches()->where('branch_id', $branchId)->first();
            if ($serviceBranch) {
                return $serviceBranch->price;
            }
        }
        return $value;
    }

    public function getBranchIdAttribute($value)
    {
        // Ambil branch_id dari request atau user login
        $branchId = request()->branch_id ?? auth()->user()->branch_id ?? null;
        if ($branchId) {
            $serviceBranch = $this->serviceBranches()->where('branch_id', $branchId)->first();
            if ($serviceBranch) {
                return $serviceBranch->branch_id;
            }
        }
        // Fallback ke kolom branch_id di tabel services jika tidak ada di service_branches
        return $value;
    }
}