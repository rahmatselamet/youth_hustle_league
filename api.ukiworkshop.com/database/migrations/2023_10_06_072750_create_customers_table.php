<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("customer_type_id"); // Use unsignedBigInteger for foreign keys
            $table->foreign('customer_type_id')->references('id')->on('customer_types'); // Define the foreign key relationship

            $table->unsignedBigInteger("branch_id"); // Use unsignedBigInteger for foreign keys
            $table->foreign('branch_id')->references('id')->on('branches'); // Define the foreign key relationship

            $table->string("code");
            $table->string("name");
            $table->string("address")->nullable();
            $table->string("province_id")->nullable();
            $table->string("city_id")->nullable();
            $table->string("email")->nullable();
            $table->string("phone");
            $table->string("pic_name")->nullable();
            $table->string("pic_phone")->nullable();
            $table->string("pic_admin")->nullable();
            $table->string("pic_admin_phone")->nullable();
            $table->double("point")->default(0);
            $table->double("deposit")->default(0);
            $table->integer("top")->default(0);
            $table->double("limit")->default(0);
            $table->string("note")->nullable();
            $table->string("status")->default('aktif');
            $table->timestamps();
        });

        // Schema::table('customers', function($table) {
        //     $table->foreign('branch_id')->references('id')->on('branches');
        //     $table->foreign('customer_type_id')->references('id')->on('customer_types');
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
}
