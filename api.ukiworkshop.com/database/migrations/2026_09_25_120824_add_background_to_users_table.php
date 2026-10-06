<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBackgroundToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // true = ikut background branch (default user baru)
            $table->boolean('background_inherit')->default(true);
            // null | 'theme' | 'color' | 'image'  (hanya dipakai kalau inherit = false)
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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'background_inherit',
                'background_type',
                'background_value',
                'background_image',
                'background_blur',
                'background_overlay',
            ]);
        });
    }
}
