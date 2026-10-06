<?php

namespace App\Http\Controllers\API\v1;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Auth;
use Carbon\Carbon;
use PDF;
use App\Models\Customer;
use App\Models\Wallet;
use App\Models\CashFlow;
use App\Models\CustomerDeposit;
use App\Models\CustomerDepositItem;
use App\Models\CustomerDepositRefund;
use App\Models\Part;

class CustomerDepositController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = CustomerDeposit::with('customer', 'items.part')
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            // Ambil data customer dulu untuk validasi type_id
            $customer = Customer::find($request->customer_id);

            $rules = [
                'customer_id' => 'required',
                'date' => 'required|date',
                'wallet_id' => 'required|exists:wallets,id',
                'amount' => 'required|numeric|min:0',
                'note' => 'required|string', // note wajib diisi
                'file' => 'nullable|string',
            ];

            // Jika customer_type_id == 7, cust_name & cust_contact wajib diisi
            if ($customer && $customer->customer_type_id == 7) {
                $rules['cust_name'] = 'required|string';
                $rules['cust_contact'] = 'required|string';
            } else {
                $rules['cust_name'] = 'nullable|string';
                $rules['cust_contact'] = 'nullable|string';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $customer = Customer::find($request->customer_id);
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $wallet = Wallet::find($request->wallet_id);
            if(!$wallet){
                return errorResp("Wallet not found",422);
            }

            $user = Auth::user();
            $store = new CustomerDeposit;
            $store->branch_id = $user->branch_id;
            $store->no = date('ymdhis');
            $store->date = Carbon::parse($request->date)->format('Y-m-d');
            $store->customer_id = $request->customer_id;
            $store->customer = json_encode($customer);
            $store->wallet_id = $request->wallet_id;
            $store->wallet = json_encode($wallet);
            $store->amount = $request->amount;
            $store->note = $request->note;
            // $store->file = $request->file;
            // Pastikan hanya path relatif yang disimpan untuk file
            $file = $request->file;
            if ($file && (str_contains($file, 'http://') || str_contains($file, 'https://'))) {
                $pos = strpos($file, '/storage/');
                if ($pos !== false) {
                    $file = substr($file, $pos + strlen('/storage/'));
                }
            }
            $store->file = $file;
            $store->cust_name = $request->cust_name;
            $store->cust_contact = $request->cust_contact;
            $store->status = "waiting_approval";
            $store->kasir_id = $user->id;
            $store->kasir = json_encode($user);
            $store->save();
            if ($store) {
                
                // Simpan items part jika ada
                if ($request->has('parts') && is_array($request->parts) && count($request->parts)) {
                    foreach ($request->parts as $item) {
                        if (!empty($item['part_id']) && !empty($item['qty']) && !empty($item['price'])) {
                            $part = Part::find($item['part_id']);
                            CustomerDepositItem::create([
                                'customer_deposit_id' => $store->id,
                                'part_id' => $item['part_id'],
                                'part_detail' => $part ? $part->toArray() : [],
                                'qty' => $item['qty'],
                                'price' => $item['price'],
                                'subtotal' => $item['qty'] * $item['price'],
                            ]);
                        }
                    }
                }

                $users = getUserByActions("approval");
                foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Customer Deposit",
                            "message" => "There is new customer deposit with number ".$store->no." that need your approval,Please check!",
                            "module_type" => "CD",
                            "module_id" => $store->id
                        ]);
                    }
                }
                return successResp("Data has been created", $store);
            } else {
                return errorResp("Error while saving wallet",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $query = CustomerDeposit::with(['customer', 'items','refunds.wallet']);

            if(is_numeric($id)){
                $query = $query->where(function($query) use ($id) {
                    $query->where('id', '=', $id);
                })->first();
            } else{
                $query = $query->where(function($query) use ($id) {
                    $query->where('no', '=', $id);
                })->first();
            }
            
            if ($query) {
                return successResp("",$query);
            } else {
                return errorResp("Data not found",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $customer = Customer::find($request->customer_id);

            $rules = [
                'customer_id' => 'required',
                'date' => 'required|date',
                'wallet_id' => 'required|exists:wallets,id',
                'amount' => 'required|numeric|min:0',
                'note' => 'required|string', // note wajib diisi
                'file' => 'nullable|string',
            ];

            if ($customer && $customer->customer_type_id == 7) {
                $rules['cust_name'] = 'required|string';
                $rules['cust_contact'] = 'required|string';
            } else {
                $rules['cust_name'] = 'nullable|string';
                $rules['cust_contact'] = 'nullable|string';
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $user = Auth::user();

            $customer = Customer::find($request->customer_id);
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $wallet = Wallet::find($request->wallet_id);
            if(!$wallet){
                return errorResp("Wallet not found",422);
            }

            $store = CustomerDeposit::find($id);
            if ($store) {
                $store->date = Carbon::parse($request->date)->format('Y-m-d');
                $store->wallet_id = $request->wallet_id;
                $store->wallet = json_encode($wallet);
                $store->customer_id = $request->customer_id;
                $store->customer = json_encode($customer);
                $store->amount = $request->amount;
                $store->note = $request->note;
                // $store->file = $request->file;
                // Pastikan hanya path relatif yang disimpan untuk file
                $file = $request->file;
                if ($file && (str_contains($file, 'http://') || str_contains($file, 'https://'))) {
                    $pos = strpos($file, '/storage/');
                    if ($pos !== false) {
                        $file = substr($file, $pos + strlen('/storage/'));
                    }
                }
                $store->file = $file;
                $store->cust_name = $request->cust_name;
                $store->cust_contact = $request->cust_contact;
                $store->status = "waiting_approval";
                $store->kasir_id = $user->id;
                $store->kasir = json_encode($user);
                $store->save();
                
                if ($store) {
                    // Hapus semua item lama
                    CustomerDepositItem::where('customer_deposit_id', $store->id)->delete();

                    // Simpan ulang item baru jika ada
                    if ($request->has('parts') && is_array($request->parts) && count($request->parts)) {
                        foreach ($request->parts as $item) {
                            if (!empty($item['part_id']) && !empty($item['qty']) && !empty($item['price'])) {
                                $part = Part::find($item['part_id']);
                                CustomerDepositItem::create([
                                    'customer_deposit_id' => $store->id,
                                    'part_id' => $item['part_id'],
                                    'part_detail' => $part ? $part->toArray() : [],
                                    'qty' => $item['qty'],
                                    'price' => $item['price'],
                                    'subtotal' => $item['qty'] * $item['price'],
                                ]);
                            }
                        }
                    }
                    return successResp("Data has been updated", $store);
                } else {
                    return errorResp("Error while saving wallet",422);
                }
            } else {
                return errorResp("Data not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $data = CustomerDeposit::find($id);
            if ($data) {
                // Hapus semua item part terkait
                CustomerDepositItem::where('customer_deposit_id', $data->id)->delete();
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function updateStatus(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'customer_deposit_id' => "required|exists:customer_deposits,id",
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $store = CustomerDeposit::find($request->customer_deposit_id);
            if(!$store){
                return errorResp("Transaction not found",404);
            }

            $wallet = Wallet::find($store->wallet_id);
            if(!$wallet){
                return errorResp("Wallet not found",422);
            }

            $customer = Customer::find($store->customer_id);
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $user = Auth::user();

            // $store->status = $request->status;
            // $store->kabeng_id = $user->id;
            // $store->kabeng = json_encode($user);
            // $store->save();
            
            // if ($store->status == 'approve'){
            //     CashFlow::create([
            //         'wallet_id' => $store->wallet_id,
            //         'type' => "D",
            //         'amount' => $store->amount,
            //         'reference_module' => 'Customer_Deposit',
            //         'reference_number' => $store->no,
            //         'created_by_id' => $store->kasir_id,
            //     ]);

            //     $customer->deposit = $customer->deposit + $store->amount;
            //     $customer->save();
            // }

            // Cek transfer dari transfer_from_customer_id
            $isTransfer = $store->transfer_from_customer_id ? true : false;
            $fromCustomerId = $store->transfer_from_customer_id;

            $store->status = $request->status;
            $store->kabeng_id = $user->id;
            $store->kabeng = json_encode($user);
            $store->save();

            if ($store->status == 'approve') {
                if ($isTransfer && $fromCustomerId) {
                    $fromCustomer = Customer::find($fromCustomerId);
                    if ($fromCustomer) {
                        $fromCustomer->deposit -= $store->amount;
                        // $fromCustomer->used_deposit += $store->amount;
                        $fromCustomer->save();
                    }
                    $customer->deposit += $store->amount;
                    $customer->save();
                    // Tidak perlu buat cashflow baru
                } else {
                    CashFlow::create([
                        'wallet_id' => $store->wallet_id,
                        'type' => "D",
                        'amount' => $store->amount,
                        'reference_module' => 'Customer_Deposit',
                        'reference_number' => $store->no,
                        'created_by_id' => $store->kasir_id,
                    ]);
                    $customer->deposit = $customer->deposit + $store->amount;
                    $customer->save();
                }
            }

            if ($store->status == 'reject' && $isTransfer && $fromCustomerId) {
                // Kembalikan ke customer asal
                $store->customer_id = $fromCustomerId;
                $store->customer = json_encode(Customer::find($fromCustomerId));
                $store->transfer_from_customer_id = null;
                $store->note_from_transfer = null;
                $store->status = 'approve';
                $store->save();
            }

            if ($store->status == 'void'){
                CashFlow::create([
                    'wallet_id' => $store->wallet_id,
                    'type' => "K",
                    'amount' => $store->amount,
                    'reference_module' => 'Void_Customer_Deposit',
                    'reference_number' => $store->no,
                    'created_by_id' => $store->kasir_id,
                ]);

                $customer->deposit = $customer->deposit - $store->amount;
                $customer->save();
            }

            // if($store->status == 'approve' || $store->status == 'void' || $store->status == 'reject'){
            //     $message = "approved";
            //     if($store->status == 'void'){
            //         $message = "voided";
            //     }
            //     if($store->status == 'reject'){
            //         $message = "rejected";
            //     }
            //     pushNotif([
            //         "branch_id" => $store->branch_id,
            //         "user_id" => $store->kasir_id,
            //         "title" => "Customer Deposit Status",
            //         "message" => "Customer Deposit with number ".$store->no." has been ". $message,
            //         "module_type" => "CD",
            //         "module_id" => $store->id
            //     ]);
            // }

            $notifStatus = $request->status;

            if ($notifStatus == 'reject' && $isTransfer && $fromCustomerId) {
                // Kembalikan ke customer asal
                $store->customer_id = $fromCustomerId;
                $store->customer = json_encode(Customer::find($fromCustomerId));
                $store->transfer_from_customer_id = null;
                $store->note_from_transfer = null;
                $store->status = 'approve';
                $store->save();
            }

            if($notifStatus == 'approve' || $notifStatus == 'void' || $notifStatus == 'reject'){
                $actionText = $notifStatus == 'approve' ? 'approved' : ($notifStatus == 'reject' ? 'rejected' : 'void');
                $title = $isTransfer ? "Customer Deposit Transfer" : "Customer Deposit";
                $message = "{$title} with number {$store->no} has been {$actionText}";

                $users = getUserByActions("approval");
                    foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $store->branch_id,
                            "user_id" => $store->kasir_id,
                            "title" => $title,
                            "message" => $message,
                            "module_type" => $isTransfer ? "CD_TRANSFER" : "CD",
                            "module_id" => $store->id
                        ]);
                    }
                }
            }

            // Tambahan: cek part out of stock
            $outOfStockParts = [];
            $storeWithItems = CustomerDeposit::with('items.part')->find($request->customer_deposit_id);
            foreach ($storeWithItems->items as $item) {
                if ($item->available_stock == 'out of stock') {
                    $outOfStockParts[] = [
                        'code' => $item->part_detail['code'] ?? '-',
                        'name' => $item->part_detail['part_name'] ?? '-',
                        'qty' => $item->qty,
                    ];
                }
            }

            // Jika ada part out of stock, kirim ke frontend
            $responseData = [
                'deposit' => $storeWithItems,
                'out_of_stock_parts' => $outOfStockParts,
            ];

            return successResp("Berhasil menyimpan data", $responseData);

        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function printReceipt($id)
    {
        $data['data'] = CustomerDeposit::with(['branch','customer'])->find($id);
        if(!$data['data']){
            abort('404');
        }
        return view('pdf.customer_deposit', $data);
        //$pdf = PDF::loadView('pdf.customer_deposit', $data);
        //return $pdf->stream('Customer Deposit '.$data['data']->no.' .pdf');
    }

    public function availableDeposits(Request $request)
    {
        $deposits = CustomerDeposit::with('branch') // tambahkan relasi branch
            ->where('customer_id', $request->customer_id)
            ->where('status', 'approve')
            ->whereRaw('amount > used_amount')
            ->get();
        return successResp('', $deposits);
    }

    public function partInfo(Request $request)
    {
        $partId = $request->part_id;
        $items = \App\Models\CustomerDepositItem::where('part_id', $partId)
            ->whereHas('customerDeposit', function($q){
                $q->where('status', 'approve')
                ->whereRaw('used_amount < amount');
            })
            ->with(['customerDeposit' => function($q){
                $q->select('id','no','used_amount','amount','status','cust_name','customer');
            }])
            ->get();

        $result = [];
        foreach($items as $item){
            if($item->customerDeposit && $item->customerDeposit->used_status != 'Completely Used'){
                $result[] = [
                    'no' => $item->customerDeposit->no,
                    'customer_deposit_id' => $item->customer_deposit_id,
                    'cust_name' => $item->customerDeposit->cust_name,
                    'customer' => $item->customerDeposit->customer,
                ];
            }
        }
        return successResp('', $result);
    }

    public function transfer(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'customer_deposit_id' => 'required|exists:customer_deposits,id',
                'target_customer_id' => 'required|exists:customers,id',
                'note' => 'nullable|string',
            ]);
            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $deposit = CustomerDeposit::with('items')->find($request->customer_deposit_id);
            if (!$deposit) return errorResp("Deposit not found", 404);

            // Hanya boleh transfer jika belum pernah dipakai
            if ($deposit->used_amount > 0) {
                return errorResp("The deposit has been used and cannot be transferred.", 422);
            }

            $targetCustomer = Customer::find($request->target_customer_id);
            if (!$targetCustomer) return errorResp("Target customer not found", 404);

            \DB::beginTransaction();

            // Update customer_id, transfer_from_customer_id, note_from_transfer
            $deposit->transfer_from_customer_id = $deposit->customer_id;
            $deposit->note_from_transfer = $request->note ?? '';
            $deposit->customer_id = $targetCustomer->id;
            $deposit->customer = json_encode($targetCustomer);
            $deposit->status = 'waiting_approval'; // butuh approval ulang
            $deposit->save();

            \DB::commit();

            // Kirim notif ke user approval
            $users = getUserByActions("approval");
            foreach($users as $user){
                if($user->id){
                    pushNotif([
                        "branch_id" => $user->branch_id,
                        "user_id" => $user->id,
                        "title" => "Transfer Customer Deposit",
                        "message" => "There is a request for a deposit transfer no. ".$deposit->no." to customers ".$targetCustomer->name.", need approval.",
                        "module_type" => "CD",
                        "module_id" => $deposit->id
                    ]);
                }
            }

            return successResp("Successfully submitted deposit transfer, waiting for approval.", $deposit);

        } catch (\Exception $e) {
            \DB::rollBack();
            return errorResp($e->getMessage(), 422);
        }
    }

    public function refundRequest(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'customer_deposit_id' => 'required|exists:customer_deposits,id',
                'wallet_id' => 'required|exists:wallets,id',
                'amount' => 'required|numeric|min:1',
                'note' => 'required|string',
                'file' => 'required|file',
            ]);
            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $deposit = CustomerDeposit::find($request->customer_deposit_id);
            if (!$deposit) return errorResp("Deposit not found", 404);

            // Hanya boleh refund jika status approve & used_status partially used
            if ($deposit->status !== 'approve' || $deposit->used_status !== 'Partially Used') {
                return errorResp("Refunds can only be made if the status is 'approved' and 'Partially Used'", 422);
            }

            // Hitung total refund sebelumnya
            $totalRefunded = CustomerDepositRefund::where('customer_deposit_id', $deposit->id)
                ->where('status', 'approve')
                ->sum('amount');
            $remaining = $deposit->amount - $deposit->used_amount - $totalRefunded;

            if ($request->amount > $remaining) {
                return errorResp("The refund amount exceeds the remaining deposit.", 422);
            }

            // Ambil menu dan branch_id dari request
            $menu = $request->has('menu') ? $request->menu : 'customer_deposit_refund';
            $branch_id = $request->has('branch_id') ? $request->branch_id : $deposit->branch_id;

            // Hapus file lama jika ada
            if ($request->has('old_file') && $request->old_file) {
                \Storage::disk('public')->delete($request->old_file);
            }

            // Upload file bukti
            $file = $request->file('file');
            // $upload = doUpload($file);
            $upload = doUpload($file, $menu, $branch_id);
            if (!is_array($upload)) {
                return errorResp("Failed to upload file: " . $upload, 422);
            }

            $user = Auth::user();

            $refund = CustomerDepositRefund::create([
                'branch_id' => $deposit->branch_id,
                'customer_deposit_id' => $deposit->id,
                'customer_id' => $deposit->customer_id,
                'wallet_id' => $request->wallet_id,
                'amount' => $request->amount,
                'note' => $request->note,
                'file' => $upload['filename'],
                'status' => 'waiting_approval',
                'created_by' => $user->id,
            ]);

            // Kirim notif ke user approval
            $users = getUserByActions("approval");
            foreach($users as $userNotif){
                if($userNotif->id){
                    pushNotif([
                        "branch_id" => $userNotif->branch_id,
                        "user_id" => $userNotif->id,
                        "title" => "Refund Customer Deposit",
                        "message" => "There is a request for a refund of the deposit No. ".$deposit->no.", need approval.",
                        "module_type" => "CD_REFUND",
                        "module_id" => $deposit->id
                    ]);
                }
            }

            return successResp("Refund request successfully submitted, awaiting approval.", $refund);

        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function refundApproval(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'refund_id' => 'required|exists:customer_deposit_refunds,id',
                'status' => 'required|in:approve,reject',
            ]);
            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $refund = CustomerDepositRefund::find($request->refund_id);
            if (!$refund) return errorResp("Refund not found", 404);

            if ($refund->status !== 'waiting_approval') {
                return errorResp("Refund sudah diproses", 422);
            }

            $deposit = CustomerDeposit::find($refund->customer_deposit_id);
            if (!$deposit) return errorResp("Deposit not found", 404);

            $user = Auth::user();

            if ($request->status == 'approve') {
                DB::beginTransaction();

                // Kurangi deposit customer
                $customer = \App\Models\Customer::find($deposit->customer_id);
                if ($customer) {
                    $customer->deposit -= $refund->amount;
                    // $customer->used_deposit += $refund->amount;
                    $customer->save();
                }

                // Tambah cashflow keluar
                \App\Models\CashFlow::create([
                    'branch_id' => $refund->branch_id,
                    'wallet_id' => $refund->wallet_id,
                    'type' => "K",
                    'amount' => $refund->amount,
                    'reference_module' => 'Customer_Deposit_Refund',
                    'reference_number' => $deposit->no,
                    'created_by_id' => $refund->created_by,
                ]);

                // Update status refund
                $refund->status = 'approve';
                $refund->approved_by = $user->id;
                $refund->save();

                // Update used_status di tabel customer_deposits
                $totalRefunded = $deposit->refunds()->where('status', 'approve')->sum('amount');
                $totalUsed = $deposit->used_amount + $totalRefunded;
                if ($totalUsed == 0) {
                    $deposit->used_status = 'Unused';
                } else if ($totalUsed > 0 && $totalUsed < $deposit->amount) {
                    $deposit->used_status = 'Partially Used';
                } else if ($totalUsed >= $deposit->amount) {
                    $deposit->used_status = 'Completely Used';
                }
                $deposit->save();

                DB::commit();
            } else {
                $refund->status = 'reject';
                $refund->approved_by = $user->id;
                $refund->save();
            }

            // Notif ke kasir pembuat deposit
            pushNotif([
                "branch_id" => $refund->branch_id,
                "user_id" => $deposit->kasir_id,
                "title" => "Refund Customer Deposit",
                "message" => "Refund deposit no ".$deposit->no." has been ".$request->status,
                "module_type" => "CD_REFUND",
                "module_id" => $deposit->id
            ]);

            return successResp("Refund successfully ".$request->status, $refund);

        } catch (\Exception $e) {
            DB::rollBack();
            return errorResp($e->getMessage(), 422);
        }
    }

    public function unusedOrderParts(Request $request)
    {
        $branchId = auth()->user()->branch_id ?? $request->branch_id;
        $deposits = \App\Models\CustomerDeposit::with(['customer', 'items'])
            ->where('branch_id', $branchId)
            ->where('used_amount', 0)
            ->where('status', 'approve')
            ->get();

        $result = [];
        foreach ($deposits as $deposit) {
            foreach ($deposit->items as $item) {
                $partDetail = json_decode($item->getRawOriginal('part_detail'), true);
                $result[] = [
                    'date' => $deposit->date,
                    'customer_name' => $deposit->customer ? $deposit->customer->name : '-',
                    'customer_phone' => $deposit->customer ? $deposit->customer->phone : '-',
                    'part_code' => $partDetail['code'] ?? '-',
                    'part_name' => $partDetail['part_name'] ?? '-',
                    'qty' => $item->qty,
                    'available_stock' => $item->available_stock,
                ];
            }
        }
        return successResp('', $result);
    }
}
