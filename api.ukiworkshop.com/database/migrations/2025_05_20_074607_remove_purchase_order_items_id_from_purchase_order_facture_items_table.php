<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->dropColumn('purchase_order_items_id');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_items_id')->nullable(); // sesuaikan dengan tipe aslinya kalau beda
        });
    }
};