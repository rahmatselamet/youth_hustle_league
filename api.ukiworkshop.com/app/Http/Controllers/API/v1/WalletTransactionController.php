<?php

namespace App\Http\Controllers\Api\v1;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Auth;
use Carbon\Carbon;
use App\Models\Wallet;
use App\Models\CashFlow;
use App\Models\WalletTransaction;
use App\Models\NettProfit;

class WalletTransactionController extends Controller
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
            $query = WalletTransaction::order($request)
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
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:D,K,T',
                'date' => 'required|date',
                'wallet_id' => 'required|exists:wallets,id',
                'wallet_destination_id' => 'nullable',
                'amount' => 'required|numeric|min:0',
                'note' => 'nullable|string',
                'file' => 'nullable|string',
                'coupon_service_recap_no' => 'nullable|string|max:255',
                'employee_loan_outcome_id' => 'nullable|exists:outcomes,id',
                'nett_profit_id' => 'nullable|exists:nett_profits,id',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            // Validasi Take Profit
            if ($request->nett_profit_id) {
                $nettProfit = NettProfit::find($request->nett_profit_id);
                if (!$nettProfit) {
                    return errorResp("Nett profit not found", 422);
                }
                if ($nettProfit->remaining < $request->amount) {
                    return errorResp("Amount cannot be greater than remaining nett profit.", 422);
                }
            }

            // Custom validation for coupon_service_recap_no
            if ($request->coupon_service_recap_no) {
                $exists = WalletTransaction::where('coupon_service_recap_no', $request->coupon_service_recap_no)
                    ->whereNotIn('status', ['void', 'reject'])
                    ->exists();
                if ($exists) {
                    return errorResp("The coupon service recap no has already been taken.", 422);
                }
            }

            $wallet = Wallet::find($request->wallet_id);
            if(!$wallet){
                return errorResp("Wallet not found",422);
            }

            $wallet_destination = [];
            if($request->type == 'T' && $request->wallet_destination_id){
                $wallet_destination = Wallet::find($request->wallet_destination_id);
                if(!$wallet_destination){
                    return errorResp("Transfer destination not found",422);
                }
            }

            if($request->type == 'K' || $request->type == 'T'){
                if($wallet->balance < $request->amount){
                    return errorResp("Saldo on wallet not enough",422);
                }
            }

            $user = Auth::user();
            $store = new WalletTransaction;
            $store->branch_id = $user->branch_id;
            $store->no = date('ymdhis');
            $store->date = Carbon::parse($request->date)->format('Y-m-d');
            $store->type = $request->type;
            $store->wallet_id = $request->wallet_id;
            $store->wallet = json_encode($wallet);
            $store->wallet_destination_id = $request->wallet_destination_id;
            $store->wallet_destination = json_encode($wallet_destination);

            // Tambahkan ini:
            if ($request->type == 'D') {
                $store->wallet_destination_id = 0;
                $store->wallet_destination = json_encode([]);
            } else {
                $store->wallet_destination_id = $request->wallet_destination_id;
                $store->wallet_destination = json_encode($wallet_destination);
            }

            $store->amount = $request->amount;
            $store->note = $request->note;
            // $store->file = $request->file;
            // Sanitize file path: only save relative path
            $file = $request->file;
            if ($file && (strpos($file, 'http://') === 0 || strpos($file, 'https://') === 0)) {
                $pos = strpos($file, '/storage/');
                if ($pos !== false) {
                    $file = substr($file, $pos + strlen('/storage/'));
                }
            }
            $store->file = $file;
            $store->status = "waiting_approval";
            $store->kasir_id = $user->id;
            $store->kasir = json_encode($user);
            $store->coupon_service_recap_no = $request->coupon_service_recap_no;
            $store->employee_loan_outcome_id = $request->employee_loan_outcome_id;
            $store->part_warranty_claim_id = $request->part_warranty_claim_id ?? null;
            $store->nett_profit_id = $request->nett_profit_id ?? null;
            $store->save();
            if ($store) {

                $users = getUserByActions("approval");
                foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Wallet Transaction",
                            "message" => "There is new wallet transaction with number ".$store->no." that need your approval,Please check!",
                            "module_type" => "WT",
                            "module_id" => $store->id
                        ]);
                    }
                }

                return successResp("Wallet has been created", $store);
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
            if(is_numeric($id)){
                $query = WalletTransaction::find($id);
            } else {
                $query = WalletTransaction::where('no', '=', $id)->first();
            }

            if ($query) {
                return successResp("",$query);
            } else {
                return errorResp("Wallet not found",422);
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
            $validator = Validator::make($request->all(), [
                'type' => 'required|in:D,K,T',
                'date' => 'required|date',
                'wallet_id' => 'required|exists:wallets,id',
                'wallet_destination_id' => 'nullable',
                'amount' => 'required|numeric|min:0',
                'note' => 'nullable|string',
                'file' => 'nullable|string',
                'coupon_service_recap_no' => 'nullable|string|max:255',
                'employee_loan_outcome_id' => 'nullable|exists:outcomes,id',
                'nett_profit_id' => 'nullable|exists:nett_profits,id',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            if ($request->nett_profit_id) {
                $nettProfit = NettProfit::find($request->nett_profit_id);
                if (!$nettProfit) {
                    return errorResp("Nett profit not found", 422);
                }
                if ($nettProfit->remaining < $request->amount) {
                    return errorResp("Amount cannot be greater than remaining nett profit.", 422);
                }
            }

            // Custom validation for coupon_service_recap_no
            if ($request->coupon_service_recap_no) {
                $exists = WalletTransaction::where('coupon_service_recap_no', $request->coupon_service_recap_no)
                    ->where('id', '!=', $id)
                    ->whereNotIn('status', ['void', 'reject'])
                    ->exists();
                if ($exists) {
                    return errorResp("The coupon service recap no has already been taken.", 422);
                }
            }

            $user = Auth::user();

            $wallet = Wallet::find($request->wallet_id);
            if(!$wallet){
                return errorResp("Wallet not found",422);
            }

            $wallet_destination = [];
            if($request->type == 'T' && $request->wallet_destination_id){
                $wallet_destination = Wallet::find($request->wallet_destination_id);
                if(!$wallet_destination){
                    return errorResp("Transfer destination not found",422);
                }
            }

            if($request->type == 'K' || $request->type == 'T'){
                if($wallet->balance < $request->amount){
                    return errorResp("Saldo on wallet not enough",422);
                }
            }

            $store = WalletTransaction::find($id);
            if ($store) {
                $store->date = Carbon::parse($request->date)->format('Y-m-d');
                $store->type = $request->type;
                $store->wallet_id = $request->wallet_id;
                $store->wallet = json_encode($wallet);
                $store->wallet_destination_id = $request->wallet_destination_id;
                $store->wallet_destination = json_encode($wallet_destination);
                $store->amount = $request->amount;
                $store->note = $request->note;
                // $store->file = $request->file;
                // Sanitize file path: only save relative path
                $file = $request->file;
                if ($file && (strpos($file, 'http://') === 0 || strpos($file, 'https://') === 0)) {
                    $pos = strpos($file, '/storage/');
                    if ($pos !== false) {
                        $file = substr($file, $pos + strlen('/storage/'));
                    }
                }
                $store->file = $file;
                $store->status = "waiting_approval";
                $store->kasir_id = $user->id;
                $store->kasir = json_encode($user);
                $store->coupon_service_recap_no = $request->coupon_service_recap_no;
                $store->employee_loan_outcome_id = $request->employee_loan_outcome_id;
                $store->nett_profit_id = $request->nett_profit_id ?? null;
                $store->save();
                
                if ($store) {
                    return successResp("Wallet has been updated", $store);
                } else {
                    return errorResp("Error while saving wallet",422);
                }
            } else {
                return errorResp("Wallet not found",422);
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
            $data = WalletTransaction::find($id);
            if ($data) {
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Wallet not found",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function updateStatus(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'wallet_transaction_id' => "required|exists:wallet_transactions,id",
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $store = WalletTransaction::find($request->wallet_transaction_id);
            if(!$store){
                return errorResp("Transaction not found",404);
            }

            $wallet = Wallet::find($store->wallet_id);
            if(!$wallet){
                return errorResp("Wallet not found",422);
            }

            if($request->status == 'approve' && ($store->type == 'K' || $store->type == 'T')){
                if($wallet->balance < $store->amount){
                    return errorResp("Saldo on wallet not enough",422);
                }
            }

            $user = Auth::user();
            $store->status = $request->status;
            $store->kabeng_id = $user->id;
            $store->kabeng = json_encode($user);
            $store->save();
            
            if ($store->status == 'approve'){

                CashFlow::create([
                    'wallet_id' => $store->wallet_id,
                    'type' => $store->type == 'T' ? 'K' : $store->type,
                    'amount' => $store->amount,
                    'reference_module' => 'Wallet_Transaction',
                    'reference_number' => $store->no,
                    'created_by_id' => $store->kasir_id,
                ]);

                if($store->type == "T"){ // transfer
                    CashFlow::create([
                        'wallet_id' => $store->wallet_destination_id,
                        'type' => "D",
                        'amount' => $store->amount,
                        'reference_module' => 'Wallet_Transaction',
                        'reference_number' => $store->no,
                        'created_by_id' => $store->kasir_id,
                    ]);
                }

                if ($store->type == 'D' && $store->employee_loan_outcome_id) {
                    $outcome = \App\Models\Outcome::find($store->employee_loan_outcome_id);
                    if ($outcome && $outcome->outcome_purpose_id == 20) {
                        // Update total_payment
                        $outcome->total_payment += $store->amount;
                        // Update installment
                        if ($outcome->payment_per_installment > 0) {
                            $outcome->installment += floor($store->amount / $outcome->payment_per_installment);
                        }
                        $outcome->save();
                    }
                }
            }

            if ($store->status == 'void'){
                CashFlow::create([
                    'wallet_id' => $store->wallet_id,
                    'type' => $store->type == "T" ? "D" : ($store->type == "D" ? "K" : "D"),
                    'amount' => $store->amount,
                    'reference_module' => 'Void_Wallet_Transaction',
                    'reference_number' => $store->no,
                    'created_by_id' => $store->kasir_id,
                ]);

                if($store->type == "T"){ // transfer
                    CashFlow::create([
                        'wallet_id' => $store->wallet_destination_id,
                        'type' => "K",
                        'amount' => $store->amount,
                        'reference_module' => 'Void_Wallet_Transaction',
                        'reference_number' => $store->no,
                        'created_by_id' => $store->kasir_id,
                    ]);
                }

                // Tambahkan rollback loan repayment
                if ($store->type == 'D' && $store->employee_loan_outcome_id) {
                    $outcome = \App\Models\Outcome::find($store->employee_loan_outcome_id);
                    if ($outcome && $outcome->outcome_purpose_id == 20) {
                        // Kurangi total_payment
                        $outcome->total_payment -= $store->amount;
                        // Kurangi installment
                        if ($outcome->payment_per_installment > 0) {
                            $outcome->installment -= floor($store->amount / $outcome->payment_per_installment);
                            if ($outcome->installment < 0) $outcome->installment = 0;
                        }
                        if ($outcome->total_payment < 0) $outcome->total_payment = 0;
                        $outcome->save();
                    }
                }
            }

            if($store->status == 'approve' || $store->status == 'void' || $store->status == 'reject'){
                $message = "approved";
                if($store->status == 'void'){
                    $message = "voided";
                }
                if($store->status == 'reject'){
                    $message = "rejected";
                }
                pushNotif([
                    "branch_id" => $store->branch_id,
                    "user_id" => $store->kasir_id,
                    "title" => "Wallet Transaction Status",
                    "message" => "Wallet Transaction with number ".$store->no." has been ". $message,
                    "module_type" => "WT",
                    "module_id" => $store->id
                ]);
            }

            // Jika approve dan ada part_warranty_claim_id, update claim & kurangi stock
            if ($store->status == 'approve' && $store->part_warranty_claim_id) {
                $claim = \App\Models\PartWarrantyClaim::with('items')->find($store->part_warranty_claim_id);
                if ($claim && $claim->status != 'done') {
                    $claim->status = 'done';
                    $claim->save();
                    // Kurangi stock semua item
                    foreach ($claim->items as $item) {
                        \App\Models\Inventory::create([
                            'branch_id' => $claim->branch_id,
                            'part_id' => $item->part_id,
                            'type' => 'K',
                            'qty' => $item->qty,
                            'reference_number' => $claim->no,
                            'reference_module' => 'PWC',
                            'created_by_id' => $store->kasir_id,
                        ]);
                    }
                }
            }

            // Jika reject, hapus relasi part_warranty_claim_id
            if ($store->status == 'reject' && $store->part_warranty_claim_id) {
                $store->part_warranty_claim_id = null;
                $store->save();
            }

            // === TAKE PROFIT LOGIC ===
            if ($store->nett_profit_id) {
                $nettProfit = NettProfit::find($store->nett_profit_id);
                if ($nettProfit) {
                    if ($request->status == 'approve') {
                        $nettProfit->has_been_paid += $store->amount;
                        $nettProfit->remaining -= $store->amount;
                        if ($nettProfit->has_been_paid >= $nettProfit->amount) {
                            $nettProfit->status = 'Fully Distributed';
                            $nettProfit->has_been_paid = $nettProfit->amount;
                            $nettProfit->remaining = 0;
                        } elseif ($nettProfit->has_been_paid > 0) {
                            $nettProfit->status = 'Partially Distributed';
                        }
                        $nettProfit->save();
                    }
                    if ($request->status == 'void') {
                        $nettProfit->has_been_paid -= $store->amount;
                        $nettProfit->remaining += $store->amount;
                        if ($nettProfit->has_been_paid <= 0) {
                            $nettProfit->status = 'Not Distributed';
                            $nettProfit->has_been_paid = 0;
                        } elseif ($nettProfit->has_been_paid < $nettProfit->amount) {
                            $nettProfit->status = 'Partially Distributed';
                        }
                        $nettProfit->save();
                    }
                }
            }
            // === END TAKE PROFIT LOGIC ===

            return successResp("Berhasil menyimpan data", $store);

        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }
}
