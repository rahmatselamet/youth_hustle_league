<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCutBillsTable extends Migration
{
    public function up()
    {
        Schema::create('cut_bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('part_warranty_claim_id');
            $table->unsignedBigInteger('supplier_id');
            $table->string('note')->nullable();
            $table->string('file')->nullable();
            $table->integer('amount')->default(0);
            $table->timestamps();

            $table->foreign('part_warranty_claim_id')->references('id')->on('part_warranty_claims')->onDelete('cascade');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cut_bills');
    }
}