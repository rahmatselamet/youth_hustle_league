<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustNameContactToCustomerDeposits extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_deposits', function (Blueprint $table) {
            $table->string('cust_name')->nullable()->after('customer_id');
            $table->string('cust_contact')->nullable()->after('cust_name');
        });
    }

    public function down()
    {
        Schema::table('customer_deposits', function (Blueprint $table) {
            $table->dropColumn(['cust_name', 'cust_contact']);
        });
    }
}
