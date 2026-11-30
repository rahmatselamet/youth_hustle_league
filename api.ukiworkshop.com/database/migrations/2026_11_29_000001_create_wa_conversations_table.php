<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWaConversationsTable extends Migration
{
    public function up()
    {
        Schema::create('wa_conversations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->string('phone', 30)->unique();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('state', 20)->default('idle');
            $table->jsonb('context')->nullable();
            $table->date('greeted_on')->nullable();
            $table->timestamp('handoff_at')->nullable();
            $table->timestamp('last_inbound_at')->nullable();
            $table->timestamp('last_outbound_at')->nullable();
            $table->timestamps();

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('cascade');
            $table->index(['branch_id', 'state']);
            $table->index(['customer_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('wa_conversations');
    }
}
