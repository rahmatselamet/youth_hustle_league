<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWaMessagesTable extends Migration
{
    public function up()
    {
        Schema::create('wa_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('wa_conversation_id');
            $table->unsignedBigInteger('branch_id');
            $table->string('wa_message_id', 150)->unique();
            $table->string('direction', 5);
            $table->string('type', 20)->default('text');
            $table->text('body')->nullable();
            $table->jsonb('payload')->nullable();
            $table->jsonb('llm_output')->nullable();
            $table->unsignedBigInteger('sales_order_id')->nullable();
            $table->string('status', 30)->default('received');
            $table->text('error')->nullable();
            $table->timestamps();

            $table->foreign('wa_conversation_id')->references('id')->on('wa_conversations')->onDelete('cascade');
            $table->index(['branch_id', 'created_at']);
            $table->index(['sales_order_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('wa_messages');
    }
}
