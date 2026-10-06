<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesOrderFactureItemsTable extends Migration
{
    public function up()
    {
        Schema::create('sales_order_facture_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sales_order_facture_id');
            $table->unsignedBigInteger('part_id');
            $table->json('part_detail');
            $table->integer('qty');
            $table->decimal('price', 10, 0);
            $table->decimal('subtotal', 10, 0);
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('sales_order_facture_id')->references('id')->on('sales_order_factures')->onDelete('cascade');
            $table->foreign('part_id')->references('id')->on('parts')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_order_facture_items');
    }
}

