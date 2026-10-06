<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartStockOpnameChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('part_stock_opname_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("part_id"); // Use unsignedBigInteger for foreign keys
            $table->foreign('part_id')->references('id')->on('parts'); // Define the foreign key relationship
            $table->integer('year');
            $table->integer('month');
            $table->boolean('is_checked')->default(false);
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
        Schema::dropIfExists('part_stock_opname_checklists');
    }
}
