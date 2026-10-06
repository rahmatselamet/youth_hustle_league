<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrderFactureTable extends Migration
{
    public function up()
    {
        Schema::create('sales_order_factures', function (Blueprint $table) {
            $table->id();
            $table->string('no')->unique()->nullable();
            $table->unsignedBigInteger('sales_order_id');
            $table->unsignedBigInteger('customer_id');
            $table->json('customer_detail');
            $table->date('date');
            $table->date('expired_at');
            $table->string('note')->nullable();
            $table->decimal('subtotal',10,0);
            $table->decimal('grand_total',10,0);
            $table->string('status');
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('sales_order_id')->references('id')->on('sales_orders')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_order_factures');
    }
}

