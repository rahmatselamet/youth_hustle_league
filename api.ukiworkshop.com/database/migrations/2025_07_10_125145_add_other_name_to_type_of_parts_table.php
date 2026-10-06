<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOtherNameToTypeOfPartsTable extends Migration
{
    public function up()
    {
        Schema::table('type_of_parts', function (Blueprint $table) {
            $table->string('other_name')->nullable()->after('name');
        });
    }

    public function down()
    {
        Schema::table('type_of_parts', function (Blueprint $table) {
            $table->dropColumn('other_name');
        });
    }
}
