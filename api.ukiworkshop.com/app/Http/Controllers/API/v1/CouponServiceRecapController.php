<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\CouponServiceRecap;
use App\Models\WorkOrderFacture;
use App\Models\Users; // pengirim user
use App\Mail\CouponRecapMail;
use Carbon\Carbon;
use Auth;
use PDF;
use Mail;

class CouponServiceRecapController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = CouponServiceRecap::with(['items'])
                        ->order($request)
                        ->filter($request);

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);
            return successResp("",$result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = CouponServiceRecap::with(['items']);
            if (is_numeric($id)) {
                $query = $query->find($id);
            } else {
                $query = $query->where('no', $id)->first();
            }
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
                'name' => 'required',
                'pic_name' => 'required',
                'email' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'total' => 'required',
                'items' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }
            $user = Auth::user();
            $CouponServiceRecap = new CouponServiceRecap;
            $CouponServiceRecap->branch_id = $user->branch_id;
            $CouponServiceRecap->no = date('ymdhis');
            $CouponServiceRecap->name = $request->name;
            $CouponServiceRecap->pic_name = $request->pic_name;
            $CouponServiceRecap->email = $request->email;
            $CouponServiceRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
            $CouponServiceRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
            $CouponServiceRecap->date = Carbon::parse($request->date)->format('Y-m-d');
            $CouponServiceRecap->total = $request->total;
            $CouponServiceRecap->admin_id = $user->id;
            $CouponServiceRecap->admin_detail = json_encode($user);
            if( $CouponServiceRecap->save() ){
                $CouponServiceRecap->setItems($CouponServiceRecap->id, $request->items);
                $CouponServiceRecap = CouponServiceRecap::with(['items'])->find($CouponServiceRecap->id);
                return successResp("Berhasil menyimpan data", ["coupon_service_recap" => $CouponServiceRecap]);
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
                'name' => 'required',
                'pic_name' => 'required',
                'email' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'total' => 'required',
                'items' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $user = Auth::user();
            $CouponServiceRecap = CouponServiceRecap::find($id);
            if($CouponServiceRecap){
                $CouponServiceRecap->name = $request->name;
                $CouponServiceRecap->pic_name = $request->pic_name;
                $CouponServiceRecap->email = $request->email;
                $CouponServiceRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
                $CouponServiceRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
                $CouponServiceRecap->date = Carbon::parse($request->date)->format('Y-m-d');
                $CouponServiceRecap->total = $request->total;
                $CouponServiceRecap->admin_id = $user->id;
                $CouponServiceRecap->admin_detail = json_encode($user);
                if( $CouponServiceRecap->save() ){
                    $CouponServiceRecap->setItems($CouponServiceRecap->id, $request->items);
                    $CouponServiceRecap = CouponServiceRecap::with(['items'])->find($CouponServiceRecap->id);
                    return successResp("Berhasil menyimpan data", ["coupon_service_recap" => $CouponServiceRecap]);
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
            $data = CouponServiceRecap::find($id);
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
            $data = CouponServiceRecap::find($id);
            if( $data){
                try {
                    Mail::to($data->email)
                        ->cc([env('MAIL_CC')])
                        ->send(new CouponRecapMail($data));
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

    public function paid($id, Request $request){
        try {
            $data = CouponServiceRecap::find($id);
            if( $data){
                // Cek wallet transaction
                $walletTx = \App\Models\WalletTransaction::where('coupon_service_recap_no', $data->no)
                    ->where('status', 'approve')
                    ->first();
                if(!$walletTx){
                    return errorResp("Please create a Wallet Transaction first until status Approve.", 422);
                }
                $data->status = 'paid';
                $data->save();
                return successResp("Succesfully updated data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function claim($id, Request $request){
        try {
            $data = WorkOrderFacture::find($id);
            if( $data){
                $data->coupon_has_claim = 1;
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
        $data['data'] = CouponServiceRecap::with(['items','branch'])->findOrFail($id);
        if(!$data['data']){
            abort('404');
        }
        //return view('pdf.wo_recap', $data);
        $pdf = PDF::loadView('pdf.coupon_service_recap', $data);
        return $pdf->stream('Coupon Service Recap '.$data['data']->no.'.pdf');
    }

    public function printReceipt($id, Request $request)
    {
        $data['data'] = CouponServiceRecap::with(['items','branch'])->findOrFail($id);
        if(!$data['data']){
            abort('404');
        }
        //return view('pdf.wo_recap', $data);
        $pdf = PDF::loadView('pdf.coupon_service_recap_receipt', $data);
        return $pdf->stream('Coupon Service Recap Receipt '.$data['data']->no.'.pdf');
    }

    public function available(Request $request)
    {
        // Ambil recap yang status 'sent' dan BELUM dipakai di wallet_transactions dengan status 'waiting_approval' atau 'approve'
        $usedRecaps = \App\Models\WalletTransaction::whereNotNull('coupon_service_recap_no')
            ->whereIn('status', ['waiting_approval', 'approve'])
            ->pluck('coupon_service_recap_no')
            ->toArray();

        $recaps = \App\Models\CouponServiceRecap::where('status', 'sent')
            ->whereNotIn('no', $usedRecaps)
            ->get(['id', 'no', 'total']);

        return successResp('', $recaps);
    }
}
