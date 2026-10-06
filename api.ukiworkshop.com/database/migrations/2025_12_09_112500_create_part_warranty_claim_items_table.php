<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartWarrantyClaimItemsTable extends Migration
{
    public function up()
    {
        Schema::create('part_warranty_claim_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('part_warranty_claim_id');
            $table->unsignedBigInteger('part_id');
            $table->string('barcode')->nullable();
            $table->string('part_name');
            $table->integer('qty');
            $table->integer('price');
            $table->integer('amount');
            $table->timestamps();

            $table->foreign('part_warranty_claim_id')->references('id')->on('part_warranty_claims')->onDelete('cascade');
            $table->foreign('part_id')->references('id')->on('parts');
        });

        // Drop kolom di tabel utama
        Schema::table('part_warranty_claims', function (Blueprint $table) {
            $table->dropColumn(['part_id', 'qty', 'price', 'amount']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('part_warranty_claim_items');
        Schema::table('part_warranty_claims', function (Blueprint $table) {
            $table->unsignedBigInteger('part_id')->nullable();
            $table->integer('qty')->nullable();
            $table->integer('price')->nullable();
            $table->integer('amount')->nullable();
        });
    }
}
