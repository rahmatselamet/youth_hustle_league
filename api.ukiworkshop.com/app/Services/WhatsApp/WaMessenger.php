<?php

namespace App\Services\WhatsApp;

use App\Models\WaConversation;
use App\Models\WaMessage;
use Illuminate\Support\Facades\Log;

class WaMessenger
{
    private $client;
    private $prefix = null;

    public function __construct(EvolutionClient $client)
    {
        $this->client = $client;
    }

    /**
     * Sapaan yang ditempelkan sekali di awal balasan berikutnya.
     */
    public function withPrefix($prefix)
    {
        $this->prefix = $prefix;

        return $this;
    }

    /**
     * Alur: jeda baca -> centang biru -> typing -> kirim (satu pesan).
     */
    public function reply(WaConversation $conversation, $text, WaMessage $inbound = null)
    {
        $text = trim((string) $text);

        if ($text === '') {
            return 'failed';
        }

        if ($inbound && $this->alreadyReplied($conversation, $inbound)) {
            Log::info('[WA] Balasan kedua untuk pesan ' . $inbound->wa_message_id . ' dilewati.');
            return 'skipped';
        }

        if ($this->prefix) {
            $text = $this->prefix . "\n\n" . $text;
            $this->prefix = null;
        }

        $text = $this->withSignature($text);

        $readDelay = $this->readDelay();
        $this->pause($readDelay);

        if ($inbound) {
            $this->client->markAsRead($this->remoteJid($conversation->phone), $inbound->wa_message_id);
        }

        $typing = $this->typingSeconds($text);
        $this->client->sendPresence($conversation->phone, 'composing');
        $this->pause($typing);

        $status = $this->client->sendText($conversation->phone, $text);

        $this->client->sendPresence($conversation->phone, 'paused');

        WaMessage::create([
            'wa_conversation_id' => $conversation->id,
            'branch_id' => $conversation->branch_id,
            'wa_message_id' => 'out-' . ($inbound ? $inbound->wa_message_id : $conversation->id)
                . '-' . now()->format('YmdHis') . '-' . mt_rand(100, 999),
            'direction' => 'out',
            'type' => 'text',
            'body' => $text,
            'payload' => [
                'read_delay' => $readDelay,
                'typing_seconds' => $typing,
                'reply_to' => $inbound ? $inbound->wa_message_id : null,
            ],
            'status' => $status,
        ]);

        if ($inbound) {
            $context = $conversation->context ?: [];
            $context['outbound_for'] = $inbound->wa_message_id;
            $conversation->context = $context;
        }

        $conversation->last_outbound_at = now();
        $conversation->save();

        return $status;
    }

    /**
     * Kirim pemberitahuan ke nomor admin (handoff dan sejenisnya).
     */
    public function notifyAdmin($text, $branchId = null)
    {
        $numbers = (new WaPolicy())->adminNumbers();

        if (!count($numbers)) {
            Log::warning('[WA] WA_ADMIN_NUMBERS kosong. Notifikasi admin tidak terkirim: ' . $text);
            return;
        }

        $branchId = $branchId ?: (int) config('services.whatsapp.branch_id', 4);
        $text = $this->withSignature(trim((string) $text));

        foreach ($numbers as $number) {
            $conversation = WaConversation::firstOrCreate(
                ['phone' => $number],
                ['branch_id' => $branchId, 'state' => 'admin']
            );

            $status = $this->client->sendText($number, $text);

            WaMessage::create([
                'wa_conversation_id' => $conversation->id,
                'branch_id' => $conversation->branch_id,
                'wa_message_id' => 'adm-' . now()->format('YmdHis') . '-' . mt_rand(100, 999),
                'direction' => 'out',
                'type' => 'admin_notice',
                'body' => $text,
                'status' => $status,
            ]);

            $conversation->last_outbound_at = now();
            $conversation->save();
        }
    }

    /**
     * Balasan cepat tanpa jeda/typing (untuk percakapan admin).
     */
    public function replyQuick(WaConversation $conversation, $text)
    {
        $text = $this->withSignature(trim((string) $text));

        if ($text === '') {
            return 'failed';
        }

        $status = $this->client->sendText($conversation->phone, $text);

        WaMessage::create([
            'wa_conversation_id' => $conversation->id,
            'branch_id' => $conversation->branch_id,
            'wa_message_id' => 'adm-r-' . now()->format('YmdHis') . '-' . mt_rand(100, 999),
            'direction' => 'out',
            'type' => 'admin_reply',
            'body' => $text,
            'status' => $status,
        ]);

        $conversation->last_outbound_at = now();
        $conversation->save();

        return $status;
    }

    public function alreadyReplied(WaConversation $conversation, WaMessage $inbound)
    {
        $context = $conversation->context ?: [];

        if (isset($context['outbound_for']) && $context['outbound_for'] === $inbound->wa_message_id) {
            return true;
        }

        if ($conversation->last_outbound_at && $inbound->created_at
            && $conversation->last_outbound_at->gt($inbound->created_at)) {
            return true;
        }

        return false;
    }

    public function readDelay()
    {
        if ((bool) config('services.whatsapp.test_fast', false)) {
            return 0;
        }

        $min = max(0, (int) config('services.whatsapp.read_delay_min', 3));
        $max = max($min, (int) config('services.whatsapp.read_delay_max', 5));

        return random_int($min, $max);
    }

    /**
     * 10% dari jumlah karakter, dibatasi min & max detik.
     */
    public function typingSeconds($text)
    {
        if ((bool) config('services.whatsapp.test_fast', false)) {
            return 0;
        }

        $ratio = (float) config('services.whatsapp.typing_ratio', 0.1);
        $min = max(0, (int) config('services.whatsapp.typing_min', 4));
        $max = max($min, (int) config('services.whatsapp.typing_max', 12));

        $seconds = (int) round(strlen((string) $text) * $ratio);

        if ($seconds < $min) {
            $seconds = $min;
        }

        if ($seconds > $max) {
            $seconds = $max;
        }

        return $seconds;
    }

    private function pause($seconds)
    {
        if ($seconds > 0) {
            sleep($seconds);
        }
    }

    private function remoteJid($phone)
    {
        return Phone::normalize($phone) . '@s.whatsapp.net';
    }

    private function withSignature($text)
    {
        $signature = trim((string) config('services.whatsapp.signature', ''));

        if ($signature === '') {
            return $text;
        }

        if (substr($text, -strlen($signature)) === $signature) {
            return $text;
        }

        return $text . "\n\n— " . $signature;
    }
}
