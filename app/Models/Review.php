<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'stall_id',
        'user_id',
        'rating',
        'quality_rating',
        'price_rating',
        'service_rating',
        'cleanliness_rating',
        'review_text',
        'images',
        'helpful_count',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    /**
     * Get the stall for this review.
     */
    public function stall(): BelongsTo
    {
        return $this->belongsTo(Stall::class);
    }

    /**
     * Get the user who wrote this review.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
