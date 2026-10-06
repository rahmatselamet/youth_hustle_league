<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkOrderFacturePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('work_order_facture_payments', function (Blueprint $table) {
            $table->id();
            $table->integer("branch_id");
            $table->string("no");
            $table->datetime("date");
            $table->integer("work_order_id");
            $table->integer("work_order_facture_id");
            $table->integer("payment_method_id");
            $table->text("payment_method_detail");
            $table->double("payment_amount");
            $table->integer("kasir_id");
            $table->text("kasir_detail");
            $table->text("note")->nullable();
            $table->text("payment_detail")->nullable();
            $table->integer("wallet_id")->default(0);
            $table->text("wallet_detail")->nullable();
            $table->text("receipt")->nullable();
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
        Schema::dropIfExists('work_order_facture_payments');
    }
}
