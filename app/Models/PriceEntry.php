<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceEntry extends Model
{
    protected $fillable = [
        'stall_id',
        'variety_id',
        'user_id',
        'price_per_kg',
        'price_per_fruit',
        'currency',
        'quality_notes',
        'admin_notes',
        'proof_image',
        'is_verified',
        'price_type',
        'source_type',
        'latitude',
        'longitude',
        'reported_at',
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
        'price_per_fruit' => 'decimal:2',
        'is_verified' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'reported_at' => 'datetime',
    ];

    /**
     * Get the stall for this price entry.
     */
    public function stall(): BelongsTo
    {
        return $this->belongsTo(Stall::class);
    }

    /**
     * Get the variety for this price entry.
     */
    public function variety(): BelongsTo
    {
        return $this->belongsTo(DurianVariety::class, 'variety_id');
    }

    /**
     * Get the user who reported this price.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
