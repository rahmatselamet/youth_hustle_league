<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderUnitChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_unit_checklists', function (Blueprint $table) {
            $table->id();
            $table->integer("work_order_id");
            $table->integer("unit_checklist_id");
            $table->text("unit_checklist");
            $table->text("result");
            $table->integer("checked_by_id");
            $table->text("checked_by");
            $table->integer("updated_by_id");
            $table->text("updated_by");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('work_order_unit_checklists');
    }
}
