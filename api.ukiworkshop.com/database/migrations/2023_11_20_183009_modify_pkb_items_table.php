<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPkbItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('pkb_services');
        Schema::dropIfExists('pkb_parts');
        Schema::dropIfExists('pkb_complaints');

        Schema::create('work_order_parts', function (Blueprint $table) {
            $table->id();
            $table->integer("work_order_id");
            $table->integer("part_id");
            $table->string("part_name");
            $table->text("part_detail");
            $table->integer("qty");
            $table->double("price")->default(0);
            $table->double("subtotal")->default(0);
            $table->text("note")->nullable();
            $table->integer("sa_status")->default(1);
            $table->integer("partman_status")->default(1);
            $table->timestamps();
        });

        Schema::create('work_order_services', function (Blueprint $table) {
            $table->id();
            $table->integer("work_order_id");
            $table->integer("service_id");
            $table->string("service_name");
            $table->double("service_price");
            $table->text("service_detail");
            $table->text("note")->nullable();
            $table->integer("sa_status")->default(1);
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
        Schema::dropIfExists('work_order_parts');
        Schema::dropIfExists('work_order_services');
        Schema::create('pkb_complaints', function (Blueprint $table) {
            $table->id();
            $table->integer("pkb_id");
            $table->text("complaint")->nullable();
            $table->text("instruction")->nullable();
            $table->timestamps();
        });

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
}
