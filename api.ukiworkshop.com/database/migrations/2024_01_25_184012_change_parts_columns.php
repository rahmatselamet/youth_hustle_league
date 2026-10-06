<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePartsColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_types', function (Blueprint $table) {
            $table->string('top',10)->change();
            $table->string('limit',10)->change();
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->string('value',10)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_types', function (Blueprint $table) {
            $table->integer('top')->change();
            $table->double('limit')->change();
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->integer('value')->change();
        });
    }
}
