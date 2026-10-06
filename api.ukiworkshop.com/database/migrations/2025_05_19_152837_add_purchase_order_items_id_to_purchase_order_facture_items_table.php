<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->unsignedBigInteger('purchase_order_items_id')->nullable()->after('purchase_order_facture_id');

            // Kalau nanti kamu mau buat relasi foreign key, bisa aktifkan ini:
            // $table->foreign('purchase_order_items_id')->references('id')->on('purchase_order_items')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_order_facture_items', function (Blueprint $table) {
            $table->dropColumn('purchase_order_items_id');
        });
    }
};