<?php

namespace App\Services\WhatsApp;

use App\Models\Customer;
use Illuminate\Support\Facades\Log;

class CustomerResolver
{
    /**
     * Layer 1 nomor HP, layer 2 kode pelanggan, layer 3 nama pushName.
     * Hasil method: phone | code | name | none
     */
    public function resolve($branchId, $phone, $pushName = null, $message = null)
    {
        $byPhone = $this->byPhone($branchId, $phone);
        if ($byPhone) {
            return ['customer' => $byPhone, 'method' => 'phone', 'confidence' => 1.0];
        }

        $code = $this->extractCode($message);
        if ($code) {
            $byCode = $this->byCode($branchId, $code);
            if ($byCode) {
                return ['customer' => $byCode, 'method' => 'code', 'confidence' => 0.95, 'code' => $code];
            }
        }

        $byName = $this->byPushName($branchId, $pushName);
        if ($byName) {
            return [
                'customer' => $byName['customer'],
                'method' => 'name',
                'confidence' => round($byName['score'] / 100, 2),
            ];
        }

        return ['customer' => null, 'method' => 'none', 'confidence' => 0];
    }

    public function byPhone($branchId, $phone)
    {
        $variants = [];

        foreach (Phone::digitVariants($phone) as $variant) {
            $digits = preg_replace('/[^0-9]/', '', $variant);
            if ($digits !== '') {
                $variants[] = $digits;
            }
        }

        $variants = array_values(array_unique($variants));

        if (!count($variants)) {
            return null;
        }

        $list = "'" . implode("','", $variants) . "'";

        return Customer::where('branch_id', $branchId)
            ->where(function ($query) use ($list) {
                $query->whereRaw("regexp_replace(coalesce(phone, ''), '[^0-9]', '', 'g') IN ({$list})")
                    ->orWhereRaw("regexp_replace(coalesce(phone_alternative, ''), '[^0-9]', '', 'g') IN ({$list})");
            })
            ->first();
    }

    public function byCode($branchId, $code)
    {
        if (!$code) {
            return null;
        }

        return Customer::where('branch_id', $branchId)
            ->whereRaw('upper(code) = ?', [strtoupper($code)])
            ->first();
    }

    /**
     * Kode pelanggan di teks, contoh: EC0426090004.
     */
    public function extractCode($message)
    {
        if (!$message) {
            return null;
        }

        $upper = strtoupper((string) $message);

        if (preg_match('/\b([A-Z]{2,4}[0-9]{8,14})\b/', $upper, $match)) {
            return $match[1];
        }

        return null;
    }

    public function byPushName($branchId, $pushName)
    {
        $pushName = trim((string) $pushName);

        if ($pushName === '') {
            return null;
        }

        $tokens = [];

        foreach (preg_split('/\s+/', $pushName) as $token) {
            $token = trim(preg_replace('/[^A-Za-z]/', '', $token));
            if (strlen($token) >= 3) {
                $tokens[] = $token;
            }
        }

        $tokens = array_slice($tokens, 0, 2);

        if (!count($tokens)) {
            return null;
        }

        $candidates = Customer::where('branch_id', $branchId)
            ->where(function ($query) use ($tokens) {
                foreach ($tokens as $token) {
                    $query->orWhere('name', 'ilike', '%' . $token . '%');
                }
            })
            ->limit(5)
            ->get();

        $best = null;

        foreach ($candidates as $candidate) {
            similar_text(strtolower($candidate->name), strtolower($pushName), $percent);
            if (!$best || $percent > $best['score']) {
                $best = ['customer' => $candidate, 'score' => $percent];
            }
        }

        if ($best && $best['score'] >= 75) {
            return $best;
        }

        Log::info('[WA] pushName "' . $pushName . '" tidak cocok dengan customer branch ' . $branchId);

        return null;
    }
}
