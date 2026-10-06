<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsumableItemsTable extends Migration
{
    public function up()
    {
        Schema::create('consumable_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('consumable_id');
            $table->unsignedBigInteger('part_id');
            $table->json('part_detail');
            $table->integer('qty');
            $table->double('subtotal');
            $table->string('note')->nullable();
            $table->string('status');
            $table->timestamps();

            $table->foreign('consumable_id')->references('id')->on('consumables')->onDelete('cascade');
            $table->foreign('part_id')->references('id')->on('parts')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('consumable_items');
    }
}
