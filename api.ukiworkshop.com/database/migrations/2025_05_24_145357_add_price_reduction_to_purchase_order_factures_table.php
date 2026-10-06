<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPriceReductionToPurchaseOrderFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_order_factures', function (Blueprint $table) {
            $table->bigInteger('price_reduction')->default(0)->after('grand_total');
        });
    }

    public function down()
    {
        Schema::table('purchase_order_factures', function (Blueprint $table) {
            $table->dropColumn('price_reduction');
        });
    }
}
