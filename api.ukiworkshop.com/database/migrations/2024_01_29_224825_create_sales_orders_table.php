<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->string('sales_number')->unique()->nullable();
            $table->string('wo_number')->nullable();
            $table->unsignedBigInteger('customer_type_id');
            $table->unsignedBigInteger('customer_id');
            $table->json('customer_detail');
            $table->date('date');
            $table->string('note')->nullable();
            $table->double('subtotal');
            $table->double('discount')->default(0);
            $table->double('grand_total');
            $table->string('status');

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('customer_type_id')->references('id')->on('customer_types');
            $table->foreign('customer_id')->references('id')->on('customers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales_orders');
    }
}
