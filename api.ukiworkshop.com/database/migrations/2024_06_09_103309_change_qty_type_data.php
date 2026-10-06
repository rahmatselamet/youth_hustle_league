<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeQtyTypeData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->float('qty')->change();
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->float('qty')->change();
        });

        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->float('qty')->change();
        });

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->float('qty')->change();
        });

        Schema::table('purchase_order_receive_items', function (Blueprint $table) {
            $table->float('qty')->change();
        });

        Schema::table('sales_order_facture_items', function (Blueprint $table) {
            $table->float('qty')->change();
        });

        Schema::table('work_order_facture_parts', function (Blueprint $table) {
            $table->float('qty')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->integer('qty')->change();
        });

        Schema::table('inventories', function (Blueprint $table) {
            $table->integer('qty')->change();
        });

        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->integer('qty')->change();
        });

        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->integer('qty')->change();
        });

        Schema::table('purchase_order_receive_items', function (Blueprint $table) {
            $table->integer('qty')->change();
        });

        Schema::table('sales_order_facture_items', function (Blueprint $table) {
            $table->integer('qty')->change();
        });

        Schema::table('work_order_facture_parts', function (Blueprint $table) {
            $table->integer('qty')->change();
        });
    }
}
