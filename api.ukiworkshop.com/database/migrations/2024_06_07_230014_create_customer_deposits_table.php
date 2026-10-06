<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerDepositsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_deposits', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no")->unique();
            $table->date("date");
            $table->integer("customer_id");
            $table->text("customer");
            $table->integer("wallet_id");
            $table->text("wallet");
            $table->double("amount");
            $table->text("note")->nullable();
            $table->string("file")->nullable();
            $table->integer("kasir_id")->default(0);
            $table->text("kasir")->nullable();
            $table->integer("kabeng_id")->default(0);
            $table->text("kabeng")->nullable();
            $table->string("status")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customer_deposits');
    }
}
