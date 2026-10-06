<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnOnPartTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->integer('reorder_point')->nullable();
            $table->integer('stock_level')->nullable();
            $table->string('moving_analysis')->nullable();
            $table->string('abc_revenue')->nullable();
            $table->string('abc_quantity')->nullable();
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
            $table->dropColumn('reorder_point');
            $table->dropColumn('stock_level');
            $table->dropColumn('moving_analysis');
            $table->dropColumn('abc_revenue');
            $table->dropColumn('abc_quantity');
        });
    }
}
