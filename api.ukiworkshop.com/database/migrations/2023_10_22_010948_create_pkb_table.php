<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePkbTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pkb', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("pkb_number");
            $table->date("pkb_date");
            $table->date("expired_at");
            $table->date("submission_date")->nullable();
            $table->string("pkb_type");
            $table->integer("vehicle_id");
            $table->text("vehicle_detail")->nullable();
            $table->integer("customer_id");
            $table->text("customer_detail")->nullable();
            $table->integer("odometer_in")->nullable();
            $table->integer("odometer_out")->default(0);
            $table->text("stooring_detail")->nullable();
            $table->double("grand_total")->default(0);
            $table->integer("estimation_time")->default(0);
            $table->string("status")->default('estimation');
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
        Schema::dropIfExists('pkb');
    }
}
