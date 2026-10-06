<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Branch;
use App\Models\WorkOrder;
use App\Models\SalesOrder;
use App\Models\PurchaseOrderReceive;
use App\Models\Consumable;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'part_id',
        'type',
        'qty',
        'reference_number',
        'created_by_id',
        'reference_module'
    ];

    protected $appends = ['subject','reference_link','reference_module_display'];

    /**
     * Get the part for the part_id.
     */
    public function part(): BelongsTo
    {
        return $this->belongsTo(Part::class, 'part_id');
    }

    /**
     * Get the created for the created_by_id.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function scopeOrder($query,$request){
        if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
            return $query->orderby($request->orderby,$request->sort);
        }
    }

    public function scopeFilter($query,$request){
        if(isValidReq($request,'key')){
            $query->where(function($sub) use($request) {
                $sub->orWhere("reference_number","ilike",'%'.$request->key.'%');
            });
        }

        if(isValidReq($request,'branch_id')){
            $query->where("branch_id",$request->branch_id);
        }

        if(isValidReq($request,'start_date')){
            $query->whereDate("created_at",">=", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        if(isValidReq($request,'end_date')){
            $query->whereDate("created_at","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }

        if(isValidReq($request,'part_id')){
            $query->where("part_id",$request->part_id);
        }
    }

    public static function getInventoryDataByPartId($partId, $branchId = null)
    {
        $query = DB::table('inventories')
            ->select(DB::raw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as current_stock"))
            ->where('inventories.part_id', '=', $partId);

        if ($branchId) {
            $query->where('inventories.branch_id', $branchId);
        }

        $currentStock = $query->value('current_stock');
        return $currentStock ? $currentStock : 0;
    }

    public static function getBeginningStock($request){
        $stock = self::selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as stock");
        if(isValidReq($request,'part_id')){
            $stock->where("part_id",$request->part_id);
        }

        if(isValidReq($request,'branch_id')){
            $stock->where("branch_id", $request->branch_id);
        }

        if(isValidReq($request,'start_date')){
            $stock->whereDate("created_at","<", Carbon::parse($request->start_date)->format('Y-m-d'));
        }
        $stock = $stock->value('stock');

        return $stock ? $stock : 0;
    }

    public static function getFinalStock($request){
        $stock = self::selectRaw("SUM(CASE WHEN inventories.type = 'D' THEN inventories.qty WHEN inventories.type = 'K' THEN -inventories.qty ELSE 0 END) as stock");
        if(isValidReq($request,'part_id')){
            $stock->where("part_id",$request->part_id);
        }

        if(isValidReq($request,'branch_id')){
            $stock->where("branch_id", $request->branch_id);
        }

        if(isValidReq($request,'end_date')){
            $stock->whereDate("created_at","<=", Carbon::parse($request->end_date)->format('Y-m-d'));
        }
        $stock = $stock->value('stock');

        return $stock ? $stock : 0;
    }

    public function getReferenceLinkAttribute(){
        $link = '';
        $web_url = env('WEB_URL');
        switch($this->reference_module){
            case"WO":
            case"VOID_WO":
                $link = $web_url .'/#/work-order/view/' . $this->reference_number . '?format=lite';
            break;
            case"CO":
            case"VOID_CO":
                $link = $web_url .'/#/consumable/view/' . $this->reference_number . '?format=lite';
            break;
            case"PO_RECEIVE":
                $link = $web_url .'/#/purchase-order-receive/view/' . $this->reference_number . '?format=lite';
            break;
            case"VOID_PO_RECEIVE":
                $link = $web_url .'/#/purchase-order-receive/view/' . $this->reference_number . '?format=lite';
            break;
            // case"SO":
            //     $link = $web_url .'/#/sales-order/view/' . $this->reference_number . '?format=lite';
            // break;
            // case"VOID_SO":
            //     $link = $web_url .'/#/sales-order/view/' . $this->reference_number . '?format=lite';
            // break;
            case"SO":
            case"VOID_SO":
                // Cari SO
                $so = \App\Models\SalesOrder::where('sales_number', $this->reference_number)->first();
                $sof = null;
                if($so){
                    // Cari SOF yang punya item sesuai part_id & qty
                    $sofItem = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($so) {
                            $q->where('sales_order_id', $so->id)->where('status', '!=', 'cancel');
                        })
                        ->where('part_id', $this->part_id)
                        ->where('qty', $this->qty)
                        ->first();
                    if($sofItem && $sofItem->so_facture){
                        $sof = $sofItem->so_facture;
                    }
                }
                if($sof){
                    $link = $web_url . '/#/sales-order-facture/view/' . $sof->no . '?format=lite';
                } else {
                    // fallback ke SOF terakhir
                    $sofLast = \App\Models\SalesOrderFacture::whereHas('salesOrder', function($q) {
                        $q->where('sales_number', $this->reference_number);
                    })->orderBy('id', 'desc')->first();
                    if($sofLast){
                        $link = $web_url . '/#/sales-order-facture/view/' . $sofLast->no . '?format=lite';
                    } else {
                        // fallback ke sales order jika SOF tidak ditemukan
                        $link = $web_url . '/#/sales-order/view/' . $this->reference_number . '?format=lite';
                    }
                }
            break;
            case"SO_CONSIGNMENT":
                $link = $web_url .'/#/sales-order/view/' . $this->reference_number . '?format=lite';
            break;
            case"VOID_SO_CONSIGNMENT":
                $link = $web_url .'/#/sales-order/view/' . $this->reference_number . '?format=lite';
            break;
            case"RETURN_CONSIGNMENT":
                $link = $web_url . '/#/sales-order/view/' . $this->reference_number . '?format=lite';
            break;
            case "PWC":
                $link = $web_url . '/#/part-warranty-claim/view/' . $this->reference_number . '?format=lite';
            break;
            
        }
        return $link;
    }


    public function getReferenceModuleDisplayAttribute(){
        $type = '';
        switch($this->reference_module){
            case"WO":
                $type = "Work Order";
            break;
            case"VOID_WO":
                $type = "Void Work order";
            break;
            case"CO":
                $type = "Consumable";
            break;
            case"VOID_CO":
                $type = "Void Consumable";
            break;
            case"PO_RECEIVE":
                $type = "Purchase Order Receive";
            break;
            case"SO":
                $type = "Sales Order";
            break;
            case"VOID_SO":
                $type = "Void Sales Order";
            break;
            case"SO_CONSIGNMENT":
                $type = "Sales Order Consignment";
            break;
            case"VOID_SO_CONSIGNMENT":
                $type = "Void Sales Order Consignment";
            break;
            case"RETURN_CONSIGNMENT":
                $type = "Return Consignment";
            break;
            case"VOID_PO_RECEIVE":
                $type = "Void Purchase Order Receive";
            break;
            case "PWC":
                $type = "Part Warranty Claim";
            break;
            case "VOID_PWC":
                $type = "Void Part Warranty Claim";
            break;
        }
        return $type;
    }

    public function getSubjectAttribute(){
        $subject = '';
        switch($this->reference_module){
            case"WO":
            case"VOID_WO":
                $data = WorkOrder::where("no", $this->reference_number)->first();
                if($data){
                    $subject = $data->vehicle_detail->vehicle_number;
                }
            break;
            case"CO":
            case"VOID_CO":
                $data = Consumable::where("no", $this->reference_number)->first();
                if($data){
                    $subject = $data->employee_detail->name;
                }
            break;
            case"PO_RECEIVE":
            case"VOID_PO_RECEIVE":
                $data = PurchaseOrderReceive::where("no", $this->reference_number)->first();
                if($data){
                    $subject = $data->supplier_detail->name;
                }
            break;
            case"SO":
            case"VOID_SO":
                $data = SalesOrder::where("sales_number", $this->reference_number)->first();
                if($data){
                    $subject = $data->customer_detail->name;
                }
            break;
            case"SO_CONSIGNMENT":
            case"VOID_SO_CONSIGNMENT":
                $data = SalesOrder::where("sales_number", $this->reference_number)->first();
                if($data){
                    $subject = $data->customer_detail->name;
                }
            break;
            case"RETURN_CONSIGNMENT":
                $data = \App\Models\SalesOrder::where("sales_number", $this->reference_number)->first();
                if($data){
                    $subject = $data->customer_detail->name;
                }
            break;
            case "PWC":
            case "VOID_PWC":
                $data = PartWarrantyClaim::where("no", $this->reference_number)->first();
                if($data && $data->supplier) {
                    $subject = $data->supplier->name;
                }
            break;
        }
        return $subject;
    }
}
