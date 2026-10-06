<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("code");
            $table->string("brand");
            $table->string("type")->nullable();
            $table->string("model")->nullable();
            $table->integer("cc")->nullable();
            $table->integer("cylinder")->nullable();
            $table->integer("year")->nullable();
            $table->string("status")->default("aktif");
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
        Schema::dropIfExists('brands');
    }
}
