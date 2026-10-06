<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderFacture;
use App\Models\PurchaseOrderFacturePayment;
use App\Models\PurchaseOrderReceive;
use App\Models\PaymentMethod;
use App\Models\Wallet;
use App\Models\CashFlow;
use Carbon\Carbon;
use Auth;

class PurchaseOrderFacturePaymentController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = PurchaseOrderFacturePayment::order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = PurchaseOrderFacturePayment::find($id);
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
                'purchase_order_id' => 'required',
                'purchase_order_facture_id' => 'required',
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

            $wallet = Wallet::find($request->wallet_id);
            if(!$wallet){
                return errorResp("wallet not found",422);
            }

            if(Wallet::getCurrentSaldo($request->wallet_id) < $request->payment_amount){
                return errorResp("Not enough amount in wallet",422);
            }


            // check payment amount validation
            $po_facture = PurchaseOrderFacture::find($request->purchase_order_facture_id);
            if(!$po_facture){
                return errorResp("Facture not found",422);
            }

            if($request->payment_amount > $po_facture->payment_remaining){
                return errorResp("Payment amount is bigger than payment remaining", 422);
            }

            $user = Auth::user();
            $PurchaseOrderFacturePayment = new PurchaseOrderFacturePayment;
            $PurchaseOrderFacturePayment->branch_id = $user->branch_id;
            $PurchaseOrderFacturePayment->no = date('ymdhis');
            $PurchaseOrderFacturePayment->date = Carbon::parse($request->date)->format('Y-m-d');
            $PurchaseOrderFacturePayment->purchase_order_id = $request->purchase_order_id;
            $PurchaseOrderFacturePayment->purchase_order_facture_id = $request->purchase_order_facture_id;
            $PurchaseOrderFacturePayment->payment_method_id = $request->payment_method_id;
            $PurchaseOrderFacturePayment->payment_method_detail = json_encode($payment_method);
            $PurchaseOrderFacturePayment->payment_detail = json_encode($request->payment_detail);
            $PurchaseOrderFacturePayment->wallet_id = $request->wallet_id;
            $PurchaseOrderFacturePayment->wallet_detail = json_encode($wallet);
            $PurchaseOrderFacturePayment->payment_amount = $request->payment_amount;
            $PurchaseOrderFacturePayment->receipt = $request->receipt;
            $PurchaseOrderFacturePayment->kasir_id = $user->id;
            $PurchaseOrderFacturePayment->kasir_detail = json_encode($user);
            $PurchaseOrderFacturePayment->note = isValidReq($request, 'note') ? $request->note : '' ;
            if( $PurchaseOrderFacturePayment->save() ){
                self::calculateTotalPayment($request->purchase_order_facture_id);
                //Insert to Cashflow
                $cashflow = CashFlow::create([
                    'wallet_id' => $wallet->id,
                    'type' => 'K',
                    'amount' => $PurchaseOrderFacturePayment->payment_amount,
                    'reference_module' => 'PO_Payment',
                    'reference_number' => $po_facture->no,
                    'created_by_id' => $user->id,
                ]);
                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function calculateTotalPayment($purchase_order_facture_id){
        $po_facture = PurchaseOrderFacture::find($purchase_order_facture_id);
        if($po_facture){
            if($po_facture->total_payment >= $po_facture->grand_total){
                $status_payment = "paid";
            } else if($po_facture->total_payment > 0){
                $status_payment = "partial_payment";
            } else {
                $status_payment = 'waiting_payment';
            }
            $po_facture->status = $status_payment;
            $po_facture->save();
            PurchaseOrderReceive::where("id", $po_facture->purchase_order_receive_id)->update(["status" => $status_payment]);
            self::setPoPaymentStatus($po_facture->purchase_order_id);
        }
    }

    public function setPoPaymentStatus($purchase_order_id){
        $po_receive = PurchaseOrderReceive::where("purchase_order_id", $purchase_order_id)->count();
        $po_receive_paid = PurchaseOrderReceive::where("purchase_order_id", $purchase_order_id)->where("status","paid")->count();
        
        $status_payment = 'waiting_payment';
        if($po_receive_paid > 0){
            $status_payment = 'partial_payment';
        }

        if($po_receive == $po_receive_paid){
            $status_payment = 'paid';
        }

        PurchaseOrder::where("id", $purchase_order_id)->update(["status_payment" => $status_payment]);
    }

    public function delete($id){
        try {
            $data = PurchaseOrderFacturePayment::find($id);
            if( $data){

                $PurchaseOrderFacture = PurchaseOrderFacture::findOrFail($data->purchase_order_facture_id);
                
                // void payment
                CashFlow::create([
                    'wallet_id' => $data->wallet_id,
                    'type' => 'D',
                    'amount' => $data->payment_amount,
                    'reference_module' => 'VOID_PO_Payment',
                    'reference_number' => $PurchaseOrderFacture->no,
                    'created_by_id' => auth()->user()->id,
                ]);
                
                // delete payment
                $data->delete();
                self::calculateTotalPayment($data->purchase_order_facture_id);

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
