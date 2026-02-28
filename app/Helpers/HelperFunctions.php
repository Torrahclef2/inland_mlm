<?php

// Register global currency helper functions for use in Blade templates

if (!function_exists('currency')) {
    /**
     * Format amount with current currency
     * Usage in Blade: {{ currency(1000) }}
     * Output: $1,000.00
     */
    function currency($amount, $withCode = false) {
        return \App\Helpers\CurrencyHelper::format($amount, $withCode);
    }
}

if (!function_exists('currencySymbol')) {
    /**
     * Get current currency symbol
     * Usage in Blade: {{ currencySymbol() }}
     * Output: $
     */
    function currencySymbol() {
        return \App\Helpers\CurrencyHelper::getSymbol();
    }
}

if (!function_exists('currencyCode')) {
    /**
     * Get current currency code
     * Usage in Blade: {{ currencyCode() }}
     * Output: USD
     */
    function currencyCode() {
        return \App\Helpers\CurrencyHelper::getCode();
    }
}

if (!function_exists('currencyName')) {
    /**
     * Get current currency name
     * Usage in Blade: {{ currencyName() }}
     * Output: United States Dollar
     */
    function currencyName() {
        return \App\Helpers\CurrencyHelper::getName();
    }
}

if (!function_exists('currencyShort')) {
    /**
     * Format amount with current currency (short format, no decimals)
     * Usage in Blade: {{ currencyShort(1000) }}
     * Output: $1000
     */
    function currencyShort($amount) {
        return \App\Helpers\CurrencyHelper::formatShort($amount);
    }
}

if (!function_exists('currencyDynamic')) {
    /**
     * Format amount with current currency (decimal only if needed)
     * Usage in Blade: {{ currencyDynamic(1000) }} or {{ currencyDynamic(10.5) }}
     * Output: $1000 or $10.5
     */
    function currencyDynamic($amount) {
        return \App\Helpers\CurrencyHelper::formatDynamic($amount);
    }
}

if (!function_exists('currencyWithCode')) {
    /**
     * Format amount with currency symbol and code
     * Usage in Blade: {{ currencyWithCode(1000) }}
     * Output: $1,000.00 USD
     */
    function currencyWithCode($amount) {
        return \App\Helpers\CurrencyHelper::format($amount, true);
    }
}
