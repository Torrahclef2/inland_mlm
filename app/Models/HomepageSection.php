<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = [
        'section_key',
        'title',
        'subtitle',
        'description',
        'badge_text',
        'button_primary_text',
        'button_primary_link',
        'button_secondary_text',
        'button_secondary_link',
        'image_url',
        'order',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];

    /**
     * Get section by key
     */
    public static function getByKey($key)
    {
        return self::where('section_key', $key)->where('is_active', true)->first();
    }

    /**
     * Get all active sections ordered
     */
    public static function getActive()
    {
        return self::where('is_active', true)->orderBy('order')->get();
    }

    /**
     * Get stat items from metadata
     */
    public function getStatItems()
    {
        return $this->metadata['stat_items'] ?? [];
    }

    /**
     * Get feature items from metadata
     */
    public function getFeatureItems()
    {
        return $this->metadata['feature_items'] ?? [];
    }

    /**
     * Get trust items from metadata
     */
    public function getTrustItems()
    {
        return $this->metadata['trust_items'] ?? [];
    }

    /**
     * Set stat items in metadata
     */
    public function setStatItems($items)
    {
        $this->metadata = array_merge($this->metadata ?? [], ['stat_items' => $items]);
        return $this;
    }

    /**
     * Set feature items in metadata
     */
    public function setFeatureItems($items)
    {
        $this->metadata = array_merge($this->metadata ?? [], ['feature_items' => $items]);
        return $this;
    }

    /**
     * Set trust items in metadata
     */
    public function setTrustItems($items)
    {
        $this->metadata = array_merge($this->metadata ?? [], ['trust_items' => $items]);
        return $this;
    }
}
