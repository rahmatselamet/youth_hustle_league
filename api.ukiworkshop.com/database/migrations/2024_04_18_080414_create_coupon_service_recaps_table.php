<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouponServiceRecapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('coupon_service_recaps', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no")->unique();
            $table->date("date");
            $table->string("name");
            $table->string("pic_name")->nullable();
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
        Schema::dropIfExists('coupon_service_recaps');
    }
}
