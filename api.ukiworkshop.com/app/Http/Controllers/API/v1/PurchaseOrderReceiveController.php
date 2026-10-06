<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\PurchaseOrderReceive;
use App\Models\PurchaseOrderReceiveItem;
use App\Models\Supplier;
use App\Models\Branch;
use App\Models\User;
use App\Models\Inventory;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Models\PersonalTask;
use Carbon\Carbon;
use Auth;
use PDF;

class PurchaseOrderReceiveController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = PurchaseOrderReceive::with(['items.purchase_order'])
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = PurchaseOrderReceive::with(['purchase_order','items','items.purchase_order',]);
            if(is_numeric($id)){
                $query = $query->where('id',$id)->first();
            } else {
                $query = $query->where('no',$id)->first();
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

    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'purchase_order_id' => 'required',
                'date' => 'required',
                'items' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $PurchaseOrder = PurchaseOrder::find($request->purchase_order_id);
            if(!$PurchaseOrder){
                return errorResp("Purchase order tidak ditemukan",422);
            }

            \DB::beginTransaction();

            $user = Auth::user();
            $PurchaseOrderReceive = new PurchaseOrderReceive;
            $PurchaseOrderReceive->branch_id = $user->branch_id;
            $PurchaseOrderReceive->no = date('ymdhis');
            $PurchaseOrderReceive->date = Carbon::parse($request->date)->format('Y-m-d');
            $PurchaseOrderReceive->purchase_order_id = $request->purchase_order_id;
            $PurchaseOrderReceive->purchase_order_detail = json_encode($PurchaseOrder);
            $PurchaseOrderReceive->supplier_id = $PurchaseOrder->supplier_id;
            $PurchaseOrderReceive->supplier_detail = json_encode($PurchaseOrder->supplier_detail);
            $PurchaseOrderReceive->partman_id = $user->id;
            $PurchaseOrderReceive->partman_detail = json_encode($user);
            $PurchaseOrderReceive->status = 'waiting_facture';
            if( $PurchaseOrderReceive->save() ){
                $PurchaseOrderReceive->setItems($PurchaseOrderReceive, $request->items);
                $PurchaseOrderReceive->setInventories($PurchaseOrderReceive, $request->items);

                // === Tambahan: Cek part warranty claim yang di-receive ===
                $receivedPartIds = [];
                foreach ($request->items as $item) {
                    if (isset($item['qty_in']) && $item['qty_in'] > 0 && isset($item['part']['id'])) {
                        $receivedPartIds[] = $item['part']['id'];
                    }
                }
                if (count($receivedPartIds)) {
                    // Cari WO warranty yang status pending/on_progress dan partnya ada di receivedPartIds
                    $wos = WorkOrder::where('type', 'Warranty')
                        ->whereIn('status', ['pending', 'on_progress'])
                        ->where('branch_id', $user->branch_id)
                        ->get();

                    foreach ($wos as $wo) {
                        // Cari part warranty di WO ini yang di-receive
                        $woParts = WorkOrderPart::where('work_order_id', $wo->id)
                            ->whereIn('part_id', $receivedPartIds)
                            ->get();

                        if ($woParts->count()) {

                            $targetUserId = $wo->updated_by_id ?: $wo->created_by_id;

                            // Cek apakah sudah pernah dibuat task untuk WO ini (hindari double)
                            $existingTask = PersonalTask::where('title', 'Warranty Claim Parts')
                                ->where('note', 'like', '%' . $wo->no . '%')
                                ->where('user_id', $targetUserId)
                                ->first();

                            if (!$existingTask) {
                                // Ambil vehicle_number dari vehicle_detail JSON
                                $vehicleDetail = is_array($wo->vehicle_detail) ? $wo->vehicle_detail : json_decode($wo->vehicle_detail, true);
                                $vehicleNumber = isset($vehicleDetail['vehicle_number']) ? $vehicleDetail['vehicle_number'] : '-';

                                // Gabungkan kode part yang di-receive
                                $partCodes = [];
                                foreach ($woParts as $p) {
                                    $partDetail = is_array($p->part_detail) ? $p->part_detail : json_decode($p->part_detail, true);
                                    $partCodes[] = isset($partDetail['code']) ? $partDetail['code'] : $p->part_name;
                                }
                                $partCodesStr = implode(', ', $partCodes);

                                $note = "{$wo->no} | {$vehicleNumber}\n\n{$partCodesStr}\nHas been received.\n\nYou can follow up the customers.";

                                // Deadline +2 hari dari sekarang
                                $deadline = now()->addDays(2)->format('Y-m-d');

                                $task = PersonalTask::create([
                                    'user_id' => $targetUserId,
                                    'branch_id' => $wo->branch_id,
                                    'title' => 'Warranty Claim Parts',
                                    'note' => $note,
                                    'deadline' => $deadline,
                                    'priority' => 'important',
                                    'created_by' => $user->id,
                                ]);

                                // === PUSH NOTIF ===
                                if ($task && $task->user_id != $user->id) {
                                    pushNotif([
                                        "branch_id" => $wo->branch_id,
                                        "user_id" => $task->user_id,
                                        "title" => "New Personal Tasks",
                                        "message" => "There is a new personal task (Warranty Claim Parts) from " . $user->name . ". Please check it.",
                                        "module_type" => "PERSONAL_TASK",
                                        "module_id" => $task->id
                                    ]);
                                }
                                // === END PUSH NOTIF ===
                            }
                        }
                    }
                }
                // === End tambahan ===

                \DB::commit();
                $PurchaseOrderReceive = PurchaseOrderReceive::with(['purchase_order','items'])->find($PurchaseOrderReceive->id);
                return successResp("Berhasil menyimpan data", ["purchase_order_receive" => $PurchaseOrderReceive]);
            }else{
                \DB::rollBack();
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            \DB::rollBack();
            return errorResp($e->getMessage(),422);
        }
    }

    public function validateStock($id){
        $items = PurchaseOrderReceiveItem::with('part')->where("purchase_order_receive_id", $id)->get();
        $error = "";
        foreach($items as $v){
            if($v->qty > $v->part->stock){
                $error = "Not enough stock for sparepart ". $v->part->part_name. ", can not cancel purchase order receive.";
            }
        }
        return $error;
    }

    public function cancel($id, Request $request){
        try {
            $data = PurchaseOrderReceive::find($id);
            if( $data){

                $user = Auth::user();
                $checkStock = self::validateStock($data->id);
                if($checkStock){
                    return errorResp($checkStock,422);
                }

                foreach($data->items as $v){
                    Inventory::firstOrCreate([
                        "branch_id" => $data->branch_id,
                        "part_id" => $v->part_id,
                        'type' => 'K',  
                        'qty' => $v->qty,
                        'reference_number' =>  $data->no,
                        'created_by_id' => $user->id,
                        'reference_module' => 'VOID_PO_RECEIVE',
                    ]);

                    $po_item = PurchaseOrderItem::where("id", $v->purchase_order_items_id)->first();
                    if($po_item){
                        $po_item->qty_receive = $po_item->qty_receive - $v->qty;
                        $po_item->status = 'pending';
                        $po_item->save();
                    }
                }

                $data->status = 'cancel';
                $data->cancel_reason = $request->has('cancel_reason') ? $request->cancel_reason : "-";
                $data->save();

                $data->checkStatusPo($data->purchase_order_id);
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function print($id)
    {
        $purchaseOrderReceive = PurchaseOrderReceive::with(['purchase_order','items','branch'])->findOrFail($id);


        $pdf = PDF::loadView('pdf.purchase_order_receive', ['data' => $purchaseOrderReceive]);
        return $pdf->stream('Purchase-Order-Template.pdf');
    }
}
