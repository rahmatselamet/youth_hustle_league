<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPartWarrantyClaimIdToWalletTransactionsTable extends Migration
{
    public function up()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('part_warranty_claim_id')->nullable()->after('employee_loan_outcome_id');
            $table->foreign('part_warranty_claim_id')->references('id')->on('part_warranty_claims')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropForeign(['part_warranty_claim_id']);
            $table->dropColumn('part_warranty_claim_id');
        });
    }
}
