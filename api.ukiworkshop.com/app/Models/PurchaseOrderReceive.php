<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Inventory;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Carbon\Carbon;

class PurchaseOrderReceive extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'no',
        'branch_id',
        'purchase_order_id',
        'purchase_order_detail',
        'supplier_id',
        'supplier_detail',
        'date',
        'partman_id',
        'partman_detail',
        'status',
        'cancel_reason'
    ];

    protected $appends = ['status_display','print_url','grand_total'];

    public static function boot()
    {
        parent::boot();

        self::created(function($model){
            $branch = Branch::find($model->branch_id);
            if($branch){
                $model->no = 'POR' . $branch->code . date('ym');
                $query = PurchaseOrderReceive::where("no","like",$model->no.'%')->orderBy("no","desc")->first();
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

    /**
     * Get the items for the po receive.
     */
    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderReceiveItem::class, 'purchase_order_receive_id');
    }

    /**
     * Get the purchasae part for the po receive.
     */
    public function purchase_order(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id')->with("items");
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function getSupplierDetailAttribute($val)
    {
        $relation = $this->supplier;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getPurchaseOrderDetailAttribute($val)
    {
        $relation = $this->purchase_order;
        if(!$relation){
            $relation = $val ? json_decode($val) : [];
        }
        return $relation;
    }

    public function getPartmanDetailAttribute($val)
    {
        return $val ? json_decode($val) : [];
    }

    public function getDateAttribute($val)
    {
        return Carbon::parse($val)->format('Y-m-d');
    }

    public function getPrintUrlAttribute(){
        return url('api/v1/purchase-order-receive/print/'. $this->id);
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
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'supplier_id')){
            $query->where("supplier_id",$request->supplier_id);
        }
        if(isValidReq($request,'employee_id')){
            $query->where("partman_id",$request->employee_id);
        }
        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }
        if(isValidReq($request,'purchase_order_id')){
            $query->where("purchase_order_id",$request->purchase_order_id);
        }
        if(isValidReq($request,'purchase_order_no')){
            $query->whereHas("purchase_order", function($sub) use($request){
                return $sub->where("no", $request->purchase_order_no);
            });
        }
        if(isValidReq($request,'status')){
            $query->where("status",$request->status);
        }
    }

 //   public function setItems($purchase_order_receive, $items){
 //       if(is_array($items)){
 //           $array = [];
 //           foreach($items as $v){
 //               if($v['qty_in'] > 0){
 //                   // Ambil data PO Item asli
 //                   $poItem = PurchaseOrderItem::find($v['id']);
            
 //                   // Hitung total qty_receive yang sudah pernah diterima dari receive lain (kecuali yang dibatalkan)
 //                   $totalReceived = PurchaseOrderReceiveItem::where("purchase_order_items_id", $v['id'])
 //                       ->whereHas('receive', function($q){
 //                           $q->where('status', '!=', 'cancel');
//                        })->sum('qty');
//            
//                    // Hitung total baru jika ditambah input sekarang
//                    $totalAfterThisReceive = $totalReceived + $v['qty_in'];
            
//                    // Validasi: apakah melebihi qty PO
//                    if ($totalAfterThisReceive > $poItem->qty) {
//                        throw new \Exception("Qty In for '{$poItem->part_name}' more than remaining PO. Maximum remaining: " . ($poItem->qty - $totalReceived));
//                    }
//                    $array[] = [
//                        "purchase_order_receive_id" => $purchase_order_receive->id,
//                        "purchase_order_id" => $purchase_order_receive->purchase_order_id,
//                        "purchase_order_items_id" => $v['id'],
//                        "part_id" => $v['part']['id'],
//                        "part_name" => $v['part']['part_name'],
//                        "part_detail" => json_encode($v['part']),
//                        "qty" => $v['qty_in'],
//                        "price" => $v['part']['hpp'],
//                        "created_at" => now(),
//                        "updated_at" => now(),
//                    ];
//                }
//            }

//            PurchaseOrderReceiveItem::where("purchase_order_receive_id", $purchase_order_receive->id)->delete();
//            if(count($array)){
//                PurchaseOrderReceiveItem::insert($array);
//                $po_items = PurchaseOrderItem::where("purchase_order_id", $purchase_order_receive->purchase_order_id)->get();
//                foreach($po_items as $v){
//                    $qty_receive = PurchaseOrderReceiveItem::where("purchase_order_items_id", $v->id)->whereHas('receive', function($q){
//                        $q->where('status', '!=', 'cancel');
//                    })->sum('qty');
//                    $v->qty_receive = $qty_receive;
//                    $v->save();
//                }
//                self::checkStatusPo($purchase_order_receive->purchase_order_id);
//            }
//        }
//    }

    public function setItems($purchase_order_receive, $items)
    {
        if (is_array($items)) {
            $array = [];

            foreach ($items as $v) {
                if ($v['qty_in'] > 0) {
                    $poItem = PurchaseOrderItem::find($v['id']);

                    $totalReceived = PurchaseOrderReceiveItem::where("purchase_order_items_id", $v['id'])
                        ->whereHas('receive', function($q) {
                            $q->where('status', '!=', 'cancel');
                        })->sum('qty');

                    $totalAfterThisReceive = $totalReceived + $v['qty_in'];

                    if ($totalAfterThisReceive > $poItem->qty) {
                        throw new \Exception("Qty In for '{$v['part']['code']}' more than remaining PO. Maximum remaining: " . ($poItem->qty - $totalReceived));
                    }

                    $array[] = [
                        "purchase_order_receive_id" => $purchase_order_receive->id,
                        "purchase_order_id" => $poItem->purchase_order_id, // Ambil dari item, bukan dari header
                        "purchase_order_items_id" => $v['id'],
                        "part_id" => $v['part']['id'],
                        "part_name" => $v['part']['part_name'],
                        "part_detail" => json_encode($v['part']),
                        "qty" => $v['qty_in'],
                        // "price" => $v['part']['hpp'],
                        "price" => toInteger($v['part']['hpp']),
                        "delivery_no" => isset($v['delivery_no']) ? $v['delivery_no'] : null,
                        "created_at" => now(),
                        "updated_at" => now(),
                    ];
                }
            }

            PurchaseOrderReceiveItem::where("purchase_order_receive_id", $purchase_order_receive->id)->delete();

            if (count($array)) {
                PurchaseOrderReceiveItem::insert($array);

                // Update qty_receive untuk semua item yang terlibat
                $po_item_ids = array_column($array, 'purchase_order_items_id');
                $po_items = PurchaseOrderItem::whereIn("id", $po_item_ids)->get();

                foreach ($po_items as $v) {
                    $qty_receive = PurchaseOrderReceiveItem::where("purchase_order_items_id", $v->id)
                        ->whereHas('receive', function ($q) {
                        $q->where('status', '!=', 'cancel');
                        })->sum('qty');

                    $v->qty_receive = $qty_receive;
                    $v->save();
                }

                // Periksa status semua PO yang terlibat
                $po_ids = array_unique(array_column($array, 'purchase_order_id'));
                foreach ($po_ids as $po_id) {
                    self::checkStatusPo($po_id);
                }
            }
        }
    }

    public function setInventories($purchase_order_receive, $items){
        if(is_array($items)){
            $array = [];
            foreach($items as $v){
                if($v['qty_in'] > 0){
                    $array[] = [
                        "branch_id" => $purchase_order_receive->branch_id,
                        "part_id" => $v['part']['id'],
                        'type' => 'D',  
                        'qty' => $v['qty_in'],
                        'reference_number' =>  $purchase_order_receive->no,
                        'created_by_id' => $purchase_order_receive->partman_id,
                        'reference_module' => 'PO_RECEIVE',
                        "created_at" => now(),
                        "updated_at" => now(),
                    ];
                }
            }

            Inventory::where("reference_number", $purchase_order_receive->no)
                ->where("reference_module", "PO_RECEIVE")
                ->delete();
            if(count($array)){
                Inventory::insert($array);
            }
        }
    }

    public function checkStatusPo($purchase_order_id){
        // $purchase_items = PurchaseOrderItem::where("purchase_order_id", $purchase_order_id)->get();
        // $is_completed = 0;
        // foreach($purchase_items as $r){
        //     $qty_receive = PurchaseOrderReceiveItem::join("purchase_order_receives","purchase_order_receives.id","purchase_order_receive_items.purchase_order_receive_id")
        //                         ->where("purchase_order_receives.status", "!=", "cancel")
        //                         ->where("purchase_order_receive_items.purchase_order_items_id", $r->id)
        //                         ->sum('purchase_order_receive_items.qty');
        //     if($qty_receive >= $r->qty){
        //         $is_completed += 1;
        //     }
        // }
        // if($is_completed == PurchaseOrderItem::where("purchase_order_id", $purchase_order_id)->count()){
        //     PurchaseOrder::where("id", $purchase_order_id)->update(["status" => "received"]);
        // } else {
        //     PurchaseOrder::where("id", $purchase_order_id)->update(["status" => "waiting_delivery"]);
        // }

        $purchase_items = PurchaseOrderItem::where("purchase_order_id", $purchase_order_id)
                                ->whereRaw("qty_receive != qty")
                                ->count();
        PurchaseOrder::where("id", $purchase_order_id)->update(["status" => ($purchase_items > 0 ? "waiting_delivery" : "received")]);
    }

    public function deleteInventories($po_receive){
        $po_items = PurchaseOrderItem::where("purchase_order_id", $po_receive->purchase_order_id)->get();
        foreach($po_items as $v){
            $qty_receive = PurchaseOrderReceiveItem::where("purchase_order_items_id", $v->id)->sum('qty');
            $v->qty_receive = $qty_receive;
            $v->save();
        }
        self::checkStatusPo($po_receive->purchase_order_id);
        Inventory::where("reference_number", $po_receive->no)
                    ->where("reference_module", "PO_RECEIVE")
                    ->delete();
    }


    protected function getStatusDisplayAttribute($val)
    {
        switch ($this->status) {
            case 'waiting_facture':
                return 'Waiting Facture';
                break;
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

    public function getGrandTotalAttribute(){
        $items = $this->items;
        $total = 0;
        foreach($items as $r){
            $total += $r->price;
        }
        return $total;
    }
}
