<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorrectionPriceCheckTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('correction_price_check', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('purchase_facture_id');
        $table->unsignedBigInteger('supplier_id');
        $table->unsignedBigInteger('part_id');
        $table->string('code')->nullable();
        $table->string('barcode')->nullable();
        $table->decimal('price', 10, 2)->default(0); // base price saat klik Yes
        $table->decimal('hpp', 10, 2)->default(0);   // correction price sebelumnya
        $table->boolean('is_yes')->default(true);   // user klik Yes
        $table->unsignedBigInteger('yes_by_id')->nullable(); // user yang klik yes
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
        Schema::dropIfExists('correction_price_check');
    }
}
