<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderAssigments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_assignments', function (Blueprint $table) {
            $table->id();
            $table->integer("work_order_id");
            $table->integer("work_order_service_id");
            $table->integer("mechanic_id");
            $table->text("mechanic");
            $table->integer("stall_id");
            $table->text("stall");
            $table->timestamp("start_at")->nullable();
            $table->timestamp("pause_at")->nullable();
            $table->timestamp("finish_at")->nullable();
            $table->integer("time")->default(0);
            $table->string("status")->default("waiting_queue"); // waiting_queue, on progress , finish, 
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
        Schema::dropIfExists('work_order_assignments');
    }
}
