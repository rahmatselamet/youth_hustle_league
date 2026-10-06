<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CutBill;

class CutBillController extends Controller
{
    public function index(Request $request)
    {
        $query = CutBill::with('claim');
        if ($request->has('part_warranty_claim_id')) {
            $query->where('part_warranty_claim_id', $request->part_warranty_claim_id);
        }
        if ($request->has('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }
        if ($request->has('status_claim')) {
            $query->whereHas('claim', function($q) use ($request) {
                $q->where('status', $request->status_claim);
            });
        }
        // Tambahan: hanya tampilkan cut bills yang belum dihubungkan ke PO Facture
        if ($request->has('purchase_order_facture_id')) {
            if ($request->purchase_order_facture_id === null || $request->purchase_order_facture_id === 'null') {
                $query->whereNull('purchase_order_facture_id');
            } else {
                $query->where('purchase_order_facture_id', $request->purchase_order_facture_id);
            }
        }
        return response()->json([
            'data' => [
                'data' => $query->get()
            ]
        ]);
    }
}