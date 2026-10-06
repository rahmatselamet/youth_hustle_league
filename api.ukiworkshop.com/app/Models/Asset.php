<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Branch;
use App\Models\AssetType;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
		'asset_number',
		'invoice_number',
		'supplier_id',
		'name',
		'brand',
		'model',
		'type',
		'serial_number',
		'acquisition_value',
		'residual_value',
		'asset_location',
		'asset_type_id',
		'purchase_date',
		'usedby_date',
		'condition',
		'acquisition_method',
		'economic_age',
		'note',
		'photo',
		'branch_id',
        'annual_tax_payment_date'
	];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->asset_number = "AS". $branch->code . date('ym');
                $query = Asset::where("asset_number","like",$model->asset_number.'%')->orderBy("asset_number","desc")->first();
                if(!$query){
                    $model->asset_number = $model->asset_number . "0001";
                } else {
                    $inc = substr($query->asset_number,-4) + 1;
                    $model->asset_number = $model->asset_number . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }
                $model->save();
            }
        });

    }

    /**
     * Get the branch for the branch_id.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Get the supplier for the supplier_id.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Get the sub_division for the asset_type_id.
     */
    public function assetType(): BelongsTo
    {
        return $this->belongsTo(AssetType::class, 'asset_type_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("asset_number","ilike",'%'.$request->key.'%')
                    ->orWhere("name","ilike",'%'.$request->key.'%')
                    ->orWhere("type","ilike",'%'.$request->key.'%')
                    ->orWhere("brand","ilike",'%'.$request->key.'%');
            });
        }
        // ini jadi asset masing2 cabang
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id", $request->branch_id);    
        }
    }
    public function getPhotoAttribute($value)
    {
        // if ($value){
        //     return asset('storage/'.getOriginalName($value));
        // }else{
        //     return "";
        // }
        return $value ? asset('storage/' . $value) : null;
    }
}