<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutcomeFactureRecapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outcome_facture_recaps', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no");
            $table->date("date");
            $table->date("expired_date");
            $table->integer("supplier_id");
            $table->string("name");
            $table->text("address")->nullable();
            $table->string("phone")->nullable();
            $table->string("pic_name")->nullable();
            $table->string("pic_phone")->nullable();
            $table->integer("payment_method_id")->nullable();
            $table->text("payment_method_detail")->nullable();
            $table->text("payment_detail")->nullable();
            $table->date("start_date");
            $table->date("end_date");
            $table->double("total");
            $table->integer("admin_id")->nullable();
            $table->text("admin_detail");
            $table->string("status");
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
        Schema::dropIfExists('outcome_facture_recaps');
    }
}