<?php

namespace App\Services\WhatsApp;

use App\Models\Customer;
use App\Models\WaConversation;
use App\Models\WaMessage;

class AdminCommandService
{
    private $messenger;
    private $policy;

    public function __construct(WaMessenger $messenger, WaPolicy $policy)
    {
        $this->messenger = $messenger;
        $this->policy = $policy;
    }

    public function handle(WaMessage $inbound, WaConversation $adminConversation, $text)
    {
        $lower = strtolower(trim((string) $text));

        if ($this->isReleaseCommand($lower)) {
            $this->release($inbound, $adminConversation, (string) $text);
            return;
        }

        if ($this->isStatusCommand($lower)) {
            $this->status($adminConversation);
            return;
        }

        if ($this->isAck($lower)) {
            $this->acknowledge($adminConversation);
            return;
        }

        $this->status($adminConversation);
    }

    private function isReleaseCommand($lower)
    {
        return strpos($lower, 'handle lagi') !== false
            || strpos($lower, 'selesai') !== false
            || strpos($lower, 'aktifkan lagi') !== false
            || strpos($lower, 'lanjutkan') !== false;
    }

    private function isStatusCommand($lower)
    {
        return in_array(trim($lower), ['status', 'list', 'daftar', 'handoff']);
    }

    private function isAck($lower)
    {
        $words = preg_split('/\s+/', trim(preg_replace('/[^a-z ]/', ' ', $lower)));

        if (!is_array($words) || count($words) > 4) {
            return false;
        }

        foreach ($words as $word) {
            if (in_array($word, ['ok', 'oke', 'okey', 'ya', 'iya', 'siap', 'sip', 'ambil', 'handle'])) {
                return true;
            }
        }

        return false;
    }

    private function release(WaMessage $inbound, WaConversation $adminConversation, $text)
    {
        $identifier = $this->extractIdentifier($text);
        $conversation = $this->findConversation($identifier);

        if (!$conversation) {
            $this->messenger->replyQuick(
                $adminConversation,
                'Pelanggan "' . ($identifier ? $identifier : '-') . '" tidak ditemukan. Balas dengan kode pelanggan, contoh: case selesai, handle lagi pelanggan EC0426090004'
            );
            return;
        }

        $context = $conversation->context ?: [];
        $context['handoff_reason'] = null;
        $context['handoff_ack_at'] = null;
        $context['human_paused_until'] = null;
        $context['pending_question'] = null;
        $context['product_candidates'] = null;
        $context['pending_qty'] = null;
        $context['draft'] = null;
        $context['attempts'] = 0;
        $context['product_attempts'] = 0;

        $conversation->context = $context;
        $conversation->handoff_at = null;
        $conversation->state = 'idle';
        $conversation->save();

        $customer = $conversation->customer;
        $label = $customer ? $customer->name . ' (' . $customer->code . ')' : $conversation->phone;

        $this->messenger->replyQuick($adminConversation, 'Siap, pelanggan ' . $label . ' saya handle lagi 🙏');
    }

    private function acknowledge(WaConversation $adminConversation)
    {
        $conversations = WaConversation::where('state', 'handoff')
            ->whereNotNull('handoff_at')
            ->get();

        $count = 0;

        foreach ($conversations as $conversation) {
            $context = $conversation->context ?: [];

            if (!empty($context['handoff_ack_at'])) {
                continue;
            }

            $context['handoff_ack_at'] = now()->toDateTimeString();
            $conversation->context = $context;
            $conversation->save();
            $count++;
        }

        if (!$count) {
            $this->messenger->replyQuick($adminConversation, 'Tidak ada handoff baru yang menunggu.');
            return;
        }

        $this->messenger->replyQuick(
            $adminConversation,
            'Siap, ' . $count . ' percakapan saya serahkan ke admin. Kalau sudah selesai, balas: case selesai, handle lagi pelanggan <kode pelanggan>.'
        );
    }

    private function status(WaConversation $adminConversation)
    {
        $conversations = WaConversation::where('state', 'handoff')
            ->whereNotNull('handoff_at')
            ->orderByDesc('handoff_at')
            ->get();

        if (!count($conversations)) {
            $this->messenger->replyQuick($adminConversation, 'Tidak ada handoff aktif saat ini.');
            return;
        }

        $lines = ['Handoff aktif:', ''];

        foreach ($conversations as $conversation) {
            $customer = $conversation->customer;
            $context = $conversation->context ?: [];
            $lines[] = '- ' . ($customer ? $customer->name . ' (' . $customer->code . ')' : $conversation->phone)
                . ' | ' . $conversation->phone
                . ' | ' . (isset($context['handoff_reason']) ? $context['handoff_reason'] : '-')
                . (!empty($context['handoff_ack_at']) ? ' | sudah diambil alih' : ' | belum diambil alih');
        }

        $lines[] = '';
        $lines[] = 'Balas: case selesai, handle lagi pelanggan <kode pelanggan>';

        $this->messenger->replyQuick($adminConversation, implode("\n", $lines));
    }

    private function extractIdentifier($text)
    {
        if (preg_match('/pelanggan\s+(.+)$/i', $text, $match)) {
            return trim($match[1], " \t\n\r\0\x0B.*");
        }

        if (preg_match('/handle lagi\s+(.+)$/i', $text, $match)) {
            return trim($match[1], " \t\n\r\0\x0B.*");
        }

        $clean = preg_replace('/^(case\s+)?selesai[,\s]*/i', '', $text);

        return trim($clean, " \t\n\r\0\x0B.*");
    }

    private function findConversation($identifier)
    {
        if (!$identifier) {
            return null;
        }

        $branchId = (int) config('services.whatsapp.branch_id', 4);
        $upper = strtoupper($identifier);
        $digits = preg_replace('/[^0-9]/', '', $identifier);

        $customer = Customer::where('branch_id', $branchId)
            ->where(function ($query) use ($upper, $identifier, $digits) {
                $query->whereRaw('upper(code) = ?', [$upper])
                    ->orWhere('name', 'ilike', '%' . $identifier . '%');

                if ($digits !== '') {
                    $query->orWhereRaw("regexp_replace(coalesce(phone,''),'[^0-9]','','g') like ?", ['%' . $digits . '%']);
                }
            })
            ->first();

        if ($customer) {
            $conversation = WaConversation::where('customer_id', $customer->id)
                ->orderByDesc('last_inbound_at')
                ->first();

            if ($conversation) {
                return $conversation;
            }
        }

        if ($digits !== '') {
            return WaConversation::where('phone', 'like', '%' . $digits . '%')->first();
        }

        return null;
    }
}
