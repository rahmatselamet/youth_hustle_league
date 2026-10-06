<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->double("price_partshop")->default(0);
            $table->double("price_workshop")->default(0);
            $table->text("type_order")->nullable();
            $table->text("remark")->nullable();
            $table->text("cheaper")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('parts', function (Blueprint $table) {
            $table->dropColumn("price_partshop");
            $table->dropColumn("price_workshop");
            $table->dropColumn("type_order");
            $table->dropColumn("remark");
            $table->dropColumn("cheaper");
        });
    }
}
