<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessWaMessage;
use App\Models\WaConversation;
use App\Models\WaMessage;
use App\Services\WhatsApp\Phone;
use App\Services\WhatsApp\WaPolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsappWebhookController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $secret = config('services.whatsapp.webhook_secret');
            if ($secret) {
                $provided = $request->header('X-Webhook-Secret');
                if (!$provided) {
                    $provided = $request->input('secret');
                }

                if ($provided !== $secret) {
                    return errorResp("Unauthorized", 401);
                }
            }

            $event = strtolower((string) $request->input('event'));
            if ($event !== 'messages.upsert') {
                return successResp("Event diabaikan", ['accepted' => 0]);
            }

            $data = $request->input('data');
            $rows = [];
            if (is_array($data) && isset($data['key'])) {
                $rows = [$data];
            } elseif (is_array($data)) {
                $rows = $data;
            }

            $branchId = (int) config('services.whatsapp.branch_id', 4);
            $accepted = 0;

            foreach ($rows as $row) {
                $stored = $this->storeInbound($row, $branchId);
                if ($stored) {
                    ProcessWaMessage::dispatch($stored->id);
                    $accepted++;
                }
            }

            return successResp("OK", ['accepted' => $accepted]);
        } catch (\Exception $e) {
            Log::error('[WA WEBHOOK] ' . $e->getMessage());
            return errorResp($e->getMessage(), 422);
        }
    }

    private function storeInbound($row, $branchId)
    {
        $key = data_get($row, 'key', []);
        $fromMe = (bool) data_get($key, 'fromMe');

        $remoteJid = (string) data_get($key, 'remoteJid', '');
        $remoteJidAlt = (string) data_get($key, 'remoteJidAlt', '');

        if (substr($remoteJid, -4) === '@lid' && $remoteJidAlt !== '') {
            $remoteJid = $remoteJidAlt;
        }

        if ($remoteJid === '' || substr($remoteJid, -5) === '@g.us' || $remoteJid === 'status@broadcast') {
            return null;
        }

        $waMessageId = (string) data_get($key, 'id', '');
        if ($waMessageId === '') {
            return null;
        }

        $phone = Phone::normalize(explode('@', $remoteJid)[0]);
        if (!$phone) {
            return null;
        }

        $message = data_get($row, 'message', []);
        $type = 'unsupported';
        $body = null;

        if (isset($message['conversation'])) {
            $type = 'text';
            $body = $message['conversation'];
        } elseif (isset($message['extendedTextMessage']['text'])) {
            $type = 'text';
            $body = $message['extendedTextMessage']['text'];
        } elseif (isset($message['imageMessage'])) {
            $type = 'image';
            $body = data_get($message, 'imageMessage.caption');
        } elseif (isset($message['videoMessage'])) {
            $type = 'video';
            $body = data_get($message, 'videoMessage.caption');
        } elseif (isset($message['audioMessage'])) {
            $type = 'audio';
        } elseif (isset($message['documentMessage'])) {
            $type = 'document';
            $body = data_get($message, 'documentMessage.caption');
        } elseif (isset($message['locationMessage'])) {
            $type = 'location';
        } elseif (isset($message['buttonsResponseMessage'])) {
            $type = 'text';
            $body = data_get($message, 'buttonsResponseMessage.selectedDisplayText');
        } elseif (isset($message['listResponseMessage'])) {
            $type = 'text';
            $body = data_get($message, 'listResponseMessage.title');
        }

        if ($fromMe) {
            $this->handleHumanReply($phone, $body, $waMessageId, $branchId);
            return null;
        }

        try {
            $conversation = WaConversation::firstOrCreate(
                ['phone' => $phone],
                ['branch_id' => $branchId, 'state' => 'idle']
            );

            $waMessage = WaMessage::firstOrCreate(
                ['wa_message_id' => $waMessageId],
                [
                    'wa_conversation_id' => $conversation->id,
                    'branch_id' => $branchId,
                    'direction' => 'in',
                    'type' => $type,
                    'body' => $body,
                    'payload' => $row,
                    'status' => 'received',
                ]
            );

            if (!$waMessage->wasRecentlyCreated) {
                return null;
            }

            $conversation->last_inbound_at = now();
            $conversation->save();

            return $waMessage;
        } catch (\Exception $e) {
            Log::error('[WA WEBHOOK] Gagal simpan pesan ' . $waMessageId . ': ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Admin membalas manual dari perangkat yang terhubung ke nomor SONA.
     * Bot dipause sementara untuk pelanggan tersebut.
     */
    private function handleHumanReply($phone, $body, $waMessageId, $branchId)
    {
        $conversation = WaConversation::where('phone', $phone)->first();

        if (!$conversation) {
            return;
        }

        if (WaMessage::where('wa_message_id', $waMessageId)->exists()) {
            return;
        }

        $body = trim((string) $body);

        $lastOut = WaMessage::where('wa_conversation_id', $conversation->id)
            ->where('direction', 'out')
            ->orderByDesc('id')
            ->first();

        // abaikan echo pesan bot sendiri
        if ($lastOut && $body !== '' && trim((string) $lastOut->body) === $body) {
            return;
        }

        WaMessage::create([
            'wa_conversation_id' => $conversation->id,
            'branch_id' => $branchId,
            'wa_message_id' => $waMessageId,
            'direction' => 'out',
            'type' => 'text',
            'body' => $body,
            'status' => 'human',
        ]);

        $conversation->last_outbound_at = now();
        $conversation->save();

        (new WaPolicy())->pauseHuman($conversation);
    }
}
