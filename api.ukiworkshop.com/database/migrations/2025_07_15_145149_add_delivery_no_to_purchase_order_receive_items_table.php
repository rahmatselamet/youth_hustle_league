<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryNoToPurchaseOrderReceiveItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_order_receive_items', function (Blueprint $table) {
            $table->string('delivery_no')->nullable()->after('purchase_order_items_id');
        });
    }

    public function down()
    {
        Schema::table('purchase_order_receive_items', function (Blueprint $table) {
            $table->dropColumn('delivery_no');
        });
    }
}
