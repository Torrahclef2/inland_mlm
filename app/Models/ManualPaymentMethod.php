<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManualPaymentMethod extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
        'details',
        'instructions',
        'account_holder',
        'account_number',
        'bank_name',
        'bank_code',
        'ifsc_code',
        'swift_code',
        'routing_number',
        'crypto_address',
        'crypto_currency',
        'momo_number',
        'momo_provider',
        'is_active',
        'display_order',
        'photo',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'details' => 'array',
    ];

    /**
     * Get active payment methods
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('display_order');
    }

    /**
     * Get methods by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }
}

