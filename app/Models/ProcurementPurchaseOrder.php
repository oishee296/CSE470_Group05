<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementPurchaseOrder extends Model
{
    protected $table = 'procurement_purchase_orders';

    protected $fillable = [
        'order_number',
        'procurement_vendor_id',
        'inventory_id',
        'quantity',
        'unit_cost',
        'total_cost',
        'status',
        'ordered_at',
        'expected_delivery_at',
        'received_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'ordered_at' => 'date',
        'expected_delivery_at' => 'date',
        'received_at' => 'date',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(
            ProcurementVendor::class,
            'procurement_vendor_id'
        );
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }
}
