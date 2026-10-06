<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCreatedById extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('part_purchase_order_checklists', function (Blueprint $table) {
            $table->unsignedBigInteger('checked_by_id')->nullable();
            $table->foreign('checked_by_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('part_report_checklists', function (Blueprint $table) {
            $table->unsignedBigInteger('checked_by_id')->nullable();
            $table->foreign('checked_by_id')->references('id')->on('users')->onDelete('set null');
        });

        Schema::table('part_stock_opname_checklists', function (Blueprint $table) {
            $table->unsignedBigInteger('checked_by_id')->nullable();
            $table->foreign('checked_by_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
