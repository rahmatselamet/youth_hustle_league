<?php

namespace App\Jobs;

use App\Models\WaConversation;
use App\Models\WaMessage;
use App\Services\WhatsApp\AdminCommandService;
use App\Services\WhatsApp\WaOrderService;
use App\Services\WhatsApp\WaPolicy;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessWaMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 1;
    public $timeout = 120;

    protected $waMessageId;

    public function __construct($waMessageId)
    {
        $this->waMessageId = $waMessageId;
    }

    public function handle(WaOrderService $service, WaPolicy $policy, AdminCommandService $admin)
    {
        $inbound = WaMessage::find($this->waMessageId);
        if (!$inbound || $inbound->direction !== 'in') {
            return;
        }

        if (!in_array($inbound->status, ['received', 'queued'])) {
            return;
        }

        $conversation = WaConversation::find($inbound->wa_conversation_id);
        if (!$conversation) {
            return;
        }

        // percakapan dengan nomor admin -> perintah admin
        if ($policy->isAdmin($conversation->phone)) {
            $admin->handle($inbound, $conversation, (string) $inbound->body);

            if ($inbound->status === 'received') {
                $inbound->status = 'admin_command';
            }
            $inbound->save();
            return;
        }

        // mode uji: hanya balas nomor yang diizinkan
        if (!$policy->isAllowedReply($conversation->phone)) {
            $inbound->status = 'ignored_test_mode';
            $inbound->save();
            return;
        }

        $service->handle($inbound, $conversation);

        if ($inbound->status === 'received') {
            $inbound->status = 'processed';
        }
        $inbound->save();
    }
}
