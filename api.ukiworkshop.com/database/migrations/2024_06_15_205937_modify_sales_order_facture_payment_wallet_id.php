<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifySalesOrderFacturePaymentWalletId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_order_facture_payment', function (Blueprint $table) {
            $table->dropForeign('sales_order_facture_payment_wallet_id_foreign');
            $table->integer("wallet_id")->default(0)->change();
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
            $table->integer("wallet_id")->change();
        });
    }
}
