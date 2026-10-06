<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeNumberOfEmployeesToVarcharInBranchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('branches', function (Blueprint $table) {
            $table->string('number_of_employees',46)->change();
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('discount_id')->nullable();

            // Jika Anda ingin menambahkan foreign key constraint
            $table->foreign('discount_id')->references('id')->on('discounts')->onDelete('set null');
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
            $table->integer('number_of_employees')->change();
        });

        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->dropColumn('discount_id');
        });
    }
}

