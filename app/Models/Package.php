<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'name',
        'price',
        'business_volume',
        'direct_referral_bonus',
        'pair_commission',
        'capping_limit',
        'description',
        'benefits',
        'is_active',
        'is_popular',
        'billing_period',
        'features',
    ];

    protected $casts = [
        'benefits' => 'array',
        'features' => 'array',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
