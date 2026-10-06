<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyRecapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_facture_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable()->change();
            $table->date("end_date")->nullable()->change();
        });

        Schema::table('sales_order_facture_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable()->change();
            $table->date("end_date")->nullable()->change();
        });

        Schema::table('purchase_order_facture_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable()->change();
            $table->date("end_date")->nullable()->change();
        });

        Schema::table('coupon_service_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable()->change();
            $table->date("end_date")->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_order_facture_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable(false)->change();
            $table->date("end_date")->nullable(false)->change();
        });

        Schema::table('sales_order_facture_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable(false)->change();
            $table->date("end_date")->nullable(false)->change();
        });

        Schema::table('purchase_order_facture_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable(false)->change();
            $table->date("end_date")->nullable(false)->change();
        });

        Schema::table('coupon_service_recaps', function (Blueprint $table) {
            $table->date("start_date")->nullable(false)->change();
            $table->date("end_date")->nullable(false)->change();
        });
    }
}
