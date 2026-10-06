<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCancelReasonToPartWarrantyClaimsTable extends Migration
{
    public function up()
    {
        Schema::table('part_warranty_claims', function (Blueprint $table) {
            $table->string('cancel_reason')->nullable();
        });
    }

    public function down()
    {
        Schema::table('part_warranty_claims', function (Blueprint $table) {
            $table->dropColumn('cancel_reason');
        });
    }
}