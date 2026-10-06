<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsumablesTable extends Migration
{
    public function up()
    {
        Schema::create('consumables', function (Blueprint $table) {
            $table->id();
            $table->string('no')->unique()->nullable();
            $table->dateTime('date');

            $table->integer('employee_id');
            $table->json('employee_detail');
            $table->integer('purpose_consumable_id');
            $table->string('note')->nullable();
            $table->double('subtotal');
            $table->double('grand_total');
            $table->text('reject_reason')->nullable();
            $table->string('status');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('consumables');
    }
}
