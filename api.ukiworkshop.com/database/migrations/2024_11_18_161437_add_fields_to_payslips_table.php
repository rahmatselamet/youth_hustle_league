<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToPayslipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payslips', function (Blueprint $table) {
            $table->integer("branch_id");
            $table->date("start_date");
            $table->date("end_date");
            $table->double("total_work_hours")->default(0);
            $table->double("actual_work_hours")->default(0);
            $table->double("take_home_pay")->default(0);
            $table->string("status")->default('waiting_approval');
            $table->text("created_by");
            $table->text("updated_by");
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
            $table->dropColumn("start_date");
            $table->dropColumn("end_date");
            $table->dropColumn("total_work_hours");
            $table->dropColumn("actual_work_hours");
            $table->dropColumn("take_home_pay");
            $table->dropColumn("status");
            $table->dropColumn("created_by");
            $table->dropColumn("updated_by");
        });
    }
}
