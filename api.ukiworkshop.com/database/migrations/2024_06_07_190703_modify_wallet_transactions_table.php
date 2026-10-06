<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyWalletTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->integer("branch_id")->default(0);
            $table->integer("wallet_id")->default(0);
            $table->text("wallet")->nullable(0);
            $table->integer("kasir_id")->default(0);
            $table->text("kasir")->nullable();
            $table->integer("kabeng_id")->default(0);
            $table->text("kabeng")->nullable();
            $table->string("file")->nullable();
            $table->dropColumn('from_wallet_id');
            $table->dropColumn('to_wallet_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropColumn("branch_id");
            $table->dropColumn("wallet_id");
            $table->dropColumn("wallet");
            $table->dropColumn("kasir_id");
            $table->dropColumn("kasir");
            $table->dropColumn("kabeng_id");
            $table->dropColumn("kabeng");
            $table->dropColumn("file");
            $table->integer('from_wallet_id')->default(0);
            $table->integer('to_wallet_id')->default(0);
        });
    }
}
