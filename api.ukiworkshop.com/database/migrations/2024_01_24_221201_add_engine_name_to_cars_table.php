<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEngineNameToCarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->string('engine_name')->after('model')->nullable(); // Sesuaikan 'existing_column_name' dengan nama kolom yang sudah ada jika diperlukan
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->string('maximum_discount', 6)->change();
            $table->string('length', 6)->change();
            $table->string('width', 6)->change();
            $table->string('height', 6)->change();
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
            $table->dropColumn('engine_name');
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->integer('maximum_discount')->change();
            $table->integer('length')->change();
            $table->integer('width')->change();
            $table->integer('height')->change();
        });
    }
}
