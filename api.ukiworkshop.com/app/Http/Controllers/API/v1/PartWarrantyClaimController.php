<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PartWarrantyClaim;
use App\Models\PartWarrantyClaimItem;
use App\Models\ExchangeGoodItem;
use App\Models\Inventory;
use Auth;

class PartWarrantyClaimController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? 20;
        $query = PartWarrantyClaim::with([
            'branch',
            'employee',
            'part',
            'purchaseOrder',
            'supplier',
            'approval',
            'items'
        ])->orderBy('id', 'desc');

        // FILTER: No Claim & Barcode Part
        if ($request->has('key') && $request->key) {
            $key = $request->key;
            $query->where(function($q) use ($key) {
                $q->where('no', 'like', "%$key%")
                    ->orWhereHas('items', function($q2) use ($key) {
                    $q2->where('barcode', 'like', "%$key%");
                  });
            });
        }

        // FILTER: Start Date & End Date
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // FILTER: Employee
        if ($request->has('employee_id') && $request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }

        // FILTER: Supplier
        if ($request->has('supplier_id') && $request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // FILTER: Method
        if ($request->has('method') && $request->method) {
            $query->where('method', $request->method);
        }

        // FILTER: Status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // FILTER: Branch
        if ($request->has('branch_id') && $request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        // PAGINATION
        if ($perPage == 'All') {
            $data = $query->get();
            return response()->json([
                'data' => [
                    'total' => $data->count(),
                    'data' => $data,
                    'last_page' => 1
                ]
            ]);
        } else {
            return response()->json([
                'data' => $query->paginate($perPage)
            ]);
        }
    }

    public function show($id)
    {
        $query = PartWarrantyClaim::with(['branch', 'employee', 'items.part', 'purchaseOrder', 'supplier', 'approval']);
        if (is_numeric($id)) {
            $data = $query->where('id', $id)->first();
        } else {
            $data = $query->where('no', $id)->first();
        }
        if ($data) {
            return successResp("", $data);
        } else {
            return errorResp("Data not found", 422);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'branch_id' => 'required',
            'employee_id' => 'required',
            'supplier_id' => 'required',
            'method' => 'required|in:exchange_goods,money_back,cut_bills',
            'status' => 'in:pending,waiting_approval,rejected,waiting_supplier,done,cancel',
            'parts' => 'required|array|min:1',
            'parts.*.part_id' => 'required|integer|exists:parts,id',
            'parts.*.qty' => 'required|integer|min:1',
            'parts.*.price' => 'required|integer|min:0',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",", $validator->messages()->all()), 422);
        }

        // Validasi duplikat PO dan part
        foreach ($request->parts as $item) {
            $exists = PartWarrantyClaimItem::whereHas('claim', function($q) use ($request) {
                $q->where('purchase_order_id', $request->purchase_order_id)
                    ->whereNotIn('status', ['rejected', 'cancel']);
            })->where('part_id', $item['part_id'])->exists();
            if ($exists) {
                return errorResp("Part with the same PO has already been claimed !", 422);
            }
        }

        $data = $request->only([
            'branch_id', 'employee_id', 'purchase_order_id', 'supplier_id', 'method', 'note', 'status'
        ]);
        $claim = PartWarrantyClaim::create($data);

        foreach ($request->parts as $item) {
            PartWarrantyClaimItem::create([
                'part_warranty_claim_id' => $claim->id,
                'part_id' => $item['part_id'],
                'barcode' => $item['barcode'] ?? null,
                'part_name' => $item['part_name'] ?? '',
                'qty' => $item['qty'],
                'price' => $item['price'],
                'amount' => $item['qty'] * $item['price'],
            ]);
        }

        return $claim ? successResp("Successfully saved data", $claim->load('items')) : errorResp("Failed to save data", 422);
    }

    public function update($id, Request $request)
    {
        $data = PartWarrantyClaim::find($id);
        if (!$data) return errorResp("Data not found", 422);

        $validator = Validator::make($request->all(), [
            'branch_id' => 'required',
            'employee_id' => 'required',
            'supplier_id' => 'required',
            'method' => 'required|in:exchange_goods,money_back,cut_bills',
            'status' => 'in:pending,waiting_approval,rejected,waiting_supplier,done,cancel',
            'parts' => 'required|array|min:1',
            'parts.*.part_id' => 'required|integer|exists:parts,id',
            'parts.*.qty' => 'required|integer|min:1',
            'parts.*.price' => 'required|integer|min:0',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",", $validator->messages()->all()), 422);
        }

        // Validasi duplikat PO dan part (exclude current claim)
        foreach ($request->parts as $item) {
            $exists = PartWarrantyClaimItem::whereHas('claim', function($q) use ($request, $id) {
                $q->where('purchase_order_id', $request->purchase_order_id)
                    ->where('id', '!=', $id)
                    ->whereNotIn('status', ['rejected', 'cancel']);
            })->where('part_id', $item['part_id'])->exists();
            if ($exists) {
                return errorResp("Part with the same PO has already been claimed !", 422);
            }
        }

        // Update main claim data
        $updateData = $request->only([
            'branch_id', 'employee_id', 'purchase_order_id', 'supplier_id', 'method', 'note', 'status'
        ]);
        $data->update($updateData);

        // Hapus semua items lama
        PartWarrantyClaimItem::where('part_warranty_claim_id', $data->id)->delete();

        // Insert ulang items dari request
        foreach ($request->parts as $item) {
            PartWarrantyClaimItem::create([
                'part_warranty_claim_id' => $data->id,
                'part_id' => $item['part_id'],
                'barcode' => $item['barcode'] ?? null,
                'part_name' => $item['part_name'] ?? '',
                'qty' => $item['qty'],
                'price' => $item['price'],
                'amount' => $item['qty'] * $item['price'],
            ]);
        }

        return successResp("Successfully updated data", $data->load('items'));
    }

    public function delete($id)
    {
        $data = PartWarrantyClaim::find($id);
        if ($data) {
            $data->delete();
            return successResp("Successfully deleted data");
        } else {
            return errorResp("Data not found", 422);
        }
    }

    public function sendToWh($id, Request $request)
    {
        $data = PartWarrantyClaim::find($id);
        if (!$data) return errorResp("Data not found", 422);

        $data->status = 'waiting_approval';
        $data->save();

        // Kirim notif ke kabeng (workshop head)
        $users = getUserByActions("approval");
        foreach ($users as $user) {
            if ($user->id) {
                pushNotif([
                    "branch_id" => $user->branch_id,
                    "user_id" => $user->id,
                    "title" => "New Part Warranty Claim",
                    "message" => "There is a new part warranty claim " . $data->no . " that needs your approval. Please check!",
                    "module_type" => "PWC",
                    "module_id" => $data->id
                ]);
            }
        }
        return successResp("Successfully sent to Workshop Head", $data);
    }

    public function approve($id, Request $request)
    {
        $data = PartWarrantyClaim::find($id);
        if (!$data) return errorResp("Data not found", 422);

        $data->status = 'waiting_supplier';
        $data->approval_id = Auth::id();
        $data->save();

        // Notif ke employee yang membuat claim
        pushNotif([
            "branch_id" => $data->branch_id,
            "user_id" => $data->employee_id,
            "title" => "Part Warranty Claim Approved",
            "message" => "Your part warranty claim " . $data->no . " has been approved.",
            "module_type" => "PWC",
            "module_id" => $data->id
        ]);

        return successResp("Successfully approved", $data);
    }

    public function reject($id, Request $request)
    {
        $data = PartWarrantyClaim::find($id);
        if (!$data) return errorResp("Data not found", 422);

        $data->status = 'rejected';
        $data->note = $request->note ?? '';
        $data->approval_id = Auth::id();
        $data->save();

        // Notif ke employee yang membuat claim
        pushNotif([
            "branch_id" => $data->branch_id,
            "user_id" => $data->employee_id,
            "title" => "Part Warranty Claim Rejected",
            "message" => "Your part warranty claim (" . $data->no . ") has been rejected.",
            "module_type" => "PWC",
            "module_id" => $data->id
        ]);

        return successResp("Successfully rejected", $data);
    }

    public function cancel($id, Request $request)
    {
        $data = PartWarrantyClaim::find($id);
        if (!$data) return errorResp("Data not found", 422);

        // Validasi: jika method cut_bills dan status done, cek PO Facture
        if ($data->method == 'cut_bills' && $data->status == 'done') {
            $cutBills = \App\Models\CutBill::where('part_warranty_claim_id', $data->id)->get();
            foreach ($cutBills as $cb) {
                if ($cb->purchase_order_facture_id) {
                    $poFacture = \App\Models\PurchaseOrderFacture::find($cb->purchase_order_facture_id);
                    if ($poFacture && in_array($poFacture->status, ['partial_payment', 'paid'])) {
                        return errorResp("This part warranty claim data has been used in {$poFacture->no}.", 422);
                    }
                }
            }
        }

        // Jika hanya cek validasi, jangan proses cancel
        if ($request->cancel_reason === 'check_only') {
            return successResp("Can be cancelled");
        }

        $data->status = 'cancel';
        $data->cancel_reason = $request->cancel_reason ?? '';
        // Note tidak diubah, biarkan jika sudah ada
        $data->save();

        // Jika method cut_bills, update status cut bills dan unlink dari PO Facture
        if ($data->method == 'cut_bills') {
            $cutBills = \App\Models\CutBill::where('part_warranty_claim_id', $data->id)->get();
            foreach ($cutBills as $cb) {
                $poFactureId = $cb->purchase_order_facture_id;
                $cutBillAmount = $cb->amount;
                $cb->purchase_order_facture_id = null;
                $cb->save();

                // Update PO Facture jika ada
                if ($poFactureId) {
                    $poFacture = \App\Models\PurchaseOrderFacture::find($poFactureId);
                    if ($poFacture) {
                        // Kurangi cut_bill_amount dan tambahkan ke grand_total
                        $poFacture->cut_bill_amount = max(0, $poFacture->cut_bill_amount - $cutBillAmount);
                        $poFacture->grand_total = $poFacture->grand_total + $cutBillAmount;
                        $poFacture->save();
                    }
                }
            }

            // Kembalikan stock part jika sebelumnya pernah dikurangi
            foreach ($data->items as $item) {
                // Cek apakah sudah pernah dikurangi (ada inventory type K dengan ref modul PWC dan ref number no claim)
                $exists = \App\Models\Inventory::where([
                    'branch_id' => $data->branch_id,
                    'part_id' => $item->part_id,
                    'type' => 'K',
                    'reference_number' => $data->no,
                    'reference_module' => 'PWC'
                ])->exists();

                if ($exists) {
                    \App\Models\Inventory::create([
                        'branch_id' => $data->branch_id,
                        'part_id' => $item->part_id,
                        'type' => 'D', // masuk
                        'qty' => $item->qty,
                        'reference_number' => $data->no,
                        'reference_module' => 'VOID_PWC',
                        'created_by_id' => Auth::id(),
                    ]);
                }
            }
        }

        // Jika method exchange_goods, rollback stock jika sudah pernah generate
        if ($data->method == 'exchange_goods') {
            // Cek apakah sudah pernah generate (ada inventory type K untuk part lama dan type D untuk part exchange)
            foreach ($data->items as $item) {
                $exists = \App\Models\Inventory::where([
                    'branch_id' => $data->branch_id,
                    'part_id' => $item->part_id,
                    'type' => 'K',
                    'reference_number' => $data->no,
                    'reference_module' => 'PWC'
                ])->exists();

                if ($exists) {
                    // Kembalikan stock part lama
                    \App\Models\Inventory::create([
                        'branch_id' => $data->branch_id,
                        'part_id' => $item->part_id,
                        'type' => 'D',
                        'qty' => $item->qty,
                        'reference_number' => $data->no,
                        'reference_module' => 'VOID_PWC',
                        'created_by_id' => Auth::id(),
                    ]);
                }
            }
            // Keluarkan stock part exchange goods (hapus stock masuk)
            foreach ($data->exchangeGoods as $item) {
                $exists = \App\Models\Inventory::where([
                    'branch_id' => $data->branch_id,
                    'part_id' => $item->part_id,
                    'type' => 'D',
                    'reference_number' => $data->no,
                    'reference_module' => 'PWC'
                ])->exists();

                if ($exists) {
                    // Kurangi stock part exchange goods
                    \App\Models\Inventory::create([
                        'branch_id' => $data->branch_id,
                        'part_id' => $item->part_id,
                        'type' => 'K',
                        'qty' => $item->qty,
                        'reference_number' => $data->no,
                        'reference_module' => 'VOID_PWC',
                        'created_by_id' => Auth::id(),
                    ]);
                }
            }
        }

        // Jika method money_back, update wallet transaction status jadi reject dan VOID jika sudah done
        if ($data->method == 'money_back') {
            // Cari wallet transaction terkait
            $walletTransactions = \App\Models\WalletTransaction::where('part_warranty_claim_id', $data->id)
                ->whereNotIn('status', ['void'])
                ->get();

            foreach ($walletTransactions as $wt) {
                // Jika status sudah approve/done, lakukan void
                if ($wt->status == 'approve') {
                    // Panggil endpoint atau method updateStatus agar cashflow tercatat
                    app('App\Http\Controllers\Api\v1\WalletTransactionController')->updateStatus(new \Illuminate\Http\Request([
                        'wallet_transaction_id' => $wt->id,
                        'status' => 'void'
                    ]));
                } else {
                    $wt->status = 'reject';
                    $wt->save();
                }
            }

            // Rollback stock jika sudah pernah dikurangi
            foreach ($data->items as $item) {
                $exists = \App\Models\Inventory::where([
                    'branch_id' => $data->branch_id,
                    'part_id' => $item->part_id,
                    'type' => 'K',
                    'reference_number' => $data->no,
                    'reference_module' => 'PWC'
                ])->exists();

                if ($exists) {
                    \App\Models\Inventory::create([
                        'branch_id' => $data->branch_id,
                        'part_id' => $item->part_id,
                        'type' => 'D', // masuk
                        'qty' => $item->qty,
                        'reference_number' => $data->no,
                        'reference_module' => 'VOID_PWC',
                        'created_by_id' => Auth::id(),
                    ]);
                }
            }
        }

        // Notif ke employee yang membuat claim
        pushNotif([
            "branch_id" => $data->branch_id,
            "user_id" => $data->employee_id,
            "title" => "Part Warranty Claim Cancelled",
            "message" => "Your part warranty claim (" . $data->no . ") has been cancelled.",
            "module_type" => "PWC",
            "module_id" => $data->id
        ]);

        return successResp("Successfully cancelled", $data);
    }

    public function getExchangeGoods($id)
    {
        $claim = PartWarrantyClaim::with('exchangeGoods.part')->find($id);
        if (!$claim) return errorResp("Data not found", 422);
        return successResp("", $claim->exchangeGoods);
    }

    public function saveExchangeGoods($id, Request $request)
    {
        $claim = PartWarrantyClaim::find($id);
        if (!$claim) return errorResp("Data not found", 422);

        $items = $request->items ?? [];
        // Hapus semua dulu
        ExchangeGoodItem::where('part_warranty_claim_id', $id)->delete();

        foreach ($items as $item) {
            ExchangeGoodItem::create([
                'part_warranty_claim_id' => $id,
                'part_id' => $item['part_id'],
                'barcode' => $item['barcode'] ?? null,
                'part_name' => $item['part_name'] ?? '',
                'qty' => $item['qty'],
                'price' => $item['price'],
                'amount' => $item['qty'] * $item['price'],
            ]);
        }

        // Kirim notif ke semua user approval
        $users = getUserByActions("approval");
        foreach ($users as $user) {
            if ($user->id) {
                pushNotif([
                    "branch_id" => $claim->branch_id,
                    "user_id" => $user->id,
                    "title" => "Exchange Goods Created",
                    "message" => "{$claim->no} there is already exchange goods data.",
                    "module_type" => "PWC",
                    "module_id" => $claim->id
                ]);
            }
        }

        return successResp("Successfully saved exchange goods");
    }

    public function generateExchangeGoods($id, Request $request)
    {
        $claim = PartWarrantyClaim::with(['items', 'exchangeGoods'])->find($id);
        if (!$claim) return errorResp("Data not found", 422);

        // Validasi status dan data
        if ($claim->status != 'waiting_supplier') return errorResp("Status must be waiting for supplier", 422);
        if ($claim->method != 'exchange_goods') return errorResp("Method must be exchange_goods", 422);
        if (!$claim->exchangeGoods || !$claim->exchangeGoods->count()) return errorResp("Exchange goods data has not been filled", 422);

        $branchId = $claim->branch_id;
        $reference_number = $claim->no;

        // Validasi stock part lama
        foreach ($claim->items as $item) {
            $currentStock = Inventory::getInventoryDataByPartId($item->part_id, $branchId);
            if ($currentStock < $item->qty) {
                return errorResp("Stock part {$item->part_name} is not sufficient. Remaining: {$currentStock}, needed: {$item->qty}", 422);
            }
        }

        // Proses pengurangan stock part lama
        foreach ($claim->items as $item) {
            Inventory::create([
                'branch_id' => $branchId,
                'part_id' => $item->part_id,
                'type' => 'K', // keluar
                'qty' => $item->qty,
                'reference_number' => $reference_number,
                'reference_module' => 'PWC',
                'created_by_id' => Auth::id(),
            ]);
        }

        // Proses penambahan stock part baru (exchange goods)
        foreach ($claim->exchangeGoods as $item) {
            Inventory::create([
                'branch_id' => $branchId,
                'part_id' => $item->part_id,
                'type' => 'D', // masuk
                'qty' => $item->qty,
                'reference_number' => $reference_number,
                'reference_module' => 'PWC',
                'created_by_id' => Auth::id(),
            ]);
        }

        // Update status claim jadi done
        $claim->status = 'done';
        $claim->save();

        // Notif ke employee
        pushNotif([
            "branch_id" => $claim->branch_id,
            "user_id" => $claim->employee_id,
            "title" => "Part Warranty Claim Generated",
            "message" => "Your part warranty claim {$claim->no} has been processed and stock updated.",
            "module_type" => "PWC",
            "module_id" => $claim->id
        ]);

        return successResp("Successfully generated exchange goods and updated stock", $claim);
    }

    public function saveCutBills($id, Request $request)
    {
        $claim = PartWarrantyClaim::find($id);
        if (!$claim) return errorResp("Data not found", 422);

        // Cek sudah ada cut_bills
        if (\App\Models\CutBill::where('part_warranty_claim_id', $id)->exists()) {
            return errorResp("Cut Bills sudah dibuat untuk claim ini!", 422);
        }

        // Validasi stock part
        foreach ($claim->items as $item) {
            $currentStock = \App\Models\Inventory::getInventoryDataByPartId($item->part_id, $claim->branch_id);
            if ($currentStock < $item->qty) {
                return errorResp("Stock part {$item->part_name} is not sufficient. Remaining: {$currentStock}, needed: {$item->qty}", 422);
            }
        }

        // Upload file jika ada
        $filePath = null;
        if ($request->hasFile('file')) {
            $file = doUpload($request->file('file'), 'cut_bills', $claim->branch_id);
            if (!is_array($file)) return errorResp($file, 422);
            $filePath = $file['filename'];
        }

        $cutBill = \App\Models\CutBill::create([
            'part_warranty_claim_id' => $id,
            'supplier_id' => $claim->supplier_id,
            'note' => $request->note,
            'file' => $filePath,
            'amount' => $claim->items->sum('amount'),
        ]);

        // Proses pengurangan stock part warranty claim (hanya sekali)
        foreach ($claim->items as $item) {
            \App\Models\Inventory::create([
                'branch_id' => $claim->branch_id,
                'part_id' => $item->part_id,
                'type' => 'K', // keluar
                'qty' => $item->qty,
                'reference_number' => $claim->no,
                'reference_module' => 'PWC',
                'created_by_id' => Auth::id(),
            ]);
        }

        // Notif ke employee pembuat claim
        pushNotif([
            "branch_id" => $claim->branch_id,
            "user_id" => $claim->employee_id,
            "title" => "Supplier Approval (Cut Bills)",
            "message" => "Supplier approval for claim " . $claim->no . " has been submitted.",
            "module_type" => "PWC",
            "module_id" => $claim->id
        ]);

        return successResp("Successfully saved cut bills", $cutBill);
    }
}