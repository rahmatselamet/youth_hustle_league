<?php

namespace App\Services\WhatsApp;

class WaTemplates
{
    public static function personaName()
    {
        return (string) config('services.whatsapp.persona_name', 'Alexa');
    }

    public static function companyName()
    {
        return (string) config('services.whatsapp.company_name', 'SONA');
    }

    public static function greeting($name = null)
    {
        $suffix = $name ? ' ' . $name : '';

        return 'Halo ka' . $suffix . ', saya ' . self::personaName() . ' - AI Assistant ' . self::companyName() . ' 🙏';
    }

    public static function askItems()
    {
        return "Boleh info mau pesan apa dan berapa banyak ya ka?\nContoh: \"refill 1\"";
    }

    public static function askProduct()
    {
        return 'Produknya yang mana ya ka? Sebutkan nama produknya, atau balas "refill" untuk galon isi ulang.';
    }

    public static function askQty($productName = null)
    {
        if ($productName) {
            return 'Berapa banyak ' . $productName . ' ya ka?';
        }

        return 'Berapa banyak pesanannya ya ka?';
    }

    public static function productChoices(array $candidates)
    {
        $lines = ['Pilihan untuk kaka:', ''];

        $number = 1;
        foreach ($candidates as $candidate) {
            $lines[] = $number . '. ' . $candidate['name'];
            $number++;
        }

        $lines[] = '';
        $lines[] = 'Balas nomornya ya ka.';

        return implode("\n", $lines);
    }

    public static function askAddress($knownAddress = null)
    {
        if ($knownAddress) {
            return "Untuk pengantaran, tetap ke alamat ini ya ka?\n" . $knownAddress
                . "\n\nBalas *YA* kalau benar, atau kirim alamat baru.";
        }

        return 'Boleh dikirim alamat pengantarannya ka? Kalau bisa sekalian share lokasi biar kurir lebih mudah 🙏';
    }

    public static function addressConfirm($newAddress, $registeredAddress = null)
    {
        $text = "Alamat baru: " . $newAddress . "\n\n";

        if ($registeredAddress) {
            $text .= "Alamat terdaftar: " . $registeredAddress . "\n\n";
        }

        $text .= 'Pakai alamat baru ini untuk pengiriman sekarang ya ka? Balas *YA* atau *TIDAK*.';

        return $text;
    }

    public static function summary($draft, $slotLabel)
    {
        $lines = ['Baik ka, ini ringkasan pesanannya:', ''];
        $number = 1;

        foreach ($draft['items'] as $item) {
            $lines[] = $number . '. ' . $item['name'] . ' - ' . $item['qty'];
            $number++;
        }

        $lines[] = '';

        if (!empty($draft['address'])) {
            $isNew = isset($draft['address_source']) && $draft['address_source'] === 'chat';
            $lines[] = 'Antar ke: ' . $draft['address'] . ($isNew ? ' (alamat baru)' : '');
        }

        if ($slotLabel) {
            $lines[] = 'Estimasi kirim: ' . $slotLabel;
        }

        if (!empty($draft['note'])) {
            $lines[] = 'Catatan: ' . $draft['note'];
        }

        if (!empty($draft['outside_hours'])) {
            $lines[] = 'Sekarang di luar jam operasional, pesanan diproses sesuai antrian ya ka.';
        }

        $lines[] = '';
        $lines[] = 'Balas *YA* kalau sudah benar, atau *BATAL* untuk membatalkan.';

        return implode("\n", $lines);
    }

    public static function recorded($salesNumber = null)
    {
        $text = 'Siap ka, pesanan sudah saya catat. Admin akan memprosesnya ya ka 🙏';

        if ($salesNumber) {
            $text = 'Siap ka, pesanan sudah saya catat dengan nomor ' . $salesNumber . '. Admin akan memprosesnya ya ka 🙏';
        }

        return $text;
    }

    public static function cancelled()
    {
        return 'Baik ka, pesanan dibatalkan. Kalau mau pesan lagi tinggal chat saya ya ka 🙏';
    }

    public static function handoff()
    {
        return 'Saya sambungkan ke admin ya kak 🙏';
    }

    public static function unknownNumber()
    {
        return "Mohon maaf ka, nomor ini belum terdaftar di sistem " . self::companyName()
            . ".\n\nSaya sambungkan ke admin ya ka 🙏";
    }

    public static function priceInfo()
    {
        return 'Untuk harga menyesuaikan tipe pelanggan ya ka, admin akan bantu jelaskan. Mau saya bantu pesankan sekarang?';
    }

    public static function closedInfo($slotLabel)
    {
        return 'Saat ini di luar jam operasional ka. Pesanan tetap saya catat dan diproses '
            . $slotLabel . ' ya ka 🙏';
    }
}
