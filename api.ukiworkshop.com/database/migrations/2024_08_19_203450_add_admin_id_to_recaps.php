<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdminIdToRecaps extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_facture_recaps', function (Blueprint $table) {
            $table->integer("admin_id")->default(0);
        });

        Schema::table('sales_order_facture_recaps', function (Blueprint $table) {
            $table->integer("admin_id")->default(0);
        });

        Schema::table('purchase_order_facture_recaps', function (Blueprint $table) {
            $table->integer("admin_id")->default(0);
        });

        Schema::table('coupon_service_recaps', function (Blueprint $table) {
            $table->integer("admin_id")->default(0);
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
            $table->dropColumn("admin_id");
        });

        Schema::table('sales_order_facture_recaps', function (Blueprint $table) {
            $table->dropColumn("admin_id");
        });

        Schema::table('purchase_order_facture_recaps', function (Blueprint $table) {
            $table->dropColumn("admin_id");
        });

        Schema::table('coupon_service_recaps', function (Blueprint $table) {
            $table->dropColumn("admin_id");
        });
    }
}
