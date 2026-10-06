<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBranchIdToConsumablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('consumables', function (Blueprint $table) {
            $table->integer("branch_id")->default(0);
            $table->integer('partman_id')->nullable();
            $table->text('partman')->nullable();
            $table->integer('kabeng_id')->nullable();
            $table->text('kabeng')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('consumables', function (Blueprint $table) {
            $table->dropColumn("branch_id");
            $table->dropColumn("partman_id");
            $table->dropColumn("partman");
            $table->dropColumn("kabeng_id");
            $table->dropColumn("kabeng");
        });
    }
}
