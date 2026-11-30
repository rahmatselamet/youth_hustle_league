<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\DB;

class ProductCatalog
{
    /**
     * Produk yang dijual di satu branch (sumber: parts + part_branches).
     */
    public function forBranch($branchId)
    {
        $limit = (int) config('services.whatsapp.product_limit', 50);

        $query = DB::table('parts as p')
            ->join('part_branches as pb', function ($join) use ($branchId) {
                $join->on('pb.part_id', '=', 'p.id')
                    ->where('pb.branch_id', '=', $branchId);
            })
            ->select('p.id', 'p.code', 'p.part_name', 'p.unit', 'p.price as part_price', 'pb.price as branch_price');

        $allowedCodes = $this->allowedCodes();

        if (count($allowedCodes)) {
            $query->whereIn(DB::raw('upper(p.code)'), $allowedCodes);
        }

        $rows = $query->orderBy('p.part_name')
            ->limit($limit)
            ->get();

        $result = [];

        foreach ($rows as $row) {
            $price = (float) $row->branch_price;

            if ($price <= 0) {
                $price = (float) $row->part_price;
            }

            if (!$this->isSellable($row->part_name, $price)) {
                continue;
            }

            $result[] = [
                'id' => (int) $row->id,
                'code' => (string) $row->code,
                'name' => (string) $row->part_name,
                'unit' => (string) $row->unit,
                'price' => $price,
            ];
        }

        return $result;
    }

    /**
     * Cocokkan kode/nama produk hasil AI ke katalog yang sudah dimuat.
     */
    public static function match(array $catalog, $keyword)
    {
        $needle = strtolower(trim((string) $keyword));

        if ($needle === '') {
            return null;
        }

        foreach ($catalog as $product) {
            if (strtolower($product['code']) === $needle) {
                return $product;
            }
        }

        foreach ($catalog as $product) {
            if (strtolower($product['name']) === $needle) {
                return $product;
            }
        }

        foreach ($catalog as $product) {
            if (strpos(strtolower($product['name']), $needle) !== false) {
                return $product;
            }
        }

        return null;
    }

    /**
     * Saring produk yang tidak layak dijual lewat bot (produk dummy / harga 0).
     */
    private function isSellable($name, $price)
    {
        $name = trim((string) $name);

        if ($name === '' || $price <= 0) {
            return false;
        }

        if (preg_match('/^-{2,}/', $name)) {
            return false;
        }

        $lower = strtolower($name);

        if (strpos($lower, "don't use") !== false || strpos($lower, 'dont use') !== false) {
            return false;
        }

        return true;
    }

    /**
     * Daftar kode produk yang boleh dilayani bot (kosong = semua produk branch).
     */
    private function allowedCodes()
    {
        $raw = (string) config('services.whatsapp.allowed_part_codes', '');

        if (trim($raw) === '') {
            return [];
        }

        $codes = [];

        foreach (explode(',', $raw) as $code) {
            $code = strtoupper(trim($code));
            if ($code !== '') {
                $codes[] = $code;
            }
        }

        return array_values(array_unique($codes));
    }

    /**
     * Cari kandidat produk dari kata kunci (tanpa harga), prioritas kode tertentu.
     */
    public function suggest(array $catalog, $keyword, $limit = null)
    {
        $limit = $limit ? (int) $limit : (int) config('services.whatsapp.product_choice_limit', 3);
        $needle = strtolower(trim((string) $keyword));
        $needle = str_replace(['refil', 'refiil'], 'refill', $needle);

        if ($needle === '') {
            return [];
        }

        $priorityRaw = (string) config('services.whatsapp.priority_part_codes', 'SN0001');
        $priority = array_map('strtoupper', array_filter(array_map('trim', explode(',', $priorityRaw))));

        $tokens = array_values(array_filter(preg_split('/\s+/', $needle), function ($token) {
            return strlen($token) >= 3;
        }));

        $matches = [];

        foreach ($catalog as $product) {
            $haystack = strtolower($product['name'] . ' ' . $product['code']);
            $score = 0;

            if (strpos($haystack, $needle) !== false) {
                $score = 3;
            } else {
                foreach ($tokens as $token) {
                    if (strpos($haystack, $token) !== false) {
                        $score = max($score, 2);
                    }
                }
            }

            if ($score === 0) {
                continue;
            }

            if (in_array(strtoupper($product['code']), $priority)) {
                $score += 2;
            }

            $matches[] = ['product' => $product, 'score' => $score];
        }

        usort($matches, function ($a, $b) {
            if ($a['score'] === $b['score']) {
                return strcmp($a['product']['code'], $b['product']['code']);
            }

            return $b['score'] <=> $a['score'];
        });

        $result = [];

        foreach (array_slice($matches, 0, $limit) as $match) {
            $result[] = $match['product'];
        }

        return $result;
    }

    /**
     * Ambil produk berdasarkan part_id dari katalog.
     */
    public static function byId(array $catalog, $partId)
    {
        foreach ($catalog as $product) {
            if ((int) $product['id'] === (int) $partId) {
                return $product;
            }
        }

        return null;
    }

    /**
     * Daftar produk untuk dikirim ke AI (closed list).
     */
    public function promptLines($branchId)
    {
        $lines = [];

        foreach ($this->forBranch($branchId) as $product) {
            $lines[] = '- ' . $product['code'] . ' | ' . $product['name'] . ' | Rp ' . number_format($product['price'], 0, ',', '.');
        }

        return implode("\n", $lines);
    }
}
