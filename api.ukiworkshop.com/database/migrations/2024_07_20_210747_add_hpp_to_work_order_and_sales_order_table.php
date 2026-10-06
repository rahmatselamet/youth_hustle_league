<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHppToWorkOrderAndSalesOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->double('hpp')->default(0);
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->double('hpp')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_order_parts', function (Blueprint $table) {
            $table->dropColumn('hpp');
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->dropColumn('hpp');
        });
    }
}
