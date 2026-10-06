<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToPurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->integer("status_approval")->default(0);
            $table->integer("created_by_id")->nullable();
            $table->integer("approved_by_id")->nullable();
            $table->string("invoice_number")->nullable();
            $table->date("expired_date")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn("status_approval");
            $table->dropColumn("created_by_id");
            $table->dropColumn("approved_by_id");
            $table->dropColumn("invoice_number");
            $table->dropColumn("expired_date");
        });
    }
}
