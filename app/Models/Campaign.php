<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Campaign extends Model
{
    protected $fillable = [
        'user_id',
        'disaster_id',
        'zone_id',
        'title',
        'description',
        'resource_name',
        'target_quantity',
        'unit',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
        'target_quantity' => 'integer',
    ];

    // User who created the campaign
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Disaster associated with the campaign
    public function disaster(): BelongsTo
    {
        return $this->belongsTo(Disaster::class);
    }

    // Affected zone associated with the campaign
    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
    public function items()
    {
        return $this->hasMany(CampaignItem::class);
    }
}
