<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatsColumnsToPartBranches extends Migration
{
    public function up()
    {
        Schema::table('part_branches', function (Blueprint $table) {
            $table->integer('minimum_stock')->nullable();
            $table->integer('maximum_stock')->nullable();
            $table->integer('reorder_point')->nullable();
            $table->integer('stock_level')->nullable();
            $table->string('moving_analysis', 255)->nullable();
            $table->string('abc_revenue', 255)->nullable();
            $table->string('abc_quantity', 255)->nullable();
        });
    }

    public function down()
    {
        Schema::table('part_branches', function (Blueprint $table) {
            $table->dropColumn([
                'minimum_stock',
                'maximum_stock',
                'reorder_point',
                'stock_level',
                'moving_analysis',
                'abc_revenue',
                'abc_quantity',
            ]);
        });
    }
}