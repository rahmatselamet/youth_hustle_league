<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCutBillAmountToPurchaseOrderFacturesTable extends Migration
{
    public function up()
    {
        Schema::table('purchase_order_factures', function (Blueprint $table) {
            $table->integer('cut_bill_amount')->default(0);
        });
    }

    public function down()
    {
        Schema::table('purchase_order_factures', function (Blueprint $table) {
            $table->dropColumn('cut_bill_amount');
        });
    }
}