<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToWorkOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_orders', function (Blueprint $table) {
            //
            $table->string('estimation_time')->change();
            $table->string("status_complaints")->default("pending");
            $table->string("status_unit_checklist")->default("pending");
            $table->string("status_charge_part")->default("pending");
            $table->text("files")->nullable();
            $table->text("note")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->integer('estimation_time')->change();
            $table->dropColumn("status_complaints");
            $table->dropColumn("status_unit_checklist");
            $table->dropColumn("status_charge_part");
            $table->dropColumn("files");
            $table->dropColumn("note");
        });
    }
}
