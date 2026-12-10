<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'tagline',
        'price_start',
        'guest_estimate',
        'benefits',
        'badge',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'benefits'    => 'array',
        'price_start' => 'decimal:2',
        'is_active'   => 'boolean',
        'sort_order'  => 'integer',
    ];

    /* ---------- Relasi ---------- */

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /* ---------- Scope ---------- */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /* ---------- Accessor ---------- */

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->price_start, 0, ',', '.');
    }
}
