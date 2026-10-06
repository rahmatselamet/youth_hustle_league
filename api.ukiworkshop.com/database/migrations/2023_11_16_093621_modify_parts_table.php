<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->integer('brand_id')->default(0)->change();
            $table->integer('sub_division_id')->default(0)->change();
            $table->string('location1')->nullable()->change();
            $table->string('location2')->nullable()->change();
            $table->string('photo')->nullable()->change();
            $table->string('weight')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->integer('brand_id')->default(0)->change();
            $table->integer('sub_division_id')->default(0)->change();
            $table->string('location1')->nullable()->change();
            $table->string('location2')->nullable()->change();
            $table->string('photo')->nullable()->change();
            $table->string('weight')->nullable()->change();
        });
    }
}
