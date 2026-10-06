<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToPurchaseOrderFactureItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_item_id')->nullable();
            $table->unsignedBigInteger('purchase_order_receive_item_id')->nullable();
            $table->unsignedBigInteger('po_receive_source_id')->nullable();

            $table->foreign('purchase_order_item_id')->references('id')->on('purchase_order_items')->onDelete('cascade');
            $table->foreign('purchase_order_receive_item_id')->references('id')->on('purchase_order_receive_items')->onDelete('cascade');
            $table->foreign('po_receive_source_id')->references('id')->on('po_receive_sources')->onDelete('cascade');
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
            $table->dropForeign(['purchase_order_item_id']);
            $table->dropForeign(['purchase_order_receive_item_id']);
            $table->dropForeign(['po_receive_source_id']);

            $table->dropColumn('purchase_order_item_id');
            $table->dropColumn('purchase_order_receive_item_id');
            $table->dropColumn('po_receive_source_id');
        });
    }
}
