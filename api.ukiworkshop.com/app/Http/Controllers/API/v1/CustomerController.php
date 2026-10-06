<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Customer;
use App\Models\WorkOrderFacturePayment;
use App\Models\SalesOrderFacturePayment;
use Auth;

class CustomerController extends Controller
{
    // public function index(Request $request){
    //     try {
    //         $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
    //         $query = Customer::with(['province','city','branch', 'customer_type'])
    //                     ->order($request)
    //                     ->filter($request);

    //         $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

    //         return successResp("",$result);

    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }

    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $user = Auth::user();

            $query = Customer::with(['province','city','branch', 'customer_type'])
                        ->order($request)
                        ->filter($request);

            if ($user) {
                if ((int) $user->branch_id === 4) {
                    $query->where('branch_id', 4);
                } else {
                    $query->where('branch_id', '!=', 4);
                }
            }

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp("",$result);

        } catch (\Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    // public function show($id,Request $request){
    //     try {
    //         $query = Customer::with(['province','city','branch', 'customer_type'])->find($id);
    //         if($query){
    //             return successResp("",$query);
    //         }else{
    //             return errorResp("Data tidak ditemukan",422);
    //         }

    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }

    public function show($id,Request $request){
        try {
            $user = Auth::user();

            $query = Customer::with(['province','city','branch', 'customer_type'])
                ->where('id', $id);

            if ($user) {
                if ((int) $user->branch_id === 4) {
                    $query->where('branch_id', 4);
                } else {
                    $query->where('branch_id', '!=', 4);
                }
            }

            $customer = $query->first();

            if($customer){
                return successResp("",$customer);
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
                'name' => 'required',
                'customer_type_id' => 'required',
                'is_member' => 'required',
                'branch_id' => 'required',
                'phone' => 'required',
                'is_new_customer' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            if($request->has('member_expired_at') && $request->has('member_start_at')){
                if ($request->input('member_expired_at') !== null && $request->input('member_start_at') !== null) {
                    $memberExpiredAt = $request->input('member_expired_at');
                    $memberStartAt = $request->input('member_start_at');

                    // Validasi: Pastikan member_expired_at tidak lebih besar dari member_start_at
                    if ($memberExpiredAt <= $memberStartAt) {
                        return errorResp("The expiration date cannot be greater than the start date!",422);
                    }
                }

            }

            $req = $request->all();
            $req['code'] = now();
            //$req['branch_id'] = 1;
            $store = Customer::create($req);
            if( $store ){
                $customer = Customer::with(['province','city','branch', 'customer_type'])->find($store->id);
                return successResp("Berhasil menyimpan data", ['customer' => $customer]);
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
                'name' => 'required',
                'customer_type_id' => 'required',
                'is_member' => 'required',
                'branch_id' => 'required',
                'phone' => 'required',
                'is_new_customer' => 'required',
                'status' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);;
            }

            $data = Customer::find($id);
            if($data){
                $req = $request->all();
                $update = $data->update($req);
                if( $update ){
                    $customer = Customer::with(['province','city','branch', 'customer_type'])->find($id);
                    return successResp("Berhasil menyimpan data", ['customer' => $customer]);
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
            $data = Customer::find($id);
            if( $data){
                $data->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function depositUsage(Request $request){
        try {

            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $wo = WorkOrderFacturePayment::join("work_order_factures", "work_order_factures.id", "work_order_facture_payments.work_order_facture_id")
                    ->join("payment_methods", "payment_methods.id", "work_order_facture_payments.payment_method_id")
                    ->where("work_order_factures.customer_id", $request->customer_id)
                    ->where("payment_methods.code", "05")
                    ->selectRaw("work_order_factures.no,work_order_factures.date,work_order_facture_payments.payment_amount, 'Work Order Payment' as type, concat('".env('WEB_URL') ."','/#/work-order-facture/view/',work_order_factures.no,'?format=lite') as web_url");

            $so = SalesOrderFacturePayment::join("sales_order_factures", "sales_order_factures.id", "sales_order_facture_payment.sales_order_facture_id")
                ->join("payment_methods", "payment_methods.id", "sales_order_facture_payment.payment_method_id")
                ->where("sales_order_factures.customer_id", $request->customer_id)
                ->where("payment_methods.code", "05")
                ->selectRaw("sales_order_factures.no,sales_order_factures.date,sales_order_facture_payment.payment_amount, 'Sales Order Payment' as type, concat('".env('WEB_URL') ."','/#/sales-order-facture/view/',sales_order_factures.no,'?format=lite') as web_url")
                ->unionAll($wo);

            // Refund Deposit
            $refund = \DB::table('customer_deposit_refunds')
                ->join('customer_deposits', 'customer_deposits.id', '=', 'customer_deposit_refunds.customer_deposit_id')
                ->where('customer_deposit_refunds.customer_id', $request->customer_id)
                ->where('customer_deposit_refunds.status', 'approve')
                ->selectRaw("
                    customer_deposits.no,
                    customer_deposit_refunds.created_at as date,
                    customer_deposit_refunds.amount as payment_amount,
                    'Refund Deposit' as type,
                    CONCAT('".env('WEB_URL')."','/#/customer-deposit/view/',customer_deposits.no,'?format=lite') as web_url
                ");

            // Transfer Deposit (keluar)
            $transfer = \DB::table('customer_deposits')
                ->where('transfer_from_customer_id', $request->customer_id)
                ->where('status', 'approve')
                ->selectRaw("
                    customer_deposits.no,
                    customer_deposits.date,
                    customer_deposits.amount as payment_amount,
                    'Transfer Deposit' as type,
                    CONCAT('".env('WEB_URL')."','/#/customer-deposit/view/',customer_deposits.no,'?format=lite') as web_url
                ");

            // Gabungkan semua
            $query = $so->unionAll($refund)->unionAll($transfer);

            if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
                $so->orderby($request->orderby,$request->sort);
            }
            return successResp("",$so->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function pointUsage(Request $request){
        try {

            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $wo = WorkOrderFacturePayment::join("work_order_factures", "work_order_factures.id", "work_order_facture_payments.work_order_facture_id")
                    ->join("payment_methods", "payment_methods.id", "work_order_facture_payments.payment_method_id")
                    ->where("work_order_factures.customer_id", $request->customer_id)
                    ->where("payment_methods.code", "06")
                    ->selectRaw("work_order_factures.no,work_order_factures.date,work_order_facture_payments.payment_amount, 'Work Order Payment' as type, concat('".env('WEB_URL') ."','/#/work-order-facture/view/',work_order_factures.no,'?format=lite') as web_url");

            $so = SalesOrderFacturePayment::join("sales_order_factures", "sales_order_factures.id", "sales_order_facture_payment.sales_order_facture_id")
                ->join("payment_methods", "payment_methods.id", "sales_order_facture_payment.payment_method_id")
                ->where("sales_order_factures.customer_id", $request->customer_id)
                ->where("payment_methods.code", "06")
                ->selectRaw("sales_order_factures.no,sales_order_factures.date,sales_order_facture_payment.payment_amount, 'Sales Order Payment' as type, concat('".env('WEB_URL') ."','/#/sales-order-facture/view/',sales_order_factures.no,'?format=lite') as web_url")
                ->unionAll($wo);

            if(isValidReq($request,'orderby') && isValidReq($request,'sort')){
                $so->orderby($request->orderby,$request->sort);
            }
            return successResp("",$so->paginate($perPage));

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    // public function creditStatus($id)
    // {
    //     $customer = Customer::find($id);
    //     if (!$customer) return errorResp("Customer not found", 404);

    //     $limit = $customer->limit;
    //     $total_debit = Customer::getTotalDebit($id);

    //     return successResp("", [
    //         'limit' => $limit,
    //         'total_debit' => $total_debit
    //     ]);
    // }

    public function creditStatus($id, Request $request)
    {
        $customer = Customer::find($id);
        if (!$customer) return errorResp("Customer not found", 404);

        $limit = $customer->limit;
        $branchId = $request->has('branch_id') ? $request->branch_id : null;
        $total_debit = Customer::getTotalDebit($id, $branchId);

        // Ambil semua branch yang punya hutang > limit
        $branches = \App\Models\Branch::all();
        $branch_debits = [];
        foreach ($branches as $branch) {
            $debit = \App\Models\Customer::getTotalDebit($id, $branch->id);
            if ($branchId && $branch->id == $branchId) continue; // skip cabang aktif
            if ($limit > 0 && $debit > $limit) {
                $branch_debits[] = [
                    'branch_id' => $branch->id,
                    'branch_name' => $branch->name,
                    'debit' => $debit
                ];
            }
        }

        $other_branch_debit = Customer::getTotalDebit($id) - $total_debit;

        return successResp("", [
            'limit' => $limit,
            'total_debit' => $total_debit,
            'other_branch_debit' => $other_branch_debit,
            'branch_limits' => $branch_debits
        ]);
    }

    public function checkName(Request $request) {
        $name = $request->input('name');
        $exists = Customer::whereRaw('LOWER(name) = ?', [strtolower($name)])->exists();
        return response()->json(['exists' => $exists]);
    }
}
