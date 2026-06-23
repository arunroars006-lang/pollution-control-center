<?php

namespace App\Services\Messaging;

class PhoneNumber
{
    public static function normalize(?string $phone, string $countryCode = '91'): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D/', '', $phone);

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 10) {
            return $countryCode . $digits;
        }

        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return $countryCode . substr($digits, 1);
        }

        if (strlen($digits) >= 12 && str_starts_with($digits, $countryCode)) {
            return $digits;
        }

        return strlen($digits) >= 10 ? $digits : null;
    }
}
