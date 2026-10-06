<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSalaryFieldsToBranchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->double("weekly_bonus")->default(0);
            $table->double("meal_allowance")->default(0);
            $table->double("transportation_allowance")->default(0);
            $table->double("healthy_allowance")->default(0);
            $table->double("overtime_fee")->default(0);
            $table->double("minimum_wage")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn("weekly_bonus");
            $table->dropColumn("meal_allowance");
            $table->dropColumn("transportation_allowance");
            $table->dropColumn("healthy_allowance");
            $table->dropColumn("overtime_fee");
            $table->dropColumn("minimum_wage");
        });
    }
}
