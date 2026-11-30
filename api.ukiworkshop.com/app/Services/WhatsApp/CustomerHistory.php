<?php

namespace App\Services\WhatsApp;

use App\Models\SalesOrder;
use App\Models\SalesOrderFacture;

class CustomerHistory
{
    /**
     * Ringkasan riwayat pelanggan: faktur terakhir (status != cancel),
     * fallback ke sales order kalau belum ada faktur.
     */
    public function summary($customer, $branchId = null)
    {
        $limit = (int) config('services.whatsapp.history_limit', 5);

        $result = [
            'source' => 'none',
            'lines' => [],
            'parts' => [],
            'dominant_part_id' => null,
        ];

        $factures = SalesOrderFacture::with('items')
            ->where('customer_id', $customer->id)
            ->where('status', '!=', 'cancel')
            ->when($branchId, function ($query) use ($branchId) {
                $query->where('branch_id', $branchId);
            })
            ->orderByDesc('date')
            ->limit($limit)
            ->get();

        $rows = [];

        if ($factures->count()) {
            $result['source'] = 'facture';

            foreach ($factures as $facture) {
                $items = [];

                foreach ($facture->items as $item) {
                    $name = data_get($item->part_detail, 'part_name', 'item ' . $item->part_id);
                    $items[] = $name . ' x' . (int) $item->qty;
                    $this->collectPart($rows, (int) $item->part_id, $name, (int) $item->qty, $facture->date);
                }

                $result['lines'][] = ($facture->date ? substr((string) $facture->date, 0, 10) : '-')
                    . ' (' . $facture->no . '): ' . implode(', ', $items);
            }
        } else {
            $orders = SalesOrder::with('items.part')
                ->where('customer_id', $customer->id)
                ->where('status', '!=', 'cancel')
                ->orderByDesc('date')
                ->limit($limit)
                ->get();

            if ($orders->count()) {
                $result['source'] = 'sales_order';
            }

            foreach ($orders as $order) {
                $items = [];

                foreach ($order->items as $item) {
                    $name = $item->part ? $item->part->part_name : ('item ' . $item->part_id);
                    $items[] = $name . ' x' . (int) $item->qty;
                    $this->collectPart($rows, (int) $item->part_id, $name, (int) $item->qty, $order->date);
                }

                $result['lines'][] = ($order->date ? substr((string) $order->date, 0, 10) : '-')
                    . ' (' . $order->sales_number . '): ' . implode(', ', $items);
            }
        }

        usort($rows, function ($a, $b) {
            if ($a['count'] === $b['count']) {
                return strcmp((string) $b['last_date'], (string) $a['last_date']);
            }

            return $b['count'] <=> $a['count'];
        });

        foreach ($rows as $index => $row) {
            $row['qty_avg'] = $row['count'] > 0 ? round($row['qty_total'] / $row['count'], 1) : 0;
            $rows[$index] = $row;
        }

        $result['parts'] = $rows;

        if (count($rows)) {
            $result['dominant_part_id'] = $rows[0]['part_id'];
        }

        return $result;
    }

    private function collectPart(array &$rows, $partId, $name, $qty, $date)
    {
        $date = $date ? substr((string) $date, 0, 10) : null;

        foreach ($rows as $index => $row) {
            if ($row['part_id'] === $partId) {
                $rows[$index]['count']++;
                $rows[$index]['qty_total'] += $qty;
                if ($rows[$index]['qty_last'] === null) {
                    $rows[$index]['qty_last'] = $qty;
                }
                if ($rows[$index]['last_date'] === null) {
                    $rows[$index]['last_date'] = $date;
                }
                return;
            }
        }

        $rows[] = [
            'part_id' => $partId,
            'name' => $name,
            'count' => 1,
            'qty_total' => $qty,
            'qty_last' => $qty,
            'last_date' => $date,
            'qty_avg' => 0,
        ];
    }
}
