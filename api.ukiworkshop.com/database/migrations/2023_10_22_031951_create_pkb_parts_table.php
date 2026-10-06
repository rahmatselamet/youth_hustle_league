<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePkbPartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pkb_parts', function (Blueprint $table) {
            $table->id();
            $table->integer("pkb_id");
            $table->integer("inventory_id");
            $table->string("inventory_name");
            $table->text("inventory_detail");
            $table->integer("qty");
            $table->double("price")->default(0);
            $table->double("subtotal")->default(0);
            $table->text("note")->nullable();
            $table->string("sa_status")->default('Menunggu Persetujuan');
            $table->string("partman_status")->nullable('Menunggu Persetujuan');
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
        Schema::dropIfExists('pkb_parts');
    }
}
