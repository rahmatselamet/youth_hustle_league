<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentDetailToPoFacturePaymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_order_facture_payments', function (Blueprint $table) {
            $table->text("payment_detail")->nullable();
            $table->integer("wallet_id")->default(0);
            $table->text("wallet_detail")->nullable();
            $table->text("receipt")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_order_facture_payments', function (Blueprint $table) {
            $table->dropColumn("payment_detail");
            $table->dropColumn("wallet_id");
            $table->dropColumn("wallet_detail");
            $table->dropColumn("receipt");
        });
    }
}
