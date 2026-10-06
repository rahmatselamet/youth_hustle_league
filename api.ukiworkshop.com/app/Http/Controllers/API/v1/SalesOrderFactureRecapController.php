<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\SalesOrderFactureRecap;
use App\Models\SalesOrder;
use App\Models\PaymentMethod;
use App\Mail\SoRecapMail;
use Carbon\Carbon;
use Auth;
use PDF;
use Mail;

class SalesOrderFactureRecapController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = SalesOrderFactureRecap::with(['customer','items'])
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = SalesOrderFactureRecap::with(['customer','items']);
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
                'customer_id' => 'required',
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
            $SalesOrderFactureRecap = new SalesOrderFactureRecap;
            $SalesOrderFactureRecap->branch_id = $user->branch_id;
            $SalesOrderFactureRecap->no = date('ymdhis');
            $SalesOrderFactureRecap->customer_id = $request->customer_id;
            $SalesOrderFactureRecap->name = $request->name;
            $SalesOrderFactureRecap->address = $request->address;
            $SalesOrderFactureRecap->phone = $request->phone;
            $SalesOrderFactureRecap->pic_name = $request->pic_name;
            $SalesOrderFactureRecap->pic_phone = $request->pic_phone;
            $SalesOrderFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
            $SalesOrderFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
            $SalesOrderFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
            $SalesOrderFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
            $SalesOrderFactureRecap->payment_method_id = $request->payment_method_id;
            $SalesOrderFactureRecap->payment_method_detail = json_encode($payment_method);
            $SalesOrderFactureRecap->payment_detail = json_encode($request->payment_detail);
            $SalesOrderFactureRecap->total = $request->total;
            $SalesOrderFactureRecap->admin_id = $user->id;
            $SalesOrderFactureRecap->admin_detail = json_encode($user);
            $SalesOrderFactureRecap->status = "waiting_for_send";
            if( $SalesOrderFactureRecap->save() ){
                $SalesOrderFactureRecap->setItems($SalesOrderFactureRecap->id, $request->items);
                $SalesOrderFactureRecap = SalesOrderFactureRecap::with(['customer','items'])->find($SalesOrderFactureRecap->id);
                return successResp("Berhasil menyimpan data", ["sales_order_facture_recap" => $SalesOrderFactureRecap]);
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
                'date' => 'required',
                'expired_date' => 'required',
                'customer_id' => 'required',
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
            $SalesOrderFactureRecap = SalesOrderFactureRecap::find($id);
            if($SalesOrderFactureRecap){
                $SalesOrderFactureRecap->customer_id = $request->customer_id;
                $SalesOrderFactureRecap->name = $request->name;
                $SalesOrderFactureRecap->address = $request->address;
                $SalesOrderFactureRecap->phone = $request->phone;
                $SalesOrderFactureRecap->pic_name = $request->pic_name;
                $SalesOrderFactureRecap->pic_phone = $request->pic_phone;
                $SalesOrderFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
                $SalesOrderFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
                $SalesOrderFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
                $SalesOrderFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
                $SalesOrderFactureRecap->payment_method_id = $request->payment_method_id;
                $SalesOrderFactureRecap->payment_method_detail = json_encode($payment_method);
                $SalesOrderFactureRecap->payment_detail = json_encode($request->payment_detail);
                $SalesOrderFactureRecap->total = $request->total;
                $SalesOrderFactureRecap->admin_id = $user->id;
                $SalesOrderFactureRecap->admin_detail = json_encode($user);
                if( $SalesOrderFactureRecap->save() ){
                    $SalesOrderFactureRecap->setItems($SalesOrderFactureRecap->id, $request->items);
                    $SalesOrderFactureRecap = SalesOrderFactureRecap::with(['customer','items'])->find($SalesOrderFactureRecap->id);
                    return successResp("Berhasil menyimpan data", ["sales_order_facture_recap" => $SalesOrderFactureRecap]);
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
            $data = SalesOrderFactureRecap::find($id);
            if( $data){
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

    public function send($id, Request $request){
        try {
            $data = SalesOrderFactureRecap::with('customer')->find($id);
            if( $data){
                try {
                    Mail::to($data->customer->email)
                        ->cc([env('MAIL_CC')])
                        ->send(new SoRecapMail($data));
                    $data->status = 'sent';
                    $data->save();
                } catch (\Exception $e) {
                    return errorResp($e->getMessage(),500);
                }
                return successResp("Succesfully send data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function printRecap($id, Request $request)
    {
        $data['data'] = SalesOrderFactureRecap::with(['customer','items','branch'])->findOrFail($id);
        if(!$data['data']){
            abort('404');
        }
        return view('pdf.so_recap', $data);
        // $pdf = PDF::loadView('pdf.so_recap', $data);
        // return $pdf->stream('Sales Order Facture Recap '.$data['data']->no.'.pdf');
    }

    public function printReceipt($id, Request $request)
    {
        $data['data'] = SalesOrderFactureRecap::with(['customer','items','branch'])->findOrFail($id);
        if(!$data['data']){
            abort('404');
        }
        //return view('pdf.wo_recap', $data);
        $pdf = PDF::loadView('pdf.so_recap_receipt', $data);
        return $pdf->stream('Sales Order Facture Recap Receipt '.$data['data']->no.'.pdf');
    }
}
