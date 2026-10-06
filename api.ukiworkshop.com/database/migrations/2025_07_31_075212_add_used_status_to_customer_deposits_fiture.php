<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsedStatusToCustomerDepositsFiture extends Migration
{
    public function up()
    {
        Schema::table('customer_deposits', function (Blueprint $table) {
            $table->string('used_status')->default('unused')->after('status');
        });
    }

    public function down()
    {
        Schema::table('customer_deposits', function (Blueprint $table) {
            $table->dropColumn('used_status');
        });
    }
}