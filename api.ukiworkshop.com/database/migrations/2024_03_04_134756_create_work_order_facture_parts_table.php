<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderFacturePartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_facture_parts', function (Blueprint $table) {
            $table->id();
            $table->integer("work_order_facture_id");
            $table->integer("part_id");
            $table->string("part_name");
            $table->text("part_detail");
            $table->integer("qty");
            $table->double("price");
            $table->double("discount")->default(0);
            $table->double("subtotal");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('work_order_facture_parts');
    }
}
