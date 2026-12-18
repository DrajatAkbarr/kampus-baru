<?php

namespace App\Support;

class ColumnCipher
{
    private const METHOD = 'aes-256-cbc';

    public static function encrypt(string $plain): string
    {
        $iv = random_bytes(16);

        return $iv.openssl_encrypt($plain, self::METHOD, self::key(), OPENSSL_RAW_DATA, $iv);
    }

    public static function decrypt(string $stored): ?string
    {
        $plain = openssl_decrypt(substr($stored, 16), self::METHOD, self::key(), OPENSSL_RAW_DATA, substr($stored, 0, 16));

        return $plain === false ? null : $plain;
    }

    private static function key(): string
    {
        return hash('sha256', (string) config('kampus.data_key'), true);
    }
}
