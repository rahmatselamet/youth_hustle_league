<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            Schema::dropIfExists('purchase_parts');
            Schema::dropIfExists('purchase_part_items');
            Schema::dropIfExists('purchases');
            Schema::dropIfExists('purchase_items');
            Schema::dropIfExists('sales_parts');
            Schema::dropIfExists('sales_part_items');
            
            $table->id();
            $table->integer('branch_id');
            $table->string('no')->unique()->nullable();
            $table->integer('wo_id')->nullable();
            $table->string('supplier_type');
            $table->unsignedBigInteger('supplier_id');
            $table->text('supplier_detail');
            $table->date('date');
            $table->date('expired_at');
            $table->text('note')->nullable();
            $table->double('subtotal');
            $table->double('discount')->default(0);
            $table->double('grand_total');
            $table->double('request_amount')->default(0);
            $table->integer('partman_id')->nullable();
            $table->text('partman_detail')->nullable();
            $table->integer('kabeng_id')->nullable();
            $table->text('kabeng_detail')->nullable();
            $table->integer('kasir_id')->nullable();
            $table->text('kasir_detail')->nullable();
            $table->string('status')->default("pending");
            $table->string('status_payment')->default("waiting_facture");
            $table->text('reject_reason')->nullable();
            $table->timestamps();

            $table->foreign('supplier_id')->references('id')->on('suppliers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_orders');
    }
}
