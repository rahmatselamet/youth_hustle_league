<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropPartshopAndWorkshopPercentageFromBranchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->dropColumn(['partshop_percentage', 'workshop_percentage']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->decimal('partshop_percentage', 5, 4)->nullable()->after('fuel_costs');
            $table->decimal('workshop_percentage', 5, 4)->nullable()->after('partshop_percentage');
        });
    }
}
