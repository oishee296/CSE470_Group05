<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WishlistItem extends Model
{
    protected $fillable = [
        'wishlist_id',
        'item_name',
        'requested_quantity',
        'fulfilled_quantity',
        'unit',
        'urgency',
    ];

    protected $casts = [
        'requested_quantity' => 'integer',
        'fulfilled_quantity' => 'integer',
    ];

    public function wishlist(): BelongsTo
    {
        return $this->belongsTo(Wishlist::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(DonationItemMatch::class);
    }

    public function getFulfilledQuantityAttribute(): int
    {
        return (int) $this->matches()->sum('quantity');
    }

    public function getRemainingQuantityAttribute(): int
    {
        return max(
            0,
            $this->requested_quantity - $this->fulfilled_quantity
        );
    }
}
