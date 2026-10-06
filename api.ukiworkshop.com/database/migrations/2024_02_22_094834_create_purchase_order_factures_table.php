<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrderFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_factures', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no")->unique();
            $table->date("date");
            $table->date("expired_at");
            $table->integer("purchase_order_id");
            $table->integer('supplier_id');
            $table->text('supplier_detail');
            $table->text('note')->nullable();
            $table->double('subtotal');
            $table->double('discount')->default(0);
            $table->double('grand_total');
            $table->integer("partman_id");
            $table->text("partman_detail");
            $table->string("status")->default('waiting_payment');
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
        Schema::dropIfExists('purchase_order_factures');
    }
}
