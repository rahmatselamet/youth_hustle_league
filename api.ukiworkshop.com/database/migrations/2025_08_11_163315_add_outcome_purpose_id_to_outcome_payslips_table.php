<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOutcomePurposeIdToOutcomePayslipsTable extends Migration
{
    public function up()
    {
        Schema::table('outcome_payslips', function (Blueprint $table) {
            $table->unsignedBigInteger('outcome_purpose_id')->nullable()->after('outcome_id');
        });
    }

    public function down()
    {
        Schema::table('outcome_payslips', function (Blueprint $table) {
            $table->dropColumn('outcome_purpose_id');
        });
    }
}