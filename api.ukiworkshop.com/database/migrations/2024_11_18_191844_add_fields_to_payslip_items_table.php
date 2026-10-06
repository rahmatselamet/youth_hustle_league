<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToPayslipItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payslip_items', function (Blueprint $table) {
            $table->id();
            $table->integer("payslip_id");
            $table->string("type");
            $table->string("name");
            $table->string("note")->nullable();
            $table->double("amount");
            $table->integer("ref_id")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payslip_items');
    }
}
