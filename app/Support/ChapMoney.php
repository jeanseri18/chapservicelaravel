<?php

namespace App\Support;

final class ChapMoney
{
    private static function rate(): float
    {
        $rate = (float) config('chap.currency.cfa_per_eur', 655.957);

        return $rate > 0 ? $rate : 655.957;
    }

    private static function showEur(): bool
    {
        return (bool) config('chap.currency.show_eur', false);
    }

    /**
     * Chaîne CFA seule (sans €), décimales seulement si nécessaire.
     */
    private static function cfaOnlyString(float $cfa, bool $forceTwoDecimals): string
    {
        if (! $forceTwoDecimals && abs($cfa - round($cfa)) < 0.005) {
            return number_format(round($cfa), 0, ',', ' ');
        }

        return number_format($cfa, 2, ',', ' ');
    }

    /**
     * Affiche un montant en F CFA ; équivalent € uniquement si activé (CHAP_SHOW_EUR) et montant non nul.
     *
     * @param  float|int|string|null  $amountCfa  Montant en francs CFA
     */
    public static function format(float|int|string|null $amountCfa): string
    {
        if ($amountCfa === null || $amountCfa === '') {
            return '—';
        }

        $cfa = (float) $amountCfa;
        $isZero = abs($cfa) < 0.005;

        if ($isZero) {
            return '0 F CFA';
        }

        if (! self::showEur()) {
            return self::cfaOnlyString($cfa, false).' F CFA';
        }

        $cfaStr = number_format($cfa, 2, ',', ' ');
        $eur = $cfa / self::rate();
        $eurStr = number_format($eur, 2, ',', ' ');

        return $cfaStr.' F CFA · '.$eurStr.' €';
    }

    /**
     * Version courte pour badges / tableaux étroits.
     */
    public static function formatShort(float|int|string|null $amountCfa): string
    {
        if ($amountCfa === null || $amountCfa === '') {
            return '—';
        }

        $cfa = (float) $amountCfa;
        $isZero = abs($cfa) < 0.005;

        if ($isZero) {
            return '0 F CFA';
        }

        $cfaStr = self::cfaOnlyString($cfa, false);

        if (! self::showEur()) {
            return $cfaStr.' F CFA';
        }

        $eur = $cfa / self::rate();
        $eurStr = number_format($eur, 2, ',', ' ');

        return $cfaStr.' F · '.$eurStr.' €';
    }
}
