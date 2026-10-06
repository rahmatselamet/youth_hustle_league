<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToOutcomeFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('outcome_factures', function (Blueprint $table) {
            $table->integer("supplier_id")->nullable();
            $table->integer("vendor_id")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('outcome_factures', function (Blueprint $table) {
            $table->dropColumn("supplier_id");
            $table->dropColumn("vendor_id");
        });
    }
}
