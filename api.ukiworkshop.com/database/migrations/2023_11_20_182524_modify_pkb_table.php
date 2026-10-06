<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPkbTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('pkb');
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no");
            $table->date("date");
            $table->date("expired_at");
            $table->date("submission_date")->nullable();
            $table->string("type");
            $table->integer("vehicle_id");
            $table->text("vehicle_detail")->nullable();
            $table->integer("customer_id");
            $table->text("customer_detail")->nullable();
            $table->integer("odometer_in")->nullable();
            $table->integer("odometer_out")->default(0);
            $table->text("stooring_detail")->nullable();
            $table->text("complaint")->nullable();
            $table->text("instruction")->nullable();
            $table->double("grand_total")->default(0);
            $table->integer("estimation_time")->default(0);
            $table->string("status")->default('draft');
            $table->integer("created_by_id");
            $table->text("created_by");
            $table->integer("updated_by_id")->nullable();
            $table->text("updated_by")->nullable();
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
        Schema::dropIfExists('work_orders');
        Schema::create('pkb', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no");
            $table->date("date");
            $table->date("expired_at");
            $table->date("submission_date")->nullable();
            $table->string("type");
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
}
