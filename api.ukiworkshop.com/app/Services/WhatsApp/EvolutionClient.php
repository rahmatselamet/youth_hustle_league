<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EvolutionClient
{
    public function isConfigured()
    {
        return config('services.whatsapp.base_url')
            && config('services.whatsapp.api_key')
            && config('services.whatsapp.instance');
    }

    /**
     * Hasil: sent | dry_run | failed
     */
    public function sendText($phone, $text)
    {
        $number = Phone::normalize($phone);
        $text = trim((string) $text);

        if (!$number || $text === '') {
            return 'failed';
        }

        if (config('services.whatsapp.dry_run')) {
            Log::info('[WA DRY RUN] ke ' . $number . ' => ' . $text);
            return 'dry_run';
        }

        if (!$this->isConfigured()) {
            Log::warning('[WA] Evolution belum dikonfigurasi. Pesan ke ' . $number . ' tidak dikirim.');
            return 'failed';
        }

        $this->sendPresence($number, 'composing');
        $this->sleepTyping($text);
        $this->sendPresence($number, 'paused');

        try {
            $response = Http::withHeaders([
                'apikey' => config('services.whatsapp.api_key'),
            ])->timeout(20)->post($this->url('/message/sendText/' . config('services.whatsapp.instance')), [
                'number' => $number,
                'text' => $text,
                'delay' => 0,
                'linkPreview' => false,
            ]);

            if (!$response->successful()) {
                Log::error('[WA] Gagal kirim ke ' . $number . ': ' . $response->status() . ' ' . $response->body());
                return 'failed';
            }

            return 'sent';
        } catch (\Exception $e) {
            Log::error('[WA] Exception kirim ke ' . $number . ': ' . $e->getMessage());
            return 'failed';
        }
    }

    public function sendPresence($phone, $presence = 'composing')
    {
        if (config('services.whatsapp.dry_run') || !$this->isConfigured()) {
            return false;
        }

        $number = Phone::normalize($phone);

        try {
            Http::withHeaders([
                'apikey' => config('services.whatsapp.api_key'),
            ])->timeout(10)->post($this->url('/chat/sendPresence/' . config('services.whatsapp.instance')), [
                'number' => $number,
                'presence' => $presence,
                'options' => [
                    'number' => $number,
                    'delay' => 0,
                ],
            ]);
        } catch (\Exception $e) {
            Log::warning('[WA] Gagal kirim presence: ' . $e->getMessage());
        }

        return true;
    }

    /**
     * Tandai pesan masuk sudah dibaca (centang biru).
     */
    public function markAsRead($remoteJid, $messageId)
    {
        if (config('services.whatsapp.dry_run') || !$this->isConfigured()) {
            return false;
        }

        try {
            Http::withHeaders([
                'apikey' => config('services.whatsapp.api_key'),
            ])->timeout(10)->post($this->url('/chat/markMessageAsRead/' . config('services.whatsapp.instance')), [
                'readMessages' => [
                    [
                        'remoteJid' => $remoteJid,
                        'fromMe' => false,
                        'id' => $messageId,
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            Log::warning('[WA] Gagal tandai dibaca: ' . $e->getMessage());
        }

        return true;
    }

    public function isDryRun()
    {
        return (bool) config('services.whatsapp.dry_run');
    }

    private function sleepTyping($text)
    {
        $min = (int) config('services.whatsapp.reply_delay_min', 2);
        $max = (int) config('services.whatsapp.reply_delay_max', 5);

        if ($max < $min) {
            $max = $min;
        }

        $seconds = random_int($min * 1000, $max * 1000) / 1000;
        $seconds += min(3, round(strlen($text) / 60, 1));

        usleep((int) ($seconds * 1000000));
    }

    private function url($path)
    {
        return rtrim(config('services.whatsapp.base_url'), '/') . $path;
    }
}
