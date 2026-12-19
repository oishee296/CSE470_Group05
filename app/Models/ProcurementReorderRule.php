<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementReorderRule extends Model
{
    protected $table = 'procurement_reorder_rules';

    protected $fillable = [
        'inventory_id',
        'procurement_vendor_id',
        'minimum_stock_level',
        'reorder_quantity',
        'is_active',
    ];

    protected $casts = [
        'minimum_stock_level' => 'integer',
        'reorder_quantity' => 'integer',
        'is_active' => 'boolean',
    ];

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(
            ProcurementVendor::class,
            'procurement_vendor_id'
        );
    }
}
