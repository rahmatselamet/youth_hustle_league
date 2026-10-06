<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateOutcomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('outcomes', function (Blueprint $table) {
            // Mengubah kolom menjadi nullable
            $table->unsignedBigInteger('employee_id')->nullable()->change();
            $table->json('employee_detail')->nullable()->change();
            $table->unsignedBigInteger('payment_method_id')->nullable()->change();
            $table->json('payment_method_detail')->nullable()->change();
            $table->json('payment_detail')->nullable()->change();
            $table->unsignedBigInteger('wallet_id')->nullable()->change();
            $table->unsignedBigInteger('kasir_id')->nullable()->change();
            $table->json('kasir_detail')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('outcomes', function (Blueprint $table) {
            // Mengembalikan kolom ke status sebelumnya
            $table->unsignedBigInteger('employee_id')->nullable(false)->change();
            $table->json('employee_detail')->nullable(false)->change();
            $table->unsignedBigInteger('payment_method_id')->nullable(false)->change();
            $table->json('payment_method_detail')->nullable(false)->change();
            $table->json('payment_detail')->nullable(false)->change();
            $table->unsignedBigInteger('wallet_id')->nullable(false)->change();
            $table->unsignedBigInteger('kasir_id')->nullable(false)->change();
            $table->json('kasir_detail')->nullable(false)->change();
        });
    }
}
