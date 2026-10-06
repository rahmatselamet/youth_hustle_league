<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsNeedRepairToWorkOrderUnitChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_unit_checklists', function (Blueprint $table) {
            $table->boolean('is_need_repair')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_order_unit_checklists', function (Blueprint $table) {
            $table->dropColumn('is_need_repair');
        });
    }
}
