<?php

namespace App\Services\WhatsApp;

class IntentParser
{
    private $gemini;
    private $prompts;

    public function __construct(GeminiClient $gemini, PromptLibrary $prompts)
    {
        $this->gemini = $gemini;
        $this->prompts = $prompts;
    }

    /**
     * Ubah pesan bebas menjadi intent + item terstruktur.
     * Hasil null kalau AI gagal (kuota habis / koneksi / JSON rusak).
     */
    public function parse($text, array $catalog, $customer = null, array $draft = [], $lastQuestion = null, array $history = [])
    {
        $productLines = [];
        foreach ($catalog as $product) {
            $productLines[] = '- ' . $product['code'] . ' | ' . $product['name'];
        }

        $draftLines = [];
        foreach (($draft['items'] ?? []) as $item) {
            $draftLines[] = '- ' . $item['name'] . ' x' . $item['qty'];
        }

        $historyLines = [];
        foreach (($history['lines'] ?? []) as $row) {
            $historyLines[] = '- ' . $row;
        }

        $historyParts = [];
        foreach (($history['parts'] ?? []) as $part) {
            $historyParts[] = '- ' . $part['name'] . ' (dibeli ' . $part['count'] . 'x, terakhir qty ' . $part['qty_last'] . ')';
        }

        $customerLine = $customer ? ($customer->name . ' (' . $customer->code . ')') : 'belum dikenal';

        $prompt = 'Waktu sekarang: ' . now()->format('Y-m-d H:i') . " (Asia/Jakarta)\n"
            . "Pelanggan: {$customerLine}\n";

        if (count($historyParts)) {
            $prompt .= "Riwayat produk pelanggan:\n" . implode("\n", $historyParts) . "\n";
        }

        if (count($historyLines)) {
            $prompt .= "Transaksi terakhir:\n" . implode("\n", $historyLines) . "\n";
        }

        if (count($draftLines)) {
            $prompt .= "Draft pesanan sementara:\n" . implode("\n", $draftLines) . "\n";
        }

        if ($lastQuestion) {
            $prompt .= "Pertanyaan terakhir bot: {$lastQuestion}\n";
        }

        $prompt .= "\nDaftar produk yang boleh dipilih (kode | nama):\n" . implode("\n", $productLines) . "\n\n"
            . "Pesan pelanggan terbaru:\n\"" . $text . "\"\n\n"
            . "Tugas:\n"
            . "1. Tentukan intent: order, price, hours, cancel, greeting, other.\n"
            . "2. items HANYA berisi produk yang disebut pada pesan TERBARU ini, dengan kode produk dari daftar. "
            . "Jangan menyalin draft. Kalau produk belum jelas, kosongkan items dan isi product_hint dengan kata kunci produk (contoh: \"refill\").\n"
            . "3. qty adalah angka yang disebut pelanggan. Kalau pelanggan tidak menyebut jumlah, isi qty 1 untuk produk galon isi ulang, atau null kalau tidak yakin.\n"
            . "4. Jika pelanggan menyebut alamat pengantaran, isi address. Jika pesan hanya berisi alamat, intent tetap \"order\".\n"
            . "5. isi note HANYA jika pelanggan memberi instruksi khusus untuk pengiriman "
            . "(contoh: galon simpan di teras, titip ke satpam). Jangan isi note dengan alasan, curahan hati, atau info cuaca.\n"
            . "6. reply diisi hanya untuk intent selain order: maksimal 2 kalimat, santai sopan, panggil \"ka\".\n"
            . "7. JANGAN menyebut harga, total, atau diskon dalam bentuk apa pun.\n"
            . "Balas JSON: {\"intent\":\"order\",\"items\":[{\"code\":\"SN0001\",\"qty\":1}],\"product_hint\":null,\"address\":null,\"note\":null,\"reply\":null,\"confidence\":0.9}";

        $result = $this->gemini->generateJson($prompt, $this->prompts->systemPrompt());

        if (!$result) {
            return null;
        }

        $intent = strtolower(trim((string) ($result['intent'] ?? 'other')));
        if (!in_array($intent, ['order', 'price', 'hours', 'cancel', 'greeting', 'other'])) {
            $intent = 'other';
        }

        $items = [];
        foreach ((array) ($result['items'] ?? []) as $row) {
            $code = isset($row['code']) ? trim((string) $row['code']) : '';
            $qty = array_key_exists('qty', $row) && $row['qty'] !== null ? (int) $row['qty'] : null;

            if ($code !== '' && ($qty === null || $qty > 0)) {
                $items[] = ['code' => $code, 'qty' => $qty];
            }
        }

        return [
            'intent' => $intent,
            'items' => $items,
            'product_hint' => isset($result['product_hint']) ? trim((string) $result['product_hint']) : null,
            'address' => isset($result['address']) ? trim((string) $result['address']) : null,
            'note' => isset($result['note']) ? trim((string) $result['note']) : null,
            'reply' => isset($result['reply']) ? trim((string) $result['reply']) : null,
            'confidence' => isset($result['confidence']) ? (float) $result['confidence'] : 0,
        ];
    }
}
