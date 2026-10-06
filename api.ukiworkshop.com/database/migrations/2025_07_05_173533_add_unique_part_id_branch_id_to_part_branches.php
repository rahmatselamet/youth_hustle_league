<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUniquePartIdBranchIdToPartBranches extends Migration
{
    public function up()
    {
        Schema::table('part_branches', function (Blueprint $table) {
            $table->unique(['part_id', 'branch_id'], 'part_branch_unique');
        });
    }

    public function down()
    {
        Schema::table('part_branches', function (Blueprint $table) {
            $table->dropUnique('part_branch_unique');
        });
    }
}
