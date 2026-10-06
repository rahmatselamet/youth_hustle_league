<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPurchaseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::table('purchases', function (Blueprint $table) {
            $table->renameColumn("approved_by_id", "approved_by_kabeng_id");
            $table->renameColumn("reject_reason", "reject_reason_kabeng");
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->integer("approved_by_kasir_id")->nullable();
            $table->string("reject_reason_kasir")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->renameColumn("approved_by_kabeng_id", "approved_by_id");
            $table->renameColumn("reject_reason_kabeng", "reject_reason");
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn("approved_by_kasir_id");
            $table->dropColumn("reject_reason_kasir");
        });
    }
}
