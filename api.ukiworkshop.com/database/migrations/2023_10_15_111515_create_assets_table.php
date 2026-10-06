<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_number');
            $table->string('invoice_number')->nullable();
            $table->string('supplier');
            $table->string('name');
            $table->string('brand');
            $table->string('model');
            $table->string('type');
            $table->string('serial_number');
            $table->integer('acquisition_value');
            $table->integer('residual_value');
            $table->string('asset_location');
            $table->integer('asset_type_id');
            $table->date('purchase_date');
            $table->date('usedby_date');
            $table->string('condition');
            $table->string('acquisition_method');
            $table->string('economic_age');
            $table->string('note')->nullable();
            $table->string('photo')->nullable();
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
        Schema::dropIfExists('assets');
    }
}
