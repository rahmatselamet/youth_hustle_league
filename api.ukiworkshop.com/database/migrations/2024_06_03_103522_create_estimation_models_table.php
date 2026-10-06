<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstimationModelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estimation_models', function (Blueprint $table) {
            $table->id();
            $table->integer("estimation_id");
            $table->integer("model_id");
            $table->text("model_detail");
            $table->timestamps();
        });

        Schema::table('estimations', function (Blueprint $table) {
            $table->dropColumn("model_id");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('estimation_models');

        Schema::table('estimations', function (Blueprint $table) {
            $table->integer("model_id")->nullable();
        });
    }
}
