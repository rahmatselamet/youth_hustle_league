<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderReceiveItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_receive_items', function (Blueprint $table) {
            $table->id();
            $table->integer("purchase_order_receive_id");
            $table->integer("purchase_order_id");
            $table->integer("purchase_order_items_id");
            $table->integer("part_id");
            $table->string("part_name");
            $table->text("part_detail");
            $table->integer("qty");
            $table->double("price");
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
        Schema::dropIfExists('purchase_order_receive_items');
    }
}
