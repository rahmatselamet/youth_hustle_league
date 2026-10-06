<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountToSalesOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->dropColumn("discount_id");
            $table->double("price")->default(0);
            $table->double("discount")->default(0);
            $table->text("discount_detail")->nullable();
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->integer("created_by_id")->nullable();
            $table->text("created_by")->nullable();
            $table->text("updated_by_id")->nullable();
            $table->text("updated_by")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->integer("discount_id")->default(0);
            $table->dropColumn("price");
            $table->dropColumn("discount");
            $table->dropColumn("discount_detail");
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn("created_by_id");
            $table->dropColumn("created_by");
            $table->dropColumn("updated_by_id");
            $table->dropColumn("updated_by");
        });
    }
}
