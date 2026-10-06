<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasePartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_parts', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number');
            $table->string('reference_number')->nullable();
            $table->dateTime('date');
            $table->integer('branch_id');
            $table->integer('supplier_id');
            $table->double('subtotal');
            $table->double('discount');
            $table->double('grand_total');
            $table->text('note');
            $table->integer('status_payment')->default(0);
            $table->integer('status_delivery')->default(0);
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
        Schema::dropIfExists('purchase_parts');
    }
}
