<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOutcomePayslipsTable extends Migration
{
    public function up()
    {
        Schema::create('outcome_payslips', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('outcome_id');
            $table->unsignedBigInteger('payslip_id');
            $table->unsignedBigInteger('employee_id');
            $table->dateTime('generate_at')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('take_home_pay', 18, 2)->default(0);
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->timestamps();

            $table->foreign('outcome_id')->references('id')->on('outcomes')->onDelete('cascade');
            $table->foreign('payslip_id')->references('id')->on('payslips')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('outcome_payslips');
    }
}