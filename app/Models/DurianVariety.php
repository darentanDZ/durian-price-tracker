<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class DurianVariety extends Model
{
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'chinese_name',
        'description',
        'characteristics',
        'average_price',
    ];

    protected $casts = [
        'characteristics' => 'array',
        'average_price' => 'decimal:2',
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
     * Get all price entries for this variety.
     */
    public function priceEntries(): HasMany
    {
        return $this->hasMany(PriceEntry::class, 'variety_id');
    }
}
