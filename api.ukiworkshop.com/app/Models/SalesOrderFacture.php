<?php

namespace App\Models;

use App\Models\SalesOrderReceiveItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use App\Models\Part;
use App\Models\SalesOrderFacturePayment;

class SalesOrderFacture extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'no',
        'sales_order_id',
        'customer_id',
        'customer_detail',
        'date',
        'expired_at',
        'note',
        'subtotal',
        'discount',
        'voucher_discount',
        'grand_total',
        'status',
        'cancel_reason',
        'partman_id',
        'partman_detail',

    ];

    protected $appends = ['status_display','total_payment','payment_remaining','print_url','detail_link'];

    public function items(){
        return $this->hasMany("App\Models\SalesOrderFactureItem","sales_order_facture_id");
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    public function customer(){
        return $this->belongsTo("App\Models\Customer","customer_id");
    }

    public function branch(){
        return $this->belongsTo("App\Models\Branch","branch_id");
    }

    /**
     * Get all of the salesOrderPayment for the SalesOrderFacture
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function salesOrderPayment()
    {
        return $this->hasMany(SalesOrderFacturePayment::class, 'sales_order_facture_id', 'id');
    }

    public function payments()
    {
        return $this->hasMany(SalesOrderFacturePayment::class, 'sales_order_facture_id', 'id');
    }

    public function getCustomerDetailAttribute($val){
        $relation = $this->customer;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/sales-order-facture/print/'. $this->id);
    }

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find(auth()->user()->branch_id);
            if($branch){
                $model->no = 'SOF' . $branch->code . date('ym');
                $query = SalesOrderFacture::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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


    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        // if(isValidReq($request,'key')){
        //     $query->where(function($sub) use($request) {
        //         $sub->where("no", "ilike", '%' . $request->key . '%');
        //     });
        // }
        if (isValidReq($request, 'key')) {
            $keyword = $request->key;

            $query->where(function ($sub) use ($keyword) {
                $sub->where("no", "ilike", '%' . $keyword . '%')
                    ->orWhereHas('customer', function ($customerQuery) use ($keyword) {
                        $customerQuery->where('name', 'ilike', '%' . $keyword . '%');
                    })
                    ->orWhereHas('salesOrder', function ($salesOrderQuery) use ($keyword) {
                        $salesOrderQuery->where('sales_number', 'ilike', '%' . $keyword . '%');
                    });
            });
        }

        if (isValidReq($request, 'sales_order_no')) {
            $query->whereHas('salesOrder', function ($sub) use ($request) {
                $sub->where('sales_number', $request->sales_order_no);
            });
        }

        if(isValidReq($request,'sales_order_facture_no')){
            $query->where("no",$request->sales_order_facture_no);
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'expired_at')){
            $query->whereDate("expired_at", Carbon::parse($request->expired_at)->format('Y-m-d'));
        }
        
        if(isValidReq($request,'customer_id')){
            $query->where("customer_id",$request->customer_id);
        }

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }

        if(isValidReq($request,'status')){
            if($request->status == 'unpaid'){
                $query->whereIn("status", ["waiting_payment","partial_payment"])->doesnthave('recap');
            } else {
                $query->where("status",$request->status);
            }
        }
    }

    public function setSalesOrderFactureItem($sales_order_facture_id, $items){
        if(is_array($items)){
            $array = [];
            foreach($items as $v){
                $array[] = [
                    'sales_order_facture_id' => $sales_order_facture_id,
                    'part_id' => $v['part_id'],
                    'part_detail' => json_encode($v['part']),
                    'price' => toInteger($v['price']),
                    'qty' => $v['qty'],
                    'discount' => $v['discount'],
                    'subtotal' => (toInteger($v['price']) * $v['qty']) - $v['discount'],
                    'discount_id' => $v['discount_id'] ?? null, // <-- TAMBAHKAN INI
                    // 'discount_detail' => isset($v['discount_detail']) ? json_encode($v['discount_detail']) : null,
                    "created_at" => now(),
                    "updated_at" => now(),
                ];
                // update sale_price
                // Part::where("id", $v['part_id'])->update(["price" => $v['price']]);
            }

            SalesOrderFactureItem::where("sales_order_facture_id", $sales_order_facture_id)->delete();

            if(count($array)){
                SalesOrderFactureItem::insert($array);
            }
        }
    }

    public function getStatusDisplayAttribute($val){
        $result = $val;
        switch($this->status){
            case"waiting_payment":
                $result = "Waiting Payment";
            break;
            case "partial_payment":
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

    public function getTotalPaymentAttribute(){
        return SalesOrderFacturePayment::where("sales_order_facture_id", $this->id)->sum("payment_amount");
    }

    public function getPaymentRemainingAttribute(){
        return $this->grand_total - $this->total_payment;
    }

    public function getDetailLinkAttribute(){
        return env('WEB_URL') .'/#/sales-order-facture/view/' . $this->no . '?format=lite';
    }

    public function recap(){
        return $this->belongsTo("App\Models\SalesOrderFactureRecapItem","id","sales_order_facture_id");
    }

    // public function getDiscountDetailAttribute($val){
    //     return $val ? json_decode($val, true) : [];
    // }
}
