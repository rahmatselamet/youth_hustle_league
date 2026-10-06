<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBranchToSoAndSoFactureTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->integer("branch_id")->default(0);
        });

        Schema::table('sales_order_factures', function (Blueprint $table) {
            $table->integer("branch_id")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn("branch_id");
        });

        Schema::table('sales_order_factures', function (Blueprint $table) {
            $table->dropColumn("branch_id");
        });
    }
}
