<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAlternatifPhoneToCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('phone_alternative')->nullable();
            $table->string('card_number')->nullable();
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->integer('minimum_stock')->nullable()->change();
            $table->integer('maximum_stock')->nullable()->change();
        });

        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('year_production')->nullable()->change();
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->string('name')->after('id')->nullable();
            $table->date('end_priod')->after('name')->nullable();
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
            $table->dropColumn('phone_alternative');
            $table->dropColumn('card_number');
        });

        Schema::table('parts', function (Blueprint $table) {
            $table->integer('minimum_stock')->change();
            $table->integer('maximum_stock')->change();
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('end_priod');
        });
    }
}
