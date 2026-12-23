<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
