<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBackgroundToBranchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            // null = pakai default bawaan aplikasi (abs_2.jpeg)
            // 'theme' | 'color' | 'image'
            $table->string('background_type')->nullable()->default(null);
            $table->string('background_value')->nullable()->default(null);
            $table->string('background_image')->nullable()->default(null);
            $table->boolean('background_blur')->default(false);
            $table->decimal('background_overlay', 4, 2)->default(0);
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
            $table->dropColumn([
                'background_type',
                'background_value',
                'background_image',
                'background_blur',
                'background_overlay',
            ]);
        });
    }
}
