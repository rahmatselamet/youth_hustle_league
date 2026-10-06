<?php

namespace App\Http\Controllers\API\v1;

use PDF;
use Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Branch;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Http\Controllers\Controller;
use App\Models\WorkOrderFacturePart;
use App\Models\SalesOrderFactureItem;
use Illuminate\Support\Facades\Validator;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;
            $query = PurchaseOrder::with(['items', 'wo', 'so'])
                ->order($request)
                ->filter($request);

            return successResp("", $query->paginate($perPage));
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function show($id, Request $request)
    {
        try {
            $query = PurchaseOrder::with(['items', 'wo', 'so']);
            if(is_numeric($id)){
                $query = $query->find($id);
            } else{
                $query = $query->where('no', '=', $id)->first();
            }
            if ($query) {
                // Tambahkan waiting_delivery ke setiap item
                foreach ($query->items as $item) {
                    $partId = $item->part_id;
                    $branchId = $query->branch_id;
                    // Cari semua PO lain (status waiting_delivery) untuk part & branch ini
                    $waitingDelivery = \App\Models\PurchaseOrderItem::whereHas('purchase_order', function($q) use ($branchId) {
                            $q->where('branch_id', $branchId)
                              ->where('status', 'waiting_delivery');
                        })
                        ->where('part_id', $partId)
                        ->get()
                        ->sum(function($row) {
                            return max(0, $row->qty - $row->qty_receive);
                        });
                    $item->waiting_delivery = $waitingDelivery;
                }
                return successResp("", $query);
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'supplier_type' => 'required',
                'supplier_id' => 'required',
                'date' => 'required',
                'expired_at' => 'required',
                'grand_total' => 'required',
                'items' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $supplier = Supplier::find($request->supplier_id);
            if (!$supplier) {
                return errorResp("Supplier tidak ditemukan", 422);
            }

            $user = Auth::user();
            $PurchaseOrder = new PurchaseOrder;
            $PurchaseOrder->branch_id = $user->branch_id;
            $PurchaseOrder->no = date('ymdhis');
            $PurchaseOrder->date = Carbon::parse($request->date)->format('Y-m-d');
            $PurchaseOrder->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
            $PurchaseOrder->supplier_type = $request->supplier_type;
            $PurchaseOrder->supplier_id = $request->supplier_id;
            $PurchaseOrder->supplier_detail = json_encode($supplier);
            $PurchaseOrder->wo_id = $request->wo_id;
            $PurchaseOrder->so_id = $request->so_id;
            $PurchaseOrder->request_amount = isValidReq($request, 'request_amount') ? $request->request_amount : 0;
            $PurchaseOrder->subtotal = toInteger($request->grand_total);
            $PurchaseOrder->grand_total = toInteger($request->grand_total);
            $PurchaseOrder->status = "pending";
            $PurchaseOrder->partman_id = $user->id;
            $PurchaseOrder->partman_detail = json_encode($user);
            $PurchaseOrder->note = isValidReq($request, 'note') ? $request->note : '';
            if ($PurchaseOrder->save()) {
                $PurchaseOrder->setItems($PurchaseOrder->id, $request->wo_id, $request->so_id, $request->items);
                $PurchaseOrder = PurchaseOrder::with(['items'])->find($PurchaseOrder->id);
                return successResp("Berhasil menyimpan data", ["purchase_order" => $PurchaseOrder]);
            } else {
                return errorResp("Gagal menyimpan data", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function update($id, Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'supplier_type' => 'required',
                'supplier_id' => 'required',
                'date' => 'required',
                'expired_at' => 'required',
                'grand_total' => 'required',
                'items' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);;
            }

            $supplier = Supplier::find($request->supplier_id);
            if (!$supplier) {
                return errorResp("Supplier tidak ditemukan", 422);
            }

            $user = Auth::user();
            $PurchaseOrder = PurchaseOrder::find($id);
            if ($PurchaseOrder) {
                $PurchaseOrder->date = Carbon::parse($request->date)->format('Y-m-d');
                $PurchaseOrder->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
                $PurchaseOrder->supplier_type = $request->supplier_type;
                $PurchaseOrder->supplier_id = $request->supplier_id;
                $PurchaseOrder->supplier_detail = json_encode($supplier);
                $PurchaseOrder->request_amount = isValidReq($request, 'request_amount') ? $request->request_amount : 0;
                $PurchaseOrder->subtotal = toInteger($request->grand_total);
                $PurchaseOrder->grand_total = toInteger($request->grand_total);
                $PurchaseOrder->status = $request->status;
                $PurchaseOrder->note = isValidReq($request, 'note') ? $request->note : '';
                if ($PurchaseOrder->status == 'revision') {
                    $PurchaseOrder->kabeng_id = $user->id;
                    $PurchaseOrder->kabeng_detail = json_encode($user);
                }
                if ($PurchaseOrder->save()) {
                    $PurchaseOrder->setItems($PurchaseOrder->id, $request->wo_id, $request->so_id, $request->items);
                    $PurchaseOrder = PurchaseOrder::with(['items'])->find($PurchaseOrder->id);
                    return successResp("Berhasil menyimpan data", ["purchase_order" => $PurchaseOrder]);
                } else {
                    return errorResp("Gagal menyimpan data", 422);
                }
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function delete($id)
    {
        try {
            $data = PurchaseOrder::find($id);
            if ($data) {
                $data->delete();
                $data->items()->delete();
                return successResp("Berhasil menghapus data");
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function changeStatus($id, Request $request)
    {
        try {
            $user = Auth::user();
            $data = PurchaseOrder::find($id);
            if ($data) {
                $data->status = $request->status;
                if ($data->status == 'waiting_approval_kasir' || $data->status == 'waiting_delivery') {
                    $bypass = $request->has('bypass_limit') && $request->bypass_limit == true;
                    if (!$bypass) {
                        $supplier = Supplier::find($data->supplier_id);
                        $credit =  $supplier->getTotalDebit($data->supplier_id);
                        if ($supplier->limit > 0 && $supplier->limit < ($credit + $data->grand_total)) {
                            return errorResp("Not enough credit limit for this supplier", 422);
                        }
                    }
                }
                if ($request->has('reject_reason')) {
                    $data->reject_reason = $request->reject_reason;
                }

                if ($request->has('cancel_reason')) {
                    $data->cancel_reason = $request->cancel_reason;
                }

                if ($data->status == 'waiting_approval_kabeng') {
                    // send notif
                    $users = getUserByActions("first_approval");
                    foreach ($users as $user) {
                        if ($user->id) {
                            pushNotif([
                                "branch_id" => $user->branch_id,
                                "user_id" => $user->id,
                                "title" => "New Purchase Order",
                                "message" => "There is new purchase order with number " . $data->no . " that need your approval,Please check!",
                                "module_type" => "PO",
                                "module_id" => $data->id
                            ]);
                        }
                    }
                }

                if ($data->status == 'waiting_approval_kasir' || $data->status == 'reject_kabeng') {
                    $data->kabeng_id = $user->id;
                    $data->kabeng_detail = json_encode($user);

                    // send notif
                    if ($data->status == 'waiting_approval_kasir') {
                        $users = getUserByActions("second_approval");
                        foreach ($users as $user) {
                            if ($user->id) {
                                pushNotif([
                                    "branch_id" => $user->branch_id,
                                    "user_id" => $user->id,
                                    "title" => "New Purchase Order",
                                    "message" => "There is new purchase order with number " . $data->no . " that need your approval,Please check!",
                                    "module_type" => "PO",
                                    "module_id" => $data->id
                                ]);
                            }
                        }
                    }

                    if ($data->status == 'reject_kabeng') {
                        pushNotif([
                            "branch_id" => $data->branch_id,
                            "user_id" => $data->partman_id,
                            "title" => "Purchase Order Status",
                            "message" => "Purchase order with number " . $data->no . " has been rejected by workship head",
                            "module_type" => "PO",
                            "module_id" => $data->id
                        ]);
                    }
                }
                if ($data->status == 'waiting_delivery' || $data->status == 'reject_kasir') {
                    $data->kasir_id = $user->id;
                    $data->kasir_detail = json_encode($user);

                    if ($data->status == 'waiting_delivery') {
                        pushNotif([
                            "branch_id" => $data->branch_id,
                            "user_id" => $data->partman_id,
                            "title" => "Purchase Order Status",
                            "message" => "Purchase order with number " . $data->no . " has been approved and waiting for delivery",
                            "module_type" => "PO",
                            "module_id" => $data->id
                        ]);
                    }

                    if ($data->status == 'reject_kasir') {
                        pushNotif([
                            "branch_id" => $data->branch_id,
                            "user_id" => $data->partman_id,
                            "title" => "Purchase Order Status",
                            "message" => "Purchase order with number " . $data->no . " has been rejected by cashier",
                            "module_type" => "PO",
                            "module_id" => $data->id
                        ]);
                    }
                }

                if ($data->status == 'received') {
                    // Update is_done_delivery untuk item yang qty > qty_receive
                    \App\Models\PurchaseOrderItem::where('purchase_order_id', $data->id)
                        ->whereColumn('qty', '>', 'qty_receive')
                        ->update(['is_done_delivery' => true]);
                }

                $data->save();
                return successResp("Succesfully saved data");
            } else {
                return errorResp("Data tidak ditemukan", 422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function print($id, Request $request)
    {
        $data['data'] = PurchaseOrder::with(['items', 'wo'])->find($id);
        if (!$data['data']) {
            abort('404');
        }
        $data['req'] = $request->all();
        //return view('pdf.purchase_order_memo', $data);
        if ($data['data']->supplier_type == 'Goods Direct Supplier') {
            $pdf = PDF::loadView('pdf.purchase_order_memo', $data)->setPaper(array(0, 0, 130, 595.275));
        } else {
            $pdf = PDF::loadView('pdf.purchase_order', $data);
        }
        return $pdf->stream('Purchase Order ' .  $data['data']->no . '.pdf');
    }

    public function checkBudget(Request $request)
    {
        try {
            $branchId = $request->branch_id;
            $month = Carbon::parse($request->date)->format('m');
            $year = Carbon::parse($request->date)->format('Y');
            $amount = $request->amount;


            //Budget For PO
            $budgetPO = 0;
            $woFacturePart = WorkOrderFacturePart::whereHas('workOrderFacture', function ($query) use ($branchId, $month, $year) {
                $query->where('branch_id', $branchId);
                $query->whereMonth('date', $month - 1);
                $query->whereYear('date', $year);
                $query->where('status', '!=', 'cancel');
            })->get();

            foreach ($woFacturePart as $item) {
                $budgetPO += $item->part_detail->hpp * $item->qty;
            }
            $soFactureItem = SalesOrderFactureItem::whereHas('so_facture', function ($query) use ($branchId, $month, $year) {
                $query->where('branch_id', $branchId);
                $query->whereMonth('date', $month - 1);
                $query->whereYear('date', $year);
                $query->where('status', '!=', 'cancel');
            })->get();
            foreach ($soFactureItem as $item) {
                $budgetPO += $item->part_detail->hpp * $item->qty;
            }

            $budgetPO = ($budgetPO * 80) / 100;

            //Check All PO this month
            $result = true;
            $po = PurchaseOrder::where('branch_id', $branchId)
                ->whereMonth('date', $month)
                ->whereYear('date', $year)
                ->where('status', '!=', 'cancel')
                ->sum('grand_total');

            if (($po + $amount) > $budgetPO) {
                $result = false;
            }

            return successResp("", [
                "result" => $result
            ]);
        } catch (Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function waitingDelivery(Request $request)
    {
        $partId = $request->part_id;
        $branchId = $request->branch_id;
        $waitingDelivery = \App\Models\PurchaseOrderItem::whereHas('purchase_order', function($q) use ($branchId) {
                $q->where('branch_id', $branchId)
                  ->where('status', 'waiting_delivery');
            })
            ->where('part_id', $partId)
            ->get()
            ->sum(function($row) {
                return max(0, $row->qty - $row->qty_receive);
            });
        return successResp('', ['waiting_delivery' => $waitingDelivery]);
    }

    public function forceEligible(Request $request)
    {
        $today = now()->startOfDay();
        $branchId = $request->branch_id;

        $data = \App\Models\PurchaseOrder::where('status', 'waiting_delivery')
            ->where('branch_id', $branchId)
            ->where(function($q) use ($today) {
                $q->where(function($q2) use ($today) {
                    $q2->where('supplier_type', 'Goods Supplier')
                        ->whereDate('expired_at', '<', $today->copy()->subDay());
                })
                ->orWhere(function($q2) use ($today) {
                    $q2->where('supplier_type', '!=', 'Goods Supplier')
                        ->whereDate('date', '<', $today->copy()->subDay());
                });
            })
            ->orderBy('date', 'desc')
            ->get(['id', 'no', 'date', 'supplier_type', 'expired_at', 'supplier_id']);

        // Tambahkan relasi supplier jika perlu
        foreach ($data as $po) {
            $po->supplier = optional($po->supplier)->name;
        }

        return response()->json($data);
    }
}
