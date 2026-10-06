<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserShiftSchedulesTable extends Migration
{
   public function up()
   {
       Schema::create('user_shift_schedules', function (Blueprint $table) {
           $table->id();
           $table->unsignedBigInteger('user_id');
           $table->unsignedBigInteger('shift_id');
           $table->unsignedBigInteger('branch_id');
           $table->date('start_date');
           $table->date('end_date');
           $table->timestamps();

           $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
           $table->foreign('shift_id')->references('id')->on('shifts')->onDelete('cascade');
           $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
       });
   }

   public function down()
   {
       Schema::dropIfExists('user_shift_schedules');
   }
}
