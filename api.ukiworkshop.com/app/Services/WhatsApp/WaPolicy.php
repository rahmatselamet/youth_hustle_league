<?php

namespace App\Services\WhatsApp;

use App\Models\WaConversation;
use Carbon\Carbon;

class WaPolicy
{
    /**
     * Apakah sekarang dalam jam operasional.
     */
    public function isOpen(Carbon $now = null)
    {
        $now = $now ?: Carbon::now();
        $dayOfWeek = (int) $now->dayOfWeek; // 0 = Minggu

        if ($dayOfWeek === 0) {
            return !((bool) config('services.whatsapp.closed_sunday', true));
        }

        $range = $dayOfWeek === 6
            ? (string) config('services.whatsapp.open_sat', '08:00-16:00')
            : (string) config('services.whatsapp.open_mon_fri', '08:00-20:00');

        $parts = explode('-', $range);

        if (count($parts) !== 2) {
            return true;
        }

        $current = ((int) $now->format('H')) * 60 + ((int) $now->format('i'));

        return $current >= $this->toMinutes($parts[0]) && $current < $this->toMinutes($parts[1]);
    }

    /**
     * Slot pengiriman berdasarkan jam chat masuk (saran, tetap manual di lapangan).
     */
    public function deliverySlot(Carbon $now = null)
    {
        $now = $now ?: Carbon::now();

        if (!$this->isOpen($now)) {
            return ['label' => $this->nextOpenLabel($now), 'outside_hours' => true];
        }

        $minutes = ((int) $now->format('H')) * 60 + ((int) $now->format('i'));

        if ($minutes < 8 * 60) {
            return ['label' => 'hari ini pagi (08.00–selesai)', 'outside_hours' => true];
        }

        if ($minutes < 13 * 60) {
            return ['label' => 'hari ini 13.00–15.00', 'outside_hours' => false];
        }

        if ($minutes < 16 * 60) {
            return ['label' => 'hari ini 16.00–17.30', 'outside_hours' => false];
        }

        if ($minutes < 18 * 60 + 30) {
            return ['label' => 'hari ini 18.30–20.00', 'outside_hours' => false];
        }

        return ['label' => $this->nextOpenLabel($now), 'outside_hours' => true];
    }

    public function isAllowedReply($phone)
    {
        $testNumbers = trim((string) config('services.whatsapp.test_numbers', ''));

        if ($testNumbers === '') {
            return true;
        }

        foreach ((array) preg_split('/[,;]/', $testNumbers) as $item) {
            if (Phone::normalize($item) === Phone::normalize($phone)) {
                return true;
            }
        }

        return false;
    }

    public function isHandoffActive(WaConversation $conversation)
    {
        if (!$conversation->handoff_at) {
            return false;
        }

        $hours = (int) config('services.whatsapp.handoff_hours', 0);

        // 0 = tidak pernah otomatis aktif lagi (menunggu perintah admin)
        if ($hours <= 0) {
            return true;
        }

        return $conversation->handoff_at->copy()->addHours($hours)->isFuture();
    }

    public function maxAttempts()
    {
        return (int) config('services.whatsapp.max_attempts', 3);
    }

    public function maxQty()
    {
        return (int) config('services.whatsapp.max_qty', 50);
    }

    public function productAttempts()
    {
        return (int) config('services.whatsapp.product_attempts', 3);
    }

    /**
     * Daftar nomor admin (sudah dinormalisasi).
     */
    public function adminNumbers()
    {
        $raw = (string) config('services.whatsapp.admin_numbers', '');
        $numbers = [];

        foreach ((array) preg_split('/[,;]/', $raw) as $item) {
            $normalized = Phone::normalize($item);
            if ($normalized) {
                $numbers[] = $normalized;
            }
        }

        return array_values(array_unique($numbers));
    }

    public function isAdmin($phone)
    {
        $normalized = Phone::normalize($phone);

        return $normalized ? in_array($normalized, $this->adminNumbers()) : false;
    }

    /**
     * Bot sedang dipause karena admin membalas manual.
     */
    public function isHumanPaused(WaConversation $conversation)
    {
        $context = $conversation->context ?: [];
        $until = isset($context['human_paused_until']) ? $context['human_paused_until'] : null;

        if (!$until) {
            return false;
        }

        return strtotime($until) > time();
    }

    public function pauseHuman(WaConversation $conversation)
    {
        $minutes = (int) config('services.whatsapp.human_pause_minutes', 30);
        $context = $conversation->context ?: [];
        $context['human_paused_until'] = now()->addMinutes($minutes)->toDateTimeString();

        $conversation->context = $context;
        $conversation->save();
    }

    public function resumeHuman(WaConversation $conversation)
    {
        $context = $conversation->context ?: [];
        $context['human_paused_until'] = null;

        $conversation->context = $context;
        $conversation->save();
    }

    private function nextOpenLabel(Carbon $now)
    {
        $candidate = $now->copy()->addDay()->startOfDay();

        for ($i = 0; $i < 7; $i++) {
            if ($this->isOpen($candidate->copy()->setTime(9, 0))) {
                $tomorrow = $now->copy()->addDay();

                return $candidate->isSameDay($tomorrow)
                    ? 'besok pagi (08.00–selesai)'
                    : 'hari ' . $this->dayName($candidate->dayOfWeek) . ' pagi (08.00–selesai)';
            }

            $candidate->addDay();
        }

        return 'dikonfirmasi admin';
    }

    private function dayName($dayOfWeek)
    {
        $days = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];

        return isset($days[$dayOfWeek]) ? $days[$dayOfWeek] : '';
    }

    private function toMinutes($time)
    {
        $parts = explode(':', trim((string) $time));

        if (count($parts) !== 2) {
            return 0;
        }

        return ((int) $parts[0]) * 60 + ((int) $parts[1]);
    }
}
