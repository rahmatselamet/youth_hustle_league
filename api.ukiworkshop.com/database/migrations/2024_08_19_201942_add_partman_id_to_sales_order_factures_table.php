<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPartmanIdToSalesOrderFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_order_factures', function (Blueprint $table) {
            $table->integer("partman_id")->default(0);
            $table->text("partman_detail")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_order_factures', function (Blueprint $table) {
            $table->dropColumn("partman_id");
            $table->dropColumn("partman_detail");
        });
    }
}
