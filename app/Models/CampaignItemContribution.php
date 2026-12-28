<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignItemContribution extends Model
{
    protected $fillable = [
        'campaign_item_id',
        'donation_item_id',
        'quantity',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function campaignItem(): BelongsTo
    {
        return $this->belongsTo(CampaignItem::class);
    }

    public function donationItem(): BelongsTo
    {
        return $this->belongsTo(DonationItem::class);
    }
}
