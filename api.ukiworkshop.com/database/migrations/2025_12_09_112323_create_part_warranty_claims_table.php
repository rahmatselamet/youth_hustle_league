<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartWarrantyClaimsTable extends Migration
{
    public function up()
    {
        Schema::create('part_warranty_claims', function (Blueprint $table) {
            $table->id();
            $table->string('no')->unique();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('part_id');
            $table->integer('qty');
            $table->integer('price');
            $table->integer('amount');
            $table->unsignedBigInteger('purchase_order_id')->nullable();
            $table->unsignedBigInteger('supplier_id');
            $table->enum('method', ['exchange_goods', 'money_back', 'cut_bills']);
            $table->unsignedBigInteger('approval_id')->nullable();
            $table->enum('status', ['pending', 'waiting_approval', 'rejected', 'waiting_supplier', 'done', 'cancel'])->default('pending');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('employee_id')->references('id')->on('users');
            $table->foreign('part_id')->references('id')->on('parts');
            $table->foreign('purchase_order_id')->references('id')->on('purchase_orders');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
            $table->foreign('approval_id')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('part_warranty_claims');
    }
}