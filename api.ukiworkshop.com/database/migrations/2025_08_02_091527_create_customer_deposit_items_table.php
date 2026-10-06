<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerDepositItemsTable extends Migration
{
    public function up()
    {
        Schema::create('customer_deposit_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_deposit_id');
            $table->unsignedBigInteger('part_id');
            $table->json('part_detail');
            $table->float('qty', 16, 2)->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('subtotal', 16, 2)->default(0);
            $table->timestamps();

            $table->foreign('customer_deposit_id')->references('id')->on('customer_deposits')->onDelete('cascade');
            $table->foreign('part_id')->references('id')->on('parts')->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('customer_deposit_items');
    }
}