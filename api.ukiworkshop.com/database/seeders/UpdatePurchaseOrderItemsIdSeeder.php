<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdatePurchaseOrderItemsIdSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement("
            UPDATE purchase_order_facture_items pofi
            SET purchase_order_items_id = pis.purchase_order_items_id
            FROM purchase_order_factures pf
            JOIN po_receive_sources pis ON pf.purchase_order_receive_id = pis.purchase_order_receive_id
            WHERE pofi.purchase_order_facture_id = pf.id
        ");
    }
}