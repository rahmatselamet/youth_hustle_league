<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerDepositIdToSalesOrderFacturePaymentTable extends Migration
{
    public function up()
    {
        Schema::table('sales_order_facture_payment', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_deposit_id')->nullable()->after('payment_method_id');
        });
    }

    public function down()
    {
        Schema::table('sales_order_facture_payment', function (Blueprint $table) {
            $table->dropColumn('customer_deposit_id');
        });
    }
}