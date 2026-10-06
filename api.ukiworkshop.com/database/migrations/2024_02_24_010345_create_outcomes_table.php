<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutcomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outcomes', function (Blueprint $table) {
            $table->id();
            $table->string('no')->unique()->nullable(); // String U *
            $table->unsignedBigInteger('employee_id'); // Integer*
            $table->json('employee_detail');
            $table->text('note');
            $table->double('request_amount'); // Double *
            $table->unsignedBigInteger('payment_method_id'); // Integer*
            $table->json('payment_method_detail');
            $table->json('payment_detail');
            $table->unsignedBigInteger('wallet_id'); // Integer*
            $table->unsignedBigInteger('outcome_purpose_id')->nullable();
            $table->string('wo_number')->nullable();
            $table->string('status')->default('Pending'); // String Def Pending
            $table->timestamps();
            $table->unsignedBigInteger('kasir_id'); // Integer*
            $table->json('kasir_detail');

            // Foreign Keys
            $table->foreign('employee_id')->references('id')->on('users');
            $table->foreign('payment_method_id')->references('id')->on('payment_methods');
            $table->foreign('wallet_id')->references('id')->on('wallets');
            $table->foreign('outcome_purpose_id')->references('id')->on('outcome_purposes');
            $table->foreign('kasir_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('outcomes');
    }
}

