<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReasonToWorkOrderServicesTable extends Migration
{
    public function up()
    {
        Schema::table('work_order_services', function (Blueprint $table) {
            // Ubah dari text ke string, dan posisinya setelah 'note'
            $table->string('reason')->nullable()->after('note');
        });
    }

    public function down()
    {
        Schema::table('work_order_services', function (Blueprint $table) {
            $table->dropColumn('reason');
        });
    }
}