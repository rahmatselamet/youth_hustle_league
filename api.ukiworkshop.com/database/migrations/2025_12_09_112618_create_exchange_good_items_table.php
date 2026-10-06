<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExchangeGoodItemsTable extends Migration
{
    public function up()
    {
        Schema::create('exchange_good_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('part_warranty_claim_id');
            $table->unsignedBigInteger('part_id');
            $table->string('barcode')->nullable();
            $table->string('part_name')->nullable();
            $table->integer('qty')->default(1);
            $table->integer('price')->default(0);
            $table->integer('amount')->default(0);
            $table->timestamps();

            $table->foreign('part_warranty_claim_id')->references('id')->on('part_warranty_claims')->onDelete('cascade');
            $table->foreign('part_id')->references('id')->on('parts')->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('exchange_good_items');
    }
}
