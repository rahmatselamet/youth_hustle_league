<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBranchIdToSalesOrderFacturePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_order_facture_payment', function (Blueprint $table) {
            $table->integer("branch_id")->default(0);
            $table->string("receipt")->nullable();
            $table->integer("kasir_id")->default(0);
            $table->text("kasir")->nullable();
            $table->text("wallet_detail")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_order_facture_payment', function (Blueprint $table) {
            $table->dropColumn("branch_id");
            $table->dropColumn("receipt");
            $table->dropColumn("kasir_id");
            $table->dropColumn("kasir");
            $table->dropColumn("wallet_detail");
        });
    }
}
