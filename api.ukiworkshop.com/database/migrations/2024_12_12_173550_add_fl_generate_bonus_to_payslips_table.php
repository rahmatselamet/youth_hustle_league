<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFlGenerateBonusToPayslipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->boolean("fl_generate_bonus")->default(false);
            $table->date("start_date_bonus")->nullable();
            $table->date("end_date_bonus")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->dropColumn("fl_generate_bonus");
            $table->dropColumn("start_date_bonus");
            $table->dropColumn("end_date_bonus");
        });
    }
}
