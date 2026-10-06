<?php

namespace App\Http\Controllers\API\v1;

use App\Models\User;
use App\Models\Outcome;
use App\Models\OutcomeFacture;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Auth;

class OutcomeFactureController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = OutcomeFacture::with(['outcomes','outcomesFacturePayment','employee','supplier','vendor'])->order($request)->filter($request);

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
                'employee_id' => 'required|exists:users,id',
                'date' => 'required|date',
                'expired_at' => 'required|date',
                'request_amount' => 'required',
                'status' => 'required',
                'file' => 'nullable|string',
                'supplier_id' => 'required|numeric',
                'vendor_id' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $existing = \App\Models\OutcomeFacture::where('outcome_id', $request->outcome_id)
                ->whereNotIn('status', ['cancel'])
                ->first();
            if ($existing) {
                return errorResp("Outcome Facture for this Outcome already exists (No: {$existing->no}, Status: {$existing->status_display}).", 422);
            }

            $employee = User::findOrFail($request->employee_id);

            $user = Auth::user();

            $store = new OutcomeFacture;
            $store->no = date('ymdhis');
            $store->branch_id = $user->branch_id;
            $store->date = Carbon::parse($request->date)->format('Y-m-d');
            $store->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
            $store->outcome_id = $request->outcome_id;
            $store->employee_id = $request->employee_id;
            $store->employee_detail = json_encode($employee);
            $store->note = $request->note;
            $store->request_amount = $request->request_amount;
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
            $store->kasir_id = $user->id; 
            $store->kasir_detail = json_encode($user);
            $store->supplier_id = $request->has('supplier_id') ? $request->supplier_id : 0;
            $store->vendor_id = $request->has('vendor_id') ? $request->vendor_id : 0; 
            $store->status = $request->status;
            if( $store->save()){

                $outcome = Outcome::find($store->outcome_id);
                $outcome->status = 'waiting_payment';
                $outcome->save();

                return successResp("Berhasil menyimpan data", $store);

            }else{
                return errorResp("Gagal menyimpan data",422);
            }

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {

            if (is_numeric($id)) {
                // Jika $id adalah angka, gunakan where pada kolom 'id'
                $query = OutcomeFacture::with(['outcomes.outcomePurpose','employee','supplier','vendor'])
                            ->where('id', '=', $id)
                            ->first();
            } else {
                // Jika $id bukan angka, gunakan where pada kolom 'no'
                $query = OutcomeFacture::with(['outcomes.outcomePurpose','employee','supplier','vendor'])
                            ->where('no', '=', $id)
                            ->first();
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

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'outcome_id' => 'required|exists:outcomes,id',
                'employee_id' => 'required|exists:users,id',
                'date' => 'required|date',
                'expired_at' => 'required|date',
                'request_amount' => 'required',
                'status' => 'required',
                'file' => 'nullable|string',
                'supplier_id' => 'required|numeric',
                'vendor_id' => 'required|numeric',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $user = Auth::user();

            $employee = User::findOrFail($request->employee_id);
            $store = OutcomeFacture::find($id);
            if($store){
                $store->no = date('ymdhis');
                $store->branch_id = $user->branch_id;
                $store->date = Carbon::parse($request->date)->format('Y-m-d');
                $store->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
                $store->outcome_id = $request->outcome_id;
                $store->employee_id = $request->employee_id;
                $store->employee_detail = json_encode($employee);
                $store->note = $request->note;
                $store->request_amount = $request->request_amount;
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
                $store->kasir_id = $user->id; 
                $store->kasir_detail = json_encode($user);
                $store->status = $request->status;
                $store->supplier_id = $request->has('supplier_id') ? $request->supplier_id : 0;
                $store->vendor_id = $request->has('vendor_id') ? $request->vendor_id : 0; 

                if( $store->save()){
                    return successResp("Berhasil menyimpan data", $store);
                }else{
                    return errorResp("Gagal menyimpan data",422);
                }
            } else {
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }


    public function destroy($id)
    {
        try {
            $data = OutcomeFacture::find($id);
            if( $data){
                $outcome = Outcome::find($data->outcome_id);
                $outcome->status = 'waiting_facture';
                $outcome->save();

                $data->delete();

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function cancel($id, Request $request)
    {
        try {
            $data = OutcomeFacture::find($id);
            if( $data){
                $outcome = Outcome::find($data->outcome_id);
                $outcome->status = 'waiting_facture';
                $outcome->save();

                $data->status = "cancel";
                $data->cancel_reason = $request->has('cancel_reason') ? $request->cancel_reason : "-";
                $data->save();

                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }
}
