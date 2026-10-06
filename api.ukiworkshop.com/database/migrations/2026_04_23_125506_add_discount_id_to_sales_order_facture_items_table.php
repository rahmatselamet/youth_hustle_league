<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountIdToSalesOrderFactureItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sales_order_facture_items', function (Blueprint $table) {
            $table->unsignedBigInteger('discount_id')->nullable()->after('part_id');
            // Jika ingin relasi foreign key ke tabel discounts, bisa tambahkan:
            // $table->foreign('discount_id')->references('id')->on('discounts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sales_order_facture_items', function (Blueprint $table) {
            // Jika pakai foreign key, drop foreign key dulu
            // $table->dropForeign(['discount_id']);
            $table->dropColumn('discount_id');
        });
    }
}
