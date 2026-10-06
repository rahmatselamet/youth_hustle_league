<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyCarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('brand');
            $table->integer('type_id')->default(0);
            $table->integer('brand_id')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn('type_id');
            $table->dropColumn('brand_id');
            $table->string('type')->default(0);
            $table->string('brand')->default(0);
        });
    }
}
