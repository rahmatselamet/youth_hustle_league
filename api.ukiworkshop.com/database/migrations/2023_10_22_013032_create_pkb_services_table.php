<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePkbServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pkb_services', function (Blueprint $table) {
            $table->id();
            $table->integer("pkb_id");
            $table->integer("service_id");
            $table->string("service_name");
            $table->double("service_price");
            $table->text("service_detail");
            $table->text("note")->nullable();
            $table->string("sa_status")->default('Menunggu Persetujuan');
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
        Schema::dropIfExists('pkb_services');
    }
}
