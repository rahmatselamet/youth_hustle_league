<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsWarrantyToWorkOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_orders', function (Blueprint $table) {
            $table->string("main_operation")->nullable();
            $table->string("ofp")->nullable();
            $table->string("service_history")->nullable();
            $table->string("form_delta")->nullable();
            $table->string("pwc")->nullable();
            $table->string("file_attacment")->nullable();
            $table->string("dpc")->nullable();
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
            $table->dropColumn("main_operation");
            $table->dropColumn("ofp");
            $table->dropColumn("service_history");
            $table->dropColumn("form_delta");
            $table->dropColumn("pwc");
            $table->dropColumn("file_attacment");
            $table->dropColumn("dpc");
        });
    }
}
