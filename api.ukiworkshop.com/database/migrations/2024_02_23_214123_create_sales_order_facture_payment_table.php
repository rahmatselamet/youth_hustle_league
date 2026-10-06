<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrderFacturePaymentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_order_facture_payment', function (Blueprint $table) {
            $table->id();
            $table->string('no')->unique()->nullable();
            $table->unsignedBigInteger('sales_order_id');
            $table->unsignedBigInteger('sales_order_facture_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->json('payment_method_detail');
            $table->json('payment_detail')->nullable();
            $table->unsignedBigInteger('wallet_id');
            $table->timestamps();
            $table->timestamp('date')->nullable();
            $table->string('note')->nullable();
            $table->double('payment_amount');

            // Foreign Keys
            $table->foreign('sales_order_id')->references('id')->on('sales_orders')->onDelete('cascade');
            $table->foreign('sales_order_facture_id')->references('id')->on('sales_order_factures')->onDelete('cascade');
            $table->foreign('payment_method_id')->references('id')->on('payment_methods')->onDelete('cascade');
            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales_order_facture_payment');
    }
}
