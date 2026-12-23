<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wishlist extends Model
{
    protected $fillable = [
        'warehouse_id',
        'title',
        'description',
        'status',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(WarehouseHub::class, 'warehouse_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }
}
