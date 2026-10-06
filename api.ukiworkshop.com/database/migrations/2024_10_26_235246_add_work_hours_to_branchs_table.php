<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWorkHoursToBranchsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->integer("daily_work_hour")->default(8);
            $table->integer("weekly_work_day")->default(48);
            $table->integer("montly_work_day")->default(26);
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
            $table->dropColumn("daily_work_hour");
            $table->dropColumn("weekly_work_day");
            $table->dropColumn("montly_work_day");
        });
    }
}
