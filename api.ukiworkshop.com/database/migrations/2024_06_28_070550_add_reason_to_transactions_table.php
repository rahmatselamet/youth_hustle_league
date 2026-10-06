<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReasonToTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('work_order_factures', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('sales_order_factures', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('purchase_order_receives', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('purchase_order_factures', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('outcomes', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });

        Schema::table('outcome_factures', function (Blueprint $table) {
            $table->text("cancel_reason")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        Schema::table('work_order_factures', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        Schema::table('sales_order_factures', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        Schema::table('purchase_order_receives', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        Schema::table('purchase_order_factures', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        Schema::table('outcomes', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });

        Schema::table('outcome_factures', function (Blueprint $table) {
            $table->dropColumn("cancel_reason");
        });
    }
}
