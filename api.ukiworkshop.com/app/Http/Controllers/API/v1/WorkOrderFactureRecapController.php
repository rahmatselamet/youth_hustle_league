<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\WorkOrderFactureRecap;
use App\Models\WorkOrder;
use App\Models\PaymentMethod;
use App\Mail\WoRecapMail;
use Carbon\Carbon;
use Auth;
use PDF;
use Mail;

class WorkOrderFactureRecapController extends Controller
{
    public function index(Request $request){
        try {
            $perPage = isValidReq($request,'per_page') ? $request->per_page : 20;
            $query = WorkOrderFactureRecap::with(['customer','items.work_order_facture'])
                        ->order($request)
                        ->filter($request);

            $collection = $query->get();

            // Filter by payment_status if requested
            if ($request->has('payment_status') && $request->payment_status != '') {
                $collection = $collection->filter(function($recap) use ($request) {
                    // Logic sama seperti di Vue getPaymentStatus
                    $totalFacture = $recap->items->count();
                    $paidFacture = 0;
                    $partialFacture = 0;
                    $unpaidFacture = 0;
                    foreach ($recap->items as $item) {
                        $facture = $item->work_order_facture;
                        if (!$facture) continue;
                        if ($facture->payment_remaining == 0) {
                            $paidFacture++;
                        } else if ($facture->total_payment > 0 && $facture->payment_remaining > 0) {
                            $partialFacture++;
                        } else if ($facture->total_payment == 0 && $facture->payment_remaining > 0) {
                            $unpaidFacture++;
                        }
                    }
                    if ($paidFacture == $totalFacture) $status = 'Paid';
                    else if ($partialFacture > 0) $status = 'Partial Payment';
                    else if ($unpaidFacture == $totalFacture) $status = 'Waiting Payment';
                    else $status = 'Partial Payment';

                    return strtolower($status) == strtolower($request->payment_status);
                })->values();
            }

            // Paginate manually
            $page = $request->has('page') ? (int)$request->page : 1;
            $paginated = $collection->forPage($page, $perPage);
            $result = [
                'data' => $paginated->values(),
                'total' => $collection->count(),
                'per_page' => $perPage,
                'current_page' => $page,
                'last_page' => ceil($collection->count() / $perPage),
            ];

            return successResp("", $result);

        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    public function show($id,Request $request){
        try {
            $query = WorkOrderFactureRecap::with(['customer','items']);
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
            $WorkOrderFactureRecap = new WorkOrderFactureRecap;
            $WorkOrderFactureRecap->branch_id = $user->branch_id;
            $WorkOrderFactureRecap->no = date('ymdhis');
            $WorkOrderFactureRecap->customer_id = $request->customer_id;
            $WorkOrderFactureRecap->name = $request->name;
            $WorkOrderFactureRecap->address = $request->address;
            $WorkOrderFactureRecap->phone = $request->phone;
            $WorkOrderFactureRecap->pic_name = $request->pic_name;
            $WorkOrderFactureRecap->pic_phone = $request->pic_phone;
            $WorkOrderFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
            $WorkOrderFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
            $WorkOrderFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
            $WorkOrderFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
            $WorkOrderFactureRecap->payment_method_id = $request->payment_method_id;
            $WorkOrderFactureRecap->payment_method_detail = json_encode($payment_method);
            $WorkOrderFactureRecap->payment_detail = json_encode($request->payment_detail);
            $WorkOrderFactureRecap->total = $request->total;
            $WorkOrderFactureRecap->admin_id = $user->id;
            $WorkOrderFactureRecap->admin_detail = json_encode($user);
            if( $WorkOrderFactureRecap->save() ){
                $WorkOrderFactureRecap->setItems($WorkOrderFactureRecap->id, $request->items);
                $WorkOrderFactureRecap = WorkOrderFactureRecap::with(['customer','items'])->find($WorkOrderFactureRecap->id);
                return successResp("Berhasil menyimpan data", ["work_order_facture_recap" => $WorkOrderFactureRecap]);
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
            $WorkOrderFactureRecap = WorkOrderFactureRecap::find($id);
            if($WorkOrderFactureRecap){
                $WorkOrderFactureRecap->customer_id = $request->customer_id;
                $WorkOrderFactureRecap->name = $request->name;
                $WorkOrderFactureRecap->address = $request->address;
                $WorkOrderFactureRecap->phone = $request->phone;
                $WorkOrderFactureRecap->pic_name = $request->pic_name;
                $WorkOrderFactureRecap->pic_phone = $request->pic_phone;
                $WorkOrderFactureRecap->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
                $WorkOrderFactureRecap->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
                $WorkOrderFactureRecap->date = Carbon::parse($request->date)->format('Y-m-d');
                $WorkOrderFactureRecap->expired_date = Carbon::parse($request->expired_date)->format('Y-m-d');
                $WorkOrderFactureRecap->payment_method_id = $request->payment_method_id;
                $WorkOrderFactureRecap->payment_method_detail = json_encode($payment_method);
                $WorkOrderFactureRecap->payment_detail = json_encode($request->payment_detail);
                $WorkOrderFactureRecap->total = $request->total;
                $WorkOrderFactureRecap->admin_id = $user->id;
                $WorkOrderFactureRecap->admin_detail = json_encode($user);
                if( $WorkOrderFactureRecap->save() ){
                    $WorkOrderFactureRecap->setItems($WorkOrderFactureRecap->id, $request->items);
                    $WorkOrderFactureRecap = WorkOrderFactureRecap::with(['customer','items'])->find($WorkOrderFactureRecap->id);
                    return successResp("Berhasil menyimpan data", ["work_order_facture_recap" => $WorkOrderFactureRecap]);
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
            $data = WorkOrderFactureRecap::find($id);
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
            $data = WorkOrderFactureRecap::with('customer')->find($id);
            if( $data){

                try {
                    Mail::to($data->customer->email)
                        ->cc([env('MAIL_CC')])
                        ->send(new WoRecapMail($data));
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

    // public function uploadSPK($work_order_id, Request $request){
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'file' => 'required',
    //         ]);

    //         if ($validator->fails()) {
    //             return errorResp(implode(",",$validator->messages()->all()),422);
    //         }
    //         $data = WorkOrder::find($work_order_id);
    //         if( $data){

    //             // Hapus file lama jika ada
    //             if ($request->has('old_file') && $request->old_file) {
    //                 \Storage::disk('public')->delete($request->old_file);
    //             }

    //             $file = doUpload($request->file);
    //             if(!is_array($file)){
    //                 return errorResp($file,422);
    //             }
    //             $file = asset('storage/'.getOriginalName($file['filename']));

    //             $data->spk = $file;
    //             $data->save();
    //             return successResp("Succesfully saved data");
    //         }else{
    //             return errorResp("Data tidak ditemukan",422);
    //         }
    //     } catch (Exception $e) {
    //         return errorResp($e->getMessage(),422);
    //     }
    // }

    public function uploadSPK($work_order_id, Request $request){
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",",$validator->messages()->all()),422);
            }
            $data = \App\Models\WorkOrder::find($work_order_id);
            if( $data){

                // Hapus file lama jika ada
                \Log::info('Hapus file lama: ' . $request->old_file);
                if ($request->has('old_file') && $request->old_file) {
                    \Storage::disk('public')->delete($request->old_file);
                }

                // Ambil menu dan branch_id dari request
                $menu = $request->has('menu') ? $request->menu : 'wo_facture_recap_spk';
                $branch_id = $request->has('branch_id') ? $request->branch_id : $data->branch_id;

                $file = doUpload($request->file, $menu, $branch_id);
                if(!is_array($file)){
                    return errorResp($file,422);
                }

                $data->spk = $file['filename'];
                $data->save();
                return successResp("Succesfully saved data", [
                    "file" => asset('storage/' . $data->spk)
                ]);
            }else{
                return errorResp("Data tidak ditemukan",422);
            }
        } catch (Exception $e) {
            return errorResp($e->getMessage(),422);
        }
    }

    
    // public function printRecap($id, Request $request)
    // {
    //     $data['data'] = WorkOrderFactureRecap::with(['customer','items','branch'])->findOrFail($id);
    //     if(!$data['data']){
    //         abort('404');
    //     }
    //     return view('pdf.wo_recap', $data);
    //     $pdf = PDF::loadView('pdf.wo_recap', $data);
    //     //return $pdf->stream('Work Order Facture Recap '.$data['data']->no.'.pdf');
    // }

    public function printRecap($id, Request $request)
    {
        $recap = \App\Models\WorkOrderFactureRecap::with(['customer','items','branch'])->findOrFail($id);
        if(!$recap){
            abort('404');
        }

        $rows = [];
        $total = 0;

        foreach ($recap->items as $item) {
            $facture = $item->work_order_facture;
            if (!$facture) continue;

            // Ambil semua split print untuk facture ini
            $splits = \App\Models\WorkOrderFactureSplitPrint::where('work_order_facture_id', $facture->id)->orderBy('split_number')->get();

            if ($splits->count()) {
                foreach ($splits as $split) {
                    $split_no = $facture->no . '-' . $split->split_number;
                    $grand_total_split = 0;
                    // Hitung ulang grand_total_split (pastikan logic sama dengan splitPrint)
                    $parts = $facture->parts->whereIn('id', $split->parts ?? []);
                    $services = $facture->services->whereIn('id', $split->services ?? []);
                    $subtotal_split = $parts->sum('subtotal') + $services->sum('subtotal');
                    $grand_total_split = $subtotal_split
                        + $facture->tax
                        + $facture->materai
                        - $facture->coupon_discount
                        - $facture->voucher_discount
                        - $facture->special_discount;

                    $rows[] = [
                        'date' => $item->date,
                        'invoice_no' => $split_no,
                        'vehicle_number' => $facture->work_order_detail->vehicle_detail->vehicle_number ?? '-',
                        'note' => $item->note,
                        'amount' => $grand_total_split,
                    ];
                    $total += $grand_total_split;
                }
            } else {
                // Tidak ada split, tampilkan facture asli
                $rows[] = [
                    'date' => $item->date,
                    'invoice_no' => $facture->no,
                    'vehicle_number' => $facture->work_order_detail->vehicle_detail->vehicle_number ?? '-',
                    'note' => $item->note,
                    'amount' => $facture->grand_total,
                ];
                $total += $facture->grand_total;
            }
        }

        $data['data'] = $recap;
        $data['rows'] = $rows;
        $data['total'] = $total;

        // return view('pdf.wo_recap', $data);
        $pdf = PDF::loadView('pdf.wo_recap', $data);
        return $pdf->stream('Work Order Facture Recap '.$data['data']->no.'.pdf');
    }

    public function printReceipt($id, Request $request)
    {
        $data['data'] = WorkOrderFactureRecap::with(['customer','items','branch'])->findOrFail($id);
        if(!$data['data']){
            abort('404');
        }
        //return view('pdf.wo_recap', $data);
        $pdf = PDF::loadView('pdf.wo_recap_receipt', $data);
        return $pdf->stream('Work Order Facture Recap Receipt '.$data['data']->no.'.pdf');
    }

    public function printRecapMerge(Request $request)
{

    $validator = Validator::make($request->all(), [
        'recap_id' => 'required|integer',
        'merge_facture_ids' => 'required|array|min:2',
        'merge_option' => 'required|array',
    ]);
    if ($validator->fails()) {
        return errorResp(implode(",",$validator->messages()->all()),422);
    }
    
    $recap = \App\Models\WorkOrderFactureRecap::with(['customer','items','branch'])->findOrFail($request->recap_id);
    if(!$recap) abort('404');

    $mergeFactureIds = $request->merge_facture_ids ?? [];
    $mergeOption = $request->merge_option ?? [];

    $rows = [];
    $total = 0;

    // 1. Siapkan data facture yang akan di-merge
    $facturesToMerge = [];
    foreach ($recap->items as $item) {
        $facture = $item->work_order_facture;
        if (!$facture) continue;
        // Skip split print
        $splits = \App\Models\WorkOrderFactureSplitPrint::where('work_order_facture_id', $facture->id)->count();
        if ($splits > 0) continue;
        if (in_array($facture->id, $mergeFactureIds)) {
            $facturesToMerge[] = $facture;
        }
    }

    // 2. Merge facture jika ada lebih dari 1
    if (count($facturesToMerge) > 1) {
        // Gabungkan parts & services seperti mergePrint
        $mergedParts = [];
        foreach ($facturesToMerge as $facture) {
            foreach ($facture->parts as $part) {
                $key = $part->part_id . '-' . $part->price;
                if (!isset($mergedParts[$key])) {
                    $mergedParts[$key] = clone $part;
                } else {
                    $mergedParts[$key]->qty += $part->qty;
                    $mergedParts[$key]->subtotal += $part->subtotal;
                }
            }
        }
        $mergedParts = array_values($mergedParts);

        $mergedServices = [];
        foreach ($facturesToMerge as $facture) {
            foreach ($facture->services as $svc) {
                $mergedServices[] = $svc;
            }
        }

        $subtotal = array_sum(array_map(function($p){ return $p->subtotal; }, $mergedParts))
                  + array_sum(array_map(function($s){ return $s->subtotal; }, $mergedServices));
        $tax = collect($facturesToMerge)->sum('tax');
        $materai = collect($facturesToMerge)->sum('materai');
        $coupon_discount = collect($facturesToMerge)->sum('coupon_discount');
        $voucher_discount = collect($facturesToMerge)->sum('voucher_discount');
        $special_discount = collect($facturesToMerge)->sum('special_discount');
        $grand_total = $subtotal + $tax + $materai - $coupon_discount - $voucher_discount - $special_discount;

        // Pilihan kolom merge
        $factureOption = collect($facturesToMerge)->firstWhere('id', $mergeOption['inv_date']) ?? $facturesToMerge[0];
        $vehicleOption = collect($facturesToMerge)->firstWhere('id', $mergeOption['vehicle_number']) ?? $facturesToMerge[0];
        $spkOption = collect($facturesToMerge)->firstWhere('id', $mergeOption['spk_no']) ?? $facturesToMerge[0];

        $rows[] = [
            'date' => $factureOption->date,
            'invoice_no' => $facturesToMerge[0]->no . '-M',
            'vehicle_number' => $vehicleOption->work_order_detail->vehicle_detail->vehicle_number ?? '-',
            'note' => $spkOption->recap ? $spkOption->recap->note : '-',
            'amount' => $grand_total,
        ];
        $total += $grand_total;
    }

    // 3. Tampilkan facture lain yang tidak di-merge (dan tidak split)
    foreach ($recap->items as $item) {
        $facture = $item->work_order_facture;
        if (!$facture) continue;
        $splits = \App\Models\WorkOrderFactureSplitPrint::where('work_order_facture_id', $facture->id)->count();
        if ($splits > 0) continue;
        if (in_array($facture->id, $mergeFactureIds)) continue; // sudah di-merge
        $rows[] = [
            'date' => $item->date,
            'invoice_no' => $facture->no,
            'vehicle_number' => $facture->work_order_detail->vehicle_detail->vehicle_number ?? '-',
            'note' => $item->note,
            'amount' => $facture->grand_total,
        ];
        $total += $facture->grand_total;
    }

    // 4. Tampilkan split print (jika ada)
    foreach ($recap->items as $item) {
        $facture = $item->work_order_facture;
        if (!$facture) continue;
        $splits = \App\Models\WorkOrderFactureSplitPrint::where('work_order_facture_id', $facture->id)->orderBy('split_number')->get();
        if ($splits->count()) {
            foreach ($splits as $split) {
                $split_no = $facture->no . '-' . $split->split_number;
                $parts = $facture->parts->whereIn('id', $split->parts ?? []);
                $services = $facture->services->whereIn('id', $split->services ?? []);
                $subtotal_split = $parts->sum('subtotal') + $services->sum('subtotal');
                $grand_total_split = $subtotal_split
                    + $facture->tax
                    + $facture->materai
                    - $facture->coupon_discount
                    - $facture->voucher_discount
                    - $facture->special_discount;

                $rows[] = [
                    'date' => $item->date,
                    'invoice_no' => $split_no,
                    'vehicle_number' => $facture->work_order_detail->vehicle_detail->vehicle_number ?? '-',
                    'note' => $item->note,
                    'amount' => $grand_total_split,
                ];
                $total += $grand_total_split;
            }
        }
    }

    $data['data'] = $recap;
    $data['rows'] = $rows;
    $data['total'] = $total;

    //return view('pdf.wo_recap', $data);
    $pdf = \PDF::loadView('pdf.wo_recap', $data);
    return $pdf->stream('Work Order Facture Recap '.$recap->no.'.pdf');
}
}
