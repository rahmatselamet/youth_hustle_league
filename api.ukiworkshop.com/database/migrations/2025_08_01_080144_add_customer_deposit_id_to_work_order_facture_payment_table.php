<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerDepositIdToWorkOrderFacturePaymentTable extends Migration
{
    public function up()
    {
        Schema::table('work_order_facture_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_deposit_id')->nullable()->after('payment_method_id');
        });
    }

    public function down()
    {
        Schema::table('work_order_facture_payments', function (Blueprint $table) {
            $table->dropColumn('customer_deposit_id');
        });
    }
}