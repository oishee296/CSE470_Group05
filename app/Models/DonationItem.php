<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonationItem extends Model
{
    protected $fillable = [
        'item_name',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(DonationItemMatch::class);
    }

    public function getAvailableQuantityAttribute(): int
    {
        $matched = $this->matches()->sum('quantity');

        return max(0, $this->quantity - $matched);
    }
}
