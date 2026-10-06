<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderFacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_factures', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no")->unique();
            $table->integer("work_order_id");
            $table->longText("work_order_detail");
            $table->date("date");
            $table->date("expired_at");
            $table->integer("vehicle_id");
            $table->integer("customer_id");
            $table->double("subtotal");
            $table->double("tax")->default(0);
            $table->double("materai")->default(0);
            $table->double("coupon_discount")->default(0);
            $table->double("voucher_discount")->default(0);
            $table->double("special_discount")->default(0);
            $table->double("grand_total")->default(0);
            $table->string("status")->default('waiting_payment');
            $table->integer("kasir_id");
            $table->text("kasir_detail");
            $table->integer("kabeng_id")->nullable();
            $table->text("kabeng_detail")->nullable();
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
        Schema::dropIfExists('work_order_factures');
    }
}
