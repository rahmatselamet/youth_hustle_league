<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('barcode')->nullable();
            $table->string('part_name');
            $table->integer('division_id');
            $table->integer('sub_division_id');
            $table->integer('brand_id');
            $table->string('grade');
            $table->integer('on_hand');
            $table->integer('price');
            $table->integer('maximum_discount');
            $table->integer('minimum_stock');
            $table->integer('maximum_stock');
            $table->string('unit');
            $table->string('dimension');
            $table->integer('weight');
            $table->string('location1');
            $table->string('location2')->nullable();
            $table->string('supplier');
            $table->string('photo');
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
        Schema::dropIfExists('inventories');
    }
}
