<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class OrderPartExport implements FromView, WithEvents
{
    public function __construct($request)
    {
        $this->request = $request;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                foreach (range('A', 'G') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
            },
        ];
    }

    public function view(): View
    {
        $request = $this->request;
        $branchId = $request->branch_id;

        // Ambil part_id yang ada di inventories untuk branch ini
        $partIds = \App\Models\Inventory::where('branch_id', $branchId)
            ->distinct()
            ->pluck('part_id')
            ->toArray();

        // Ambil semua PartBranch yang sesuai
        $allRows = \App\Models\PartBranch::with(['part', 'branch'])
            ->where('branch_id', $branchId)
            ->whereIn('part_id', $partIds)
            ->whereHas('part', function($q) use ($request) {
                if (!empty($request->part_code)) {
                    $q->where('code', 'ilike', '%' . $request->part_code . '%');
                }
                if (!empty($request->part_name)) {
                    $q->where('part_name', 'ilike', '%' . $request->part_name . '%');
                }
            })
            ->when(!empty($request->moving_analysis), function($q) use ($request) {
                $q->where('moving_analysis', $request->moving_analysis);
            })
            ->when(!empty($request->abc_revenue), function($q) use ($request) {
                $q->where('abc_revenue', $request->abc_revenue);
            })
            ->when(!empty($request->abc_quantity), function($q) use ($request) {
                $q->where('abc_quantity', $request->abc_quantity);
            })
            ->with(['part.purchaseOrderItems.purchase_order.supplier'])
            ->get();

        // Filter: hanya tampil jika minimum_stock >= on hand
        $filteredRows = $allRows->filter(function ($pb) {
            $part = $pb->part;
            $onHand = \App\Models\Inventory::getInventoryDataByPartId($part->id, $pb->branch_id);

            $isDeathStock = strtolower($pb->moving_analysis) === 'death stock';
            $validMinStock = !is_null($pb->minimum_stock) && $pb->minimum_stock !== '';

            if ($isDeathStock) {
                // Death stock: tampilkan hanya jika minimum_stock > 1 dan minimum_stock > on hand
                return $validMinStock && $pb->minimum_stock > 1 && $pb->minimum_stock > $onHand;
            } else {
                // Selain death stock: tampilkan jika minimum_stock > on hand
                return $validMinStock && $pb->minimum_stock > $onHand;
            }
        })->values();

        // Transform data
        $rows = $filteredRows->map(function ($pb) {
            $part = $pb->part;

            // Ambil semua purchase_order_items untuk part ini
            $waitingDeliveryItems = $part->purchaseOrderItems
                ->filter(function ($item) {
                    return $item->purchase_order && $item->purchase_order->status === 'waiting_delivery';
                });

            $pending_qty_sum = $waitingDeliveryItems->sum('qty');
            $pending_qty_receive = $waitingDeliveryItems->sum('qty_receive');
            return (object)[
                'code' => $part->code,
                'part_name' => $part->part_name,
                'stock' => \App\Models\Inventory::getInventoryDataByPartId($part->id, $pb->branch_id),
                'pending_qty_sum' => $pending_qty_sum,
                'pending_qty_receive' => $pending_qty_receive,
                'purchase_order_items' => $waitingDeliveryItems->values(),
                'minimum_stock' => $pb->minimum_stock,
                'maximum_stock' => $pb->maximum_stock,
                'reorder_point' => $pb->reorder_point,
                'stock_level' => $pb->stock_level,
                'moving_analysis' => $pb->moving_analysis,
                'abc_revenue' => $pb->abc_revenue,
                'abc_quantity' => $pb->abc_quantity,
                'type_order' => $pb->type_order ?? '-',
            ];
        });

        return view('export.order_part', [
            'parts' => $rows,
            'title' => 'Order Part',
            'request' => $request
        ]);
    }
}