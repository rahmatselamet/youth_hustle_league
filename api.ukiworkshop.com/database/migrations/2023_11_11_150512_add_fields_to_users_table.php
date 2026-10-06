<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string("nik")->unique()->nullable();
            $table->string("address")->nullable();
            $table->integer("city_id")->nullable();
            $table->integer("province_id")->nullable();
            $table->date("dob")->nullable();
            $table->string("birth_place")->nullable();
            $table->string("gender")->nullable();
            $table->string("clothes_size")->nullable();
            $table->string("trouser_size")->nullable();
            $table->string("shoe_size")->nullable();
            $table->date("start_work")->nullable();
            $table->string("no_stall")->nullable();
            $table->string("salary_group")->nullable();
            $table->string("account_number")->nullable();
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
            $table->string('email')->change();
            $table->dropColumn("nik");
            $table->dropColumn("address");
            $table->dropColumn("city_id");
            $table->dropColumn("province_id");
            $table->dropColumn("dob");
            $table->dropColumn("birth_place");
            $table->dropColumn("gender");
            $table->dropColumn("clothes_size");
            $table->dropColumn("trouser_size");
            $table->dropColumn("shoe_size");
            $table->dropColumn("start_work");
            $table->dropColumn("no_stall");
            $table->dropColumn("salary_group");
            $table->dropColumn("account_number");
        });
    }
}
