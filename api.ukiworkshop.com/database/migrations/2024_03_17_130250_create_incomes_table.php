<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->string('no')->nullable();
            $table->date('date');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('income_purpose_id');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('source_of_funds');
            $table->decimal('amount', 10, 0);
            $table->unsignedBigInteger('wallet_id');
            $table->string('status');
            $table->timestamps();

            // Add foreign key constraints
            $table->foreign('income_purpose_id')->references('id')->on('income_purposes');
            $table->foreign('customer_id')->references('id')->on('customers');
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
        Schema::dropIfExists('incomes');
    }
}
