<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyFieldsOutcomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('outcomes', function (Blueprint $table) {
            $table->integer("branch_id")->default(0);
            $table->dropColumn('payment_method_id');
            $table->dropColumn('payment_method_detail');
            $table->dropColumn('wallet_id');
            $table->dropColumn('payment_detail');
            $table->integer("kabeng_id")->default(0);
            $table->text("kabeng")->nullable();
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
            $table->dropColumn("branch_id");
            $table->dropColumn("kabeng_id");
            $table->dropColumn("kabeng");
            $table->integer('payment_method_id')->nullable();
            $table->text('payment_method_detail')->nullable();
            $table->integer('wallet_id')->nullable();
            $table->text('payment_detail')->nullable();
        });
    }
}
