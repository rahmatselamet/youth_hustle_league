<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceBranchesTable extends Migration
{
    public function up()
    {
        Schema::create('service_branches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('branch_id');
            $table->decimal('price', 15, 2)->default(0); // rubah kode jadi ini $table->integer('price')->default(0);
            $table->timestamps();

            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->unique(['service_id', 'branch_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_branches');
    }
}