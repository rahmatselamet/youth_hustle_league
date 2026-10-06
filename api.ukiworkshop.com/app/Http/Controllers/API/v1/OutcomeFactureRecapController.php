<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\OutcomeFactureRecap;
use App\Models\OutcomeFacture;
use App\Models\PaymentMethod;
use Carbon\Carbon;
use Auth;
use PDF;

class OutcomeFactureRecapController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = OutcomeFactureRecap::with(['supplier','items'])
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = OutcomeFactureRecap::with(['supplier','items']);
            $query = $query->find($id);
            if($query){
                return successResp("",$query);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function store(Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'expired_date' => 'required',
                'supplier_id' => 'required',
                'name' => 'required',
                'address' => 'required',
                'phone' => 'required',
                'pic_name' => 'required',
                'pic_phone' => 'required',
                'payment_method_id' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'total' => 'required',
                'items' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $payment_method = PaymentMethod::find($request->payment_method_id);
            if(!$payment_method){
                return errorResp("Payment method not found",422);
            }
            $user = Auth::user();
            $OutcomeFactureRecap = new OutcomeFactureRecap;
            $OutcomeFactureRecap->branch_id = $user->branch_id;
            $OutcomeFactureRecap->no = date('ymdhis');
            $OutcomeFactureRecap->supplier_id = $request->supplier_id;
            $OutcomeFactureRecap->name = $request->name;
            $OutcomeFactureRecap->address = $request->address;
            $OutcomeFactureRecap->phone = $request->phone;
            $OutcomeFactureRecap->pic_name = $request->pic_name;
            $OutcomeFactureRecap->pic_phone = $request->pic_phone;
            $OutcomeFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
            $OutcomeFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
            $OutcomeFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
            $OutcomeFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
            $OutcomeFactureRecap->payment_method_id = $request->payment_method_id;
            $OutcomeFactureRecap->payment_method_detail = json_encode($payment_method);
            $OutcomeFactureRecap->payment_detail = json_encode($request->payment_detail);
            $OutcomeFactureRecap->total = $request->total;
            $OutcomeFactureRecap->admin_id = $user->id;
            $OutcomeFactureRecap->admin_detail = json_encode($user);
            $OutcomeFactureRecap->status = "waiting_for_send";
            if( $OutcomeFactureRecap->save() ){
                $OutcomeFactureRecap->setItems($OutcomeFactureRecap->id, $request->items);
                $OutcomeFactureRecap = OutcomeFactureRecap::with(['supplier','items'])->find($OutcomeFactureRecap->id);
                return successResp("Berhasil menyimpan data", ["outcome_facture_recap" => $OutcomeFactureRecap]);
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function update($id,Request $request){
        try {

            $validator = Validator::make($request->all(), [
                'date' => 'required',
                'expired_date' => 'required',
                'supplier_id' => 'required',
                'name' => 'required',
                'address' => 'required',
                'phone' => 'required',
                'pic_name' => 'required',
                'pic_phone' => 'required',
                'payment_method_id' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'total' => 'required',
                'items' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $payment_method = PaymentMethod::find($request->payment_method_id);
            if(!$payment_method){
                return errorResp("Payment method not found",422);
            }

            $user = Auth::user();
            $OutcomeFactureRecap = OutcomeFactureRecap::find($id);
            if($OutcomeFactureRecap){
                $OutcomeFactureRecap->supplier_id = $request->supplier_id;
                $OutcomeFactureRecap->name = $request->name;
                $OutcomeFactureRecap->address = $request->address;
                $OutcomeFactureRecap->phone = $request->phone;
                $OutcomeFactureRecap->pic_name = $request->pic_name;
                $OutcomeFactureRecap->pic_phone = $request->pic_phone;
                $OutcomeFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
                $OutcomeFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
                $OutcomeFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
                $OutcomeFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
                $OutcomeFactureRecap->payment_method_id = $request->payment_method_id;
                $OutcomeFactureRecap->payment_method_detail = json_encode($payment_method);
                $OutcomeFactureRecap->payment_detail = json_encode($request->payment_detail);
                $OutcomeFactureRecap->total = $request->total;
                $OutcomeFactureRecap->admin_id = $user->id;
                $OutcomeFactureRecap->admin_detail = json_encode($user);
                if( $OutcomeFactureRecap->save() ){
                    $OutcomeFactureRecap->setItems($OutcomeFactureRecap->id, $request->items);
                    $OutcomeFactureRecap = OutcomeFactureRecap::with(['supplier','items'])->find($OutcomeFactureRecap->id);
                    return successResp("Berhasil menyimpan data", ["outcome_facture_recap" => $OutcomeFactureRecap]);
                }else{
                    return errorResp("Gagal menyimpan data",422);
                }
            }else{
                return errorResp("Data tidak ditemukan",422);
            }

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function delete($id){
        try {
            $data = OutcomeFactureRecap::find($id);
            if( $data){
                $data->delete();
                $data->items()->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function send($id, Request $request){
        try {
            $data = OutcomeFactureRecap::find($id);
            if( $data){
                $data->status = 'sent';
                $data->save();
                return successResp("Succesfully send data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function printRecap($id, Request $request)
    {
        $data['data'] = OutcomeFactureRecap::with(['supplier','items','branch'])->find($id);
        if(!$data['data']){
            abort('404');
        }
        $pdf = PDF::loadView('pdf.outcome_facture_recap', $data);
        return $pdf->stream('Outcome Facture Recap '.$data['data']->no.'.pdf');
    }
}