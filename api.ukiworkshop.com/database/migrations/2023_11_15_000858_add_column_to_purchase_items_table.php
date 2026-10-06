<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToPurchaseItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_items', function (Blueprint $table) {
            $table->renameColumn('purchase_part_id', 'purchase_id');
            $table->integer("status_delivery")->default(0);
            $table->integer("qty_in")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_items', function (Blueprint $table) {
            $table->renameColumn('purchase_id', 'purchase_part_id');
            $table->dropColumn("status_delivery");
            $table->dropColumn("qty_in");
        });
    }
}
