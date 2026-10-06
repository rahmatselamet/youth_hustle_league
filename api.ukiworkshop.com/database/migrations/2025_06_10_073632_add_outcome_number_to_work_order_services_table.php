<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOutcomeNumberToWorkOrderServicesTable extends Migration
{
    public function up()
    {
        Schema::table('work_order_services', function (Blueprint $table) {
            $table->string('outcome_number')->nullable()->after('note');
        });
    }

    public function down()
    {
        Schema::table('work_order_services', function (Blueprint $table) {
            $table->dropColumn('outcome_number');
        });
    }
}
