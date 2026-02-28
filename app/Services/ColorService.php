<?php

namespace App\Services;

use App\Models\Setting;

class ColorService
{
    /**
     * Default colors
     */
    protected static $defaults = [
        'primary_color' => '#6366f1',
        'secondary_color' => '#ec4899',
        'accent_color' => '#f59e0b',
        'success_color' => '#10b981',
    ];

    /**
     * Get a color by key
     */
    public static function get($key, $default = null)
    {
        $value = Setting::get($key, null);
        
        if ($value === null) {
            return $default ?? self::$defaults[$key] ?? null;
        }
        
        return $value;
    }

    /**
     * Get all colors
     */
    public static function all()
    {
        try {
            return [
                'primary_color' => self::get('primary_color'),
                'secondary_color' => self::get('secondary_color'),
                'accent_color' => self::get('accent_color'),
                'success_color' => self::get('success_color'),
            ];
        } catch (\Exception $e) {
            // Return defaults if database not ready (during migrations)
            return self::$defaults;
        }
    }

    /**
     * Set a color
     */
    public static function set($key, $value)
    {
        if (!array_key_exists($key, self::$defaults)) {
            throw new \InvalidArgumentException("Unknown color key: $key");
        }

        return Setting::set($key, $value, 'string');
    }

    /**
     * Get CSS variables string for inline style
     */
    public static function getCssVariables()
    {
        $colors = self::all();
        $css = '';
        
        foreach ($colors as $key => $value) {
            $varName = str_replace('_color', '', $key);
            $css .= "--{$varName}-color: {$value}; ";
        }
        
        return $css;
    }
}
