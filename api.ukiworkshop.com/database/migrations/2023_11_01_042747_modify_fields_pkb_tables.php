<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFieldsPkbTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pkb_services', function (Blueprint $table) {
            $table->renameColumn("service_detail","service");
        });
        Schema::table('pkb_parts', function (Blueprint $table) {
            $table->renameColumn("inventory_detail","inventory");
        });
        Schema::table('pkb', function (Blueprint $table) {
            $table->integer("created_by_id");
            $table->text("created_by");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pkb_services', function (Blueprint $table) {
            $table->renameColumn("service","service_detail");
        });
        Schema::table('pkb_parts', function (Blueprint $table) {
            $table->renameColumn("inventory","inventory_detail");
        });
        Schema::table('pkb', function (Blueprint $table) {
            $table->dropColumn("created_by_id");
            $table->dropColumn("created_by");
        });
    }
}
