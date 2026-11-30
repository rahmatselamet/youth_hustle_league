<?php

namespace App\Services\WhatsApp;

use App\Models\WaConversation;
use App\Models\WaMessage;

class WaOrderService
{
    private $messenger;
    private $resolver;
    private $parser;
    private $catalog;
    private $policy;
    private $history;

    public function __construct(
        WaMessenger $messenger,
        CustomerResolver $resolver,
        IntentParser $parser,
        ProductCatalog $catalog,
        WaPolicy $policy,
        CustomerHistory $history
    ) {
        $this->messenger = $messenger;
        $this->resolver = $resolver;
        $this->parser = $parser;
        $this->catalog = $catalog;
        $this->policy = $policy;
        $this->history = $history;
    }

    public function handle(WaMessage $inbound, WaConversation $conversation)
    {
        $text = trim((string) $inbound->body);
        $pushName = data_get($inbound->payload, 'pushName');

        if ($this->policy->isHandoffActive($conversation)) {
            $inbound->status = 'handoff_active';
            return;
        }

        if ($this->policy->isHumanPaused($conversation)) {
            $inbound->status = 'human_paused';
            return;
        }

        // pesan beruntun: hanya pesan terakhir yang dibalas
        $hasNewer = WaMessage::where('wa_conversation_id', $conversation->id)
            ->where('direction', 'in')
            ->where('id', '>', $inbound->id)
            ->exists();

        if ($hasNewer) {
            $inbound->status = 'superseded';
            return;
        }

        if ($conversation->handoff_at) {
            $conversation->handoff_at = null;
            if ($conversation->state === 'handoff') {
                $conversation->state = 'idle';
            }
            $conversation->save();
        }

        if ($inbound->type !== 'text' || $text === '') {
            $this->handoff(
                $conversation,
                'Maaf ka, pesan suara atau gambar belum bisa saya proses. Saya sambungkan ke admin ya kak 🙏',
                $inbound,
                'pesan non-teks'
            );
            return;
        }

        $branchId = (int) $conversation->branch_id;
        $customer = $conversation->customer;

        if (!$customer) {
            $resolved = $this->resolver->resolve($branchId, $conversation->phone, $pushName, $text);

            if ($resolved['customer']) {
                $conversation->customer_id = $resolved['customer']->id;
                $conversation->save();
                $customer = $resolved['customer'];
            }
        }

        if (!$customer) {
            $this->handoff($conversation, WaTemplates::unknownNumber(), $inbound, 'nomor belum terdaftar');
            return;
        }

        $lower = strtolower($text);

        if ($this->containsAny($lower, ['batal', 'cancel', 'tidak jadi', 'gak jadi', 'ga jadi'])) {
            $this->resetDraft($conversation);
            $this->messenger->reply($conversation, WaTemplates::cancelled(), $inbound);
            $inbound->status = 'cancelled';
            return;
        }

        if ($this->containsAny($lower, ['admin', 'customer service', 'komplain', 'orangnya', 'manusia'])) {
            $this->handoff($conversation, WaTemplates::handoff(), $inbound);
            return;
        }

        $context = $conversation->context ?: [];
        $state = $conversation->state ?: 'idle';
        $pending = isset($context['pending_question']) ? $context['pending_question'] : null;

        $this->messenger->withPrefix($this->buildPrefix($conversation, $customer, $state));

        if ($state === 'confirming' && $this->isNo($text)) {
            $this->resetDraft($conversation);
            $this->messenger->reply($conversation, WaTemplates::cancelled(), $inbound);
            $inbound->status = 'declined';
            return;
        }

        if ($state === 'confirming' && $this->isYes($text)) {
            $this->confirmDraft($conversation, $inbound);
            return;
        }

        if ($state === 'confirming' && preg_match('/^[0-9]+$/', trim($text))) {
            $this->messenger->reply(
                $conversation,
                'Balas *YA* kalau pesanan sudah benar, atau tulis perubahannya ya ka (contoh: tambah 1).',
                $inbound
            );
            $inbound->status = 'confirm_hint';
            return;
        }

        if ($pending === 'product_choice') {
            $this->handleProductChoice($inbound, $conversation, $customer, $text);
            return;
        }

        if ($pending === 'address_confirm') {
            $this->handleAddressConfirm($inbound, $conversation, $customer, $text);
            return;
        }

        $this->parseAndRespond($inbound, $conversation, $customer, $text);
    }

    private function confirmDraft(WaConversation $conversation, WaMessage $inbound)
    {
        $context = $conversation->context ?: [];
        $context['last_confirmed_draft'] = $context['draft'] ?? null;
        $context['last_confirmed_at'] = now()->toDateTimeString();
        $context['draft'] = null;
        $context['pending_question'] = null;
        $context['product_candidates'] = null;
        $context['pending_qty'] = null;
        $context['attempts'] = 0;
        $context['product_attempts'] = 0;

        $conversation->context = $context;
        $conversation->state = 'idle';
        $conversation->save();

        $this->messenger->reply($conversation, WaTemplates::recorded(), $inbound);
        $inbound->status = 'draft_confirmed';
    }

    private function parseAndRespond(WaMessage $inbound, WaConversation $conversation, $customer, $text)
    {
        $branchId = (int) $conversation->branch_id;
        $catalog = $this->catalog->forBranch($branchId);

        if (!count($catalog)) {
            $this->handoff($conversation, 'Mohon maaf ka, daftar produk belum tersedia di sistem. Saya sambungkan ke admin ya kak 🙏', $inbound);
            return;
        }

        $context = $conversation->context ?: [];
        $draft = isset($context['draft']) && is_array($context['draft']) ? $context['draft'] : $this->emptyDraft();
        $history = $this->history->summary($customer, $branchId);

        $parsed = $this->parser->parse(
            $text,
            $catalog,
            $customer,
            $draft,
            isset($context['pending_question']) ? $context['pending_question'] : null,
            $history
        );

        if (!$parsed) {
            $context['attempts'] = ((int) (isset($context['attempts']) ? $context['attempts'] : 0)) + 1;
            $conversation->context = $context;
            $conversation->save();

            if ($context['attempts'] >= $this->policy->maxAttempts()) {
                $this->handoff($conversation, WaTemplates::handoff(), $inbound);
                return;
            }

            $this->messenger->reply(
                $conversation,
                'Maaf ka, saya belum menangkap maksudnya. Boleh diulang dengan kalimat sederhana ya ka, misal: "refill 1" 🙏',
                $inbound
            );
            $inbound->status = 'parse_failed';
            return;
        }

        if (!empty($context['attempts'])) {
            $context['attempts'] = 0;
            $conversation->context = $context;
            $conversation->save();
        }

        $intent = $parsed['intent'];

        if ($intent === 'cancel') {
            $this->resetDraft($conversation);
            $this->messenger->reply($conversation, WaTemplates::cancelled(), $inbound);
            $inbound->status = 'cancelled';
            return;
        }

        if ($intent === 'price') {
            $this->messenger->reply($conversation, WaTemplates::priceInfo(), $inbound);
            $inbound->status = 'price_info';
            return;
        }

        if ($intent === 'hours') {
            $slot = $this->policy->deliverySlot();
            $this->messenger->reply(
                $conversation,
                'Jam operasional kami: Senin–Jumat 08.00–20.00, Sabtu 08.00–16.00, Minggu tutup ka.'
                . ' Estimasi kirim ' . $slot['label'] . ' ya ka 🙏',
                $inbound
            );
            $inbound->status = 'hours_info';
            return;
        }

        if ($intent !== 'order') {
            if (!empty($parsed['reply'])) {
                $this->messenger->reply($conversation, $parsed['reply'], $inbound);
                $inbound->status = 'smalltalk';
                return;
            }

            $this->messenger->reply(
                $conversation,
                'Ada yang bisa saya bantu ka? Kalau mau pesan, tinggal sebut produk dan jumlahnya ya ka 🙏',
                $inbound
            );
            $inbound->status = 'smalltalk';
            return;
        }

        $matched = $this->matchItems(isset($parsed['items']) ? $parsed['items'] : [], $catalog);
        $qtyHint = $this->firstQty(isset($parsed['items']) ? $parsed['items'] : []);

        // Pengaman: kalau pelanggan menyebut kata kunci produk yang jelas,
        // pilihan AI harus mengandung kata kunci itu. Kalau tidak, abaikan pilihan AI.
        $textKeyword = $this->extractKeyword($text);

        if (count($matched) && $textKeyword) {
            $coherent = [];

            foreach ($matched as $item) {
                if (stripos($item['name'], $textKeyword) !== false) {
                    $coherent[] = $item;
                }
            }

            $matched = $coherent;
        }

        $repeatGuard = count($matched) ? $this->looksLikeRepeat($text, $draft, $matched, $catalog) : false;

        if ($repeatGuard) {
            $matched = [];
        } else {
            foreach ($matched as $index => $item) {
                if ($item['qty'] === null || (int) $item['qty'] < 1) {
                    $matched[$index]['qty'] = $this->qtyFor($item['part_id'], null, $history);
                }
            }
        }

        $keyword = $parsed['product_hint'] ? $parsed['product_hint'] : $this->extractKeyword($text);

        if (!count($matched) && $keyword) {
            $candidates = $this->catalog->suggest($catalog, $keyword);

            if (count($candidates)) {
                $chosen = $this->pickFromHistory($candidates, $history);

                if ($chosen) {
                    $matched[] = $this->itemFromProduct($chosen, $this->qtyFor($chosen['id'], $qtyHint, $history));
                } elseif (count($candidates) === 1) {
                    $matched[] = $this->itemFromProduct($candidates[0], $this->qtyFor($candidates[0]['id'], $qtyHint, $history));
                } else {
                    $this->offerProductChoices($inbound, $conversation, $context, $draft, $candidates, $qtyHint, $history);
                    return;
                }
            }
        }

        if (!count($matched) && !$repeatGuard) {
            // ada kata kunci produk tapi tidak ada di daftar layanan bot -> serahkan ke admin
            if ($keyword) {
                $this->handoff(
                    $conversation,
                    'Produk ini belum bisa saya proses ka, saya sambungkan ke admin ya kak 🙏',
                    $inbound,
                    'produk di luar layanan'
                );
                return;
            }

            $context['attempts'] = ((int) (isset($context['attempts']) ? $context['attempts'] : 0)) + 1;
            $context['draft'] = $draft;
            $conversation->context = $context;
            $conversation->state = 'collecting';
            $conversation->save();

            if ($context['attempts'] >= $this->policy->maxAttempts()) {
                $this->handoff($conversation, WaTemplates::handoff(), $inbound);
                return;
            }

            $this->messenger->reply($conversation, WaTemplates::askProduct(), $inbound);
            $inbound->status = 'ask_product';
            return;
        }

        foreach ($matched as $item) {
            $draft = $this->addItem($draft, $item);
        }

        if (!empty($parsed['address'])) {
            $draft = $this->applyAddress($draft, $parsed['address'], $customer);
        }

        if (!empty($parsed['note'])) {
            $draft['note'] = $parsed['note'];
        }

        $this->finalizeDraft($inbound, $conversation, $customer, $draft, $context, $history);
    }

    private function offerProductChoices(WaMessage $inbound, WaConversation $conversation, array $context, array $draft, array $candidates, $qtyHint, $history)
    {
        $context['draft'] = $draft;
        $context['pending_question'] = 'product_choice';
        $context['product_candidates'] = $candidates;
        $context['pending_qty'] = $qtyHint ? $qtyHint : $this->defaultQty($candidates[0]['id'], $history);
        $context['product_attempts'] = ((int) (isset($context['product_attempts']) ? $context['product_attempts'] : 0)) + 1;

        $conversation->context = $context;
        $conversation->state = 'collecting';
        $conversation->save();

        $this->messenger->reply($conversation, WaTemplates::productChoices($candidates), $inbound);
        $inbound->status = 'ask_product_choice';
    }

    private function handleProductChoice(WaMessage $inbound, WaConversation $conversation, $customer, $text)
    {
        $context = $conversation->context ?: [];
        $draft = isset($context['draft']) && is_array($context['draft']) ? $context['draft'] : $this->emptyDraft();
        $candidates = isset($context['product_candidates']) && is_array($context['product_candidates'])
            ? $context['product_candidates']
            : [];

        $chosen = $this->chooseCandidate($candidates, $text);

        if (!$chosen) {
            $context['product_attempts'] = ((int) (isset($context['product_attempts']) ? $context['product_attempts'] : 0)) + 1;
            $conversation->context = $context;
            $conversation->save();

            if ($context['product_attempts'] >= $this->policy->productAttempts()) {
                $this->handoff($conversation, WaTemplates::handoff(), $inbound);
                return;
            }

            $this->messenger->reply($conversation, WaTemplates::productChoices($candidates), $inbound);
            $inbound->status = 'ask_product_choice';
            return;
        }

        $qty = isset($context['pending_qty']) && $context['pending_qty'] ? (int) $context['pending_qty'] : 1;
        $draft = $this->addItem($draft, $this->itemFromProduct($chosen, $qty));

        $context['pending_question'] = null;
        $context['product_candidates'] = null;
        $context['pending_qty'] = null;
        $context['product_attempts'] = 0;

        $this->finalizeDraft($inbound, $conversation, $customer, $draft, $context, []);
    }

    private function handleAddressConfirm(WaMessage $inbound, WaConversation $conversation, $customer, $text)
    {
        $context = $conversation->context ?: [];
        $draft = isset($context['draft']) && is_array($context['draft']) ? $context['draft'] : $this->emptyDraft();

        if ($this->isYes($text)) {
            $draft['address_confirmed'] = true;
            $context['pending_question'] = null;
            $this->finalizeDraft($inbound, $conversation, $customer, $draft, $context, []);
            return;
        }

        if ($this->isNo($text)) {
            $draft['address'] = $customer->address;
            $draft['address_source'] = 'master';
            $draft['address_confirmed'] = true;
            $context['pending_question'] = null;
            $this->finalizeDraft($inbound, $conversation, $customer, $draft, $context, []);
            return;
        }

        if (strlen(trim($text)) >= 8) {
            $draft['address'] = trim($text);
            $draft['address_source'] = 'chat';
            $draft['address_confirmed'] = false;
        }

        $context['draft'] = $draft;
        $conversation->context = $context;
        $conversation->save();

        $this->messenger->reply($conversation, WaTemplates::addressConfirm($draft['address'], $customer->address), $inbound);
        $inbound->status = 'address_confirm';
    }

    private function finalizeDraft(WaMessage $inbound, WaConversation $conversation, $customer, array $draft, array $context, array $history)
    {
        if (empty($draft['items'])) {
            $context['draft'] = $draft;
            $conversation->context = $context;
            $conversation->state = 'collecting';
            $conversation->save();

            $this->messenger->reply($conversation, WaTemplates::askItems(), $inbound);
            $inbound->status = 'ask_items';
            return;
        }

        if (empty($draft['address']) && !empty($customer->address)) {
            $draft['address'] = $customer->address;
            $draft['address_source'] = 'master';
            $draft['address_confirmed'] = true;
        }

        if (empty($draft['address'])) {
            $context['draft'] = $draft;
            $context['pending_question'] = 'address';
            $conversation->context = $context;
            $conversation->state = 'collecting';
            $conversation->save();

            $this->messenger->reply($conversation, WaTemplates::askAddress(), $inbound);
            $inbound->status = 'ask_address';
            return;
        }

        if (isset($draft['address_source']) && $draft['address_source'] === 'chat' && empty($draft['address_confirmed'])) {
            $context['draft'] = $draft;
            $context['pending_question'] = 'address_confirm';
            $conversation->context = $context;
            $conversation->state = 'collecting';
            $conversation->save();

            $this->messenger->reply($conversation, WaTemplates::addressConfirm($draft['address'], $customer->address), $inbound);
            $inbound->status = 'address_confirm';
            return;
        }

        $slot = $this->policy->deliverySlot();
        $draft['slot'] = $slot['label'];
        $draft['outside_hours'] = $slot['outside_hours'];
        $draft['shipper_note'] = $this->composeShipperNote($draft);
        $draft['so_note'] = 'WA-BOT | ANTAR: ' . $draft['address']
            . ((isset($draft['address_source']) && $draft['address_source'] === 'chat') ? ' (alamat baru)' : '')
            . ' | ' . $draft['shipper_note'];

        $context['draft'] = $draft;
        $context['pending_question'] = null;
        $context['attempts'] = 0;
        $conversation->context = $context;
        $conversation->state = 'confirming';
        $conversation->save();

        $this->messenger->reply($conversation, WaTemplates::summary($draft, $slot['label']), $inbound);
        $inbound->status = 'summary_sent';
    }

    private function emptyDraft()
    {
        return [
            'items' => [],
            'address' => null,
            'address_source' => null,
            'address_confirmed' => false,
            'note' => null,
        ];
    }

    private function matchItems(array $parsedItems, array $catalog)
    {
        $items = [];

        foreach ($parsedItems as $row) {
            $product = ProductCatalog::match($catalog, isset($row['code']) ? $row['code'] : null);

            if (!$product) {
                continue;
            }

            $qty = array_key_exists('qty', $row) && $row['qty'] !== null ? (int) $row['qty'] : null;

            $items[] = [
                'part_id' => (int) $product['id'],
                'code' => $product['code'],
                'name' => $product['name'],
                'price' => $product['price'],
                'qty' => $qty,
            ];
        }

        return $items;
    }

    private function firstQty(array $parsedItems)
    {
        foreach ($parsedItems as $row) {
            if (isset($row['qty']) && (int) $row['qty'] > 0) {
                return (int) $row['qty'];
            }
        }

        return null;
    }

    private function itemFromProduct(array $product, $qty)
    {
        $qty = (int) $qty;
        $maxQty = $this->policy->maxQty();

        if ($qty < 1) {
            $qty = 1;
        }

        if ($qty > $maxQty) {
            $qty = $maxQty;
        }

        return [
            'part_id' => (int) $product['id'],
            'code' => $product['code'],
            'name' => $product['name'],
            'price' => $product['price'],
            'qty' => $qty,
        ];
    }

    private function addItem(array $draft, array $item)
    {
        $maxQty = $this->policy->maxQty();

        foreach ($draft['items'] as $index => $existing) {
            if ((int) $existing['part_id'] === (int) $item['part_id']) {
                $total = (int) $existing['qty'] + (int) $item['qty'];
                $draft['items'][$index]['qty'] = $total > $maxQty ? $maxQty : $total;

                return $draft;
            }
        }

        $draft['items'][] = $item;

        return $draft;
    }

    private function qtyFor($partId, $qtyHint, array $history)
    {
        if ($qtyHint) {
            return max(1, min($this->policy->maxQty(), (int) $qtyHint));
        }

        foreach ((isset($history['parts']) ? $history['parts'] : []) as $part) {
            if ((int) $part['part_id'] === (int) $partId && (int) $part['qty_last'] > 0) {
                return (int) $part['qty_last'];
            }
        }

        return 1;
    }

    private function defaultQty($partId, array $history)
    {
        return $this->qtyFor($partId, null, $history);
    }

    private function pickFromHistory(array $candidates, array $history)
    {
        $dominant = isset($history['dominant_part_id']) ? $history['dominant_part_id'] : null;

        if (!$dominant) {
            return null;
        }

        foreach ($candidates as $candidate) {
            if ((int) $candidate['id'] === (int) $dominant) {
                return $candidate;
            }
        }

        return null;
    }

    private function chooseCandidate(array $candidates, $text)
    {
        if (!count($candidates)) {
            return null;
        }

        $text = trim((string) $text);

        if (preg_match('/\b([1-9])\b/', $text, $match)) {
            $index = (int) $match[1] - 1;
            if (isset($candidates[$index])) {
                return $candidates[$index];
            }
        }

        $byName = ProductCatalog::match($candidates, $text);
        if ($byName) {
            return $byName;
        }

        $suggested = $this->catalog->suggest($candidates, $text, 1);
        if (count($suggested) === 1) {
            return $suggested[0];
        }

        return null;
    }

    /**
     * Alamat baru hanya dipakai untuk pengiriman ini (tidak mengubah data pelanggan).
     */
    private function applyAddress(array $draft, $newAddress, $customer)
    {
        $newAddress = trim((string) $newAddress);
        $registered = trim((string) $customer->address);

        if ($newAddress === '') {
            return $draft;
        }

        if ($registered !== '') {
            similar_text(strtolower($registered), strtolower($newAddress), $percent);

            if ($percent >= 75) {
                $draft['address'] = $registered;
                $draft['address_source'] = 'master';
                $draft['address_confirmed'] = true;

                return $draft;
            }
        }

        $draft['address'] = $newAddress;
        $draft['address_source'] = 'chat';
        $draft['address_confirmed'] = false;

        return $draft;
    }

    /**
     * Catatan untuk shipper: "Produk - qty" per item + catatan pelanggan.
     */
    private function composeShipperNote(array $draft)
    {
        $items = [];

        foreach ($draft['items'] as $item) {
            $items[] = $item['name'] . ' - ' . $item['qty'];
        }

        $note = implode('; ', $items);

        if (!empty($draft['note'])) {
            $note .= ' | Catatan: ' . $draft['note'];
        }

        return $note;
    }

    private function extractKeyword($text)
    {
        $lower = strtolower((string) $text);

        foreach (['refill', 'refil', 'isi ulang', 'galon', 'tutup', 'aqua', 'sona'] as $keyword) {
            if (strpos($lower, $keyword) !== false) {
                return $keyword === 'refil' ? 'refill' : $keyword;
            }
        }

        return null;
    }

    private function looksLikeRepeat($text, array $draft, array $items, array $catalog)
    {
        if (!count($items) || empty($draft['items'])) {
            return false;
        }

        if (preg_match('/[0-9]/', (string) $text)) {
            return false;
        }

        $lower = strtolower((string) $text);

        foreach (['satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh'] as $word) {
            if (strpos($lower, $word) !== false) {
                return false;
            }
        }

        foreach ($items as $item) {
            $found = false;

            foreach ($draft['items'] as $existing) {
                if ((int) $existing['part_id'] === (int) $item['part_id']) {
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                return false;
            }
        }

        return true;
    }

    /**
     * Sapaan: perkenalan hanya sekali seumur pelanggan. Setelah itu sapaan ringan,
     * dan hanya saat memulai permintaan baru (state idle).
     */
    private function buildPrefix(WaConversation $conversation, $customer, $state)
    {
        $context = $conversation->context ?: [];
        $name = $this->firstName($customer);

        if (empty($context['introduced_at'])) {
            $context['introduced_at'] = now()->toDateTimeString();
            $conversation->context = $context;
            $conversation->save();

            return WaTemplates::greeting($name);
        }

        if ($state === 'idle') {
            return 'Siap ka' . ($name ? ' ' . $name : '') . ', ' . WaTemplates::personaName() . ' siap bantu 🙏';
        }

        return null;
    }

    private function firstName($customer)
    {
        $name = trim((string) $customer->name);

        if ($name === '') {
            return null;
        }

        $parts = preg_split('/\s+/', $name);
        $first = isset($parts[0]) ? $parts[0] : '';

        return $first !== '' ? ucwords(strtolower($first)) : null;
    }

    private function resetDraft(WaConversation $conversation)
    {
        $context = $conversation->context ?: [];
        $context['draft'] = null;
        $context['pending_question'] = null;
        $context['product_candidates'] = null;
        $context['pending_qty'] = null;
        $context['attempts'] = 0;
        $context['product_attempts'] = 0;

        $conversation->context = $context;
        $conversation->state = 'idle';
        $conversation->save();
    }

    private function handoff(WaConversation $conversation, $text, WaMessage $inbound, $reason = null)
    {
        $this->messenger->reply($conversation, $text, $inbound);

        $context = $conversation->context ?: [];
        $context['handoff_reason'] = $reason ?: 'minta admin';
        $context['handoff_ack_at'] = null;
        $context['pending_question'] = null;
        $context['product_candidates'] = null;
        $context['pending_qty'] = null;

        $conversation->context = $context;
        $conversation->state = 'handoff';
        $conversation->handoff_at = now();
        $conversation->save();

        $inbound->status = 'handoff';

        $this->notifyHandoff($conversation, $reason);
    }

    /**
     * Kabari admin bahwa percakapan ini butuh manusia.
     */
    private function notifyHandoff(WaConversation $conversation, $reason = null)
    {
        $customer = $conversation->customer;
        $context = $conversation->context ?: [];
        $draft = isset($context['draft']) && is_array($context['draft']) ? $context['draft'] : [];

        $items = [];
        foreach ((isset($draft['items']) ? $draft['items'] : []) as $item) {
            $items[] = $item['name'] . ' x' . $item['qty'];
        }

        $lines = [
            '🔔 *Handoff*',
            'Pelanggan: ' . ($customer ? $customer->name . ' (' . $customer->code . ')' : $conversation->phone),
            'WA: ' . $conversation->phone,
            'Alasan: ' . ($reason ? $reason : 'minta admin'),
        ];

        if (count($items)) {
            $lines[] = 'Ringkasan pesanan: ' . implode(', ', $items);
        }

        $lines[] = '';
        $lines[] = 'Balas *OK* untuk ambil alih.';
        $lines[] = 'Kalau sudah selesai, balas: *case selesai, handle lagi pelanggan '
            . ($customer ? $customer->code : $conversation->phone) . '*';

        $this->messenger->notifyAdmin(implode("\n", $lines), $conversation->branch_id);
    }

    private function isYes($text)
    {
        $allowed = ['ya', 'iya', 'yup', 'yes', 'ok', 'oke', 'okey', 'betul', 'bener', 'benar',
            'sip', 'siap', 'lanjut', 'setuju', 'ka', 'kak', 'sudah', 'itu', 'semua', 'aja', 'saja'];

        return count($this->confirmationWords($text, $allowed)) > 0;
    }

    private function isNo($text)
    {
        $allowed = ['tidak', 'tdk', 'nggak', 'enggak', 'gak', 'ga', 'no', 'bukan', 'jangan',
            'salah', 'ka', 'kak', 'jadi', 'aja', 'saja'];

        return count($this->confirmationWords($text, $allowed)) > 0;
    }

    private function confirmationWords($text, array $allowed)
    {
        $clean = strtolower(preg_replace('/[^A-Za-z ]/', ' ', (string) $text));
        $words = array_values(array_filter(preg_split('/\s+/', trim($clean))));

        if (count($words) === 0 || count($words) > 3) {
            return [];
        }

        foreach ($words as $word) {
            if (!in_array($word, $allowed)) {
                return [];
            }
        }

        return $words;
    }

    private function containsAny($haystack, array $needles)
    {
        foreach ($needles as $needle) {
            if (strpos($haystack, $needle) !== false) {
                return true;
            }
        }

        return false;
    }
}
