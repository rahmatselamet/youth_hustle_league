<?php

namespace App\Console\Commands;

use App\Models\WaConversation;
use App\Services\WhatsApp\WaMessenger;
use App\Services\WhatsApp\WaPolicy;
use Illuminate\Console\Command;

class WaRemind extends Command
{
    protected $signature = 'wa:remind';

    protected $description = 'Kirim pengingat sekali untuk percakapan yang belum dibalas pelanggan';

    public function handle(WaPolicy $policy, WaMessenger $messenger)
    {
        if (!$policy->isOpen()) {
            $this->info('Di luar jam operasional, reminder dilewati.');
            return 0;
        }

        $minutes = (int) config('services.whatsapp.reminder_minutes', 5);
        $sent = 0;

        $conversations = WaConversation::whereIn('state', ['collecting', 'confirming'])
            ->whereNull('handoff_at')
            ->whereNotNull('last_inbound_at')
            ->get();

        foreach ($conversations as $conversation) {
            if ($conversation->last_inbound_at->gt(now()->subMinutes($minutes))) {
                continue;
            }

            if ($policy->isHumanPaused($conversation)) {
                continue;
            }

            $context = $conversation->context ?: [];
            $marker = $conversation->last_inbound_at->toDateTimeString();

            if (isset($context['reminder_sent_for']) && $context['reminder_sent_for'] === $marker) {
                continue;
            }

            if ($conversation->last_outbound_at && $conversation->last_outbound_at->gte($conversation->last_inbound_at)) {
                continue;
            }

            $context['reminder_sent_for'] = $marker;
            $conversation->context = $context;
            $conversation->save();

            $messenger->reply(
                $conversation,
                'Masih di sana ka? Kalau pesanannya sudah sesuai, balas *YA* ya ka 🙏'
            );

            $sent++;
        }

        $this->info('Reminder terkirim: ' . $sent);

        return 0;
    }
}
