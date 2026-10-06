<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateServiceTimeColumnInServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Mengubah tipe data kolom service_time menjadi decimal
        Schema::table('services', function (Blueprint $table) {
            $table->string('service_time')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Jika perlu mengembalikan tipe data sebelumnya, bisa diimplementasikan di sini
        // Contoh:
        Schema::table('services', function (Blueprint $table) {
            $table->integer('service_time')->change();
        });
    }
}
