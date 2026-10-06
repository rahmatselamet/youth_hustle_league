<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderFactureRecapItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_facture_recap_items', function (Blueprint $table) {
            $table->id();
            $table->integer("work_order_facture_recap_id");
            $table->integer("work_order_facture_id");
            $table->text("note")->nullable();
            $table->string("spk")->nullable();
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
        Schema::dropIfExists('work_order_facture_recap_items');
    }
}
