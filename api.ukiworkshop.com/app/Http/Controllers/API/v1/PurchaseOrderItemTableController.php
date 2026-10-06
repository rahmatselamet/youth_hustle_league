<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\PurchaseOrderItem;
use Illuminate\Http\Request;

class PurchaseOrderItemTableController extends Controller
{
    public function index(Request $request)
    {
        $items = PurchaseOrderItem::with([
            'purchase_order',
            'part',
            'latest_receive_item',
            'latest_facture_item',
            'latest_facture'
        ])
        ->filter($request)
        ->order($request)
        ->get();

        $data = $items->map(function ($item) {
            return [
                'date' => optional($item->purchase_order)->date,
                'document_code' => optional($item->purchase_order)->document_code,
                'part_code' => optional($item->part)->code,
                'part_name' => optional($item->part)->part_name,
                'qty' => $item->qty,
                'price' => $item->price,
                'total' => $item->qty * $item->price,
                'supplier_name' => optional($item->purchase_order->supplier)->name ?? null,
                'status_received' => $item->purchase_order->status ?? null,
                'status_payment' => $item->purchase_order->status_payment ?? null,
                'last_receive_date' => optional($item->latest_receive_item)->created_at,
                'last_receive_qty' => optional($item->latest_receive_item)->qty,
                'last_facture_no' => optional($item->latest_facture)->facture_number,
                'last_facture_date' => optional($item->latest_facture)->date,
                'last_facture_total' => optional($item->latest_facture_item)->price,
            ];
        });

        return response()->json($data);
    }
}
