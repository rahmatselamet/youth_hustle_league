<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyOutcomeFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('outcomes', function (Blueprint $table) {
            $table->date("date")->nullable();
        });

        Schema::table('outcome_factures', function (Blueprint $table) {
            $table->integer("branch_id")->default(0);
            $table->integer("kasir_id")->nullable();
            $table->text("kasir_detail")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('outcomes', function (Blueprint $table) {
            $table->dropColumn("date");
        });

        Schema::table('outcome_factures', function (Blueprint $table) {
            $table->dropColumn("branch_id");
            $table->dropColumn("kasir_id");
            $table->dropColumn("kasir_detail");
        });
    }
}
