<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePartBranchesTable extends Migration
{
    public function up()
    {
        Schema::create('part_branches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('part_id');
            $table->decimal('hpp', 10, 2)->nullable();
            $table->float('price')->nullable();
            $table->float('price_partshop')->default(0);
            $table->float('price_workshop')->default(0);
            $table->string('maximum_discount', 6)->nullable();
            $table->text('type_order')->nullable();
            $table->text('remark')->nullable();
            $table->text('cheaper')->nullable();
            $table->decimal('correction_price', 10, 2)->nullable();
            $table->string('location1', 255)->nullable();
            $table->string('location2', 255)->nullable();
            $table->unsignedBigInteger('branch_id');
            $table->timestamps();

            // Foreign key
            $table->foreign('part_id')->references('id')->on('parts')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('part_branches');
    }
}
