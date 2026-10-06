<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderFactureRecapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_facture_recaps', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no")->unique();
            $table->date("date");
            $table->date("expired_date");
            $table->integer("customer_id");
            $table->string("name");
            $table->string("address")->nullable();
            $table->string("phone")->nullable();
            $table->string("pic_name")->nullable();
            $table->string("pic_phone")->nullable();
            $table->integer("payment_method_id")->nullable();
            $table->text("payment_method_detail")->nullable();
            $table->text("payment_detail")->nullable();
            $table->date("start_date");
            $table->date("end_date");
            $table->double("total")->default(0);
            $table->text("admin_detail");
            $table->string("status")->default("waiting_for_send");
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
        Schema::dropIfExists('work_order_facture_recaps');
    }
}
