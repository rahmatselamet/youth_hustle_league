<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PurchaseOrderFactureRecap;
use App\Models\PurchaseOrder;
use App\Models\PaymentMethod;
use Carbon\Carbon;
use Auth;
use PDF;

class PurchaseOrderFactureRecapController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = PurchaseOrderFactureRecap::with(['supplier','items'])
                        ->order($request)
                        ->filter($request);

            return successResp("",$query->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = PurchaseOrderFactureRecap::with(['supplier','items.purchase_order_facture.items.part']);
            $query = $query->find($id);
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
            $PurchaseOrderFactureRecap = new PurchaseOrderFactureRecap;
            $PurchaseOrderFactureRecap->branch_id = $user->branch_id;
            $PurchaseOrderFactureRecap->no = date('ymdhis');
            $PurchaseOrderFactureRecap->supplier_id = $request->supplier_id;
            $PurchaseOrderFactureRecap->name = $request->name;
            $PurchaseOrderFactureRecap->address = $request->address;
            $PurchaseOrderFactureRecap->phone = $request->phone;
            $PurchaseOrderFactureRecap->pic_name = $request->pic_name;
            $PurchaseOrderFactureRecap->pic_phone = $request->pic_phone;
            $PurchaseOrderFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
            $PurchaseOrderFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
            $PurchaseOrderFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
            $PurchaseOrderFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
            $PurchaseOrderFactureRecap->payment_method_id = $request->payment_method_id;
            $PurchaseOrderFactureRecap->payment_method_detail = json_encode($payment_method);
            $PurchaseOrderFactureRecap->payment_detail = json_encode($request->payment_detail);
            $PurchaseOrderFactureRecap->total = $request->total;
            $PurchaseOrderFactureRecap->admin_id = $user->id;
            $PurchaseOrderFactureRecap->admin_detail = json_encode($user);
            $PurchaseOrderFactureRecap->status = "waiting_for_send";
            if( $PurchaseOrderFactureRecap->save() ){
                $PurchaseOrderFactureRecap->setItems($PurchaseOrderFactureRecap->id, $request->items);
                $PurchaseOrderFactureRecap = PurchaseOrderFactureRecap::with(['supplier','items'])->find($PurchaseOrderFactureRecap->id);
                return successResp("Berhasil menyimpan data", ["purchase_order_facture_recap" => $PurchaseOrderFactureRecap]);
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
            $PurchaseOrderFactureRecap = PurchaseOrderFactureRecap::find($id);
            if($PurchaseOrderFactureRecap){
                $PurchaseOrderFactureRecap->supplier_id = $request->supplier_id;
                $PurchaseOrderFactureRecap->name = $request->name;
                $PurchaseOrderFactureRecap->address = $request->address;
                $PurchaseOrderFactureRecap->phone = $request->phone;
                $PurchaseOrderFactureRecap->pic_name = $request->pic_name;
                $PurchaseOrderFactureRecap->pic_phone = $request->pic_phone;
                $PurchaseOrderFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
                $PurchaseOrderFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
                $PurchaseOrderFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
                $PurchaseOrderFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
                $PurchaseOrderFactureRecap->payment_method_id = $request->payment_method_id;
                $PurchaseOrderFactureRecap->payment_method_detail = json_encode($payment_method);
                $PurchaseOrderFactureRecap->payment_detail = json_encode($request->payment_detail);
                $PurchaseOrderFactureRecap->total = $request->total;
                $PurchaseOrderFactureRecap->admin_id = $user->id;
                $PurchaseOrderFactureRecap->admin_detail = json_encode($user);
                if( $PurchaseOrderFactureRecap->save() ){
                    $PurchaseOrderFactureRecap->setItems($PurchaseOrderFactureRecap->id, $request->items);
                    $PurchaseOrderFactureRecap = PurchaseOrderFactureRecap::with(['supplier','items'])->find($PurchaseOrderFactureRecap->id);
                    return successResp("Berhasil menyimpan data", ["purchase_order_facture_recap" => $PurchaseOrderFactureRecap]);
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
            $data = PurchaseOrderFactureRecap::find($id);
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
            $data = PurchaseOrderFactureRecap::find($id);
            if( $data){
                $data->status = 'sent';
                $data->save();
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
        $data['data'] = PurchaseOrderFactureRecap::with(['supplier','items','branch'])->find($id);
        if(!$data['data']){
            abort('404');
        }
        //return view('pdf.wo_recap', $data);
        $pdf = PDF::loadView('pdf.po_recap', $data);
        return $pdf->stream('Purchase Order Facture Recap '.$data['data']->no.'.pdf');
    }
}
