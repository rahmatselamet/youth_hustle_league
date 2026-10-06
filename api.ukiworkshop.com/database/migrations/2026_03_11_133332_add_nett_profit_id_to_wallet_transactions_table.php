<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNettProfitIdToWalletTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('nett_profit_id')->nullable()->after('employee_loan_outcome_id');
            $table->foreign('nett_profit_id')->references('id')->on('nett_profits')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropForeign(['nett_profit_id']);
            $table->dropColumn('nett_profit_id');
        });
    }
}