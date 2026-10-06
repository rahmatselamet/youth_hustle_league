<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMerkHppToPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Menambahkan kolom baru
        Schema::table('parts', function (Blueprint $table) {
            $table->string('merk')->nullable()->after('barcode');
            $table->decimal('hpp', 10, 0)->nullable()->after('merk');
            $table->decimal('length', 8, 0)->nullable()->after('hpp');
            $table->decimal('width', 8, 0)->nullable()->after('length');
            $table->decimal('height', 8, 0)->nullable()->after('width');
        });

        // Menghapus kolom dimension
        Schema::table('parts', function (Blueprint $table) {
            $table->dropColumn('dimension');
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
        Schema::table('parts', function (Blueprint $table) {
            $table->dropColumn(['merk', 'hpp', 'length', 'width', 'height']);
        });

        // Menambahkan kembali kolom dimension
        Schema::table('parts', function (Blueprint $table) {
            $table->string('dimension')->nullable();
        });
    }
}


