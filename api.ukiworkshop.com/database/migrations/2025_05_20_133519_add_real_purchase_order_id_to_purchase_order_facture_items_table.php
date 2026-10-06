<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRealPurchaseOrderIdToPurchaseOrderFactureItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->unsignedBigInteger('real_purchase_order_id')->nullable()->after('purchase_order_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->dropColumn('real_purchase_order_id');
        });
    }
}
