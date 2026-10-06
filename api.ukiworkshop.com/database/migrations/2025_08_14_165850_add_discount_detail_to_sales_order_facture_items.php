<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountDetailToSalesOrderFactureItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_order_facture_items', function (Blueprint $table) {
            $table->text('discount_detail')->nullable();
        });
    }

    public function down()
    {
        Schema::table('sales_order_facture_items', function (Blueprint $table) {
            $table->dropColumn('discount_detail');
        });
    }
}
