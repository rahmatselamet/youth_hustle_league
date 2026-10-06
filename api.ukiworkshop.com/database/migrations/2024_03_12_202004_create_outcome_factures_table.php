<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutcomeFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outcome_factures', function (Blueprint $table) {
            $table->id();
            $table->string('no')->unique()->nullable();
            $table->unsignedBigInteger('outcome_id');
            $table->unsignedBigInteger('employee_id');
            $table->json('employee_detail')->nullable();
            $table->date('date');
            $table->date('expired_at')->nullable();
            $table->string('note')->nullable();
            $table->double('request_amount')->default(0);
            $table->string('status');
            $table->timestamps();

            $table->foreign('outcome_id')->references('id')->on('outcomes')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('outcome_factures');
    }
}
