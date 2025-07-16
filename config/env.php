<?php

if (!function_exists('loadEnv')) {
    function loadEnv(): void
    {
        static $loaded = false;
        if ($loaded) return;

        $envPath = __DIR__ . '/../.env';
        if (!file_exists($envPath)) return;

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), '#')) continue;
            [$key, $value] = explode('=', $line, 2) + [null, null];
            if ($key !== null) {
                $key = trim($key);
                $value = trim($value, " \t\n\r\0\x0B\"");
                putenv("$key=$value");
            }
        }

        $loaded = true;
    }
}
