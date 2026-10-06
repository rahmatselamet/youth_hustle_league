<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderFactureSplitPrintsTable extends Migration
{
    public function up()
    {
        Schema::create('work_order_facture_split_prints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('work_order_facture_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('split_number');
            $table->json('parts')->nullable();
            $table->json('services')->nullable();
            $table->json('params')->nullable(); // untuk simpan parameter print (date, odometer, dst)
            $table->timestamps();

            $table->foreign('work_order_facture_id')->references('id')->on('work_order_factures');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('work_order_facture_split_prints');
    }
}