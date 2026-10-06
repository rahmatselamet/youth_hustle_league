<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddYearEndToCarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Menambahkan kolom year_end
        Schema::table('cars', function (Blueprint $table) {
            $table->integer('year_end')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Menghapus kolom year_end jika perlu di-rollback
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn('year_end');
        });
    }
}
