<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSalesOrderIdToPurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->integer("so_id")->nullable();
        });

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->integer("so_id")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn("so_id");
        });

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropColumn("so_id");
        });
    }
}
