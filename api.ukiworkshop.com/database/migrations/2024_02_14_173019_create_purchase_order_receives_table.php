<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderReceivesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('po_receives');
        Schema::dropIfExists('po_receive_items');

        Schema::create('purchase_order_receives', function (Blueprint $table) {
            $table->id();
            $table->string("no")->unique();
            $table->integer("branch_id");
            $table->integer("purchase_order_id");
            $table->longText("purchase_order_detail");
            $table->integer("supplier_id");
            $table->text("supplier_detail");
            $table->timestamp("date");
            $table->integer("partman_id");
            $table->text("partman_detail");
            $table->string("status");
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
        Schema::dropIfExists('purchase_order_receives');
    }
}
