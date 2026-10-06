<?php

namespace App\Http\Controllers\API\v1;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Outcome;
use App\Models\CashFlow;
use App\Models\PaymentMethod;
use App\Models\OutcomePurpose;
use App\Models\OutcomePayslip;
use App\Models\Payslip;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Auth;
use PDF;
use Illuminate\Support\Facades\DB;



class OutcomeController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = Outcome::with(['outcomePurpose'])
                        ->order($request)
                        ->filter($request);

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
                'employee_id' => 'nullable|exists:users,id',
                'note' => 'required',
                'request_amount' => 'required',
                'outcome_purpose_id' => 'nullable|exists:outcome_purposes,id',
                'wo_number' => 'nullable',
                'po_number' => 'nullable',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            // Cek jika outcome_purpose_id adalah 12 (Reimbursement), maka WO Number wajib ada
            if (in_array($request->outcome_purpose_id, [11, 12, 13]) && empty($request->wo_number)) {
                return errorResp("WO Number is required", 422);
            }

            // cek jika outcome_purpose_id adalah 12 atau 13 (Reimbursement atau OPL), cek status wo dan division_id pada services
            if (in_array($request->outcome_purpose_id, [12, 13]) && !empty($request->wo_number)) {
                $wo = \DB::table('work_orders')->where('no', $request->wo_number)->first();
                if (!$wo) {
                    return errorResp("WO Number does not exist in the database", 422);
                }
                // Validasi status
                $allowedStatus = ['on_progress', 'checking_karu', 'checking_sa'];
                if (!in_array($wo->status, $allowedStatus)) {
                    return errorResp("Work order status must be on progress, checking by foreman, or checking by SA.", 422);
                }
                // Validasi division_id 201 pada services
                $services = \DB::table('work_order_services')->where('work_order_id', $wo->id)->get();
                $hasOPLService = false;
                foreach ($services as $service) {
                    $detail = $service->service_detail;
                    if (is_string($detail)) {
                        $detail = json_decode($detail, true);
                    }
                    if ($detail && isset($detail['division_id']) && $detail['division_id'] == 201) {
                        $hasOPLService = true;
                        break;
                    }
                }
                if (!$hasOPLService) {
                    return errorResp("There are no services related to OPL / Reimbursement.", 422);
                }
            }

            // Jika ada WO Number, cek apakah ada di database
            if (in_array($request->outcome_purpose_id, [11, 12, 13]) && !empty($request->wo_number)) {
                $wo = DB::table('work_orders')->where('no', $request->wo_number)->first();
                if (!$wo) {
                    return errorResp("WO Number does not exist in the database", 422);
                }
                // Validasi khusus untuk outcome purpose 011: WO harus tipe Stooring
                if ($request->outcome_purpose_id == 11 && $wo->type !== 'Stooring') {
                    return errorResp("WO Number must be a STOORING type.", 422);
                }
                // Cek duplikasi WO Number di outcomes
                $alreadyUsed = DB::table('outcomes')
                    ->where('wo_number', $request->wo_number)
                    ->where('outcome_purpose_id', 11)
                    ->whereNotIn('status', ['reject', 'cancel'])
                    ->exists();
                if ($alreadyUsed) {
                    return errorResp("This WO Number has been used before.", 422);
                }
                if ($request->outcome_purpose_id == 11 && $wo->type === 'Stooring') {
                    // Validasi status dan status_payment
                    if (
                        strtolower($wo->status) !== 'close' ||
                        strtolower($wo->status_payment) === 'waiting_facture'
                    ) {
                        return errorResp("Create this outcome when the Work Order is in 'Waiting Payment' status.", 422);
                    }
                }
            }

            // Validasi jika outcome_purpose_id adalah 12 dan ada has_part
            if (
                in_array($request->outcome_purpose_id, [12, 13]) &&
                $request->has_part &&
                empty($request->po_number)
            ) {
                return errorResp("PO Number is required because parts are involved", 422);
            }

            // Validasi keberadaan PO Number di database hanya jika diisi
            if (in_array($request->outcome_purpose_id, [12, 13]) && $request->has_part) {
                if (empty($request->po_number)) {
                    return errorResp("PO Number is required", 422);
                }
            
                $poExists = DB::table('purchase_orders')->where('no', $request->po_number)->exists();
                if (!$poExists) {
                    return errorResp("PO Number does not exist in the database", 422);
                }
            }

            $user = Auth::user();
            $employee = User::find($request->employee_id);

            // Validasi khusus untuk Employee Loan (outcome_purpose_id = 20)
            if ($request->outcome_purpose_id == 20 && $request->employee_id) {
                $existingLoan = Outcome::where('employee_id', $request->employee_id)
                    ->where('outcome_purpose_id', 20)
                    ->whereColumn('tenor', '!=', 'installment') // berarti masih ada cicilan
                    ->whereNotIn('status', ['cancel', 'reject']) // status selain cancel atau reject
                    ->exists();

                $employeeName = optional(User::find($request->employee_id))->name ?? 'Employee';
                if ($existingLoan) {
                    return errorResp("Sorry $employeeName, you still have outstanding installments.", 422);
                }
            }

            $store = new Outcome;
            $store->no = date('ymdhis');
            $store->date = Carbon::parse($request->date)->format('Y-m-d');
            $store->employee_id = $request->employee_id;
            $store->employee_detail = json_encode($employee);
            $store->note = $request->note;
            $store->request_amount = $request->request_amount;
            $store->overtime_fee = $request->overtime_fee;
            $store->outcome_purpose_id = $request->outcome_purpose_id;
            $store->wo_number = $request->wo_number;
            $store->po_number = $request->has_part ? $request->po_number : null;
            $store->status = $request->status;
            $store->kasir_id = $user->id;
            $store->kasir_detail = json_encode($user);
            $store->branch_id = $user->branch_id;
            $store->tenor = $request->tenor;
            if($store->tenor > 0){
                $store->payment_per_installment = $store->request_amount / $store->tenor;
            }

            if( $store->save()){

                // Simpan payslips jika ada
                if ($request->has('payslips') && is_array($request->payslips)) {
                    foreach ($request->payslips as $p) {
                        // Ambil data payslip dari DB untuk validasi & data pasti
                        $payslip = Payslip::with('items')->find($p['id']);
                        if ($payslip) {
                            // Hitung take_home_pay dikurangi Monthly Bonus
                            $bonus = 0;
                            if ($payslip->items) {
                                $bonusItem = $payslip->items->firstWhere('name', 'Monthly Bonus');
                                if ($bonusItem) $bonus = (float) $bonusItem->amount;
                            }
                            if ($store->outcome_purpose_id == 7) {
                                $take_home_pay = $bonus;
                            } else {
                                $take_home_pay = (float) $payslip->take_home_pay - $bonus;
                            }

                            OutcomePayslip::create([
                                'outcome_id'    => $store->id,
                                'outcome_purpose_id' => $store->outcome_purpose_id,
                                'payslip_id'    => $payslip->id,
                                'employee_id'   => $payslip->employee_id,
                                'generate_at'   => $payslip->created_at,
                                'start_date'    => $payslip->start_date,
                                'end_date'      => $payslip->end_date,
                                'take_home_pay' => $take_home_pay,
                                'branch_id'     => $payslip->branch_id,
                            ]);
                        }
                    }
                }

                $users = getUserByActions("approval");
                foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Outcome",
                            "message" => "There is new outcome with number ".$store->no." that need your approval,Please check!",
                            "module_type" => "OC",
                            "module_id" => $store->id
                        ]);
                    }
                }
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
                $query = Outcome::where('id', '=', $id)
                                ->with(['outcomePurpose', 'payslips.payslip.items', 'payslips.employee', 'loanRepayments'])
                                ->first();
            } else {
                // Jika $id bukan angka, gunakan where pada kolom 'no'
                $query = Outcome::where('no', '=', $id)
                                ->with(['outcomePurpose', 'payslips.payslip.items', 'payslips.employee', 'loanRepayments'])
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
                'employee_id' => 'nullable|exists:users,id',
                'note' => 'required',
                'request_amount' => 'required',
                'outcome_purpose_id' => 'nullable|exists:outcome_purposes,id',
                'wo_number' => 'nullable',
                'po_number' => 'nullable',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            // Validasi khusus untuk employee loan (outcome_purpose_id == 20)
            if ($request->outcome_purpose_id == 20 && $request->employee_id) {
                $existingLoan = Outcome::where('employee_id', $request->employee_id)
                    ->where('outcome_purpose_id', 20)
                    ->whereColumn('tenor', '!=', 'installment') // masih punya cicilan
                    ->where('id', '!=', $id) // abaikan data yang sedang diupdate
                    ->whereNotIn('status', ['cancel', 'reject']) //status selain cancel atau reject
                    ->exists();

                $employeeName = optional(User::find($request->employee_id))->name ?? 'Employee';
                if ($existingLoan) {
                    return errorResp("Sorry $employeeName, you still have outstanding installments.", 422);
                }
            }

            // Cek jika outcome_purpose_id adalah 12 (Reimbursement), maka WO Number wajib ada
            if (in_array($request->outcome_purpose_id, [11, 12, 13]) && empty($request->wo_number)) {
                return errorResp("WO Number is required", 422);
            }

            // cek jika outcome_purpose_id adalah 12 atau 13 (Reimbursement atau OPL), cek status wo dan division_id pada services
            if (in_array($request->outcome_purpose_id, [12, 13]) && !empty($request->wo_number)) {
                $wo = \DB::table('work_orders')->where('no', $request->wo_number)->first();
                if (!$wo) {
                    return errorResp("WO Number does not exist in the database", 422);
                }
                // Validasi status
                $allowedStatus = ['on_progress', 'checking_karu', 'checking_sa'];
                if (!in_array($wo->status, $allowedStatus)) {
                    return errorResp("Work order status must be on progress, checking by foreman, or checking by SA.", 422);
                }
                // Validasi division_id 201 pada services
                $services = \DB::table('work_order_services')->where('work_order_id', $wo->id)->get();
                $hasOPLService = false;
                foreach ($services as $service) {
                    $detail = $service->service_detail;
                    if (is_string($detail)) {
                        $detail = json_decode($detail, true);
                    }
                    if ($detail && isset($detail['division_id']) && $detail['division_id'] == 201) {
                        $hasOPLService = true;
                        break;
                    }
                }
                if (!$hasOPLService) {
                    return errorResp("There are no services related to OPL / Reimbursement.", 422);
                }
            }

            // Jika ada WO Number, cek apakah ada di database
            if (in_array($request->outcome_purpose_id, [11, 12, 13]) && !empty($request->wo_number)) {
                $wo = DB::table('work_orders')->where('no', $request->wo_number)->first();
                if (!$wo) {
                    return errorResp("WO Number does not exist in the database", 422);
                }
                // Validasi khusus untuk outcome purpose 011: WO harus tipe Stooring
                if ($request->outcome_purpose_id == 11 && $wo->type !== 'Stooring') {
                    return errorResp("WO Number must be a STOORING type.", 422);
                }
                // Cek duplikasi WO Number di outcomes
                $alreadyUsed = DB::table('outcomes')
                    ->where('wo_number', $request->wo_number)
                    ->where('outcome_purpose_id', 11)
                    ->whereNotIn('status', ['reject', 'cancel'])
                    ->exists();
                if ($alreadyUsed) {
                    return errorResp("This WO Number has been used before.", 422);
                }
                if ($request->outcome_purpose_id == 11 && $wo->type === 'Stooring') {
                    // Validasi status dan status_payment
                    if (
                        strtolower($wo->status) !== 'close' ||
                        strtolower($wo->status_payment) === 'waiting_facture'
                    ) {
                        return errorResp("Create this outcome when the Work Order is in 'Waiting Payment' status.", 422);
                    }
                }
            }

            // Validasi jika outcome_purpose_id adalah 12 dan ada has_part
            if (
                in_array($request->outcome_purpose_id, [12, 13]) &&
                $request->has_part &&
                empty($request->po_number)
            ) {
                return errorResp("PO Number is required because parts are involved", 422);
            }

            // Validasi keberadaan PO Number di database hanya jika diisi
            if (in_array($request->outcome_purpose_id, [12, 13]) && $request->has_part) {
                if (empty($request->po_number)) {
                    return errorResp("PO Number is required", 422);
                }
            
                $poExists = DB::table('purchase_orders')->where('no', $request->po_number)->exists();
                if (!$poExists) {
                    return errorResp("PO Number does not exist in the database", 422);
                }
            }

            $employee = User::find($request->employee_id);
            
            $user = Auth::user();
            $store = Outcome::find($id);
            if($store){
                $store->employee_id = $request->employee_id;
                $store->employee_detail = json_encode($employee);
                $store->note = $request->note;
                $store->request_amount = $request->request_amount;
                $store->overtime_fee = $request->overtime_fee;
                $store->outcome_purpose_id = $request->outcome_purpose_id;
                $store->status = $request->status;
                $store->wo_number = $request->wo_number;
                $store->po_number = $request->has_part ? $request->po_number : null;
                $store->kasir_id = $user->id;
                $store->kasir_detail = json_encode($user);
                $store->branch_id = $user->branch_id;
                $store->tenor = $request->tenor;

                if($store->tenor > 0){
                    $store->payment_per_installment = $store->request_amount / $store->tenor;
                }
                
                if( $store->save()){
                    // Hapus payslip lama
                    OutcomePayslip::where('outcome_id', $store->id)->delete();

                    // Simpan payslips baru jika ada
                    if ($request->has('payslips') && is_array($request->payslips)) {
                        foreach ($request->payslips as $p) {
                            $payslip = Payslip::with('items')->find($p['id']);
                            if ($payslip) {
                                $bonus = 0;
                                if ($payslip->items) {
                                    $bonusItem = $payslip->items->firstWhere('name', 'Monthly Bonus');
                                    if ($bonusItem) $bonus = (float) $bonusItem->amount;
                                }

                                if ($store->outcome_purpose_id == 7) {
                                    $take_home_pay = $bonus;
                                } else {
                                    $take_home_pay = (float) $payslip->take_home_pay - $bonus;
                                }

                                OutcomePayslip::create([
                                    'outcome_id'    => $store->id,
                                    'outcome_purpose_id' => $store->outcome_purpose_id,
                                    'payslip_id'    => $payslip->id,
                                    'employee_id'   => $payslip->employee_id,
                                    'generate_at'   => $payslip->created_at,
                                    'start_date'    => $payslip->start_date,
                                    'end_date'      => $payslip->end_date,
                                    'take_home_pay' => $take_home_pay,
                                    'branch_id'     => $payslip->branch_id,
                                ]);
                            }
                        }
                    }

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
            $data = Outcome::find($id);
            if( $data){
                // Hapus semua outcome_payslips terkait outcome ini
                \App\Models\OutcomePayslip::where('outcome_id', $id)->delete();
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function purposeOutcomes(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = OutcomePurpose::all();
            return successResp("",$query);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function updateStatus(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'outcome_id' => "required|exists:outcomes,id",
                'status' => 'required|in:waiting_facture,reject,cancel',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $store = Outcome::findOrFail($request->outcome_id);
            $store->status = $request->status;
            if($request->has('cancel_reason')){
                $store->cancel_reason = $request->cancel_reason;
            }
            $store->save();

            if($store->status == 'waiting_facture' || $store->status == 'reject'){
                $message = $store->status == 'waiting_facture' ? 'approved' : 'rejected';
                pushNotif([
                    "branch_id" => $store->branch_id,
                    "user_id" => $store->kasir_id,
                    "title" => "Outcome Status",
                    "message" => "Outcome with number ".$store->no." has been ". $message,
                    "module_type" => "OC",
                    "module_id" => $store->id
                ]);
            }
            return successResp("Berhasil menyimpan data", $store);

        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function print($id)
    {
        $outcome = Outcome::with('outcomePurpose', 'branch')->find($id);
        if(!$outcome){
            abort('404');
        }
        $pdf = PDF::loadView('pdf.outcome', ['data' => $outcome])->setPaper(array(0,0,130,595.275));
        return $pdf->stream('Outcome-Template.pdf');
    }

    public function employeeLoanOptions(Request $request)
    {
        try {
            $branch_id = Auth::user()->branch_id;
            $query = \App\Models\Outcome::where('outcome_purpose_id', 20)
                ->where('status', 'paid')
                ->whereColumn('tenor', '>', 'installment')
                ->where('branch_id', $branch_id)
                ->get();

            $result = $query->map(function($item) {
                $employee = json_decode($item->employee_detail);
                return [
                    'id' => $item->id,
                    'no' => $item->no,
                    'employee_name' => $employee->name ?? '-',
                    'sisa_pinjaman' => ($item->request_amount - $item->total_payment),
                    'payment_per_installment' => $item->payment_per_installment,
                ];
            });

            return successResp("", $result);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }
}
