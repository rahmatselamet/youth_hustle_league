<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Branch;
use App\Models\PurchaseOrderFactureItem;
use App\Models\PurchaseOrderFacturePayment;
use App\Models\PurchaseOrderReceive;
use App\Models\Part;
use Carbon\Carbon;

class PurchaseOrderFacture extends Model
{
    use HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'no',
        'branch_id',
        'date',
        'expired_at',
        'purchase_order_id',
        'purchase_order_receive_id',
        'supplier_id',
        'supplier_detail',
        'subtotal',
        'discount',
        'price_reduction', // untuk samakan facture dengan purchase order
        'grand_total',
        'file',
        'status',
        'partman_id',
        'partman_detail',
        'note',
        'cancel_reason',
        'cut_bill_amount',
    ];

    protected $appends = ['status_display','total_payment','payment_remaining','print_url','detail_link','facture_no_grouped',];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = 'POF' . $branch->code . date('ym');
                $query = PurchaseOrderFacture::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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

    public function getPartmanDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getSupplierDetailAttribute($val)
    {
        $relation = $this->supplier;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    /**
     * Get the branch for the branch_id.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function purchase_order(){
        return $this->belongsTo("App\Models\PurchaseOrder","purchase_order_id");
    }

    public function purchase_order_receive(){
        return $this->belongsTo("App\Models\PurchaseOrderReceive","purchase_order_receive_id");
    }

    public function items(){
        return $this->hasMany("App\Models\PurchaseOrderFactureItem","purchase_order_facture_id");
    }

    public function payments(){
        return $this->hasMany("App\Models\PurchaseOrderFacturePayment","purchase_order_facture_id");
    }

    public function supplier(){
        return $this->belongsTo("App\Models\Supplier", "supplier_id");
    }



    protected function getStatusDisplayAttribute($val)
    {
        switch ($this->status) {
            case 'waiting_payment':
                return 'Waiting Payment';
                break;
            case 'partial_payment':
                return 'Partial Payment';
                break;
            case 'paid':
                return 'Paid';
                break;
            case 'cancel':
                return 'Cancel';
                break;
        }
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
        if(isValidReq($request,'start_date')){
            $query->whereDate("date",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("date","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'expired_at')){
            $query->whereDate("expired_at", Carbon::parse($request->expired_at)->format('Y-m-d'));
        }
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'supplier_id')){
            $query->where("supplier_id",$request->supplier_id);
        }
        if(isValidReq($request,'supplier_type')){
            $query->where("supplier_type",$request->supplier_type);
        }
        if(isValidReq($request,'employee_id')){
            $query->where("partman_id",$request->employee_id);
        }
        if(isValidReq($request,'purchase_order_no')){
            $query->whereHas("purchase_order", function($sub) use($request){
                return $sub->where("no", $request->purchase_order_no);
            });
        }

        if(isValidReq($request,'purchase_order_receive_no')){
            $query->whereHas("purchase_order_receive", function($sub) use($request){
                return $sub->where("no", $request->purchase_order_receive_no);
            });
        }
        if(isValidReq($request,'status')){
            if($request->status == 'unpaid'){
                $query->whereIn("status", ["waiting_payment","partial_payment"])->doesnthave('recap');
            } else if ($request->status == 'paid'){
                $query->where("status","paid");
            } else if($request->status == 'partial_payment'){
                $query->where("status","partial_payment");
            } else {
                $query->where("status",$request->status);
            }
        }
        if(isValidReq($request,'purchase_order_id')){
            $query->where("purchase_order_id",$request->purchase_order_id);
        }
        if(isValidReq($request,'purchase_order_no')){
            $query->whereHas('purchase_order', function($q) use($request){
                $q->where("no","ilike",'%'.$request->purchase_order_no.'%');
            });
        }
    }

    public function setItems($purchase_order_facture, $items){
        if(is_array($items)){
            $array = [];
            $branchId = $purchase_order_facture->branch_id;
            foreach($items as $v){

                // === OPSI A: SEMUA HARGA INTEGER RUPIAH ===
                // Base price: truncate, sama dengan toInteger() yang sudah dipakai sebelumnya
                $price = toInteger($v['price']);

                // Sell price: ceil, sama dengan perilaku sebelumnya
                $sellPrice = (int) ceil((float) $v['sell_price']);
                // ==========================================

                $array[] = [
                    "purchase_order_facture_id" => $purchase_order_facture->id,
                    //"purchase_order_id" => $purchase_order_facture->purchase_order_id, //kodingan asal
                    "purchase_order_id" => $v['purchase_order_id'], // Ambil dari item, bukan dari header
                    //"purchase_order_item_id" => $v['purchase_order_items_id'], //opsi jika di report tidak berhasil
                    "part_id" => $v['part']['id'],
                    "part_name" => $v['part']['part_name'],
                    "qty" => $v['qty'],
                    // "price" => toInteger($v['price']),
                    // "price" => $price,
                    // "sell_price" => ceil($v['sell_price']),
                    "price" => $price,
                    "sell_price" => $sellPrice,
                    "subtotal" => $v['qty'] * $price,
                    "subtotal" => $v['qty'] * toInteger($v['price']),
                    "part_detail" => json_encode($v['part']),
                    "facture_no" => $v['facture_no'],
                    "created_at" => now(),
                    "updated_at" => now(),
                ];
                // Update/insert ke part_branches (multi-cabang)
                \App\Models\PartBranch::updateOrCreate(
                    [
                        'part_id' => $v['part']['id'],
                        'branch_id' => $branchId,
                    ],
                    [
                        // 'hpp' => $v['price'],
                        // 'price' => $v['sell_price'],
                        'hpp' => $price,
                        'price' => $sellPrice,
                    ]
                );
                // update hpp
                // Part::where("id", $v['part']['id'])->update(["hpp" => $v['price'], "price" => $v['sell_price']]);
                // update hpp
                Part::where("id", $v['part']['id'])->update([
                    "hpp" => $price,
                    "price" => $sellPrice
                ]);
            }
            PurchaseOrderFactureItem::where("purchase_order_facture_id", $purchase_order_facture->id)->delete();
            if(count($array)){
                PurchaseOrderFactureItem::insert($array);
            }
            PurchaseOrderReceive::where("id", $purchase_order_facture->purchase_order_receive_id)->update(["status" => "waiting_payment"]);
        }
    }

    public function getTotalPaymentAttribute(){
        return PurchaseOrderFacturePayment::where("purchase_order_facture_id", $this->id)->sum("payment_amount");
    }

    public function getPaymentRemainingAttribute(){
        return $this->grand_total - $this->total_payment;
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/purchase-order-facture/print/'. $this->id);
    }

    public function getDetailLinkAttribute(){
        return env('WEB_URL') .'/#/purchase-order-facture/view/' . $this->no . '?format=lite';
    }

    public function recap(){
        return $this->belongsTo("App\Models\PurchaseOrderFactureRecapItem","id","purchase_order_facture_id");
    }

    public function getFactureNoGroupedAttribute()
    {
        // Ambil semua facture_no unik dari items
        $factureNos = $this->items()->pluck('facture_no')->unique()->filter()->values();
        return $factureNos->implode(' | ');
    }

    public function getFileAttribute($value)
    {
        return $value ? asset('storage/'.$value) : "";
    }
    
    public function cut_bills() {
        return $this->hasMany(\App\Models\CutBill::class, 'purchase_order_facture_id');
    }
}
