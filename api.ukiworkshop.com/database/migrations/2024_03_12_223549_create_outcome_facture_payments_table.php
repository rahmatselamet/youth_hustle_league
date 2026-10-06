<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutcomeFacturePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outcome_facture_payments', function (Blueprint $table) {
            $table->id();
            $table->string('no')->unique()->nullable();
            $table->unsignedBigInteger('outcome_id');
            $table->unsignedBigInteger('outcome_facture_id');
            $table->unsignedBigInteger('payment_method_id');
            $table->json('payment_method_detail')->nullable();
            $table->json('payment_detail');
            $table->unsignedBigInteger('wallet_id');
            $table->timestamp('date');
            $table->string('note')->nullable();
            $table->double('payment_amount');
            $table->timestamps();

            $table->foreign('outcome_id')->references('id')->on('outcomes');
            $table->foreign('outcome_facture_id')->references('id')->on('outcome_factures');
            $table->foreign('payment_method_id')->references('id')->on('payment_methods');
            $table->foreign('wallet_id')->references('id')->on('wallets');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('outcome_facture_payments');
    }
}
