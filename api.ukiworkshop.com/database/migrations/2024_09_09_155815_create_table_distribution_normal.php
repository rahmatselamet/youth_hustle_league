<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableDistributionNormal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('table_distribution_normal', function (Blueprint $table) {
            $table->id();
            $table->decimal('field_x', 8, 2);
            $table->decimal('field_y', 8, 2);
            $table->decimal('value', 8, 6);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_distribution_normal');
    }
}
