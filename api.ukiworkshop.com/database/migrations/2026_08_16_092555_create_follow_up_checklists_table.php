<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFollowUpChecklistsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('follow_up_checklists', function (Blueprint $table) {
            $table->id();
            $table->string('module_type');
            $table->unsignedBigInteger('module_id');
            $table->unsignedBigInteger('part_id')->nullable();
            $table->date('follow_up_date');
            $table->json('customer_detail')->nullable();
            $table->boolean('is_done')->default(true);
            $table->text('note')->nullable();
            $table->unsignedBigInteger('checked_by_id')->nullable();
            $table->timestamps();

            $table->foreign('part_id')->references('id')->on('parts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('follow_up_checklists');
    }
}
