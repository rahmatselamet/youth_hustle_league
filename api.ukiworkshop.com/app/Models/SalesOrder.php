<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'sales_number',
        'customer_type_id',
        'customer_id',
        'consignment',
        'delivery',
        'customer_detail',
        'date',
        'note',
        'subtotal',
        'discount',
        'grand_total',
        'status',
        'pickup_by',
        'created_by_id',
        'created_by',
        'updated_by_id',
        'updated_by',
        'cancel_reason'
    ];
    protected $appends = [
        "status_display",
        'print_url',
        'detail_link',
    ];

    public function getCustomerDetailAttribute($val){
        $relation = $this->customer;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public static function boot()
    {
        parent::boot();

        self::created(function($model){

            $branch = Branch::find($model->branch_id);
            if ($branch) {
                $model->sales_number = "SO".$branch->code. date('ym');
                
                $query = SalesOrder::where("sales_number","like",$model->sales_number.'%')->orderBy("sales_number","desc")->first();
                if(!$query){
                    $model->sales_number = $model->sales_number . "0001";
                } else {
                    $inc = substr($query->sales_number,-4) + 1;
                    $model->sales_number = $model->sales_number . str_pad($inc, 4, '0', STR_PAD_LEFT);
                }
                
                $model->save();
            }
        });

        self::deleted(function($model){
            Inventory::where('reference_number', $model->sales_number)->delete();
        });

    }

    public function getStatusDisplayAttribute($val){
        $result = $val;
        switch($this->status){
            case"waiting_payment":
                $result = "Waiting Payment";
            break;
            case"waiting_facture":
                $result = "Waiting Facture";
            break;
            case"partial_payment":
                $result = "Partial Payment";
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

    // Relasi ke tabel CustomerType
    public function customer_type()
    {
        return $this->belongsTo(CustomerType::class, 'customer_type_id');
    }

    public function items(){
        return $this->hasMany("App\Models\SalesOrderItem","sales_order_id")->with('part');
    }

    //branch
    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id')->with('customer_type');
    }

    public function deliverySchedules()
    {
        return $this->hasMany(DeliverySchedule::class, 'sales_order_id');
    }

    public function activeDeliverySchedule()
    {
        return $this->hasOne(DeliverySchedule::class, 'sales_order_id')
            ->whereIn('status', ['waiting_delivery', 'on_delivery', 'delivered'])
            ->latest('id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        // if(isValidReq($request,'key')){
        //     $query->where(function($sub) use($request) {
        //         $sub->orWhere("sales_number","ilike",'%'.$request->key.'%');
        //     });
        // }
        if (isValidReq($request, 'key')) {
            $keyword = $request->key;

            $query->where(function ($sub) use ($keyword) {
                $sub->where("sales_number", "ilike", '%' . $keyword . '%')
                    ->orWhereHas('customer', function ($customerQuery) use ($keyword) {
                        $customerQuery->where('name', 'ilike', '%' . $keyword . '%');
                    });
            });
        }

        if(isValidReq($request,'pickup_by')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("pickup_by","ilike",'%'.$request->pickup_by.'%');
            });
        }

        if(isValidReq($request,'customer_id')){
            $query->where("customer_id",$request->customer_id);
        }

        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'sales_number')){
            $query->where("sales_number",$request->sales_number);
        }

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
    }

    public function setSalesOrderItem($sales_order_id, $items){
        if(is_array($items)){
            $array = [];
            foreach($items as $v){
                $array[] = [
                    'sales_order_id' => $sales_order_id,
                    'part_id' => $v['part_id'],
                    'part_detail' => json_encode($v['part']),
                    'price' => toInteger($v['price']),
                    'qty' => $v['qty'],
                    'discount' => $v['discount'],
                    'discount_detail' => json_encode($v['discount_detail']),
                    'subtotal' => (toInteger($v['price']) * $v['qty']) - $v['discount'],
                    'note' => $v['note'],
                    'status' => $v['status'],
                    "created_at" => now(),
                    "updated_at" => now(),
                ];
            }

            SalesOrderItem::where("sales_order_id", $sales_order_id)->delete();

            if(count($array)){
                SalesOrderItem::insert($array);
            }
        }
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/sales-order/print/'. $this->id);
    }

    public function latestDeliverySchedule()
    {
        return $this->hasOne(DeliverySchedule::class, 'sales_order_id')->latest('id');
    }

    public function getDetailLinkAttribute(){
        return env('WEB_URL') . '/#/sales-order/view/' . $this->id . '?format=lite';
    }
}
