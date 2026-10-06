<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToBranchsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->double("flat_rate")->default(0);
            $table->string("quartal_sales_target")->nullable();
            $table->string("monthly_sales_target")->nullable();
            $table->string("service_target")->nullable();
            $table->string("unit_target")->nullable();
            $table->string("mechanic_unit_target")->nullable();
            $table->string("mechanic_sales_target")->nullable();
            $table->string("karu_unit_target")->nullable();
            $table->string("karu_sales_target")->nullable();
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
            $table->dropColumn("flat_rate");
            $table->dropColumn("quartal_sales_target");
            $table->dropColumn("monthly_sales_target");
            $table->dropColumn("service_target");
            $table->dropColumn("unit_target");
            $table->dropColumn("mechanic_unit_target");
            $table->dropColumn("mechanic_sales_target");
            $table->dropColumn("karu_unit_target");
            $table->dropColumn("karu_sales_target");
        });
    }
}
