<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $fillable = [
        'code',
        'name',
        'symbol',
        'exchange_rate',
        'is_active',
        'is_default'
    ];

    protected $casts = [
        'exchange_rate' => 'decimal:4',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];

    public static function getDefault()
    {
        return static::where('is_default', true)->first() ?? static::first();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
