<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionColumnOnBranches extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->integer('number_of_employees')->nullable();
            $table->string('map_point')->nullable();
            $table->string('total_land_area')->nullable();
            $table->string('main_voltage')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn('number_of_employees');
            $table->dropColumn('map_point');
            $table->dropColumn('total_land_area');
            $table->dropColumn('main_voltage');
        });
    }

}
