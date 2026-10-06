<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerDepositRefundsTable extends Migration
{
    public function up()
    {
        Schema::create('customer_deposit_refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('customer_deposit_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('wallet_id');
            $table->integer('amount');
            $table->string('note')->nullable();
            $table->string('file'); // wajib
            $table->string('status')->default('waiting_approval'); // waiting_approval, approve, reject
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();

            $table->foreign('customer_deposit_id')->references('id')->on('customer_deposits')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('customer_deposit_refunds');
    }
}