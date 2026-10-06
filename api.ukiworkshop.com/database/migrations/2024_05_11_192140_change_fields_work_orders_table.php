<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsWorkOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->renameColumn('status_charge_part', 'partman_status');
            $table->string("mechanic_status")->default("waiting_assigment");
            $table->string("foreman_status")->default("open");
            $table->string("sa_status")->default("open");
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
            $table->renameColumn("partman_status","status_charge_part");
            $table->dropColumn("mechanic_status");
            $table->dropColumn("foreman_status");
            $table->dropColumn("sa_status");
        });
    }
}
