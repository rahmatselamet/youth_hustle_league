<?php

namespace App\Services\WhatsApp;

class PromptLibrary
{
    /**
     * Ambil isi alexa.md (di-cache berdasarkan waktu ubah file).
     */
    public function systemPrompt()
    {
        $path = (string) config('services.whatsapp.prompt_path', resource_path('prompts/alexa.md'));

        if (!is_file($path)) {
            return $this->fallback();
        }

        $mtime = filemtime($path);
        $cacheKey = 'wa_prompt:' . md5($path) . ':' . $mtime;

        $text = cache()->remember($cacheKey, 600, function () use ($path) {
            return (string) file_get_contents($path);
        });

        if (trim($text) === '') {
            return $this->fallback();
        }

        return $this->replacePlaceholders($text);
    }

    private function replacePlaceholders($text)
    {
        $openMonFri = (string) config('services.whatsapp.open_mon_fri', '08:00-20:00');
        $openSat = (string) config('services.whatsapp.open_sat', '08:00-16:00');
        $closedSunday = (bool) config('services.whatsapp.closed_sunday', true);

        $openHours = 'Senin-Jumat ' . str_replace('-', ' s.d. ', $openMonFri)
            . ', Sabtu ' . str_replace('-', ' s.d. ', $openSat)
            . ($closedSunday ? ', Minggu tutup' : ', Minggu buka') . '.';

        return str_replace(
            ['{{persona_name}}', '{{company_name}}', '{{signature}}', '{{open_hours}}'],
            [
                (string) config('services.whatsapp.persona_name', 'Alexa'),
                (string) config('services.whatsapp.company_name', 'SONA'),
                (string) config('services.whatsapp.signature', 'Alexa'),
                $openHours,
            ],
            $text
        );
    }

    private function fallback()
    {
        return 'Kamu adalah ' . config('services.whatsapp.persona_name', 'Alexa')
            . ', asisten AI wanita dari ' . config('services.whatsapp.company_name', 'SONA') . '. '
            . 'Gaya santai sopan, panggil pelanggan "ka". '
            . 'Jangan pernah menyebut harga, total, atau diskon. '
            . 'Jangan menjanjikan jam kedatangan pasti. '
            . 'Jangan membahas data pelanggan lain atau hal teknis. '
            . 'Jika pelanggan komplain atau minta admin, arahkan ke admin. '
            . 'Balas hanya JSON valid tanpa penjelasan tambahan.';
    }
}
