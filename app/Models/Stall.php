<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Stall extends Model
{
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'address',
        'state',
        'city',
        'latitude',
        'longitude',
        'operating_hours',
        'contact_phone',
        'contact_social',
        'amenities',
        'images',
        'is_verified',
        'verification_count',
        'status',
        'user_id',
    ];

    protected $casts = [
        'operating_hours' => 'array',
        'contact_social' => 'array',
        'amenities' => 'array',
        'images' => 'array',
        'is_verified' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the user who created this stall.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all price entries for this stall.
     */
    public function priceEntries(): HasMany
    {
        return $this->hasMany(PriceEntry::class);
    }

    /**
     * Get all reviews for this stall.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the average rating for this stall.
     */
    public function getAverageRatingAttribute(): float
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
}
