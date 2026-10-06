<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("code");
            $table->string("name");
            $table->string("phone");
            $table->string("email")->nullable();
            $table->string("address")->nullable();
            $table->string("payment_method")->nullable();
            $table->integer("top")->default(0);
            $table->double("limit")->default(0);
            $table->string("no_account")->nullable();
            $table->string("sales_name")->nullable();
            $table->string("sales_phone")->nullable();
            $table->string("sales_email")->nullable();
            $table->string("pic_admin_name")->nullable();
            $table->string("pic_admin_phone")->nullable();
            $table->string("pic_admin_email")->nullable();
            $table->string("status")->default('aktif');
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
        Schema::dropIfExists('suppliers');
    }
}
