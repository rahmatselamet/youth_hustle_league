<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPurchaseOrderFactureIdToCutBillsTable extends Migration
{
    public function up()
    {
        Schema::table('cut_bills', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_facture_id')->nullable();
            $table->foreign('purchase_order_facture_id')->references('id')->on('purchase_order_factures')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('cut_bills', function (Blueprint $table) {
            $table->dropForeign(['purchase_order_facture_id']);
            $table->dropColumn('purchase_order_facture_id');
        });
    }
}