<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNettProfitsTable extends Migration
{
    public function up()
    {
        Schema::create('nett_profits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->date('date'); // Tanggal akhir bulan
            $table->decimal('amount', 20, 2);
            $table->enum('status', ['Not Distributed', 'Partially Distributed', 'Fully Distributed'])->default('Not Distributed');
            $table->decimal('has_been_paid', 20, 2)->default(0);
            $table->decimal('remaining', 20, 2)->default(0);
            $table->timestamps();

            $table->unique(['branch_id', 'date']); // Tidak boleh duplikat
            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('nett_profits');
    }
}