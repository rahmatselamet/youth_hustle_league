<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFlAllowanceToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean("fl_weekly_bonus")->default(true);
            $table->boolean("fl_transportation_allowance")->default(true);
            $table->boolean("fl_montly_bonus")->default(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn("fl_weekly_bonus");
            $table->dropColumn("fl_transportation_allowance");
            $table->dropColumn("fl_montly_bonus");
        });
    }
}
