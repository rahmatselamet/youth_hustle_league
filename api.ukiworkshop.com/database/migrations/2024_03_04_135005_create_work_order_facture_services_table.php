<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderFactureServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_facture_services', function (Blueprint $table) {
            $table->id();
            $table->integer("work_order_facture_id");
            $table->integer("service_id");
            $table->string("service_name");
            $table->text("service_detail");
            $table->double("service_price");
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
        Schema::dropIfExists('work_order_facture_services');
    }
}
