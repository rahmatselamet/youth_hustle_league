<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFieldsVehicle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('color');
            $table->text('brand_detail')->nullable();
            $table->integer('type_id')->default(0);
            $table->text('type_detail')->nullable();
            $table->integer('model_id')->default(0);
            $table->text('model_detail')->nullable();
            $table->integer('color_id')->default(0);
            $table->text('color_detail')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('type_id');
            $table->dropColumn('model_id');
            $table->dropColumn('color_id');
            $table->dropColumn('brand_detail');
            $table->dropColumn('type_detail');
            $table->dropColumn('model_detail');
            $table->dropColumn('color_detail');
            $table->string('color')->nullable();
        });
    }
}
