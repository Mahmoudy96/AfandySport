<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Config;

if (! function_exists('store_money')) {
    /**
     * Format an amount with the store currency symbol (NIS / ILS — ₪).
     */
    function store_money(float|string|int $amount): string
    {
        $n = (float) $amount;
        $symbol = Config::string('store.currency_symbol');

        return $symbol.number_format($n, 2, '.', ',');
    }
}
