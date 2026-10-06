<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\WorkOrder;
use App\Models\WorkOrderFacture;
use App\Models\Customer;
use App\Models\WorkOrderFactureSplitPrint;
use App\Helpers\PdfHelper;
use Carbon\Carbon;
use Auth;
use PDF;

class WorkOrderFactureController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = WorkOrderFacture::with(['parts','services','customer'])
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
            $query = WorkOrderFacture::with(['parts','services','payments','customer','branch']);
            if(is_numeric($id)){
                $query = $query->find($id);
            } else {
                $query = $query->where('no', '=', $id)->first();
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
                'work_order_id' => 'required',
                'date' => 'required',
                'expired_at' => 'required',
                'subtotal' => 'required',
                'tax' => 'required',
                'materai' => 'required',
                'coupon_discount' => 'required',
                'voucher_discount' => 'required',
                'special_discount' => 'required',
                'grand_total' => 'required',
                'pph21' => 'nullable|integer',
                'pph21_active' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            // CEK APAKAH SUDAH ADA FACTURE UNTUK WORK ORDER INI YANG BELUM CANCEL
            $existing = WorkOrderFacture::where('work_order_id', $request->work_order_id)
                ->where('status', '!=', 'cancel')
                ->first();
            if ($existing) {
                return errorResp("Facture for this Work Order is already exist.", 422);
            }

            $work_order = WorkOrder::with(['complaints'])->find($request->work_order_id);
            if(!$work_order){
                return errorResp("Work order tidak ditemukan",422);
            }

            $customer = Customer::with('customer_type')->where("id",$work_order->customer_id)->first();
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            // fungsi limit kredit untuk semua
            // if($request->check_limit == true){
            //     $credit =  $customer->getTotalDebit($customer->id);
            //     if($customer->limit > 0 && $customer->limit < ($credit + toInteger($request->grand_total)) ){
            //         return errorResp("Not enough credit limit for this customer", 422);
            //     }
            // }

            if($request->check_limit == true){
                $branchId = Auth::user()->branch_id;
                $credit = $customer->getTotalDebit($customer->id, $branchId);
                $newTransaksi = toInteger($request->grand_total);

                // Jika customer_type_id == 1, transaksi baru tidak ditambah ke kredit
                if($customer->customer_type_id == 1){
                    $totalCheck = $credit;
                } else {
                    $totalCheck = $credit + $newTransaksi;
                }

                if($customer->limit > 0 && $customer->limit < $totalCheck ){
                    $limitStr = number_format($customer->limit, 0, ',', '.');
                    $creditStr = number_format($credit, 0, ',', '.');
                    $msg = "Not enough credit limit for this customer.\n\nCredit Limit : $limitStr\nNot Paid Yet : $creditStr";
                    return errorResp($msg, 422);
                }
            }

            $user = Auth::user();
            $WorkOrderFacture = new WorkOrderFacture;
            $WorkOrderFacture->branch_id = $user->branch_id;
            $WorkOrderFacture->work_order_id = $request->work_order_id;
            $WorkOrderFacture->work_order_detail = json_encode($work_order);
            $WorkOrderFacture->vehicle_id = $work_order->vehicle_id;
            $WorkOrderFacture->customer_id = $work_order->customer_id;
            $WorkOrderFacture->no = date('ymdhis');
            $WorkOrderFacture->date = Carbon::parse($request->date)->format('Y-m-d');
            $WorkOrderFacture->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
            $WorkOrderFacture->subtotal = $request->subtotal;
            $WorkOrderFacture->tax = $request->tax;
            $WorkOrderFacture->materai = $request->materai;
            $WorkOrderFacture->coupon_discount = $request->coupon_discount;
            $WorkOrderFacture->coupon_detail = json_encode($request->coupon_detail);
            $WorkOrderFacture->voucher_discount = $request->voucher_discount;
            $WorkOrderFacture->special_discount = $request->special_discount;

            // Hitung pph21 jika aktif dan tidak diisi manual
            $subtotalService = $WorkOrderFacture->services()->sum('subtotal');
            $pph21 = $request->pph21_active
                ? ($request->pph21 ?? round(0.025 * ($subtotalService - $request->coupon_discount)))
                : 0;

            $WorkOrderFacture->pph21 = $pph21;
            $WorkOrderFacture->pph21_active = $request->pph21_active ?? false;

            // Grand total dikurangi pph21
            $WorkOrderFacture->grand_total = toInteger(
                $request->subtotal + $request->tax + $request->materai
                - $request->coupon_discount - $request->voucher_discount
                - $request->special_discount - $pph21
            );
            $WorkOrderFacture->note = isValidReq($request, 'note') ? $request->note : '';
            $WorkOrderFacture->insurance_item = isValidReq($request, 'insurance_item') ? $request->insurance_item : '';
            $WorkOrderFacture->status = "waiting_payment";
            $WorkOrderFacture->kasir_id = $user->id;
            $WorkOrderFacture->kasir_detail = json_encode($user);
            if( $WorkOrderFacture->save() ){
                $WorkOrderFacture->setParts($WorkOrderFacture->id, $request->parts);
                $WorkOrderFacture->setServices($WorkOrderFacture->id, $request->services);
                WorkOrder::where("id", $request->work_order_id)->update(["status_payment" => "waiting_payment"]);
                
                $WorkOrderFacture = WorkOrderFacture::with(['vehicle','parts','services'])->find($WorkOrderFacture->id);
                
                // send notif
                $users = getUserByActions("payment");
                foreach($users as $user){
                    if($user->id){
                        pushNotif([
                            "branch_id" => $user->branch_id,
                            "user_id" => $user->id,
                            "title" => "New Work Order Facture",
                            "message" => "There is new work order facture with number ".$WorkOrderFacture->no." - .". $WorkOrderFacture->vehicle->vehicle_number .",Please check!",
                            "module_type" => "WO_FACTURE",
                            "module_id" => $WorkOrderFacture->id
                        ]);
                    }
                }

                return successResp("Berhasil menyimpan data", ["work_order_facture" => $WorkOrderFacture]);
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
                'work_order_id' => 'required',
                'date' => 'required',
                'expired_at' => 'required',
                'subtotal' => 'required',
                'tax' => 'required',
                'materai' => 'required',
                'coupon_discount' => 'required',
                'voucher_discount' => 'required',
                'special_discount' => 'required',
                'grand_total' => 'required',
                'pph21' => 'nullable|integer',
                'pph21_active' => 'nullable|boolean',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }

            $work_order = WorkOrder::with(['complaints'])->find($request->work_order_id);
            if(!$work_order){
                return errorResp("Work order tidak ditemukan",422);
            }

            $customer = Customer::where("id",$work_order->customer_id)->first();
            if(!$customer){
                return errorResp("Customer not found",422);
            }

            $user = Auth::user();
            $WorkOrderFacture = WorkOrderFacture::find($id);
            if($WorkOrderFacture){

                // if($request->check_limit == true){
                //     $credit =  $customer->getTotalDebit($customer->id) - $WorkOrderFacture->grand_total;
                //     if($customer->limit > 0 && $customer->limit < ($credit + toInteger($request->grand_total)) ){
                //         return errorResp("Not enough credit limit for this customer", 422);
                //     }
                // }

                if($request->check_limit == true){
                    $branchId = Auth::user()->branch_id;
                    $credit =  $customer->getTotalDebit($customer->id, $branchId) - $WorkOrderFacture->grand_total;
                    $newTransaksi = toInteger($request->grand_total);

                    // Jika customer_type_id == 1, transaksi baru tidak ditambah ke kredit
                    if($customer->customer_type_id == 1){
                        $totalCheck = $credit;
                    } else {
                        $totalCheck = $credit + $newTransaksi;
                    }

                    if($customer->limit > 0 && $customer->limit < $totalCheck ){
                        $limitStr = number_format($customer->limit, 0, ',', '.');
                        $creditStr = number_format($credit, 0, ',', '.');
                        $msg = "Not enough credit limit for this customer.\n\nCredit Limit : $limitStr\nNot Paid Yet : $creditStr";
                        return errorResp($msg, 422);
                    }
                }

                $WorkOrderFacture->work_order_id = $request->work_order_id;
                $WorkOrderFacture->work_order_detail = json_encode($work_order);
                $WorkOrderFacture->vehicle_id = $work_order->vehicle_id;
                $WorkOrderFacture->customer_id = $work_order->customer_id;
                $WorkOrderFacture->date = Carbon::parse($request->date)->format('Y-m-d');
                $WorkOrderFacture->expired_at = Carbon::parse($request->expired_at)->format('Y-m-d');
                $WorkOrderFacture->subtotal = $request->subtotal;
                $WorkOrderFacture->tax = $request->tax;
                $WorkOrderFacture->materai = $request->materai;
                $WorkOrderFacture->coupon_discount = $request->coupon_discount;
                $WorkOrderFacture->coupon_detail = json_encode($request->coupon_detail);
                $WorkOrderFacture->voucher_discount = $request->voucher_discount;
                $WorkOrderFacture->special_discount = $request->special_discount;

                $subtotalService = $WorkOrderFacture->services()->sum('subtotal');
                $pph21 = $request->pph21_active
                    ? ($request->pph21 ?? round(0.025 * ($subtotalService - $request->coupon_discount)))
                    : 0;

                $WorkOrderFacture->pph21 = $pph21;
                $WorkOrderFacture->pph21_active = $request->pph21_active ?? false;

                $WorkOrderFacture->grand_total = toInteger(
                    $request->subtotal + $request->tax + $request->materai
                    - $request->coupon_discount - $request->voucher_discount
                    - $request->special_discount - $pph21
                );
                $WorkOrderFacture->kasir_id = $user->id;
                $WorkOrderFacture->kasir_detail = json_encode($user);
                $WorkOrderFacture->note = isValidReq($request, 'note') ? $request->note : '';
                $WorkOrderFacture->insurance_item = isValidReq($request, 'insurance_item') ? $request->insurance_item : '';
            
                if( $WorkOrderFacture->save() ){
                    $WorkOrderFacture->setParts($WorkOrderFacture->id, $request->parts);
                    $WorkOrderFacture->setServices($WorkOrderFacture->id, $request->services);

                    WorkOrder::where("id", $request->work_order_id)->update(["status_payment" => "waiting_payment"]);
                
                    $WorkOrderFacture = WorkOrderFacture::with(['parts','services'])->find($WorkOrderFacture->id);
                    
                    return successResp("Berhasil menyimpan data", ["work_order_facture" => $WorkOrderFacture]);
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
            $data = WorkOrderFacture::find($id);
            if( $data){
                WorkOrder::where("id", $data->work_order_id)->update(["status_payment" => "waiting_facture"]);
            
                $data->delete();
                $data->parts()->delete();
                $data->services()->delete();
                return successResp("Berhasil menghapus data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function specialDiscount($id, Request $request){
        $validator = Validator::make($request->all(), [
            'special_discount' => 'required',
        ]);

        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);
        }

        $wo_facture = WorkOrderFacture::find($id);
        if($wo_facture){
            $pph21 = $wo_facture->pph21_active ? $wo_facture->pph21 : 0;
            $grand_total = $wo_facture->subtotal + $wo_facture->tax + $wo_facture->materai
                - $wo_facture->coupon_discount - $wo_facture->voucher_discount
                - $request->special_discount - $pph21;
            $wo_facture->special_discount = $request->special_discount;
            $wo_facture->grand_total = toInteger($grand_total); 
            if( $wo_facture->save() ){
                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        }else{
            return errorResp("Data tidak ditemukan",422);
        }
    }

    public function updateNote($id, Request $request){
        $validator = Validator::make($request->all(), [
            'refund' => 'nullable',
            'insurance_item' => 'nullable',
        ]);

        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);
        }

        $wo_facture = WorkOrderFacture::find($id);
        if($wo_facture){
            $wo_facture->refund = $request->refund;
            $wo_facture->insurance_item = $request->insurance_item;
            if( $wo_facture->save() ){
                return successResp("Berhasil menyimpan data");
            }else{
                return errorResp("Gagal menyimpan data",422);
            }
        }else{
            return errorResp("Data tidak ditemukan",422);
        }
    }

    public function printFacture($wo_facture_id, Request $request)
    {
        $data['data'] = WorkOrderFacture::with(['branch','work_order','parts','services','payments','recap'])
                            ->where("id", $wo_facture_id)
                            ->first();
        $data['req'] = $request->all();
        if(!$data['data']){
            abort('404');
        }
        return view('pdf.work_order_facture', $data);
        //$pdf = PDF::loadView('pdf.work_order_facture', $data);
        return $pdf->stream('Work Order Facture '.$data['data']->no.'.pdf');
    }

    public function printFactureImage($wo_facture_id, Request $request)
    {
        $data['data'] = WorkOrderFacture::with(['branch','work_order','parts','services','payments','recap'])
                            ->where("id", $wo_facture_id)
                            ->first();
        $data['req'] = $request->all();
        if(!$data['data']){
            abort('404');
        }
        $pdf = \PDF::loadView('pdf.work_order_facture', $data);
        $output = $pdf->output();

        // Convert PDF to Image
        return PdfHelper::pdfToImage($output, 'Work Order Facture '.$data['data']->no.'.jpg');
    }

    public function printDeliveryNote($wo_facture_id, Request $request)
    {
        $data['data'] = WorkOrderFacture::with(['branch','work_order','parts','services','payments','recap'])
                            ->where("id", $wo_facture_id)
                            ->first();
        if(!$data['data']){
            abort('404');
        }
        return view('pdf.work_order_facture', $data);
        //$pdf = PDF::loadView('pdf.delivery_note', $data);
        //return $pdf->stream('Delivery Note '.$data['data']->work_order->no.'.pdf');
    }
    
    public function cancel($id, Request $request){
        try {
            $data = WorkOrderFacture::find($id);
            if( $data){
                WorkOrder::where("id", $data->work_order_id)->update(["status_payment" => "waiting_facture"]);
            
                $data->status = 'cancel';
                $data->cancel_reason = $request->has('cancel_reason') ? $request->cancel_reason : "-";
                $data->save();

                // send notif to sa
                $wo = WorkOrder::find($data->work_order_id);
                if($wo){
                    pushNotif([
                        "branch_id" => $wo->branch_id,
                        "user_id" => $wo->created_by_id,
                        "title" => "Work Order Facture Canceled",
                        "message" => "Work order facture ".$data->no." - ". $wo->vehicle_detail->vehicle_number ." has canceled!",
                        "module_type" => "WO",
                        "module_id" => $wo->id
                    ]);
                }

                return successResp("Berhasil mengupdate data");
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function checkCancel($id)
    {
        // Cek apakah facture ada di recap dengan status waiting_for_send
        $recapItem = \App\Models\WorkOrderFactureRecapItem::where('work_order_facture_id', $id)
            ->whereHas('work_order_facture_recap', function($q) {
                $q->whereIn('status', ['waiting_for_send', 'sent']);
            })
            ->with(['work_order_facture_recap'])
            ->first();

        if ($recapItem) {
            $status = $recapItem->work_order_facture_recap->status ?? null;
            if ($status === 'waiting_for_send') {
                return errorResp("Facture can't be cancelled. The data is already in the recap. Remove it from the recap, and you can cancel it.", 422);
            }
            if ($status === 'sent') {
                return errorResp("Facture can't be cancelled. The data has been sent.", 422);
            }
        }
        return successResp("Can be cancelled");
    }

    public function calculateSpecialDiscount($id)
    {
        $facture = \App\Models\WorkOrderFacture::with(['services', 'parts', 'work_order'])->find($id);
        if (!$facture) return errorResp("Data tidak ditemukan", 422);

        // 1. Hitung frekuensi vehicle_id (status paid)
        $vehicle_id = $facture->vehicle_id;
        $freq = \App\Models\WorkOrderFacture::where('vehicle_id', $vehicle_id)
            ->where('status', 'paid')
            ->count();

        // 2. Hitung gross profit
        $total = $facture->subtotal - $facture->coupon_discount - $facture->voucher_discount;

        // HPP Service
        $hpp_service = 0;
        foreach ($facture->services as $svc) {
            if (!empty($svc->outcome_number)) {
                $outcome = \App\Models\Outcome::where('no', $svc->outcome_number)->first();
                if ($outcome) {
                    $outcome_facture = \App\Models\OutcomeFacture::where('outcome_id', $outcome->id)->first();
                    if ($outcome_facture) {
                        $hpp_service += $outcome_facture->request_amount;
                    }
                }
            }
        }

        // HPP Part
        $hpp_part = 0;
        foreach ($facture->parts as $part) {
            $detail = is_array($part->part_detail) ? $part->part_detail : json_decode($part->part_detail, true);
            $hpp = isset($detail['hpp']) ? $detail['hpp'] : 0;
            $hpp_part += $hpp * $part->qty;
        }

        $gross_profit = $total - $hpp_service - $hpp_part;

        // 3. Tentukan persentase
        if ($freq <= 2) $percent = 0.011;
        elseif ($freq <= 4) $percent = 0.022;
        elseif ($freq <= 6) $percent = 0.033;
        elseif ($freq <= 11) $percent = 0.0389;
        else $percent = 0.044;

        $special_discount = round($gross_profit * $percent);

        // Maksimal 200.000
        if ($special_discount > 200000) $special_discount = 200000;
        if ($special_discount < 0) $special_discount = 0;

        return successResp("OK", [
            'special_discount' => $special_discount,
            'gross_profit' => $gross_profit,
            'freq' => $freq,
            'percent' => $percent,
        ]);
    }

    public function splitPrint($id, Request $request)
    {
        // 1. Validasi input
        $validator = \Validator::make($request->all(), [
            'parts' => 'array',
            'services' => 'array',
            // tambahkan validasi lain jika perlu (date, odometer, dst)
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);
        }

        // 2. Ambil data facture
        $facture = \App\Models\WorkOrderFacture::with(['parts', 'services', 'branch', 'work_order', 'customer'])->find($id);
        if (!$facture) return errorResp("Data not found", 422);

        // --- Tambahan validasi: part/service sudah pernah di split ---
        $usedPartIds = \App\Models\WorkOrderFactureSplitPrint::where('work_order_facture_id', $id)
            ->pluck('parts')->flatten()->unique()->toArray();
        $usedServiceIds = \App\Models\WorkOrderFactureSplitPrint::where('work_order_facture_id', $id)
            ->pluck('services')->flatten()->unique()->toArray();

        $selectedPartIds = $request->parts ?? [];
        $selectedServiceIds = $request->services ?? [];

        $alreadyUsedParts = array_intersect($selectedPartIds, $usedPartIds);
        $alreadyUsedServices = array_intersect($selectedServiceIds, $usedServiceIds);

        if (count($alreadyUsedParts) > 0 || count($alreadyUsedServices) > 0) {
            return errorResp("Ada part/service yang sudah pernah di split print. Silakan pilih yang belum pernah di split.", 422);
        }

        // 3. Hitung split_number terakhir
        $lastSplit = WorkOrderFactureSplitPrint::where('work_order_facture_id', $id)->orderBy('split_number', 'desc')->first();
        $splitNumber = $lastSplit ? $lastSplit->split_number + 1 : 1;

        // 4. Filter parts & services sesuai request
        // $selectedPartIds = $request->parts ?? [];
        // $selectedServiceIds = $request->services ?? [];
        $parts = $facture->parts->whereIn('id', $selectedPartIds);
        $services = $facture->services->whereIn('id', $selectedServiceIds);

        // --- Cek apakah ada service yang punya relasi coupon discount ---
        $hasCouponService = false;
        foreach ($services as $svc) {
            $couponCount = \App\Models\DiscountService::where('service_id', $svc->service_id)
                ->where('type', 'Coupon')
                ->count();
            if ($couponCount > 0) {
                $hasCouponService = true;
                break;
            }
        }

        // --- Tambahan: Hitung subtotal split ---
        $subtotal_split = $parts->sum('subtotal') + $services->sum('subtotal');

        // --- Coupon discount split ---
        $coupon_discount_split = $hasCouponService ? $facture->coupon_discount : 0;

        // --- Grand total split (diskon tetap full, sesuai instruksi) ---
        $grand_total_split = $subtotal_split
            + $facture->tax
            + $facture->materai
            - $facture->coupon_discount
            - $facture->voucher_discount
            - $facture->special_discount;

        // 5. Simpan history split print
        $history = WorkOrderFactureSplitPrint::create([
            'work_order_facture_id' => $id,
            'user_id' => Auth::id(),
            'split_number' => $splitNumber,
            'parts' => $selectedPartIds,
            'services' => $selectedServiceIds,
            'params' => $request->except(['parts', 'services']),
        ]);

        // 6. Generate nomor split
        $splitNo = $facture->no . '-' . $splitNumber;

        // 7. Kirim ke view PDF (gunakan view yang sama, tapi passing data parts/services hasil filter)
        $data = [
            'data' => $facture,
            'split_no' => $splitNo,
            'parts' => $parts,
            'services' => $services,
            'params' => $request->all(),
            'subtotal_split' => $subtotal_split,
            'grand_total_split' => $grand_total_split,
            'coupon_discount_split' => $coupon_discount_split,
        ];

        // 8. Generate PDF
        return view('pdf.work_order_facture_split', $data); // untuk cek lokal
        //$pdf = PDF::loadView('pdf.work_order_facture_split', $data);
        //return $pdf->stream('Work Order Facture '.$data['data']->no.'.pdf');
    }

    public function splitPrintHistory($id)
    {
        $splits = \App\Models\WorkOrderFactureSplitPrint::with('user')
            ->where('work_order_facture_id', $id)
            ->orderBy('split_number')
            ->get();
        return successResp("", $splits);
    }

    public function splitPrintReprint($split_id, Request $request)
    {
        $split = \App\Models\WorkOrderFactureSplitPrint::find($split_id);
        if (!$split) return errorResp("Data not found", 422);

        $facture = \App\Models\WorkOrderFacture::with(['parts', 'services', 'branch', 'work_order', 'customer'])->find($split->work_order_facture_id);
        if (!$facture) return errorResp("Facture not found", 422);

        $parts = $facture->parts->whereIn('id', $split->parts ?? []);
        $services = $facture->services->whereIn('id', $split->services ?? []);

        // --- Cek coupon discount split (sama seperti splitPrint) ---
        $hasCouponService = false;
        foreach ($services as $svc) {
            $couponCount = \App\Models\DiscountService::where('service_id', $svc->service_id)
                ->where('type', 'Coupon')
                ->count();
            if ($couponCount > 0) {
                $hasCouponService = true;
                break;
            }
        }
        $coupon_discount_split = $hasCouponService ? $facture->coupon_discount : 0;

        $subtotal_split = $parts->sum('subtotal') + $services->sum('subtotal');
        $grand_total_split = $subtotal_split
            + $facture->tax
            + $facture->materai
            - $facture->coupon_discount
            - $facture->voucher_discount
            - $facture->special_discount;

        $splitNo = $facture->no . '-' . $split->split_number;

        $data = [
            'data' => $facture,
            'split_no' => $splitNo,
            'parts' => $parts,
            'services' => $services,
            'params' => $split->params ?? [],
            'subtotal_split' => $subtotal_split,
            'grand_total_split' => $grand_total_split,
            'coupon_discount_split' => $coupon_discount_split,
        ];

        return view('pdf.work_order_facture_split', $data); // untuk lokal view
        //$pdf = \PDF::loadView('pdf.work_order_facture_split', $data);
        //return $pdf->stream('Work Order Facture '.$splitNo.'.pdf');
    }

    public function deleteSplitPrint($id)
    {
        $split = \App\Models\WorkOrderFactureSplitPrint::find($id);
        if (!$split) return errorResp("Data not found", 422);
        $split->delete();
        return successResp("Successfully deleted split print");
    }

    public function mergePrint(Request $request)
    {
        // 1. Validasi input
        $validator = \Validator::make($request->all(), [
            'facture_ids' => 'required|array|min:2',
            // tambahkan validasi lain jika perlu (date, odometer, dsb)
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);
        }

        $factures = \App\Models\WorkOrderFacture::with(['parts', 'services', 'branch', 'work_order', 'customer'])
            ->whereIn('id', $request->facture_ids)
            ->get();

        if ($factures->count() < 2) {
            return errorResp('Minimal pilih 2 facture', 422);
        }

        // 2. Ambil facture pertama sebagai acuan
        $factureFirst = $factures->first();

        // 3. Gabungkan PARTS
        $mergedParts = [];
        foreach ($factures as $facture) {
            foreach ($facture->parts as $part) {
                $key = $part->part_id . '-' . $part->price; // Satukan jika part_id & price sama
                if (!isset($mergedParts[$key])) {
                    $mergedParts[$key] = clone $part;
                } else {
                    $mergedParts[$key]->qty += $part->qty;
                    $mergedParts[$key]->subtotal += $part->subtotal;
                }
            }
        }
        $mergedParts = array_values($mergedParts);

        // 4. Gabungkan SERVICES (tidak ada qty, cukup gabung semua)
        $mergedServices = [];
        foreach ($factures as $facture) {
            foreach ($facture->services as $svc) {
                $mergedServices[] = $svc;
            }
        }

        // 5. Akumulasi subtotal, tax, materai, diskon, dsb
        $subtotal = array_sum(array_map(function($p){ return $p->subtotal; }, $mergedParts))
                  + array_sum(array_map(function($s){ return $s->subtotal; }, $mergedServices));
        $tax = $factures->sum('tax');
        $materai = $factures->sum('materai');
        $coupon_discount = $factures->sum('coupon_discount');
        $voucher_discount = $factures->sum('voucher_discount');
        $special_discount = $factures->sum('special_discount');
        $grand_total = $subtotal + $tax + $materai - $coupon_discount - $voucher_discount - $special_discount;

        // 6. Nomor facture merge: nomor facture pertama + "-M"
        $merge_no = $factureFirst->no . '-M';

        // 7. Kirim ke view PDF baru (buat file baru: pdf/work_order_facture_merge.blade.php)
        $data = [
            'factures' => $factures,
            'parts' => $mergedParts,
            'services' => $mergedServices,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'materai' => $materai,
            'coupon_discount' => $coupon_discount,
            'voucher_discount' => $voucher_discount,
            'special_discount' => $special_discount,
            'grand_total' => $grand_total,
            'merge_no' => $merge_no,
            'params' => $request->all(), // untuk data dari modal (date, odometer, dsb)
            'factureFirst' => $factureFirst,
        ];

        return view('pdf.work_order_facture_merge', $data); // untuk cek lokal
        //$pdf = \PDF::loadView('pdf.work_order_facture_merge', $data);
        //return $pdf->stream('Work Order Facture Merge '.$merge_no.'.pdf');
    }

    public function updatePph21($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pph21' => 'required|integer',
            'pph21_active' => 'required|boolean',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);
        }
        $wo_facture = WorkOrderFacture::with('services')->find($id);
        if ($wo_facture) {
            // Hitung subtotal service
            $subtotalService = $wo_facture->services->sum('subtotal');
            $coupon = $wo_facture->coupon_discount ?? 0;

            // Jika toggle aktif dan user tidak input manual (pph21 == null atau 0), hitung otomatis
            $pph21 = $request->pph21_active
                ? ($request->pph21 > 0 ? $request->pph21 : round(0.025 * ($subtotalService - $coupon)))
                : 0;

            $wo_facture->pph21 = $pph21;
            $wo_facture->pph21_active = $request->pph21_active;

            // Tambahkan pengurangan service_discount juga!
            $service_discount = $wo_facture->service_discount ?? 0;

            // Grand total dikurangi pph21
            $wo_facture->grand_total = toInteger(
                $wo_facture->subtotal + $wo_facture->tax + $wo_facture->materai
                - $wo_facture->coupon_discount - $wo_facture->voucher_discount
                - $wo_facture->special_discount - $pph21 - $service_discount
            );
            if ($wo_facture->save()) {
                return successResp("Berhasil update PPh21");
            } else {
                return errorResp("Gagal update PPh21",422);
            }
        } else {
            return errorResp("Data tidak ditemukan",422);
        }
    }

    public function updateServiceDiscount($id, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_discount' => 'required|integer',
            'service_discount_active' => 'required|boolean',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(",",$validator->messages()->all()),422);
        }
        $wo_facture = WorkOrderFacture::with('services', 'branch')->find($id);
        if ($wo_facture) {
            $subtotalService = $wo_facture->services->sum('subtotal');
            $coupon = $wo_facture->coupon_discount ?? 0;
            $percentage = $wo_facture->branch->service_discount_percentage ?? 0;
            $service_discount = $request->service_discount_active
                ? ($request->service_discount > 0 ? $request->service_discount : round($percentage / 100 * ($subtotalService - $coupon)))
                : 0;

            $wo_facture->service_discount = $service_discount;
            $wo_facture->service_discount_active = $request->service_discount_active;

            $wo_facture->grand_total = toInteger(
                $wo_facture->subtotal + $wo_facture->tax + $wo_facture->materai
                - $wo_facture->coupon_discount - $wo_facture->voucher_discount
                - $wo_facture->special_discount - $wo_facture->pph21 - $service_discount
            );
            if ($wo_facture->save()) {
                return successResp("Berhasil update Service Discount");
            } else {
                return errorResp("Gagal update Service Discount",422);
            }
        } else {
            return errorResp("Data tidak ditemukan",422);
        }
    }
}
