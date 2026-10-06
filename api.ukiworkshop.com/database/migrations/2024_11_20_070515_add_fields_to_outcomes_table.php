<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToOutcomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('outcomes', function (Blueprint $table) {
            $table->integer("tenor")->default(0);
            $table->integer("installment")->default(0);
            $table->double("payment_per_installment")->default(0);
            $table->double("total_payment")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('outcomes', function (Blueprint $table) {
            $table->dropColumn("tenor");
            $table->dropColumn("installment");
            $table->dropColumn("payment_per_installment");
            $table->dropColumn("total_payment");
        });
    }
}
