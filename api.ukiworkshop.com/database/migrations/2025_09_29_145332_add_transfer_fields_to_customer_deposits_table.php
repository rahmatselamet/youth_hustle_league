<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransferFieldsToCustomerDepositsTable extends Migration
{
    public function up()
    {
        Schema::table('customer_deposits', function (Blueprint $table) {
            $table->unsignedBigInteger('transfer_from_customer_id')->nullable()->after('customer_id');
            $table->text('note_from_transfer')->nullable()->after('note');
        });
    }

    public function down()
    {
        Schema::table('customer_deposits', function (Blueprint $table) {
            $table->dropColumn(['transfer_from_customer_id', 'note_from_transfer']);
        });
    }
}