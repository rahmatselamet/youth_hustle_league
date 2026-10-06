<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddServiceDiscountToWorkOrderFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_factures', function (Blueprint $table) {
            $table->integer('service_discount')->default(0);
            $table->boolean('service_discount_active')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_order_factures', function (Blueprint $table) {
            $table->dropColumn(['service_discount', 'service_discount_active']);
        });
    }
}
