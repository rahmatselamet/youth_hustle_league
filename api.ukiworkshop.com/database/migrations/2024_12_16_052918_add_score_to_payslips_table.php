<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddScoreToPayslipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->double("target_absent_percentage")->default(0);
            $table->double("target_absent_value")->default(0);
            $table->double("actual_absent_percentage")->default(0);
            $table->double("actual_absent_value")->default(0);
            $table->double("target_cleanliness_percentage")->default(0);
            $table->double("target_cleanliness_value")->default(0);
            $table->double("actual_cleanliness_percentage")->default(0);
            $table->double("actual_cleanliness_value")->default(0);
            $table->double("target_sop_percentage")->default(0);
            $table->double("target_sop_value")->default(0);
            $table->double("actual_sop_percentage")->default(0);
            $table->double("actual_sop_value")->default(0);
            $table->double("final_score")->default(0);
            $table->string("score_criteria")->nullable();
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
            $table->dropColumn("target_absent_percentage");
            $table->dropColumn("target_absent_value");
            $table->dropColumn("actual_absent_percentage");
            $table->dropColumn("actual_absent_value");
            $table->dropColumn("target_cleanliness_percentage");
            $table->dropColumn("target_cleanliness_value");
            $table->dropColumn("actual_cleanliness_percentage");
            $table->dropColumn("actual_cleanliness_value");
            $table->dropColumn("target_sop_percentage");
            $table->dropColumn("target_sop_value");
            $table->dropColumn("actual_sop_percentage");
            $table->dropColumn("actual_sop_value");
        });
    }
}
