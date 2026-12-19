<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegionalInventory extends Model
{
    protected $table = 'regional_inventories';

    protected $fillable = [
        'disaster_id',
        'zone_id',
        'resource_name',
        'quantity_in_stock',
    ];

    protected $casts = [
        'quantity_in_stock' => 'integer',
    ];

    public function disaster(): BelongsTo
    {
        return $this->belongsTo(Disaster::class, 'disaster_id');
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }
}
