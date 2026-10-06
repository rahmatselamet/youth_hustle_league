<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Wallet;
use App\Models\Outcome;
use App\Models\CashFlow;
use App\Models\PaymentMethod;
use App\Models\OutcomeFacture;
use App\Models\OutcomeFacturePayment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Auth;
use Carbon\Carbon;

class OutcomeFacturePaymentController extends Controller
{

    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = OutcomeFacturePayment::with([
                'outcomes',
                'outcomesFacture',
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
                'outcome_id' => 'required|exists:outcomes,id',
                'outcome_facture_id' => 'required|exists:outcome_factures,id',
                'payment_method_id' => 'required|exists:payment_methods,id',
                'wallet_id' =>'required|exists:wallets,id',
                'date' => 'required|date',
                'payment_amount' =>'required|numeric',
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

            // check payment amount validation
            if(Wallet::getCurrentSaldo($request->wallet_id) < $request->payment_amount){
                return errorResp("Not enough amount in wallet",422);
            }

            $outcome_facture = OutcomeFacture::find($request->outcome_facture_id);
            if(!$outcome_facture){
                return errorResp("Facture not found",422);
            }

            if($request->payment_amount > $outcome_facture->payment_remaining){
                return errorResp("Payment amount is bigger than payment remaining", 422);
            }

            $user = Auth::user();
            $OutcomeFacturePayment = new OutcomeFacturePayment;
            $OutcomeFacturePayment->branch_id = $user->branch_id;
            $OutcomeFacturePayment->no = date('ymdhis');
            $OutcomeFacturePayment->date = Carbon::parse($request->date)->format('Y-m-d');
            $OutcomeFacturePayment->outcome_id = $request->outcome_id;
            $OutcomeFacturePayment->outcome_facture_id = $request->outcome_facture_id;
            $OutcomeFacturePayment->payment_method_id = $request->payment_method_id;
            $OutcomeFacturePayment->payment_method_detail = json_encode($payment_method);
            $OutcomeFacturePayment->payment_detail = json_encode($request->payment_detail);
            $OutcomeFacturePayment->wallet_id = $request->wallet_id;
            $OutcomeFacturePayment->wallet_detail = json_encode($wallet);
            $OutcomeFacturePayment->payment_amount = $request->payment_amount;
            $OutcomeFacturePayment->receipt = $request->receipt;
            $OutcomeFacturePayment->kasir_id = $user->id;
            $OutcomeFacturePayment->kasir = json_encode($user);
            $OutcomeFacturePayment->note = isValidReq($request, 'note') ? $request->note : '' ;

            if( $OutcomeFacturePayment->save()){

                self::calculateTotalPayment($request->outcome_facture_id);
                //Insert to Cashflow
                CashFlow::create([
                    'wallet_id' => $OutcomeFacturePayment->wallet_id,
                    'type' => 'K',
                    'amount' => $OutcomeFacturePayment->payment_amount,
                    'reference_module' => 'OC_Payment',
                    'reference_number' => $outcome_facture->no,
                    'created_by_id' => auth()->user()->id,
                ]);

                return successResp("Berhasil menyimpan data", $OutcomeFacturePayment);

            }else{
                return errorResp("Gagal menyimpan data",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    //get By id
    public function show($id,Request $request){
        try {

            $query = OutcomeFacturePayment::with([
                'outcomes',
                'outcomesFacture',
            ])->find($id);

            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function delete($id){
        try {
            $data = OutcomeFacturePayment::find($id);
            if( $data){

                $OutcomeFacture = OutcomeFacture::findOrFail($data->outcome_facture_id);

                // void payment
                CashFlow::create([
                    'wallet_id' => $data->wallet_id,
                    'type' => 'D',
                    'amount' => $data->payment_amount,
                    'reference_module' => 'VOID_OC_Payment',
                    'reference_number' => $OutcomeFacture->no,
                    'created_by_id' => auth()->user()->id,
                ]);

                // delete payment
                $data->delete();

                self::calculateTotalPayment($data->outcome_facture_id);
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function calculateTotalPayment($outcome_facture_id){
        $outcome_facture = OutcomeFacture::find($outcome_facture_id);
        if($outcome_facture){
            if($outcome_facture->total_payment >= $outcome_facture->request_amount){
                $status = "paid";
            } else if($outcome_facture->total_payment > 0){
                $status = "partial_payment";
            } else {
                $status = 'waiting_payment';
            }
            $outcome_facture->status = $status;
            $outcome_facture->save();
            Outcome::where("id", $outcome_facture->outcome_id)->update(["status" => $status]);
        }
    }
}
