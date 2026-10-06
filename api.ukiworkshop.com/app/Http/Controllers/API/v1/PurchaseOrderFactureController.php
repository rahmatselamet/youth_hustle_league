<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderReceive;
use App\Models\PurchaseOrderFacture;
use App\Models\PurchaseOrderFactureItem;
use App\Models\Supplier;
use App\Models\Branch;
use App\Models\User;
use Carbon\Carbon;
use Auth;
use PDF;

class PurchaseOrderFactureController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = PurchaseOrderFacture::with(['items','purchase_order','purchase_order_receive'])
                        ->order($request)
                        ->filter($request);

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = is_numeric($id)
                ? PurchaseOrderFacture::with(['items.po', 'purchase_order','purchase_order_receive', 'cut_bills'])->find($id)
                : PurchaseOrderFacture::with(['items.po', 'purchase_order','purchase_order_receive', 'cut_bills'])->where('no', '=', $id)->first();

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
                'purchase_order_receive_id' => 'required',
                'supplier_id' => 'required',
                'date' => 'required',
                'expired_at' => 'required',
                'price_reduction' => 'nullable|integer', // untuk samakan facture dengan purchase order
                'grand_total' => 'required',
                'items' => 'required',
                'file' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $supplier = Supplier::find($request->supplier_id);
            if(!$supplier){
                return errorResp("Supplier tidak ditemukan",422);
            }

            $user = Auth::user();
            $PurchaseOrderFacture = new PurchaseOrderFacture;
            $PurchaseOrderFacture->branch_id = $user->branch_id;
            $PurchaseOrderFacture->no = date('ymdhis');
            $PurchaseOrderFacture->date = Carbon::parse($request->date)->format('Y-m-d');
            $PurchaseOrderFacture->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
            $PurchaseOrderFacture->purchase_order_id = $request->purchase_order_id;
            $PurchaseOrderFacture->purchase_order_receive_id = $request->purchase_order_receive_id;
            $PurchaseOrderFacture->supplier_id = $request->supplier_id;
            $PurchaseOrderFacture->supplier_detail = json_encode($supplier);
            $PurchaseOrderFacture->subtotal = toInteger($request->grand_total);
            $PurchaseOrderFacture->grand_total = toInteger($request->grand_total);
            $PurchaseOrderFacture->price_reduction = $request->price_reduction ?? 0;
            $PurchaseOrderFacture->status = "waiting_payment";
            $PurchaseOrderFacture->partman_id = $user->id;
            $PurchaseOrderFacture->partman_detail = json_encode($user);
            // $PurchaseOrderFacture->file = $request->file;
            // Pastikan hanya path relatif yang disimpan
            $file = $request->file;
            if ($file && (str_contains($file, 'http://') || str_contains($file, 'https://'))) {
                $pos = strpos($file, '/storage/');
                if ($pos !== false) {
                    $file = substr($file, $pos + strlen('/storage/'));
                }
            }
            $PurchaseOrderFacture->file = $file;
            $PurchaseOrderFacture->note = isValidReq($request, 'note') ? $request->note : '' ;
            if( $PurchaseOrderFacture->save() ){
                $PurchaseOrderFacture->setItems($PurchaseOrderFacture, $request->items);
                $PurchaseOrderFacture = PurchaseOrderFacture::with(['items','purchase_order'])->find($PurchaseOrderFacture->id);
                
                // send notif
                $users = getUserByActions("payment");
                foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Purchase Order Facture",
                            "message" => "There is new purchase order facture with number ".$PurchaseOrderFacture->no.",Please check!",
                            "module_type" => "PO_FACTURE",
                            "module_id" => $PurchaseOrderFacture->id
                        ]);
                    }
                }
                
                return successResp("Berhasil menyimpan data", ["purchase_order_facture" => $PurchaseOrderFacture]);
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function update($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'purchase_order_id' => 'required',
                'purchase_order_receive_id' => 'required',
                'supplier_id' => 'required',
                'date' => 'required',
                'expired_at' => 'required',
                'grand_total' => 'required',
                'items' => 'required',
                'file' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $supplier = Supplier::find($request->supplier_id);
            if(!$supplier){
                return errorResp("Supplier tidak ditemukan",422);
            }

            $user = Auth::user();
            $PurchaseOrderFacture = PurchaseOrderFacture::find($id);
            if($PurchaseOrderFacture){
                $PurchaseOrderFacture->date = Carbon::parse($request->date)->format('Y-m-d');
                $PurchaseOrderFacture->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
                $PurchaseOrderFacture->purchase_order_id = $request->purchase_order_id;
                $PurchaseOrderFacture->purchase_order_receive_id = $request->purchase_order_receive_id;
                $PurchaseOrderFacture->supplier_id = $request->supplier_id;
                $PurchaseOrderFacture->supplier_detail = json_encode($supplier);
                $PurchaseOrderFacture->subtotal = toInteger($request->grand_total); // cek dulu ini bener ga ke grand apa sub ?
                $PurchaseOrderFacture->price_reduction = $request->price_reduction ?? 0; // untuk samakan facture dengan purchase order
                $PurchaseOrderFacture->grand_total = toInteger($request->grand_total);
                $PurchaseOrderFacture->status = $request->status;
                // $PurchaseOrderFacture->file = $request->file;
                // Pastikan hanya path relatif yang disimpan
                $file = $request->file;
                if ($file && (str_contains($file, 'http://') || str_contains($file, 'https://'))) {
                    $pos = strpos($file, '/storage/');
                    if ($pos !== false) {
                        $file = substr($file, $pos + strlen('/storage/'));
                    }
                }
                $PurchaseOrderFacture->file = $file;
                $PurchaseOrderFacture->note = isValidReq($request, 'note') ? $request->note : '' ;
                if( $PurchaseOrderFacture->save() ){
                    $PurchaseOrderFacture->setItems($PurchaseOrderFacture, $request->items);
                    $PurchaseOrderFacture = PurchaseOrderFacture::with(['purchase_order','items'])->find($PurchaseOrderFacture->id);
                    return successResp("Berhasil menyimpan data", ["purchase_order_facture" => $PurchaseOrderFacture]);
                }else{
                    return errorResp("Gagal menyimpan data",422);
                }
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function delete($id){
        try {
            $data = PurchaseOrderFacture::find($id);
            if( $data){
                PurchaseOrderReceive::where("id", $data->purchase_order_receive_id)->update(["status" => "waiting_facture"]);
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

    public function cancel($id, Request $request)
    {
        try {
            $data = PurchaseOrderFacture::find($id);
            if( $data){
                PurchaseOrderReceive::where("id", $data->purchase_order_receive_id)->update(["status" => "waiting_facture"]);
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

    public function getItems(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = PurchaseOrderFactureItem::with(['po', 'po_facture'])
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function print($id, Request $request)
    {
        $data['data'] = PurchaseOrderFacture::with(['items','purchase_order','purchase_order_receive'])->find($id);
        if(!$data['data']){
            abort('404');
        }
        $data['req'] = $request->all();
        $pdf = PDF::loadView('pdf.purchase_order_facture', $data);
        return $pdf->stream('Purchase Order Facture '. $data['data']->no.' .pdf');
    }

    public function checkCancel($id)
    {
        // Cek apakah facture ada di recap dengan status waiting_for_send atau sent
        $recapItem = \App\Models\PurchaseOrderFactureRecapItem::where('purchase_order_facture_id', $id)
            ->whereHas('purchase_order_facture_recap', function($q) {
                $q->whereIn('status', ['waiting_for_send', 'sent']);
            })
            ->with(['purchase_order_facture_recap'])
            ->first();

        if ($recapItem) {
            $status = $recapItem->purchase_order_facture_recap->status ?? null;
            if ($status === 'waiting_for_send') {
                return errorResp("Facture can't be cancelled. The data is already in the recap.\nRemove it from the recap, and you can cancel it.", 422);
            }
            if ($status === 'sent') {
                return errorResp("Facture can't be cancelled.\nThe data recap has been sent.", 422);
            }
        }
        return successResp("Can be cancelled");
    }

    public function getLastPrice(Request $request)
    {
        $purchaseOrderId = $request->purchase_order_id;
        $partId = $request->part_id;

        // Cari item facture yang paling baru, status facture != cancel
        $item = \App\Models\PurchaseOrderFactureItem::where('purchase_order_id', $purchaseOrderId)
            ->where('part_id', $partId)
            ->whereHas('po_facture', function($q){
                $q->where('status', '!=', 'cancel');
            })
            ->orderByDesc('id')
            ->first();

        return response()->json([
            'price' => $item ? $item->price : null
        ]);
    }

    public function saveCutBills($id, Request $request)
    {
        $facture = \App\Models\PurchaseOrderFacture::find($id);
        if (!$facture) return errorResp("Facture not found", 422);

        $cutBillIds = $request->cut_bill_ids ?? [];
        $totalAmount = $request->total_amount ?? 0;
        $grandTotal = ($facture->subtotal ?? 0) - $totalAmount;

        if ($grandTotal < 0) {
            return errorResp("Total Cut Bills exceed the Grand Total value. Grand Total cannot be minus !", 422);
        }

        // Update cut_bill_amount dan grand_total di PO Facture
        $facture->cut_bill_amount = $totalAmount;
        $facture->grand_total = max(0, $facture->subtotal - $totalAmount);
        $facture->save();

        // Ambil semua cut bills yang sebelumnya terhubung ke PO Facture ini
        $oldCutBills = \App\Models\CutBill::where('purchase_order_facture_id', $facture->id)->get();

        // Jika tidak ada cut bills yang dipilih, hapus relasi cut bills ke PO Facture ini
        if (empty($cutBillIds)) {
            // Unlink cut bills dan ubah status claim ke waiting_supplier
            foreach ($oldCutBills as $cb) {
                $cb->purchase_order_facture_id = null;
                $cb->updated_at = now();
                $cb->save();
                // Update status claim
                $claim = $cb->claim;
                if ($claim) {
                    $claim->status = 'waiting_supplier';
                    $claim->save();
                }
            }
        } else {
            // Unlink cut bills yang tidak dipilih dan ubah status claim ke waiting_supplier
            foreach ($oldCutBills as $cb) {
                if (!in_array($cb->id, $cutBillIds)) {
                    $cb->purchase_order_facture_id = null;
                    $cb->updated_at = now();
                    $cb->save();
                    // Update status claim
                    $claim = $cb->claim;
                    if ($claim) {
                        $claim->status = 'waiting_supplier';
                        $claim->save();
                    }
                }
            }
            // Link cut bills yang dipilih dan ubah status claim ke done
            foreach ($cutBillIds as $cbId) {
                $cb = \App\Models\CutBill::find($cbId);
                if ($cb) {
                    $cb->purchase_order_facture_id = $facture->id;
                    $cb->updated_at = now();
                    $cb->save();
                    // Update status claim
                    $claim = $cb->claim;
                    if ($claim) {
                        $claim->status = 'done';
                        $claim->save();
                    }
                }
            }
        }

        return successResp("Successfully saved cut bills to PO Facture", [
            'cut_bill_amount' => $facture->cut_bill_amount,
            'grand_total' => $facture->grand_total,
            'cut_bill_ids' => $cutBillIds,
        ]);
    }
}
