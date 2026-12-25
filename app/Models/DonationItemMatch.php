<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationItemMatch extends Model
{
    protected $fillable = [
        'donation_item_id',
        'wishlist_item_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function donationItem(): BelongsTo
    {
        return $this->belongsTo(DonationItem::class);
    }

    public function wishlistItem(): BelongsTo
    {
        return $this->belongsTo(WishlistItem::class);
    }
}
