<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToVehicleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Menambahkan kolom baru
        Schema::table('vehicles', function (Blueprint $table) {
            $table->date('delivery_date')->nullable('transmission');
            $table->date('year_production')->nullable('delivery_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Menghapus kolom yang ditambahkan
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['delivery_date', 'year_production']);
        });
    }
}
