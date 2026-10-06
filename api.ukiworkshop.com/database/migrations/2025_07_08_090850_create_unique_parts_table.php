<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUniquePartsTable extends Migration
{
    public function up()
    {
        Schema::create('unique_parts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('division_id');
            $table->unsignedBigInteger('type_of_part_id');
            $table->unsignedBigInteger('part_id');
            $table->string('code')->unique();
            $table->string('name');
            $table->string('other_name')->nullable();
            $table->integer('on_hand')->default(0);
            $table->integer('price')->default(0);
            $table->unsignedBigInteger('branch_id');
            $table->timestamps();

            $table->foreign('division_id')->references('id')->on('divisions')->onDelete('restrict');
            $table->foreign('type_of_part_id')->references('id')->on('type_of_parts')->onDelete('restrict');
            $table->foreign('part_id')->references('id')->on('parts')->onDelete('restrict');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::dropIfExists('unique_parts');
    }
}