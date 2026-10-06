<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string("contract_number")->nullable();
            $table->integer("is_member")->default(0);
            $table->date("member_expired_at")->nullable();
            $table->double("used_deposit")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn("contract_number");
            $table->dropColumn("is_member");
            $table->dropColumn("member_expired_at");
            $table->dropColumn("used_deposit");
        });
    }
}
