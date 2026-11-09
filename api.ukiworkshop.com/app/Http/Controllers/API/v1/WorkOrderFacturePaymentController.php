<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\WorkOrder;
use App\Models\WorkOrderFacture;
use App\Models\WorkOrderFacturePayment;
use App\Models\PaymentMethod;
use App\Models\Wallet;
use App\Models\CashFlow;
use App\Models\Customer;
use App\Models\CustomerDeposit;
use Carbon\Carbon;
use Auth;
use PDF;

class WorkOrderFacturePaymentController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = WorkOrderFacturePayment::order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = WorkOrderFacturePayment::find($id);
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data not found",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'work_order_id' => 'required',
                'work_order_facture_id' => 'required',
                'payment_method_id' => 'required',
                'payment_amount' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $payment_method = PaymentMethod::find($request->payment_method_id);
            if(!$payment_method){
                return errorResp("Payment method not found",422);
            }
            
            $wallet = [];
            if($payment_method->code != '05' && $payment_method->code != '06'){ // bukan deposit dan point
                $wallet = Wallet::find($request->wallet_id);
                if(!$wallet){
                    return errorResp("wallet not found",422);
                }
            }

            $customer = Customer::where("id", $request->customer_id)->first();
            if(!$customer){
                return errorResp("Customer not found",404);
            }

            // check deposit
            if($payment_method->code == '05'){
                // Tambah validasi: harus ada customer_deposit_id
                if(!$request->customer_deposit_id){
                    return errorResp("Please select a deposit",422);
                }
                $deposit = CustomerDeposit::where('id', $request->customer_deposit_id)
                    ->where('customer_id', $customer->id)
                    ->where('status', 'approve')
                    ->first();
                if(!$deposit){
                    return errorResp("Deposit not found",422);
                }
                if($deposit->remaining_amount < $request->payment_amount){
                    return errorResp("Selected deposit is not enough",422);
                }
                // Update used_amount
                $deposit->used_amount += $request->payment_amount;
                if ($deposit->used_amount == 0) {
                    $deposit->used_status = 'unused';
                } else if ($deposit->used_amount > 0 && $deposit->used_amount < $deposit->amount) {
                    $deposit->used_status = 'partially used';
                } else if ($deposit->used_amount >= $deposit->amount) {
                    $deposit->used_status = 'completely used';
                }
                $deposit->save();
            }

            // check point
            if($payment_method->code == '06'){
                if($customer->point < $request->payment_amount){
                    return errorResp("Your point is not enough",422);
                }
            }

            // check payment amount validation
            $wo_facture = WorkOrderFacture::find($request->work_order_facture_id);
            if(!$wo_facture){
                return errorResp("Facture not found",422);
            }
            
            if($request->payment_amount > $wo_facture->payment_remaining){
                return errorResp("Payment amount is bigger than payment remaining", 422);
            }

            $user = Auth::user();
            $WorkOrderFacturePayment = new WorkOrderFacturePayment;
            $WorkOrderFacturePayment->branch_id = $user->branch_id;
            $WorkOrderFacturePayment->no = date('ymdhis');
            $WorkOrderFacturePayment->date = Carbon::parse($request->date)->format('Y-m-d');
            $WorkOrderFacturePayment->work_order_id = $request->work_order_id;
            $WorkOrderFacturePayment->work_order_facture_id = $request->work_order_facture_id;
            $WorkOrderFacturePayment->payment_method_id = $request->payment_method_id;
            $WorkOrderFacturePayment->payment_method_detail = json_encode($payment_method);
            $WorkOrderFacturePayment->payment_detail = json_encode($request->payment_detail);
            $WorkOrderFacturePayment->wallet_id = $request->wallet_id;
            $WorkOrderFacturePayment->wallet_detail = json_encode($wallet);
            $WorkOrderFacturePayment->payment_amount = $request->payment_amount;
            $WorkOrderFacturePayment->receipt = $request->receipt;
            $WorkOrderFacturePayment->kasir_id = $user->id;
            $WorkOrderFacturePayment->kasir_detail = json_encode($user);
            $WorkOrderFacturePayment->note = isValidReq($request, 'note') ? $request->note : '' ;
            $WorkOrderFacturePayment->customer_deposit_id = $payment_method->code == '05' ? $request->customer_deposit_id : null;
            if( $WorkOrderFacturePayment->save() ){
                self::calculateTotalPayment("payment", $request->work_order_facture_id, $customer);
                if($payment_method->code != '05' && $payment_method->code != '06'){
                    //Insert to Cashflow
                    $cashflow = CashFlow::create([
                        'wallet_id' => $wallet->id,
                        'type' => 'D',
                        'amount' => $WorkOrderFacturePayment->payment_amount,
                        'reference_module' => 'WO_Payment',
                        'reference_number' => $wo_facture->no,
                        'created_by_id' => $user->id,
                    ]);
                }

                if($payment_method->code == '05'){
                    $customer->used_deposit = $customer->used_deposit + $WorkOrderFacturePayment->payment_amount;
                    $customer->save(); 
                }

                if($payment_method->code == '06'){
                    $customer->point = $customer->point - $WorkOrderFacturePayment->payment_amount;
                    $customer->save(); 
                }

                if ($payment_method->code == '05' && isset($deposit) && $deposit->branch_id != $user->branch_id) {
                    $users = getUsersWithMenuCreate($deposit->branch_id, 44);
                    foreach ($users as $targetUser) {
                        $note = "{$deposit->no} used " . format_rupiah($request->payment_amount) . " at {$user->branch->name}.\n\nPlease make a wallet transaction immediately to {$user->branch->name}.";
                        $notenotif = "{$deposit->no} used at {$user->branch->name}.\nPlease check this out.";
                        \App\Models\PersonalTask::create([
                            'user_id' => $targetUser->id,
                            'branch_id' => $deposit->branch_id,
                            'title' => 'Customer Deposits Used at Other Branches',
                            'note' => $note,
                            'deadline' => now()->addDays(2),
                            'priority' => 'very',
                            'created_by' => $user->id,
                        ]);
                        pushNotif([
                            "branch_id" => $deposit->branch_id,
                            "user_id" => $targetUser->id,
                            "title" => "Customer Deposits Used at Other Branches",
                            "message" => $notenotif,
                            "module_type" => "PERSONAL_TASK",
                            "module_id" => 0
                        ]);
                    }
                }

                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function calculateTotalPayment($action, $work_order_facture_id, $customer){
        $wo_facture = WorkOrderFacture::find($work_order_facture_id);
        if($wo_facture){
            $facture_status = $wo_facture->status;
        
            if($wo_facture->total_payment >= $wo_facture->grand_total){
                $status_payment = "paid";
            } else if($wo_facture->total_payment > 0){
                $status_payment = "partial_payment";
            } else {
                $status_payment = 'waiting_payment';
            }
            $wo_facture->status = $status_payment;
            $wo_facture->save();
            WorkOrder::where("id", $wo_facture->work_order_id)->update(["status_payment" => $status_payment]);

            if($customer->is_member == 1){
                $point_percentage = getPersentagePoint($wo_facture->branch_id);
                if($point_percentage > 0){
                    if($status_payment == "paid"){
                        $customer->point = $customer->point + ($point_percentage * $wo_facture->grand_total);
                        $customer->save();
                    } else {
                        if($action == 'void' && $facture_status == 'paid'){
                            $customer->point = $customer->point - ($point_percentage * $wo_facture->grand_total);
                            $customer->save();   
                        }
                    }
                }
            }
        }
    }

    public function delete($id){
        try {
            $data = WorkOrderFacturePayment::find($id);
            if( $data){

                $WorkOrderFacture = WorkOrderFacture::findOrFail($data->work_order_facture_id);

                $customer = Customer::findOrFail($WorkOrderFacture->customer_id);

                // deposit
                if($data->payment_method_detail->code == '05'){
                    $customer->used_deposit = $customer->used_deposit - $data->payment_amount;
                    $customer->save(); 

                    // Update ke customer_deposits
                    if($data->customer_deposit_id){
                        $deposit = CustomerDeposit::find($data->customer_deposit_id);
                        if ($deposit) {
                            $deposit->used_amount -= $data->payment_amount;
                            if ($deposit->used_amount < 0) $deposit->used_amount = 0;
                            // Update used_status
                            if ($deposit->used_amount == 0) {
                                $deposit->used_status = 'unused';
                            } else if ($deposit->used_amount > 0 && $deposit->used_amount < $deposit->amount) {
                                $deposit->used_status = 'partially used';
                            } else if ($deposit->used_amount >= $deposit->amount) {
                                $deposit->used_status = 'completely used';
                            }
                            $deposit->save();
                        }
                    }
                }

                // point
                if($data->payment_method_detail->code == '06'){
                    $customer->point = $customer->point + $data->payment_amount;
                    $customer->save();
                }

                if($data->payment_method_detail->code != '05' && $data->payment_method_detail->code != '06'){
                    // void payment
                    CashFlow::create([
                        'wallet_id' => $data->wallet_id,
                        'type' => 'K',
                        'amount' => $data->payment_amount,
                        'reference_module' => 'VOID_WO_Payment',
                        'reference_number' => $WorkOrderFacture->no,
                        'created_by_id' => auth()->user()->id,
                    ]);
                }
                
                // delete payment
                $data->delete();
                self::calculateTotalPayment("void", $data->work_order_facture_id, $customer);

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function printReceipt($id)
    {
        $data['data'] = WorkOrderFacturePayment::with(['work_order_facture','work_order','branch'])->find($id);
        if(!$data['data']){
            abort('404');
        }
        return view('pdf.work_order_facture_payment', $data);
        // $pdf = PDF::loadView('pdf.work_order_facture_payment', $data);
        // return $pdf->stream('Work Order Receipt '.$data['data']->no.' .pdf');
    }
}
