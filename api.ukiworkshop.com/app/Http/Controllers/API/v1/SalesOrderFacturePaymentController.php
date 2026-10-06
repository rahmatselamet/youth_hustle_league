<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Wallet;
use App\Models\CashFlow;
use App\Models\Customer;
use App\Models\SalesOrder;
use App\Models\PaymentMethod;
use App\Models\SalesOrderFacture;
use App\Models\SalesOrderFacturePayment;
use App\Models\CustomerDeposit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Auth;
use Carbon\Carbon;
use PDF;

class SalesOrderFacturePaymentController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = SalesOrderFacturePayment::order($request)->filter($request);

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
                'sales_order_facture_id' => 'required|exists:sales_order_factures,id',
                'payment_method_id' => 'required|exists:payment_methods,id',
                'payment_detail' => 'nullable',
                'wallet_id' => 'nullable',
                'date' => 'required|date',
                'note' => 'nullable',
                'payment_amount' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $so_facture = SalesOrderFacture::find($request->sales_order_facture_id);
            if(!$so_facture){
                return errorResp("Facture not found",422);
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

            if($request->payment_amount > $so_facture->payment_remaining){
                return errorResp("Payment amount is bigger than payment remaining", 422);
            }

            $user = Auth::user();
            $SalesOrderFacturePayment = new SalesOrderFacturePayment;
            $SalesOrderFacturePayment->branch_id = $user->branch_id;
            $SalesOrderFacturePayment->no = date('ymdhis');
            $SalesOrderFacturePayment->date = Carbon::parse($request->date)->format('Y-m-d');
            $SalesOrderFacturePayment->sales_order_id = $request->sales_order_id;
            $SalesOrderFacturePayment->sales_order_facture_id = $request->sales_order_facture_id;
            $SalesOrderFacturePayment->payment_method_id = $request->payment_method_id;
            $SalesOrderFacturePayment->payment_method_detail = json_encode($payment_method);
            $SalesOrderFacturePayment->payment_detail = json_encode($request->payment_detail);
            $SalesOrderFacturePayment->wallet_id = $request->wallet_id;
            $SalesOrderFacturePayment->wallet_detail = json_encode($wallet);
            $SalesOrderFacturePayment->payment_amount = $request->payment_amount;
            $SalesOrderFacturePayment->receipt = $request->receipt;
            $SalesOrderFacturePayment->kasir_id = $user->id;
            $SalesOrderFacturePayment->kasir = json_encode($user);
            $SalesOrderFacturePayment->note = isValidReq($request, 'note') ? $request->note : '' ;
            $SalesOrderFacturePayment->customer_deposit_id = $payment_method->code == '05' ? $request->customer_deposit_id : null;
            if( $SalesOrderFacturePayment->save() ){
                self::calculateTotalPayment("payment", $request->sales_order_facture_id, $customer);

                if($payment_method->code != '05' && $payment_method->code != '06'){
                    //Insert to Cashflow
                    CashFlow::create([
                        'wallet_id' => $wallet->id,
                        'type' => 'D',
                        'amount' => $request->payment_amount,
                        'reference_module' => 'SO_Payment',
                        'reference_number' => $so_facture->no,
                        'created_by_id' => auth()->user()->id,
                    ]);
                }

                if($payment_method->code == '05'){
                    $customer->used_deposit = $customer->used_deposit + $SalesOrderFacturePayment->payment_amount;
                    $customer->save(); 
                }

                if($payment_method->code == '06'){
                    $customer->point = $customer->point - $SalesOrderFacturePayment->payment_amount;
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

    public function show($id,Request $request){
        try {

            $query = SalesOrderFacturePayment::where('id', '=', $id)->orWhere('no', '=', $id)->first();

            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }


    public function destroy($id){
        try {
            $data = SalesOrderFacturePayment::find($id);
            if( $data){

                $salesOrderFacture = SalesOrderFacture::findOrFail($data->sales_order_facture_id);

                $customer = Customer::findOrFail($salesOrderFacture->customer_id);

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
                        'reference_module' => 'VOID_SO_Payment',
                        'reference_number' => $salesOrderFacture->no,
                        'created_by_id' => auth()->user()->id,
                    ]);
                }
                
                // delete payment
                $data->delete();
                self::calculateTotalPayment("void", $data->sales_order_facture_id, $customer);

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    // public function calculateTotalPayment($action, $sales_order_facture_id, $customer){
    //     $so_facture = SalesOrderFacture::find($sales_order_facture_id);
    //     if($so_facture){
    //         $facture_status = $so_facture->status;
        
    //         if($so_facture->total_payment >= $so_facture->grand_total){
    //             $status = "paid";
    //         } else if($so_facture->total_payment > 0){
    //             $status = "partial_payment";
    //         } else {
    //             $status = 'waiting_payment';
    //         }
    //         $so_facture->status = $status;
    //         $so_facture->save();
    //         SalesOrder::where("id", $so_facture->sales_order_id)->update(["status" => $status]);

    //         if($customer->is_member == 1){
    //             $point_percentage = getPersentagePoint($so_facture->branch_id);
    //             if($point_percentage > 0){
    //                 if($status == "paid"){
    //                     $customer->point = $customer->point + ($point_percentage * $so_facture->grand_total);
    //                     $customer->save();
    //                 } else {
    //                     if($action == 'void' && $facture_status == 'paid'){
    //                         $customer->point = $customer->point - ($point_percentage * $so_facture->grand_total);
    //                         $customer->save();   
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // }

    public function calculateTotalPayment($action, $sales_order_facture_id, $customer){
        $so_facture = SalesOrderFacture::find($sales_order_facture_id);
        if($so_facture){
            $facture_status = $so_facture->status;

            $totalPayment = SalesOrderFacturePayment::where('sales_order_facture_id', $so_facture->id)
                ->sum('payment_amount');

            $hasPayment = SalesOrderFacturePayment::where('sales_order_facture_id', $so_facture->id)
                ->exists();

            // Update status facture
            // if($so_facture->total_payment >= $so_facture->grand_total){
            //     $status = "paid";
            // } else if($so_facture->total_payment > 0){
            //     $status = "partial_payment";
            // } else {
            //     $status = 'waiting_payment';
            // }

            if($hasPayment && $totalPayment >= $so_facture->grand_total){
                $status = "paid";
            } else if($totalPayment > 0){
                $status = "partial_payment";
            } else {
                $status = 'waiting_payment';
            }

            $so_facture->status = $status;
            $so_facture->save();

            // --- CEK STATUS SALES ORDER ---
            $salesOrder = SalesOrder::find($so_facture->sales_order_id);

            // 1. Cek apakah semua item/qty SO sudah difakturkan penuh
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

            // $allFactured = true;
            // foreach ($soItems as $item) {
            //     $facturedQty = $factureItems->where('part_id', $item->part_id)->sum('qty');
            //     if ($facturedQty < $item->qty) {
            //         $allFactured = false;
            //         break;
            //     }
            // }

            // 2. Cek apakah semua facture dari SO sudah paid
            $allFactures = \App\Models\SalesOrderFacture::where('sales_order_id', $salesOrder->id)
                ->where('status', '!=', 'cancel')
                ->get();
            $allFacturesPaid = $allFactures->count() > 0 && $allFactures->every(function($f) {
                return $f->status == 'paid';
            });

            // 3. Tentukan status SO
            // if ($allFactured && $allFacturesPaid) {
            //     $salesOrder->status = 'paid';
            // } else if ($allFactured) {
            if ($allFacturedOrReturned && $allFacturesPaid) {
                $salesOrder->status = 'paid';
            } else if ($allFacturedOrReturned) {
                // Semua item sudah difakturkan, tapi ada facture belum paid
                // (misal: masih partial_payment/waiting_payment)
                $anyPartial = $allFactures->contains(function($f) {
                    return $f->status == 'partial_payment';
                });
                $salesOrder->status = $anyPartial ? 'partial_payment' : 'waiting_payment';
            } else {
                // Masih ada item/qty yang belum difakturkan
                $salesOrder->status = 'waiting_facture';
            }
            $salesOrder->save();

            // --- POINT MEMBER ---
            if($customer->is_member == 1){
                $point_percentage = getPersentagePoint($so_facture->branch_id);
                if($point_percentage > 0){
                    if($status == "paid"){
                        $customer->point = $customer->point + ($point_percentage * $so_facture->grand_total);
                        $customer->save();
                    } else {
                        if($action == 'void' && $facture_status == 'paid'){
                            $customer->point = $customer->point - ($point_percentage * $so_facture->grand_total);
                            $customer->save();   
                        }
                    }
                }
            }
        }
    }

    public function printReceipt($id)
    {
        $data['data'] = SalesOrderFacturePayment::with(['salesOrderFacture','paymentMethod','salesOrder','branch'])->find($id);
        if(!$data['data']){
            abort('404');
        }
        //return view('pdf.sales_order_facture_payment', $data);
        $pdf = PDF::loadView('pdf.sales_order_facture_payment', $data);
        return $pdf->stream('Sales Order Facture Payment Receipt '.$data['data']->no.' .pdf');
    }
}
