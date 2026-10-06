<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPph21ToWorkOrderFacturesTable extends Migration
{

    public function up()
    {
        Schema::table('work_order_factures', function (Blueprint $table) {
            $table->bigInteger('pph21')->default(0)->after('special_discount');
            $table->boolean('pph21_active')->default(false)->after('pph21');
        });
    }

    public function down()
    {
        Schema::table('work_order_factures', function (Blueprint $table) {
            $table->dropColumn(['pph21', 'pph21_active']);
        });
    }
}
