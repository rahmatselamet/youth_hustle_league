<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Customer;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\SalesOrderFacture;
use App\Models\SalesOrderFactureItem;
use App\Models\Inventory;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Auth;
use PDF;

class SalesOrderFactureController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            // $query = SalesOrderFacture::with(['customer','salesOrder'])->order($request)->filter($request);
            $query = SalesOrderFacture::with([
                'customer.customer_type',
                'salesOrder.activeDeliverySchedule',
                'salesOrder.latestDeliverySchedule',
            ])->order($request)->filter($request);
            
            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'sales_order_id' => 'required|exists:sales_orders,id',
                'customer_id' => 'required|exists:customers,id',
                'date' => 'required|date',
                'expired_at' => 'required|date',
                'subtotal' => 'required',
                'discount' => 'required',
                'voucher_discount' => 'required',
                'grand_total' => 'required',
                'status' => 'required|in:waiting_payment,partial_payment,paid',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $salesOrder = SalesOrder::findOrFail($request->sales_order_id);
            if (!$salesOrder->consignment) {
                $checkStock = self::validateStock($request->sales_order_id);
                if($checkStock){
                    return errorResp($checkStock,422);
                }
            }

            // $checkStock = self::validateStock($request->sales_order_id);
            // if($checkStock){
            //     return errorResp($checkStock,422);
            // }

            $customer = Customer::with('customer_type')->where("id",$request->customer_id)->first();
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $validatePrice = self::validatePrice($request->items, $customer->customer_type->code);
            if($validatePrice){
                return errorResp($validatePrice,422);
            }


            // if($request->check_limit == true){
            //     $credit =  $customer->getTotalDebit($customer->id);
            //     if($customer->limit > 0 && $customer->limit < ($credit + toInteger($request->grand_total)) ){
            //         return errorResp("Not enough credit limit for this customer", 422);
            //     }
            // }

            if($request->check_limit == true){
                $branchId = Auth::user()->branch_id;
                $credit =  $customer->getTotalDebit($customer->id, $branchId);
                $newTransaksi = toInteger($request->grand_total);

                // Jika customer_type_id == 1, transaksi baru tidak ditambah ke kredit
                if($customer->customer_type_id == 1){
                    $totalCheck = $credit;
                } else {
                    $totalCheck = $credit + $newTransaksi;
                }

                if($customer->limit > 0 && $customer->limit < $totalCheck ){
                    $limitStr = number_format($customer->limit, 0, ',', '.');
                    $creditStr = number_format($credit, 0, ',', '.');
                    $msg = "Not enough credit limit for this customer.\n\nCredit Limit : $limitStr\nNot Paid Yet : $creditStr";
                    return errorResp($msg, 422);
                }
            }

            // Validasi qty tidak melebihi sisa
            // foreach ($request->items as $item) {
            //     $soItem = \App\Models\SalesOrderItem::where('sales_order_id', $request->sales_order_id)
            //         ->where('part_id', $item['part_id'])->first();
            //     $facturedQty = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($request) {
            //         $q->where('sales_order_id', $request->sales_order_id)->where('status', '!=', 'cancel');
            //     })->where('part_id', $item['part_id'])->sum('qty');
            //     $maxQty = $soItem ? ($soItem->qty - $facturedQty) : 0;
            //     if ($item['qty'] > $maxQty) {
            //         return errorResp("Qty for part {$soItem->part->part_name} exceeds available SO qty.", 422);
            //     }
            // }
            foreach ($request->items as $item) {
                $soItem = \App\Models\SalesOrderItem::where('sales_order_id', $request->sales_order_id)
                    ->where('part_id', $item['part_id'])
                    ->first();

                if (!$soItem) {
                    return errorResp('Sales order item not found.', 422);
                }

                $facturedQty = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($request) {
                    $q->where('sales_order_id', $request->sales_order_id)
                        ->where('status', '!=', 'cancel');
                })->where('part_id', $item['part_id'])->sum('qty');

                $returnedQty = \App\Models\ReturnConsignment::where('sales_order_id', $request->sales_order_id)
                    ->where('part_id', $item['part_id'])
                    ->sum('qty_return');

                $maxQty = $soItem->qty - $facturedQty - $returnedQty;

                if ($item['qty'] > $maxQty) {
                    return errorResp("Qty for part {$soItem->part->part_name} exceeds available SO qty.", 422);
                }
            }

            $user = Auth::user();
            $salesOrder = SalesOrder::findOrFail($request->sales_order_id);

            $req = $request->all();
            $req['branch_id'] = $user->branch_id;
            $req['customer_detail'] = json_encode($customer);
            $req['sales_order_detail'] = json_encode($salesOrder);
            $req['partman_id'] = $user->id;
            $req['partman_detail'] = json_encode($user);
            $req['subtotal'] = toInteger($req['subtotal']);
            $req['discount'] = toInteger($req['discount']);
            $req['voucher_discount'] = toInteger($req['voucher_discount']);
            // $req['grand_total'] = toInteger($req['grand_total']);
            $req['grand_total'] = $req['subtotal'] - $req['discount'] - $req['voucher_discount'];
            $store = new SalesOrderFacture;
            $store->fill($req);
            if( $store->save()){
                $store->setSalesOrderFactureItem($store->id, $request->items);

                $salesOrder = SalesOrder::findOrFail($request->sales_order_id);

                $soItems = \App\Models\SalesOrderItem::where('sales_order_id', $salesOrder->id)->get();
                $factureItems = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($salesOrder) {
                    $q->where('sales_order_id', $salesOrder->id)->where('status', '!=', 'cancel');
                })->get();

                $returnItems = \App\Models\ReturnConsignment::where('sales_order_id', $salesOrder->id)->get();

                $allFacturedOrReturned = true;
                foreach ($soItems as $item) {
                    $facturedQty = $factureItems->where('part_id', $item->part_id)->sum('qty');
                    $returnedQty = $returnItems->where('part_id', $item->part_id)->sum('qty_return');
                    if (($facturedQty + $returnedQty) < $item->qty) {
                        $allFacturedOrReturned = false;
                        break;
                    }
                }

                if ($allFacturedOrReturned) {
                    // Cek semua facture sudah paid?
                    $factures = \App\Models\SalesOrderFacture::where('sales_order_id', $salesOrder->id)
                        ->where('status', '!=', 'cancel')
                        ->get();
                    $allPaid = $factures->count() > 0 && $factures->every(function($f) {
                        return $f->status == 'paid';
                    });

                    if ($allPaid) {
                        $salesOrder->status = 'paid';
                    } else {
                        $salesOrder->status = 'waiting_payment';
                    }
                } else {
                    $salesOrder->status = 'waiting_facture';
                }
                $salesOrder->save();

                // $allFactured = true;
                // foreach ($soItems as $item) {
                //     $facturedQty = $factureItems->where('part_id', $item->part_id)->sum('qty');
                //     if ($facturedQty < $item->qty) {
                //         $allFactured = false;
                //         break;
                //     }
                // }

                // if ($allFactured) {
                //     $salesOrder->status = 'waiting_payment';
                // } else {
                //     $salesOrder->status = 'waiting_facture';
                // }
                // $salesOrder->save();
                // $salesOrder->status = 'waiting_payment';
                // $salesOrder->save();

                // recalculate stock
                if (!$salesOrder->consignment) {
                    foreach($request->items as $v){
                        Inventory::create([
                            "branch_id" => $salesOrder->branch_id,
                            "part_id" => $v['part_id'],
                            'type' => 'K',
                            'qty' => $v['qty'],
                            'reference_number' =>  $salesOrder->sales_number,
                            'created_by_id' => $user->id,
                            'reference_module' => 'SO',
                        ]);
                    }
                }

                // send notif
                $users = getUserByActions("payment");
                foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Sales Order Facture",
                            "message" => "There is new sales order facture with number ".$store->no.",Please check!",
                            "module_type" => "SO_FACTURE",
                            "module_id" => $store->id
                        ]);
                    }
                }

                return successResp("Berhasil menyimpan data", $store);

            }else{
                return errorResp("Gagal menyimpan data",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {

            if (is_numeric($id)) {
                // Jika $id adalah angka, gunakan where pada kolom 'id'
                $query = SalesOrderFacture::with(['items', 'salesOrder.activeDeliverySchedule', 'salesOrderPayment','customer.customer_type','branch'])
                    ->where('id', '=', $id)
                    ->first();
            } else {
                // Jika $id bukan angka, gunakan where pada kolom 'no'
                $query = SalesOrderFacture::with(['items', 'salesOrder.activeDeliverySchedule', 'salesOrderPayment','customer.customer_type','branch'])
                    ->where('no', '=', $id)
                    ->first();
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
                'sales_order_id' => 'required|exists:sales_orders,id',
                'customer_id' => 'required|exists:customers,id',
                'date' => 'required|date',
                'expired_at' => 'required|date',
                'subtotal' => 'required',
                'discount' => 'required',
                'voucher_discount' => 'required',
                'grand_total' => 'required',
                'status' => 'required|in:waiting_payment,partial_payment,paid',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $salesOrder = SalesOrder::findOrFail($request->sales_order_id);
            if (!$salesOrder->consignment) {
                $checkStock = self::validateStock($request->sales_order_id);
                if($checkStock){
                    return errorResp($checkStock,422);
                }
            }

            $customer = Customer::with('customer_type')->where("id",$request->customer_id)->first();
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $validatePrice = self::validatePrice($request->items, $customer->customer_type->code);
            if($validatePrice){
                return errorResp($validatePrice,422);
            }

            $store = SalesOrderFacture::find($id);
            if(!$store){
                return errorResp("Sales order facture not found",422);
            }

            // Validasi qty tidak melebihi sisa
            // foreach ($request->items as $item) {
            //     $soItem = \App\Models\SalesOrderItem::where('sales_order_id', $request->sales_order_id)
            //         ->where('part_id', $item['part_id'])->first();
            //     // Hitung total qty yang sudah difakturkan, KECUALI facture yang sedang diupdate ini
            //     $facturedQty = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($request, $id) {
            //         $q->where('sales_order_id', $request->sales_order_id)
            //             ->where('status', '!=', 'cancel')
            //             ->where('id', '!=', $id); // exclude current facture
            //     })->where('part_id', $item['part_id'])->sum('qty');
            //     $maxQty = $soItem ? ($soItem->qty - $facturedQty) : 0;
            //     if ($item['qty'] > $maxQty) {
            //         return errorResp("Qty for part {$soItem->part->part_name} exceeds available SO qty.", 422);
            //     }
            // }
            foreach ($request->items as $item) {
                $soItem = \App\Models\SalesOrderItem::where('sales_order_id', $request->sales_order_id)
                    ->where('part_id', $item['part_id'])
                    ->first();

                if (!$soItem) {
                    return errorResp('Sales order item not found.', 422);
                }

                $facturedQty = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($request, $id) {
                    $q->where('sales_order_id', $request->sales_order_id)
                        ->where('status', '!=', 'cancel')
                        ->where('id', '!=', $id);
                })->where('part_id', $item['part_id'])->sum('qty');

                $returnedQty = \App\Models\ReturnConsignment::where('sales_order_id', $request->sales_order_id)
                    ->where('part_id', $item['part_id'])
                    ->sum('qty_return');

                $maxQty = $soItem->qty - $facturedQty - $returnedQty;

                if ($item['qty'] > $maxQty) {
                    return errorResp("Qty for part {$soItem->part->part_name} exceeds available SO qty.", 422);
                }
            }

            // if($request->check_limit == true){
            //     $credit =  $customer->getTotalDebit($customer->id) - $store->grand_total;
            //     if($customer->limit > 0 && $customer->limit < ($credit + toInteger($request->grand_total)) ){
            //         return errorResp("Not enough credit limit for this customer", 422);
            //     }
            // }

            if($request->check_limit == true){
                $branchId = Auth::user()->branch_id;
                $credit =  $customer->getTotalDebit($customer->id, $branchId) - $store->grand_total;
                $newTransaksi = toInteger($request->grand_total);

                // Jika customer_type_id == 1, transaksi baru tidak ditambah ke kredit
                if($customer->customer_type_id == 1){
                    $totalCheck = $credit;
                } else {
                    $totalCheck = $credit + $newTransaksi;
                }

                if($customer->limit > 0 && $customer->limit < $totalCheck ){
                    $limitStr = number_format($customer->limit, 0, ',', '.');
                    $creditStr = number_format($credit, 0, ',', '.');
                    $msg = "Not enough credit limit for this customer.\n\nCredit Limit : $limitStr\nNot Paid Yet : $creditStr";
                    return errorResp($msg, 422);
                }
            }

            $user = Auth::user();
            $salesOrder = SalesOrder::findOrFail($request->sales_order_id);

            $req = $request->all();
            $req['customer_detail'] = json_encode($customer);
            $req['sales_order_detail'] = json_encode($salesOrder);
            $req['partman_id'] = $user->id;
            $req['partman_detail'] = json_encode($user);
            $req['subtotal'] = toInteger($req['subtotal']);
            $req['discount'] = toInteger($req['discount']);
            $req['voucher_discount'] = toInteger($req['voucher_discount']);
            // $req['grand_total'] = toInteger($req['grand_total']);
            $req['grand_total'] = $req['subtotal'] - $req['discount'] - $req['voucher_discount'];

            // Ambil data lama sebelum update
            $oldItems = $store->items()->get();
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

            // Rollback & insert inventory hanya jika SO bukan consignment DAN ada perubahan item/qty
            if (!$salesOrder->consignment && $oldData !== $newData) {
                // 1. Rollback stok lama (VOID_SO)
                foreach($oldItems as $v){
                    Inventory::create([
                        "branch_id" => $store->branch_id,
                        "part_id" => $v->part_id,
                        'type' => 'D',
                        'qty' => $v->qty,
                        'reference_number' =>  $salesOrder->sales_number,
                        'created_by_id' => $user->id,
                        'reference_module' => 'VOID_SO',
                    ]);
                }
            }
            
            $store->fill($req);
            if( $store->save()){
                $store->setSalesOrderFactureItem($store->id, $request->items);

                // 2. Insert stok baru (SO) hanya jika SO bukan consignment DAN ada perubahan item/qty
                if (!$salesOrder->consignment && $oldData !== $newData) {
                    foreach($request->items as $v){
                        Inventory::create([
                            "branch_id" => $store->branch_id,
                            "part_id" => $v['part_id'],
                            'type' => 'K',
                            'qty' => $v['qty'],
                            'reference_number' =>  $salesOrder->sales_number,
                            'created_by_id' => $user->id,
                            'reference_module' => 'SO',
                        ]);
                    }
                }
                
                // CEK SISA QTY SEMUA ITEM SO
                $salesOrder = SalesOrder::findOrFail($request->sales_order_id);
                $soItems = \App\Models\SalesOrderItem::where('sales_order_id', $salesOrder->id)->get();
                $factureItems = \App\Models\SalesOrderFactureItem::whereHas('so_facture', function($q) use($salesOrder) {
                    $q->where('sales_order_id', $salesOrder->id)->where('status', '!=', 'cancel');
                })->get();

                $returnItems = \App\Models\ReturnConsignment::where('sales_order_id', $salesOrder->id)->get();

                $allFacturedOrReturned = true;
                foreach ($soItems as $item) {
                    $facturedQty = $factureItems->where('part_id', $item->part_id)->sum('qty');
                    $returnedQty = $returnItems->where('part_id', $item->part_id)->sum('qty_return');
                    if (($facturedQty + $returnedQty) < $item->qty) {
                        $allFacturedOrReturned = false;
                        break;
                    }
                }

                if ($allFacturedOrReturned) {
                    // Cek semua facture sudah paid?
                    $factures = \App\Models\SalesOrderFacture::where('sales_order_id', $salesOrder->id)
                        ->where('status', '!=', 'cancel')
                        ->get();
                    $allPaid = $factures->count() > 0 && $factures->every(function($f) {
                        return $f->status == 'paid';
                    });

                    if ($allPaid) {
                        $salesOrder->status = 'paid';
                    } else {
                        $salesOrder->status = 'waiting_payment';
                    }
                } else {
                    $salesOrder->status = 'waiting_facture';
                }
                $salesOrder->save();

                // $allFactured = true;
                // foreach ($soItems as $item) {
                //     $facturedQty = $factureItems->where('part_id', $item->part_id)->sum('qty');
                //     if ($facturedQty < $item->qty) {
                //         $allFactured = false;
                //         break;
                //     }
                // }

                // if ($allFactured) {
                //     $salesOrder->status = 'waiting_payment';
                // } else {
                //     $salesOrder->status = 'waiting_facture';
                // }
                // $salesOrder->save();

                // recalculate stock
                // foreach($request->items as $v){
                //     Inventory::firstOrCreate([
                //         "branch_id" => $store->branch_id,
                //         "part_id" => $v['part_id'],
                //         'type' => 'K',
                //         'qty' => $v['qty'],
                //         'reference_number' =>  $salesOrder->sales_number,
                //         'created_by_id' => $user->id,
                //         'reference_module' => 'SO',
                //     ]);
                // }
                return successResp("Berhasil menyimpan data", $store);
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $data = SalesOrderFacture::find($id);
            if( $data){

                $salesOrder = SalesOrder::findOrFail($data->sales_order_id);
                $salesOrder->status = 'waiting_facture';
                $salesOrder->save();

                self::reCalculateStock($salesOrder, $data->items);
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

    public function validateStock($soId){
        $items = SalesOrderItem::with('part')->where("sales_order_id", $soId)->get();
        $error = "";
        foreach($items as $v){
            if($v->qty > $v->part->stock){
                $error = "Not enough stock for sparepart ". $v->part->part_name;
            }
        }
        return $error;
    }

    public function validatePrice($items, $customer_type){
        $error = "";
        foreach($items as $v){
            if ($v['price'] < $v['part']['hpp']) {
                $error =  "" . $v['part']['code'] . " cannot be less than \"Base Price\".";
            }

            if ($v['price'] <= ($v['part']['price'] - (($v['part']['price'] * $v['part']['maximum_discount'] / 100) + 1))) {
                $error =  "" . $v['part']['code'] . " cannot be less than \"Minimum Price\".";
            }

            // if (($v['price'] - ($v['part']['maximum_discount'] / 100) * $v['price']) < $v['part']['hpp']) {
            //     $error =  "" . $v['part']['code'] . " cannot be less than \"Minimum Price\".";
            // }

            // if($customer_type != 'PS' && $customer_type != 'WS'){
            //     if (($v['price'] - ($v['part']['maximum_discount'] / 100) * $v['price']) < $v['part']['hpp']) {
            //         $error = "Sell Price after discount cannot be less than Base Price for sparepart ". $v['part']['part_name'];
            //     }
            // }
        }
        return $error;
    }

    public function reCalculateStock($salesOrder, $items){
        // recalculate stock
        $user = Auth::user();
        foreach($items as $v){
            Inventory::create([
                "branch_id" => $salesOrder->branch_id,
                "part_id" => $v->part_id,
                'type' => 'D',
                'qty' => $v->qty,
                'reference_number' =>  $salesOrder->sales_number,
                'created_by_id' => $user->id,
                'reference_module' => 'VOID_SO',
            ]);
        }
    }

    public function getItems(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = SalesOrderFactureItem::with('so_facture')
                        ->whereHas('so_facture', function($q) {
                            $q->where('status', '!=', 'cancel');
                        })
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function print($id, Request $request)
    {
        $data['data'] = SalesOrderFacture::with(['items','salesOrder','customer','branch'])->findOrFail($id);
        if(!$data['data']){
            abort('404');
        }
        $data['req'] = $request->all();
        return view('pdf.sales_order_facture', $data);
        // $pdf = PDF::loadView('pdf.sales_order_facture', $data);
        // return $pdf->stream('Sales Order Facture '. $data['data']->no .'.pdf');
    }

    public function cancel($id, Request $request)
    {
        try {
            $data = SalesOrderFacture::find($id);
            if( $data){
                $salesOrder = SalesOrder::findOrFail($data->sales_order_id);
                $salesOrder->status = 'waiting_facture';
                $salesOrder->save();

                // Perbaikan: hanya rollback stock jika bukan consignment
                if (!$salesOrder->consignment) {
                    self::reCalculateStock($salesOrder, $data->items);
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

    public function checkCancel($id)
    {
        // Cek apakah facture ada di recap dengan status waiting_for_send atau sent
        $recapItem = \App\Models\SalesOrderFactureRecapItem::where('sales_order_facture_id', $id)
            ->whereHas('sales_order_facture_recap', function($q) {
                $q->whereIn('status', ['waiting_for_send', 'sent']);
            })
            ->with(['sales_order_facture_recap'])
            ->first();

        if ($recapItem) {
            $status = $recapItem->sales_order_facture_recap->status ?? null;
            if ($status === 'waiting_for_send') {
                return errorResp("Facture can't be cancelled. The data is already in the recap.\nRemove it from the recap, and you can cancel it.", 422);
            }
            if ($status === 'sent') {
                return errorResp("Facture can't be cancelled.\nThe data recap has been sent.", 422);
            }
        }
        return successResp("Can be cancelled");
    }

}
