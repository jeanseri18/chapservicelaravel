<?php

use App\Support\ChapMoney;

if (! function_exists('chap_money')) {
    /**
     * @param  float|int|string|null  $amountCfa
     */
    function chap_money(float|int|string|null $amountCfa): string
    {
        return ChapMoney::format($amountCfa);
    }
}

if (! function_exists('chap_money_short')) {
    /**
     * @param  float|int|string|null  $amountCfa
     */
    function chap_money_short(float|int|string|null $amountCfa): string
    {
        return ChapMoney::formatShort($amountCfa);
    }
}

if (! function_exists('chap_media_url')) {
    /**
     * URL absolue servie aux clients (app mobile, etc.).
     * Réécrit les URLs enregistrées avec localhost / 127.0.0.1 (upload admin + asset()).
     */
    function chap_media_url(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $v = trim($value);
        if ($v === '') {
            return null;
        }

        $base = rtrim((string) (config('chap.public_url') ?: config('app.url')), '/');

        if (str_starts_with($v, 'http://') || str_starts_with($v, 'https://')) {
            $parts = parse_url($v);
            if ($parts === false || ! isset($parts['host'])) {
                return $v;
            }

            $host = strtolower((string) $parts['host']);
            $path = ($parts['path'] ?? '') ?: '';
            $query = isset($parts['query']) ? '?'.$parts['query'] : '';

            $isLocalDev = in_array($host, ['localhost', '127.0.0.1', '::1'], true)
                || str_starts_with($host, '127.')
                || str_ends_with($host, '.local');

            if ($isLocalDev) {
                return $base.$path.$query;
            }

            return $v;
        }

        if (str_starts_with($v, '/')) {
            return $base.$v;
        }

        return $base.'/storage/'.ltrim($v, '/');
    }
}
