<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBudgetPredictionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('budget_predictions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("branch_id"); // Use unsignedBigInteger for foreign keys
            $table->foreign('branch_id')->references('id')->on('branches'); // Define the foreign key relationship
            $table->string('type'); //outcome,purchase_order,unit,revenue,service,part,sales_order,net
            $table->integer('amount');
            $table->integer('quarter');
            $table->integer('year');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('budget_predictions');
    }
}
