<?php

namespace App\Services\WhatsApp;

class Phone
{
    public static function normalize($value)
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $value);

        if ($digits === '') {
            return null;
        }

        if (substr($digits, 0, 1) === '0') {
            $digits = '62' . substr($digits, 1);
        } elseif (substr($digits, 0, 3) === '620') {
            $digits = '62' . substr($digits, 3);
        } elseif (substr($digits, 0, 4) === '6262') {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) < 9 || strlen($digits) > 15) {
            return null;
        }

        return $digits;
    }

     /**
     * Variasi nomor dalam bentuk angka saja, untuk pencocokan ke database.
     */
    public static function digitVariants($value)
    {
        $normalized = self::normalize($value);

        if (!$normalized) {
            return [];
        }

        $result = [$normalized];

        if (substr($normalized, 0, 2) === '62') {
            $withoutCountry = substr($normalized, 2);
            $result[] = '0' . $withoutCountry;
            $result[] = $withoutCountry;
        }

        return array_values(array_unique($result));
    }

    public static function variants($value)
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $value);
        $result = [];

        if ($digits === '') {
            return $result;
        }

        $normalized = self::normalize($digits);
        if (!$normalized) {
            return $result;
        }

        $result[] = $normalized;

        if (substr($normalized, 0, 2) === '62') {
            $result[] = '0' . substr($normalized, 2);
            $result[] = '+' . $normalized;
            $result[] = substr($normalized, 2);
        }

        return array_values(array_unique($result));
    }
}
