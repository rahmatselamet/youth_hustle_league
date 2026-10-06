<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Branch;
use Carbon\Carbon;

class Consumable extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'no',
        'date',
        'employee_id',
        'employee_detail',
        'purpose_consumable_id',
        'note',
        'subtotal',
        'grand_total',
        'reject_reason',
        'status',
        'partman_id',
        'partman',
        'kabeng_id',
        'kabeng'
    ];


    protected $appends = [
        "status_display"
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = "CSM" . $branch->code . date('ym');
                $query = Consumable::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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

    public function getPartmanAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getKabengAttribute($val){
        return $val ? json_decode($val) : [];
    }

    public function getStatusDisplayAttribute($val){
        $result = $val;
        switch($this->status){
            case"review_kabeng":
                $result = "Review By W. Head";
            break;
            case"approve":
                $result = "Approve";
            break;
            case"reject":
                $result = "Reject";
            break;
            case"void":
                $result = "Void";
            break;
        }

        return $result;
    }

    public function setConsumableItem($consumable_id, $items){
        if(is_array($items)){
            $array = [];
            foreach($items as $v){
                $array[] = [
                    'consumable_id' => $consumable_id,
                    'part_id' => $v['part_id'],
                    'part_detail' => json_encode($v['part']),
                    'qty' => $v['qty'],
                    'subtotal' => toInteger($v['part']['price']) * $v['qty'],
                    'note' => '',
                    'status' => '',
                    "created_at" => now(),
                    "updated_at" => now(),
                ];
            }
            ConsumableItem::where("consumable_id", $consumable_id)->delete();
            if(count($array)){
                ConsumableItem::insert($array);
            }
        }
    }

    public function setInventory($consumable,$items)
    {
        $array = [];
        foreach ($items as $key => $value) {
            $array[]= [
                'branch_id' => $consumable->branch_id,
                'part_id' => $value['part_id'],
                'type' => 'K',
                'qty' => $value['qty'],
                'reference_number' =>  $consumable->no,
                'created_by_id' => auth()->user()->id,
                'reference_module' => 'CO',
                "created_at" => now(),
                "updated_at" => now(),
            ];


            $checkInventory = Inventory::getInventoryDataByPartId($value['part_id']);

            //jika tidak ada stock
            if ($checkInventory < $value['qty']) {
                throw new Exception("There is part out of stock", 400);
            }
        }
        if(count($array)){
            Inventory::insert($array);
        }
    }

    public function consumableItems()
    {
        return $this->hasMany(ConsumableItem::class);
    }

    public function purposeConsumable()
    {
        return $this->belongsTo(PurposeConsumable::class, 'purpose_consumable_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("no","ilike",'%'.$request->key.'%');
            });
        }

        if(isValidReq($request,'employee_id')){
            $query->where("employee_id",$request->employee_id);
        }
        if(isValidReq($request,'purpose_consumable_id')){
            $query->where("purpose_consumable_id",$request->purpose_consumable_id);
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

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }

    }
}
