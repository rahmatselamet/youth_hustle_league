<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPickupByToSalesOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->string('pickup_by')->nullable();
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->string('discount_type')->default('nominal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn('pickup_by');
        });

        Schema::table('discounts', function (Blueprint $table) {
            $table->dropColumn('discount_type');
        });
    }
}

