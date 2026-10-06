<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('po_receive_source_id')->nullable()->after('id');
        });

        Schema::table('purchase_order_receive_items', function (Blueprint $table) {
            $table->unsignedBigInteger('po_receive_source_id')->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_order_items', function (Blueprint $table) {
            $table->dropColumn('po_receive_source_id');
        });

        Schema::table('purchase_order_receive_items', function (Blueprint $table) {
            $table->dropColumn('po_receive_source_id');
        });
    }
};
