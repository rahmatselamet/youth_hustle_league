<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustApproveToWorkOrderPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->boolean('cust_approve')->default(false)->after('pickup_by');
        });
    }

    public function down()
    {
        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->dropColumn('cust_approve');
        });
    }
}
