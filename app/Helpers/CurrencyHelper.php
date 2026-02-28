<?php

namespace App\Helpers;

use App\Models\Currency;

/**
 * Currency Helper
 * Provides methods to work with the currently selected currency throughout the application
 */
class CurrencyHelper
{
    /**
     * Get the default/current currency
     */
    public static function getCurrent(): ?Currency
    {
        return Currency::getDefault();
    }

    /**
     * Get the current currency symbol
     * Example: $, €, ₦, £, ¥
     */
    public static function getSymbol(): string
    {
        $currency = static::getCurrent();
        return $currency?->symbol ?? '$';
    }

    /**
     * Get the current currency code
     * Example: USD, EUR, NGN
     */
    public static function getCode(): string
    {
        $currency = static::getCurrent();
        return $currency?->code ?? 'USD';
    }

    /**
     * Format a number with current currency symbol and code
     * Example: $1,000.00 USD or €500.50 EUR
     */
    public static function format($amount, $includeCode = false): string
    {
        $symbol = static::getSymbol();
        $code = static::getCode();
        
        // Format the number with 2 decimal places and thousand separator
        $formatted = number_format($amount, 2, '.', ',');
        
        if ($includeCode) {
            return "{$symbol}{$formatted} {$code}";
        }
        
        return "{$symbol}{$formatted}";
    }

    /**
     * Format a number with just the symbol (no code)
     * Example: $1,000.00
     */
    public static function formatSymbol($amount): string
    {
        $symbol = static::getSymbol();
        $formatted = number_format($amount, 2, '.', ',');
        return "{$symbol}{$formatted}";
    }

    /**
     * Format a number with just the code (no symbol)
     * Example: 1,000.00 USD
     */
    public static function formatCode($amount): string
    {
        $code = static::getCode();
        $formatted = number_format($amount, 2, '.', ',');
        return "{$formatted} {$code}";
    }

    /**
     * Get currency name
     * Example: United States Dollar
     */
    public static function getName(): string
    {
        $currency = static::getCurrent();
        return $currency?->name ?? 'United States Dollar';
    }

    /**
     * Format for display in tables/lists (shorter format)
     * Example: $1000 or €500
     */
    public static function formatShort($amount): string
    {
        $symbol = static::getSymbol();
        $formatted = number_format($amount, 0);
        return "{$symbol}{$formatted}";
    }

    /**
     * Format with cents only if needed
     * Example: $1000 or $10.50
     */
    public static function formatDynamic($amount): string
    {
        $symbol = static::getSymbol();
        
        // Check if amount has decimal part
        if ($amount == intval($amount)) {
            $formatted = number_format($amount, 0);
        } else {
            $formatted = number_format($amount, 2);
        }
        
        return "{$symbol}{$formatted}";
    }

    /**
     * Get all available currencies
     */
    public static function getAllCurrencies()
    {
        return Currency::where('is_active', true)->get();
    }

    /**
     * Get currency by code
     */
    public static function getCurrencyByCode($code): ?Currency
    {
        return Currency::where('code', $code)->first();
    }

    /**
     * Check if currency exists
     */
    public static function currencyExists($code): bool
    {
        return Currency::where('code', $code)->exists();
    }
}
