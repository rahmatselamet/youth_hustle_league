<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Customer;
use App\Models\SalesOrder;
use App\Models\WorkOrderPart;
use App\Models\Inventory;
use App\Models\DeliverySchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use PDF;
use Auth;

class SalesOrderController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = SalesOrder::with(['customer_type', 'items', 'customer', 'activeDeliverySchedule', 'latestDeliverySchedule'])
                        ->order($request)
                        ->filter($request);
            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    private function validateConsignmentStock($items, $branchId)
    {
        foreach ($items as $item) {
            $currentStock = \App\Models\Inventory::getInventoryDataByPartId($item['part_id'], $branchId);
            if ($item['qty'] > $currentStock) {
                $part = \App\Models\Part::find($item['part_id']);
                $partName = $part ? $part->part_name : '';
                return "Not enough stock for sparepart {$partName}. Current stock: {$currentStock}";
            }
        }
        return null;
    }

    private function createOrKeepDeliverySchedule(SalesOrder $salesOrder, $userId)
    {
        if (!$salesOrder->delivery) {
            return;
        }

        $activeSchedule = DeliverySchedule::where('sales_order_id', $salesOrder->id)
            ->whereIn('status', ['waiting_delivery', 'on_delivery', 'delivered'])
            ->first();

        if (!$activeSchedule) {
            DeliverySchedule::create([
                'branch_id' => $salesOrder->branch_id,
                'sales_order_id' => $salesOrder->id,
                'status' => 'waiting_delivery',
                'created_by_id' => $userId,
                'updated_by_id' => $userId,
            ]);
        }
    }

    private function canDisableDelivery(SalesOrder $salesOrder)
    {
        return !DeliverySchedule::where('sales_order_id', $salesOrder->id)
            ->whereIn('status', ['waiting_delivery', 'on_delivery', 'delivered'])
            ->exists();
    }

    private function sendDeliveryScheduleNotification(SalesOrder $salesOrder)
    {
        $customerName = optional($salesOrder->customer)->name
            ?: data_get($salesOrder->customer_detail, 'name')
            ?: '-';

        $users = \App\Models\User::where('role_id', 18)
            ->where('branch_id', $salesOrder->branch_id)
            ->get();

        foreach ($users as $targetUser) {
            pushNotif([
                "branch_id" => $salesOrder->branch_id,
                "user_id" => $targetUser->id,
                "role_id" => $targetUser->role_id,
                "title" => "New Delivery Schedule",
                "message" => "Sales order " . $salesOrder->sales_number . " for customer " . $customerName . " requires delivery schedule.",
                "module_type" => "DELIVERY_SCHEDULE",
                "module_id" => $salesOrder->id,
            ]);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'customer_type_id' => 'required|exists:customer_types,id',
                'customer_id' => 'required|exists:customers,id',
                'items' => 'array',
                'items.*.discount_id' => 'nullable|exists:discounts,id',
                'status' => 'required|in:waiting_facture,waiting_payment,paid'
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $user = Auth::user();
            $customer = Customer::findOrFail($request->customer_id)->with('customer_type');

            // if ($request->consignment) {
            if ($request->consignment || (!$request->consignment && $request->delivery)) {
                $stockError = $this->validateConsignmentStock($request->items, $user->branch_id);
                if ($stockError) {
                    return errorResp($stockError, 422);
                }
            }

            $req = $request->all();
            $req['branch_id'] = $user->branch_id;
            $req['customer_detail'] = json_encode($customer);
            $req['created_by_id'] = $user->id;
            $req['created_by'] = json_encode($user);
            $req['subtotal'] = toInteger($req['subtotal']);
            $req['grand_total'] = toInteger($req['grand_total']);
            $req['delivery'] = (bool) ($request->delivery ?? false);
            
            $store = new SalesOrder;
            $store->fill($req);
            if( $store->save()){
                $store->setSalesOrderItem($store->id, $request->items);

                if ($store->delivery) {
                    $this->createOrKeepDeliverySchedule($store, $user->id);
                }

                if ($store->delivery) {
                    $store->refresh();
                    $this->sendDeliveryScheduleNotification($store);
                }

                // Jika consignment, langsung kurangi stock
                if ($store->consignment) {
                // if ($store->consignment && !$store->delivery) {
                    foreach ($request->items as $item) {
                        Inventory::create([
                            "branch_id" => $store->branch_id,
                            "part_id" => $item['part_id'],
                            'type' => 'K',
                            'qty' => $item['qty'],
                            'reference_number' => $store->sales_number,
                            'created_by_id' => $user->id,
                            'reference_module' => 'SO_CONSIGNMENT',
                        ]);
                    }
                }

                // $salesorder = SalesOrder::with(['customer_type','items'])->find($store->id);
                $salesorder = SalesOrder::with(['customer_type', 'items', 'activeDeliverySchedule', 'latestDeliverySchedule'])->find($store->id);
                return successResp("Berhasil menyimpan data", ["sales_order" => $salesorder]);
            }else{
                return errorResp("Gagal menyimpan data",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {

            // $query = SalesOrder::with(['customer_type','items']);
            $query = SalesOrder::with(['customer_type', 'items', 'activeDeliverySchedule', 'latestDeliverySchedule']);

            if(is_numeric($id)){
                $query = $query->find($id);
            } else{
                $query = $query->where('sales_number', '=', $id)->first();
            }
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'customer_type_id' => 'required|exists:customer_types,id',
                'customer_id' => 'required|exists:customers,id',
                'items' => 'array',
                'status' => 'required|in:waiting_facture,waiting_payment,paid'
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $user = Auth::user();
            $customer = Customer::findOrFail($request->customer_id)->with('customer_type');
            $store = SalesOrder::findOrFail($id);

            $activeDeliverySchedule = $store->activeDeliverySchedule;

            if ($activeDeliverySchedule && in_array($activeDeliverySchedule->status, ['on_delivery', 'delivered'])) {
                return errorResp('Sales order cannot be edited because delivery is already on delivery or delivered.', 422);
            }

            $newDelivery = (bool) ($request->delivery ?? false);

            if ($store->delivery && !$newDelivery) {
                if (!$this->canDisableDelivery($store)) {
                    return errorResp('Delivery toggle cannot be turned off because active delivery schedule still exists.', 422);
                }
            }

            // if ($request->consignment) {
            if ($request->consignment || (!$request->consignment && $request->delivery)) {
                $stockError = $this->validateConsignmentStock($request->items, $user->branch_id);
                if ($stockError) {
                    return errorResp($stockError, 422);
                }
            }

            $req = $request->all();
            $req['updated_by_id'] = $user->id;
            $req['updated_by'] = json_encode($user);
            $req['customer_detail'] = json_encode($customer);
            $req['subtotal'] = toInteger($req['subtotal']);
            $req['grand_total'] = toInteger($req['grand_total']);
            $req['delivery'] = $newDelivery;
            // $store = SalesOrder::findOrFail($id);

            // Ambil data lama sebelum update
            $oldItems = \App\Models\SalesOrderItem::where('sales_order_id', $store->id)->get();
            $oldData = $oldItems->map(function($item) {
                return [
                    'part_id' => $item->part_id,
                    'qty' => $item->qty
                ];
            })->toArray();

            $newData = collect($request->items)->map(function($item) {
                return [
                    'part_id' => $item['part_id'],
                    'qty' => $item['qty']
                ];
            })->toArray();

            $oldDelivery = (bool) $store->delivery;
            $store->fill($req);

            if( $store->save()){
                $store->setSalesOrderItem($store->id, $request->items);

                if ($store->delivery) {
                    $this->createOrKeepDeliverySchedule($store, $user->id);
                }

                if (!$oldDelivery && $store->delivery) {
                    $store->refresh();
                    $this->sendDeliveryScheduleNotification($store);
                }

                // Jika consignment & ada perubahan item/qty, update inventory
                if ($store->consignment && $oldData !== $newData) {
                // if ($store->consignment && !$store->delivery && $oldData !== $newData) {
                    // 1. Rollback stok lama
                    foreach($oldItems as $v){
                        Inventory::create([
                            "branch_id" => $store->branch_id,
                            "part_id" => $v->part_id,
                            'type' => 'D',
                            'qty' => $v->qty,
                            'reference_number' => $store->sales_number,
                            'created_by_id' => $user->id,
                            'reference_module' => 'VOID_SO_CONSIGNMENT',
                        ]);
                    }
                    // 2. Insert stok baru
                    foreach ($request->items as $item) {
                        Inventory::create([
                            "branch_id" => $store->branch_id,
                            "part_id" => $item['part_id'],
                            'type' => 'K',
                            'qty' => $item['qty'],
                            'reference_number' => $store->sales_number,
                            'created_by_id' => $user->id,
                            'reference_module' => 'SO_CONSIGNMENT',
                        ]);
                    }
                }

                // if ($store->consignment && $oldDelivery && !$store->delivery) {
                //     $alreadyDeducted = Inventory::where('reference_number', $store->sales_number)
                //         ->where('reference_module', 'SO_CONSIGNMENT')
                //         ->exists();

                //     if (!$alreadyDeducted) {
                //         foreach ($request->items as $item) {
                //             Inventory::create([
                //                 "branch_id" => $store->branch_id,
                //                 "part_id" => $item['part_id'],
                //                 'type' => 'K',
                //                 'qty' => $item['qty'],
                //                 'reference_number' => $store->sales_number,
                //                 'created_by_id' => $user->id,
                //                 'reference_module' => 'SO_CONSIGNMENT',
                //             ]);
                //         }
                //     }
                // }

                // $salesorder = SalesOrder::with(['customer_type','items'])->find($store->id);
                $salesorder = SalesOrder::with(['customer_type', 'items', 'activeDeliverySchedule', 'latestDeliverySchedule'])->find($store->id);
                return successResp("Berhasil menyimpan data", ["sales_order" => $salesorder]);

            }else{
                return errorResp("Gagal menyimpan data",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function cancel($id, Request $request)
    {
        try {
            $data = SalesOrder::find($id);
            if( $data){
                // Jika consignment, rollback stock
                if ($data->consignment) {
                // if ($data->consignment && !$data->delivery) {
                    $items = \App\Models\SalesOrderItem::where('sales_order_id', $data->id)->get();
                    $user = Auth::user();
                    foreach($items as $item){
                        Inventory::create([
                            "branch_id" => $data->branch_id,
                            "part_id" => $item->part_id,
                            'type' => 'D',
                            'qty' => $item->qty,
                            'reference_number' => $data->sales_number,
                            'created_by_id' => $user->id,
                            'reference_module' => 'VOID_SO_CONSIGNMENT',
                        ]);
                    }
                }
                $deliverySchedule = DeliverySchedule::where('sales_order_id', $data->id)
                    ->latest('id')
                    ->first();

                if ($data->delivery) {
                    if (!$deliverySchedule || $deliverySchedule->status !== 'cancel') {
                        return errorResp('Sales order with delivery can only be cancelled after delivery status is cancel.', 422);
                    }
                }
                
                $data->status = "cancel";
                $data->cancel_reason = $request->has('cancel_reason') ? $request->cancel_reason : "-";
                $data->save();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function destroy($id)
    {
        try {
            $data = SalesOrder::find($id);
            if( $data){
                $data->delete();
                $data->items()->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function print($id, Request $request)
    {
        $data['data'] = SalesOrder::with(['customer_type','items','branch'])->findOrFail($id);
        if(!$data['data']){
            abort('404');
        }
        $data['req'] = $request->all();
        return view('pdf.sales_order', $data);
        $pdf = PDF::loadView('pdf.sales_order', $data);
        // return $pdf->stream('Sales-Order '.$data['data']->sales_number.'.pdf');
    }
    
    public function printReceipt($id)
    {
        $salesOrder = SalesOrder::with(['customer_type','items','branch'])->findOrFail($id);
        $pdf = PDF::loadView('pdf.sales_order_receipt', ['data' => $salesOrder])->setPaper('a6', 'landscape');
        return $pdf->stream('Sales-Order-Receipt.pdf');
    }

    public function availableItems($id)
    {
        // Ambil semua item SO
        $soItems = \App\Models\SalesOrderItem::with('part')->where('sales_order_id', $id)->get();

        // Ambil semua item yang sudah pernah difakturkan
        $factureItems = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($id) {
            $q->where('sales_order_id', $id)->where('status', '!=', 'cancel');
        })->get();

        // Ambil semua item yang sudah pernah direturn untuk consignment
        $returnItems = \App\Models\ReturnConsignment::where('sales_order_id', $id)->get();

        // Hitung sisa qty per item
        $result = [];
        foreach ($soItems as $item) {
            $facturedQty = $factureItems->where('part_id', $item->part_id)->sum('qty');
            $returnedQty = $returnItems->where('part_id', $item->part_id)->sum('qty_return');
            // $max_qty = $item->qty - $facturedQty;
            $max_qty = $item->qty - $facturedQty - $returnedQty;

            if ($max_qty > 0) {
                $result[] = [
                    'part_id' => $item->part_id,
                    'part' => $item->part,
                    'price' => $item->price,
                    'max_qty' => $max_qty,
                    'qty' => $max_qty,
                    'discount' => 0,
                    'discount_detail' => [],
                ];
            }
        }
        return successResp('', $result);
    }

    public function hasFacture($id)
    {
        // Cek apakah ada facture dengan sales_order_id = $id dan status != cancel
        $count = \App\Models\SalesOrderFacture::where('sales_order_id', $id)
            ->where('status', '!=', 'cancel')
            ->count();
        return successResp('', ['has_facture' => $count > 0]);
    }

    public function returnConsignment($id, Request $request)
    {
        try {
            $so = SalesOrder::findOrFail($id);
            if (!$so->consignment || $so->status !== 'waiting_facture') {
                return errorResp('Invalid SO for consignment return', 422);
            }
            $user = Auth::user();
            $items = $request->items ?? [];
            foreach($items as $item){
                $soItem = \App\Models\SalesOrderItem::where('sales_order_id', $so->id)
                    ->where('part_id', $item['part_id'])
                    ->first();

                if (!$soItem) {
                    return errorResp('Sales order item not found.', 422);
                }

                $facturedQty = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($so) {
                    $q->where('sales_order_id', $so->id)->where('status', '!=', 'cancel');
                })->where('part_id', $item['part_id'])->sum('qty');

                $returnedQty = \App\Models\ReturnConsignment::where('sales_order_id', $so->id)
                    ->where('part_id', $item['part_id'])
                    ->sum('qty_return');

                $availableQty = $soItem->qty - $facturedQty - $returnedQty;

                if ($availableQty <= 0) {
                    return errorResp("No available qty left for part {$soItem->part->part_name}.", 422);
                }

                if ($item['qty'] > $availableQty) {
                    return errorResp("Qty return for part {$soItem->part->part_name} exceeds available qty.", 422);
                }

                // Insert ke inventory
                Inventory::create([
                    "branch_id" => $so->branch_id,
                    "part_id" => $item['part_id'],
                    'type' => 'D',
                    'qty' => $item['qty'],
                    'reference_number' => $so->sales_number,
                    'created_by_id' => $user->id,
                    'reference_module' => 'RETURN_CONSIGNMENT',
                ]);
                // Simpan ke return_consignments
                \App\Models\ReturnConsignment::create([
                    'sales_order_id' => $so->id,
                    'part_id' => $item['part_id'],
                    // 'qty_available' => $item['max_qty'] ?? $item['qty'], // jika frontend kirim max_qty
                    'qty_available' => $availableQty,
                    'qty_return' => $item['qty'],
                    'created_by_id' => $user->id,
                ]);
            }
            // Cek apakah semua item sudah difakturkan/return
            $soItems = \App\Models\SalesOrderItem::where('sales_order_id', $so->id)->get();
            $factureItems = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($so) {
                $q->where('sales_order_id', $so->id)->where('status', '!=', 'cancel');
            })->get();
            $returnItems = \App\Models\ReturnConsignment::where('sales_order_id', $so->id)->get();

            $allDone = true;
            foreach ($soItems as $item) {
                $facturedQty = $factureItems->where('part_id', $item->part_id)->sum('qty');
                $returnedQty = $returnItems->where('part_id', $item->part_id)->sum('qty_return');
                $sisa = $item->qty - $facturedQty - $returnedQty;
                if ($sisa > 0) {
                    $allDone = false;
                    break;
                }
            }
            if ($allDone) {
                // Cek semua facture sudah paid?
                $factures = \App\Models\SalesOrderFacture::where('sales_order_id', $so->id)
                    ->where('status', '!=', 'cancel')
                    ->get();
                $allPaid = $factures->count() > 0 && $factures->every(function($f) {
                    return $f->status == 'paid';
                });

                if ($allPaid) {
                    $so->status = 'paid';
                } else {
                    $so->status = 'waiting_payment';
                }
                $so->save();
            }
            return successResp('Consignment returned successfully');
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function getReturnConsignments($id)
    {
        $data = \App\Models\ReturnConsignment::with('part')->where('sales_order_id', $id)->get();
        return successResp('', $data);
    }
}
