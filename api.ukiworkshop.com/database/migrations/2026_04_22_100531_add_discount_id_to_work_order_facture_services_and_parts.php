<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountIdToWorkOrderFactureServicesAndParts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('work_order_facture_services', function (Blueprint $table) {
            $table->unsignedBigInteger('discount_id')->nullable()->after('service_id');
        });
        Schema::table('work_order_facture_parts', function (Blueprint $table) {
            $table->unsignedBigInteger('discount_id')->nullable()->after('part_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('work_order_facture_services', function (Blueprint $table) {
            $table->dropColumn('discount_id');
        });
        Schema::table('work_order_facture_parts', function (Blueprint $table) {
            $table->dropColumn('discount_id');
        });
    }
}
