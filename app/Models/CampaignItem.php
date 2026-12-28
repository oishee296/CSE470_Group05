<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CampaignItem extends Model
{
    protected $fillable = [
        'campaign_id',
        'resource_name',
        'target_quantity',
        'unit',
    ];

    protected $casts = [
        'target_quantity' => 'integer',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(CampaignItemContribution::class);
    }

    public function getCollectedQuantityAttribute(): int
    {
        return (int) $this->contributions()->sum('quantity');
    }

    public function getRemainingQuantityAttribute(): int
    {
        return max(0, $this->target_quantity - $this->collected_quantity);
    }
}
