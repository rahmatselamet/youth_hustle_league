<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartPurchaseOrderChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_purchase_order_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("part_id"); // Use unsignedBigInteger for foreign keys
            $table->foreign('part_id')->references('id')->on('parts'); // Define the foreign key relationship
            $table->unsignedBigInteger("purchase_order_id"); // Use unsignedBigInteger for foreign keys
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders'); // Define the foreign key relationship
            $table->date('date');
            $table->boolean('is_checked')->default(false);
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
        Schema::dropIfExists('part_purchase_order_checklists');
    }
}
